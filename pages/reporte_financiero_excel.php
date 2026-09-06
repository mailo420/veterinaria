<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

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

// 1. Obtener datos de Ventas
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

// 2. Obtener datos de Baños / SPA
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

// 3. Obtener datos de Consultas (Cantidad y Precio Total)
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

// 4. Calcular el Ingreso Total correctamente combinando todo
$ingreso_total = $total_ventas + $total_banos + $total_consultas;

// 5. Obtener ventas agrupadas por método de pago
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

$nombres_periodos = [
    "hoy" => "Hoy", "semana" => "Últimos 7 días", "mes" => "Este mes", "anio" => "Este año", 
    "historico" => "Histórico", "enero" => "Enero", "febrero" => "Febrero", "marzo" => "Marzo", 
    "abril" => "Abril", "mayo" => "Mayo", "junio" => "Junio", "julio" => "Julio", 
    "agosto" => "Agosto", "septiembre" => "Septiembre", "octubre" => "Octubre", 
    "noviembre" => "Noviembre", "diciembre" => "Diciembre", "rango" => "Rango personalizado"
];

$nombre_periodo = $nombres_periodos[$periodo] ?? "Período seleccionado";
$nombre_archivo = "Reporte_Financiero_" . date("Y-m-d") . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"" . $nombre_archivo . "\"");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF"; // UTF-8 BOM para tildes y eñes
?>
<table border="1">
    <tr>
        <th colspan="4" style="background:#7A1FA2; color:white; font-size:16px; padding:10px; text-align:center;">
            LOS CRIOLLOS VET - REPORTE FINANCIERO
        </th>
    </tr>
    <tr>
        <td colspan="4" style="text-align:center;"><strong>Período:</strong> <?= htmlspecialchars($nombre_periodo) ?></td>
    </tr>
    <tr>
        <td colspan="4" style="text-align:center;"><strong>Desde:</strong> <?= date("d/m/Y", strtotime($fecha_inicio)) ?> &nbsp;&nbsp;&nbsp;&nbsp; <strong>Hasta:</strong> <?= date("d/m/Y", strtotime($fecha_fin)) ?></td>
    </tr>
    <tr><td colspan="4"></td></tr>

    <!-- RESUMEN GENERAL -->
    <tr>
        <th colspan="4" style="background:#7A1FA2; color:white; text-align:left; padding:6px;">RESUMEN GENERAL</th>
    </tr>
    <tr style="background:#EDE7F1; font-weight:bold;">
        <th>Concepto</th>
        <th>Cantidad</th>
        <th>Ingresos</th>
        <th>Observación</th>
    </tr>
    <tr>
        <td>Ventas de productos</td>
        <td><?= $cantidad_ventas ?></td>
        <td>$ <?= number_format($total_ventas, 0, ",", ".") ?></td>
        <td>Ventas registradas</td>
    </tr>
    <tr>
        <td>Servicios SPA</td>
        <td><?= $cantidad_banos ?></td>
        <td>$ <?= number_format($total_banos, 0, ",", ".") ?></td>
        <td>Solo baños finalizados</td>
    </tr>
    <tr>
        <td>Consultas</td>
        <td><?= $cantidad_consultas ?></td>
        <td>$ <?= number_format($total_consultas, 0, ",", ".") ?></td>
        <td>Consultas registradas</td>
    </tr>
    <tr style="font-weight:bold; background:#f4f6f9;">
        <td>INGRESOS TOTALES</td>
        <td><?= $cantidad_ventas + $cantidad_banos + $cantidad_consultas ?></td>
        <td style="color:#7A1FA2;">$ <?= number_format($ingreso_total, 0, ",", ".") ?></td>
        <td>Ventas + SPA + Consultas</td>
    </tr>

    <tr><td colspan="4"></td></tr>

    <!-- VENTAS POR MÉTODO DE PAGO -->
    <tr>
        <th colspan="4" style="background:#7A1FA2; color:white; text-align:left; padding:6px;">VENTAS POR MÉTODO DE PAGO</th>
    </tr>
    <tr style="background:#EDE7F1; font-weight:bold;">
        <th>Método de pago</th>
        <th>Cantidad</th>
        <th>Total</th>
        <th>Participación</th>
    </tr>
    <?php if ($resultado_metodos->num_rows > 0): ?>
        <?php while ($metodo = $resultado_metodos->fetch_assoc()): ?>
            <?php 
                $participacion = $total_ventas > 0 ? ($metodo["total"] / $total_ventas) * 100 : 0;
            ?>
            <tr>
                <td><?= htmlspecialchars($metodo["metodo_pago"]) ?></td>
                <td><?= $metodo["cantidad"] ?></td>
                <td>$ <?= number_format($metodo["total"], 0, ",", ".") ?></td>
                <td><?= number_format($participacion, 2, ",", ".") ?>%</td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No hay ventas registradas en este período.</td>
        </tr>
    <?php endif; ?>

    <tr><td colspan="4"></td></tr>

    <!-- INFORMACIÓN ADICIONAL -->
    <tr>
        <th colspan="4" style="background:#7A1FA2; color:white; text-align:left; padding:6px;">INFORMACIÓN ADICIONAL</th>
    </tr>
    <tr style="background:#EDE7F1; font-weight:bold;">
        <th>Concepto</th>
        <th>Valor</th>
        <th>Unidad</th>
        <th>Detalle</th>
    </tr>
    <tr>
        <td>Descuentos aplicados</td>
        <td>$ <?= number_format($total_descuentos, 0, ",", ".") ?></td>
        <td>Pesos</td>
        <td>Descuentos registrados en ventas</td>
    </tr>
    <tr>
        <td>Ventas realizadas</td>
        <td><?= $cantidad_ventas ?></td>
        <td>Ventas</td>
        <td>Cantidad de ventas</td>
    </tr>
    <tr>
        <td>Servicios SPA finalizados</td>
        <td><?= $cantidad_banos ?></td>
        <td>Servicios</td>
        <td>Baños con estado finalizado</td>
    </tr>
    <tr>
        <td>Consultas registradas</td>
        <td><?= $cantidad_consultas ?></td>
        <td>Consultas</td>
        <td>Consultas del período</td>
    </tr>
</table>