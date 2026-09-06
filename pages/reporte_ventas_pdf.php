<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

require_once("../dompdf/autoload.inc.php");

use Dompdf\Dompdf;
use Dompdf\Options;

// =====================================================
// ZONA HORARIA
// =====================================================

date_default_timezone_set("America/Bogota");

// =====================================================
// PERÍODO (Lógica simplificada para brevedad)
// =====================================================

$periodo = isset($_GET["periodo"]) ? $_GET["periodo"] : "hoy";
$fecha_inicio = date("Y-m-d");
$fecha_fin = date("Y-m-d");

if ($periodo == "semana") {
    $fecha_inicio = date("Y-m-d", strtotime("monday this week"));
    $fecha_fin = date("Y-m-d", strtotime("sunday this week"));
} elseif ($periodo == "mes") {
    $fecha_inicio = date("Y-m-01");
    $fecha_fin = date("Y-m-t");
} elseif ($periodo == "personalizado" && isset($_GET["fecha_inicio"], $_GET["fecha_fin"])) {
    $fecha_inicio = $_GET["fecha_inicio"];
    $fecha_fin = $_GET["fecha_fin"];
}

// =====================================================
// CONSULTAS DE RESUMEN
// =====================================================

$sql_resumen = "SELECT COUNT(*) AS total_ventas, COALESCE(SUM(total), 0) AS ingresos, COALESCE(SUM(descuento), 0) AS descuentos FROM ventas WHERE fecha BETWEEN ? AND ?";
$stmt_resumen = $conn->prepare($sql_resumen);
$stmt_resumen->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_resumen->execute();
$resumen = $stmt_resumen->get_result()->fetch_assoc();

$sql_productos = "SELECT COALESCE(SUM(d.cantidad), 0) AS productos_vendidos FROM detalle_venta d INNER JOIN ventas v ON d.id_venta = v.id_venta WHERE v.fecha BETWEEN ? AND ?";
$stmt_productos = $conn->prepare($sql_productos);
$stmt_productos->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_productos->execute();
$productos_vendidos = $stmt_productos->get_result()->fetch_assoc();

// =====================================================
// NUEVA CONSULTA DE VENTAS
// =====================================================

$sql = "SELECT
    v.id_venta,
    v.fecha,
    v.total,
    v.descuento,
    v.metodo_pago,
    v.id_usuario,
    GROUP_CONCAT(
        CONCAT(
            i.nombre,
            ' (x',
            d.cantidad,
            ')'
        )
        SEPARATOR '<br>'
    ) AS productos
FROM ventas v
INNER JOIN detalle_venta d
    ON v.id_venta = d.id_venta
LEFT JOIN inventario i
    ON d.id_producto = i.id_producto
WHERE v.fecha BETWEEN ? AND ?
GROUP BY
    v.id_venta,
    v.fecha,
    v.total,
    v.descuento,
    v.metodo_pago,
    v.id_usuario
ORDER BY
    v.fecha DESC,
    v.id_venta DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt->execute();
$resultado = $stmt->get_result();

// =====================================================
// HTML
// =====================================================

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page {
    margin: 35px 30px 45px 30px;
}
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 9px;
    color: #333;
}
.encabezado {
    text-align: center;
    border-bottom: 3px solid #7A1FA2;
    padding-bottom: 10px;
    margin-bottom: 15px;
}
.titulo {
    color: #7A1FA2;
    font-size: 20px;
    font-weight: bold;
    margin: 0;
}
.subtitulo {
    color: #444;
    font-size: 11px;
    margin-top: 4px;
}
.info {
    width: 100%;
    margin-bottom: 15px;
}
.info td {
    padding: 4px;
}
.seccion {
    background-color: #7A1FA2;
    color: white;
    font-size: 11px;
    font-weight: bold;
    padding: 7px;
    margin-top: 15px;
    margin-bottom: 8px;
}
.resumen {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}
.resumen td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}
.numero {
    font-size: 15px;
    font-weight: bold;
    color: #7A1FA2;
    margin-top: 4px;
}
.ingresos {
    background-color: #f5eef8;
    border: 1px solid #7A1FA2;
    text-align: center;
    padding: 9px;
    margin-top: 8px;
}
.ingresos-titulo {
    font-size: 9px;
    color: #666;
}
.ingresos-valor {
    font-size: 17px;
    color: #7A1FA2;
    font-weight: bold;
}
.tabla {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}
.tabla th {
    background-color: #1F4E79;
    color: white;
    padding: 6px;
    font-size: 8px;
    text-align: center;
}
.tabla td {
    border: 1px solid #ddd;
    padding: 6px;
    font-size: 8px;
    vertical-align: middle;
}
.tabla tr:nth-child(even) {
    background-color: #f7f7f7;
}
.pie {
    position: fixed;
    bottom: -25px;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 8px;
    color: #777;
}
</style>
</head>
<body>

