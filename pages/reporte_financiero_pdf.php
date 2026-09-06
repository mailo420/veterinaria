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

date_default_timezone_set("America/Bogota");

$periodo = isset($_GET["periodo"]) ? $_GET["periodo"] : "mes";
$fecha_inicio_custom = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : "";
$fecha_fin_custom = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : date("Y-m-d");

$fecha_inicio = "";
$fecha_fin = date("Y-m-d");
$anio_actual = date("Y");

switch ($periodo) {
    case "hoy":
        $fecha_inicio = date("Y-m-d");
        break;
    case "semana":
        $fecha_inicio = date("Y-m-d", strtotime("-6 days"));
        break;
    case "mes":
        $fecha_inicio = date("Y-m-01");
        break;
    case "anio":
        $fecha_inicio = date("Y-01-01");
        break;
    case "historico":
        $fecha_inicio = "2000-01-01";
        break;
    case "enero":
        $fecha_inicio = "$anio_actual-01-01";
        $fecha_fin = "$anio_actual-01-31";
        break;
    case "febrero":
        $bisiesto = (($anio_actual % 4 == 0 && $anio_actual % 100 != 0) || ($anio_actual % 400 == 0)) ? "29" : "28";
        $fecha_inicio = "$anio_actual-02-01";
        $fecha_fin = "$anio_actual-02-$bisiesto";
        break;
    case "marzo":
        $fecha_inicio = "$anio_actual-03-01";
        $fecha_fin = "$anio_actual-03-31";
        break;
    case "abril":
        $fecha_inicio = "$anio_actual-04-01";
        $fecha_fin = "$anio_actual-04-30";
        break;
    case "mayo":
        $fecha_inicio = "$anio_actual-05-01";
        $fecha_fin = "$anio_actual-05-31";
        break;
    case "junio":
        $fecha_inicio = "$anio_actual-06-01";
        $fecha_fin = "$anio_actual-06-30";
        break;
    case "julio":
        $fecha_inicio = "$anio_actual-07-01";
        $fecha_fin = "$anio_actual-07-31";
        break;
    case "agosto":
        $fecha_inicio = "$anio_actual-08-01";
        $fecha_fin = "$anio_actual-08-31";
        break;
    case "septiembre":
        $fecha_inicio = "$anio_actual-09-01";
        $fecha_fin = "$anio_actual-09-30";
        break;
    case "octubre":
        $fecha_inicio = "$anio_actual-10-01";
        $fecha_fin = "$anio_actual-10-31";
        break;
    case "noviembre":
        $fecha_inicio = "$anio_actual-11-01";
        $fecha_fin = "$anio_actual-11-30";
        break;
    case "diciembre":
        $fecha_inicio = "$anio_actual-12-01";
        $fecha_fin = "$anio_actual-12-31";
        break;
    case "rango":
        $fecha_inicio = !empty($fecha_inicio_custom) ? $fecha_inicio_custom : date("Y-m-01");
        $fecha_fin = !empty($fecha_fin_custom) ? $fecha_fin_custom : date("Y-m-d");
        break;
    default:
        $fecha_inicio = date("Y-m-01");
        $periodo = "mes";
        break;
}

/* INGRESOS POR VENTAS */
$sql_ventas = "
    SELECT
        COUNT(*) AS cantidad_ventas,
        COALESCE(SUM(total), 0) AS total_ventas,
        COALESCE(SUM(descuento), 0) AS total_descuentos
    FROM ventas
    WHERE fecha BETWEEN ? AND ?
";

$stmt_ventas = $conn->prepare($sql_ventas);
$stmt_ventas->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_ventas->execute();

$datos_ventas = $stmt_ventas->get_result()->fetch_assoc();

$cantidad_ventas = (int)$datos_ventas["cantidad_ventas"];
$total_ventas = (float)$datos_ventas["total_ventas"];
$total_descuentos = (float)$datos_ventas["total_descuentos"];

/* INGRESOS POR SPA */
$sql_banos = "
    SELECT
        COUNT(*) AS cantidad_banos,
        COALESCE(SUM(precio), 0) AS total_banos
    FROM banos
    WHERE fecha BETWEEN ? AND ?
    AND LOWER(estado) = 'finalizado'
";

$stmt_banos = $conn->prepare($sql_banos);
$stmt_banos->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_banos->execute();

$datos_banos = $stmt_banos->get_result()->fetch_assoc();

$cantidad_banos = (int)$datos_banos["cantidad_banos"];
$total_banos = (float)$datos_banos["total_banos"];

/* CONSULTAS (Cantidad y Precio) */
$sql_consultas = "
    SELECT 
        COUNT(*) AS cantidad_consultas,
        COALESCE(SUM(precio), 0) AS total_consultas
    FROM consultas
    WHERE fecha BETWEEN ? AND ?
";

$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_consultas->execute();

$datos_consultas = $stmt_consultas->get_result()->fetch_assoc();

$cantidad_consultas = (int)$datos_consultas["cantidad_consultas"];
$total_consultas = (float)$datos_consultas["total_consultas"];

/* TOTAL GENERAL (Ventas + Baños + Consultas) */
$ingreso_total = $total_ventas + $total_banos + $total_consultas;

/* MÉTODOS DE PAGO */
$sql_metodos = "
    SELECT
        metodo_pago,
        COUNT(*) AS cantidad,
        COALESCE(SUM(total), 0) AS total
    FROM ventas
    WHERE fecha BETWEEN ? AND ?
    GROUP BY metodo_pago
    ORDER BY total DESC
";

$stmt_metodos = $conn->prepare($sql_metodos);
$stmt_metodos->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_metodos->execute();

$resultado_metodos = $stmt_metodos->get_result();

/* NOMBRE DEL PERÍODO */
$nombres_periodos = [
    "hoy" => "Hoy",
    "semana" => "Últimos 7 días",
    "mes" => "Este mes",
    "anio" => "Este año",
    "historico" => "Histórico",
    "enero" => "Enero",
    "febrero" => "Febrero",
    "marzo" => "Marzo",
    "abril" => "Abril",
    "mayo" => "Mayo",
    "junio" => "Junio",
    "julio" => "Julio",
    "agosto" => "Agosto",
    "septiembre" => "Septiembre",
    "octubre" => "Octubre",
    "noviembre" => "Noviembre",
    "diciembre" => "Diciembre",
    "rango" => "Rango personalizado"
];

$nombre_periodo = $nombres_periodos[$periodo] ?? "Período seleccionado";

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page {
    margin: 35px 35px 45px 35px;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 10px;
    color: #333;
}

.encabezado {
    width: 100%;
    border-bottom: 3px solid #7A1FA2;
    padding-bottom: 10px;
    margin-bottom: 15px;
}

.titulo {
    color: #7A1FA2;
    font-size: 22px;
    font-weight: bold;
    margin: 0;
}

.subtitulo {
    color: #555;
    font-size: 11px;
    margin-top: 4px;
}

.fecha {
    text-align: right;
    font-size: 9px;
    color: #666;
}

.seccion {
    background: #7A1FA2;
    color: white;
    padding: 7px;
    font-size: 11px;
    font-weight: bold;
    margin-top: 15px;
    margin-bottom: 8px;
}

.filtro {
    background: #f4f6f9;
    border: 1px solid #ddd;
    padding: 8px;
    font-size: 9px;
}

.resumen {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
}

.resumen td {
    border: 1px solid #ddd;
    padding: 9px;
    text-align: center;
    width: 25%;
}

.numero {
    font-size: 14px;
    font-weight: bold;
    color: #7A1FA2;
}

.label {
    font-size: 8px;
    color: #666;
    margin-top: 3px;
}

.tabla {
    width: 100%;
    border-collapse: collapse;
}

.tabla th {
    background: #7A1FA2;
    color: white;
    padding: 6px;
    font-size: 8px;
    text-align: left;
}

.tabla td {
    border: 1px solid #ddd;
    padding: 6px;
    font-size: 8px;
}

.tabla tr:nth-child(even) {
    background: #f7f7f7;
}

.total {
    font-weight: bold;
    background: #f4f6f9;
}