<div class="encabezado">
    <div class="titulo">LOS CRIOLLOS VET</div>
    <div class="subtitulo">Sistema Integral Veterinario SIGVET</div>
    <div class="subtitulo">Reporte de Ventas</div>
</div>

<table class="info">
<tr>
<td width="50%"><strong>Período:</strong> ' . date("d/m/Y", strtotime($fecha_inicio)) . ' al ' . date("d/m/Y", strtotime($fecha_fin)) . '</td>
<td width="50%" style="text-align:right;"><strong>Generado:</strong> ' . date("d/m/Y H:i") . '</td>
</tr>
</table>

<div class="seccion">RESUMEN DEL PERÍODO</div>

<table class="resumen">
<tr>
<td>
    <div>VENTAS REALIZADAS</div>
    <div class="numero">' . $resumen["total_ventas"] . '</div>
</td>
<td>
    <div>PRODUCTOS VENDIDOS</div>
    <div class="numero">' . $productos_vendidos["productos_vendidos"] . '</div>
</td>
<td>
    <div>DESCUENTOS</div>
    <div class="numero">$ ' . number_format($resumen["descuentos"], 0, ",", ".") . '</div>
</td>
</tr>
</table>

<div class="ingresos">
    <div class="ingresos-titulo">INGRESOS TOTALES</div>
    <div class="ingresos-valor">$ ' . number_format($resumen["ingresos"], 0, ",", ".") . '</div>
</div>

<div class="seccion">DETALLE DE VENTAS</div>

<table class="tabla">
<thead>
<tr>
    <th>ID Venta</th>
    <th>Fecha</th>
    <th>Productos</th>
    <th>Descuento</th>
    <th>Método de Pago</th>
    <th>Total Venta</th>
</tr>
</thead>
<tbody>';

// =====================================================
// GENERACIÓN DE VENTAS
// =====================================================

if ($resultado->num_rows > 0) {
    while ($venta = $resultado->fetch_assoc()) {
        $html .= '<tr>';
        $html .= '<td align="center"><strong>#' . $venta["id_venta"] . '</strong></td>';
        $html .= '<td align="center">' . date("d/m/Y", strtotime($venta["fecha"])) . '</td>';
        $html .= '<td>' . $venta["productos"] . '</td>';
        $html .= '<td align="center">$' . number_format($venta["descuento"], 0, ",", ".") . '</td>';
        $html .= '<td align="center">' . htmlspecialchars($venta["metodo_pago"]) . '</td>';
        $html .= '<td align="right"><strong>$' . number_format($venta["total"], 0, ",", ".") . '</strong></td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="6" align="center">No existen ventas registradas durante este período.</td></tr>';
}

$html .= '
</tbody>
</table>

</body>
</html>';

// =====================================================
// DOMPDF
// =====================================================

$options = new Options();
$options->set("isRemoteEnabled", true);
$options->setIsHtml5ParserEnabled(true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, "UTF-8");
$dompdf->setPaper("A4", "landscape");
$dompdf->render();

$dompdf->stream(
    "Reporte_Ventas_" . date("Y-m-d") . ".pdf",
    [
        "Attachment" => false
    ]
);
?>