.total td:last-child {
    color: #7A1FA2;
    font-weight: bold;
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

.nota {
    background: #f4f6f9;
    border-left: 3px solid #7A1FA2;
    padding: 8px;
    margin-top: 12px;
    font-size: 8px;
}
</style>
</head>

<body>

<div class="encabezado">
<table width="100%">
<tr>
<td width="70%">
<div class="titulo">LOS CRIOLLOS VET</div>
<div class="subtitulo">Sistema Integral Veterinario</div>
<div class="subtitulo">Reporte Financiero</div>
</td>

<td width="30%" class="fecha">
<strong>Generado</strong><br>
' . date("d/m/Y") . '<br>
' . date("H:i") . '
</td>
</tr>
</table>
</div>

<div class="seccion">PERÍODO DEL REPORTE</div>

<div class="filtro">
<strong>Período:</strong> ' . htmlspecialchars($nombre_periodo) . '
&nbsp;&nbsp;&nbsp;
<strong>Desde:</strong> ' . date("d/m/Y", strtotime($fecha_inicio)) . '
&nbsp;&nbsp;&nbsp;
<strong>Hasta:</strong> ' . date("d/m/Y", strtotime($fecha_fin)) . '
</div>

<div class="seccion">RESUMEN GENERAL</div>

<table class="resumen">
<tr>

<td>
<div class="numero">$ ' . number_format($ingreso_total, 0, ",", ".") . '</div>
<div class="label">INGRESOS TOTALES</div>
</td>

<td>
<div class="numero">$ ' . number_format($total_ventas, 0, ",", ".") . '</div>
<div class="label">VENTAS</div>
</td>

<td>
<div class="numero">$ ' . number_format($total_banos, 0, ",", ".") . '</div>
<div class="label">SERVICIOS SPA</div>
</td>

<td>
<div class="numero">$ ' . number_format($total_consultas, 0, ",", ".") . '</div>
<div class="label">CONSULTAS (' . $cantidad_consultas . ')</div>
</td>

</tr>
</table>

<div class="seccion">RESUMEN FINANCIERO</div>

<table class="tabla">
<thead>
<tr>
<th>Concepto</th>
<th>Cantidad</th>
<th>Ingresos</th>
</tr>
</thead>

<tbody>

<tr>
<td>Ventas de productos</td>
<td>' . $cantidad_ventas . '</td>
<td>$ ' . number_format($total_ventas, 0, ",", ".") . '</td>
</tr>

<tr>
<td>Servicios de SPA</td>
<td>' . $cantidad_banos . '</td>
<td>$ ' . number_format($total_banos, 0, ",", ".") . '</td>
</tr>

<tr>
<td>Consultas</td>
<td>' . $cantidad_consultas . '</td>
<td>$ ' . number_format($total_consultas, 0, ",", ".") . '</td>
</tr>

<tr class="total">
<td>INGRESOS TOTALES</td>
<td>' . ($cantidad_ventas + $cantidad_banos + $cantidad_consultas) . '</td>
<td>$ ' . number_format($ingreso_total, 0, ",", ".") . '</td>
</tr>

</tbody>
</table>

<div class="seccion">VENTAS POR MÉTODO DE PAGO</div>

<table class="tabla">
<thead>
<tr>
<th>Método de pago</th>
<th>Cantidad</th>
<th>Total</th>
</tr>
</thead>

<tbody>';

if ($resultado_metodos->num_rows > 0) {
    while ($metodo = $resultado_metodos->fetch_assoc()) {
        $html .= '
        <tr>
            <td>' . htmlspecialchars($metodo["metodo_pago"]) . '</td>
            <td>' . $metodo["cantidad"] . '</td>
            <td>$ ' . number_format($metodo["total"], 0, ",", ".") . '</td>
        </tr>';
    }
} else {
    $html .= '
    <tr>
        <td colspan="3" style="text-align:center;">
            No hay ventas registradas en este período.
        </td>
    </tr>';
}

$html .= '
</tbody>
</table>

<div class="seccion">INFORMACIÓN ADICIONAL</div>

<table class="tabla">
<tbody>

<tr>
<td><strong>Descuentos aplicados en ventas</strong></td>
<td>$ ' . number_format($total_descuentos, 0, ",", ".") . '</td>
</tr>

<tr>
<td><strong>Ventas realizadas</strong></td>
<td>' . $cantidad_ventas . '</td>
</tr>

<tr>
<td><strong>Servicios SPA finalizados</strong></td>
<td>' . $cantidad_banos . '</td>
</tr>

<tr>
<td><strong>Consultas registradas</strong></td>
<td>' . $cantidad_consultas . '</td>
</tr>

</tbody>
</table>

<div class="nota">
<strong>Nota:</strong>
Los ingresos registrados corresponden a las ventas de productos, servicios de SPA finalizados y las consultas médicas durante el período seleccionado.
</div>

<div class="pie">
LOS CRIOLLOS VET - Reporte Financiero
</div>

</body>
</html>';

$options = new Options();
$options->set("isRemoteEnabled", true);
$options->setIsHtml5ParserEnabled(true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, "UTF-8");
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

$dompdf->stream(
    "Reporte_Financiero_" . date("Y-m-d") . ".pdf",
    ["Attachment" => false]
);

exit();