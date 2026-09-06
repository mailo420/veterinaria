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

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$fecha_desde = isset($_GET["fecha_desde"]) ? trim($_GET["fecha_desde"]) : "";
$fecha_hasta = isset($_GET["fecha_hasta"]) ? trim($_GET["fecha_hasta"]) : "";
$veterinario = isset($_GET["veterinario"]) ? trim($_GET["veterinario"]) : "";

$condiciones = [];
$parametros = [];
$tipos = "";

if ($buscar != "") {
    $condiciones[] = "(m.nombre LIKE ? OR c.nombre LIKE ? OR co.motivo LIKE ? OR co.diagnostico LIKE ? OR co.veterinario LIKE ?)";
    $texto = "%" . $buscar . "%";
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $tipos .= "sssss";
}

if ($fecha_desde != "") {
    $condiciones[] = "co.fecha >= ?";
    $parametros[] = $fecha_desde;
    $tipos .= "s";
}

if ($fecha_hasta != "") {
    $condiciones[] = "co.fecha <= ?";
    $parametros[] = $fecha_hasta;
    $tipos .= "s";
}

if ($veterinario != "") {
    $condiciones[] = "co.veterinario = ?";
    $parametros[] = $veterinario;
    $tipos .= "s";
}

$sql = "SELECT
    co.fecha,
    co.hora,
    m.nombre AS mascota,
    c.nombre AS propietario,
    m.especie,
    m.raza,
    co.motivo,
    co.diagnostico,
    co.tratamiento,
    co.observaciones,
    co.peso,
    co.temperatura,
    co.frecuencia_cardiaca,
    co.frecuencia_respiratoria,
    co.proxima_cita,
    co.veterinario,
    co.precio,
    co.fecha_registro
FROM consultas co
LEFT JOIN mascotas m ON co.id_mascota = m.id_mascota
LEFT JOIN clientes c ON m.id_cliente = c.id_cliente";

if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}

$sql .= " ORDER BY co.fecha DESC, co.hora DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

if (count($parametros) > 0) {
    $stmt->bind_param($tipos, ...$parametros);
}

$stmt->execute();
$resultado = $stmt->get_result();

$consultas = [];
$costo_total_filtro = 0;
while ($consulta = $resultado->fetch_assoc()) {
    $consultas[] = $consulta;
    $costo_total_filtro += isset($consulta["precio"]) ? floatval($consulta["precio"]) : 0;
}
$total_consultas = count($consultas);

$hoy = date("Y-m-d");

$sql_hoy = "SELECT COUNT(*) AS total FROM consultas WHERE fecha = ?";
$stmt_hoy = $conn->prepare($sql_hoy);
$stmt_hoy->bind_param("s", $hoy);
$stmt_hoy->execute();
$resultado_hoy = $stmt_hoy->get_result();
$fila_hoy = $resultado_hoy->fetch_assoc();
$consultas_hoy = $fila_hoy["total"];
$stmt_hoy->close();

$sql_proximas = "SELECT COUNT(*) AS total FROM consultas WHERE proxima_cita >= ?";
$stmt_proximas = $conn->prepare($sql_proximas);
$stmt_proximas->bind_param("s", $hoy);
$stmt_proximas->execute();
$resultado_proximas = $stmt_proximas->get_result();
$fila_proximas = $resultado_proximas->fetch_assoc();
$proximas_citas = $fila_proximas["total"];
$stmt_proximas->close();

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page {
    margin: 30px 30px 45px 30px;
}
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 8px;
    color: #333;
}
.encabezado {
    width: 100%;
    border-bottom: 3px solid #7A1FA2;
    padding-bottom: 8px;
    margin-bottom: 10px;
}
.titulo {
    color: #7A1FA2;
    font-size: 19px;
    font-weight: bold;
    margin: 0;
}
.subtitulo {
    color: #555;
    font-size: 9px;
    margin-top: 2px;
}
.fecha {
    text-align: right;
    font-size: 8px;
    color: #666;
}
.seccion {
    background: #7A1FA2;
    color: white;
    padding: 5px;
    font-size: 9px;
    font-weight: bold;
    margin-top: 10px;
    margin-bottom: 6px;
}
.filtro {
    background: #f4f6f9;
    border: 1px solid #ddd;
    padding: 6px;
    font-size: 8px;
}
.resumen {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 6px;
}
.resumen td {
    border: 1px solid #ddd;
    padding: 6px;
    text-align: center;
    width: 25%;
}
.numero {
    font-size: 14px;
    font-weight: bold;
    color: #7A1FA2;
}
.label {
    font-size: 7px;
    color: #666;
    margin-top: 2px;
}
.tabla {
    width: 100%;
    border-collapse: collapse;
}
.tabla th {
    background: #7A1FA2;
    color: white;
    padding: 5px;
    font-size: 7px;
    text-align: left;
}
.tabla td {
    border: 1px solid #ddd;
    padding: 4px;
    font-size: 7px;
    vertical-align: top;
}
.tabla tr:nth-child(even) {
    background: #f7f7f7;
}
.mascota {
    color: #7A1FA2;
    font-weight: bold;
    font-size: 8px;
}
.propietario {
    color: #64748b;
    font-size: 7px;
}
.badge {
    background: #f1f5f9;
    padding: 2px 4px;
    color: #475569;
}
.texto {
    word-wrap: break-word;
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
<table width="100%">
<tr>
<td width="70%">
<div class="titulo">LOS CRIOLLOS VET</div>
<div class="subtitulo">Sistema Integral Veterinario</div>
<div class="subtitulo">Reporte de Consultas Veterinarias</div>
</td>
<td width="30%" class="fecha">
<strong>Generado</strong><br>
' . date("d/m/Y") . '<br>
' . date("H:i") . '
</td>
</tr>
</table>
</div>

<div class="seccion">FILTROS APLICADOS</div>
<div class="filtro">
<strong>Buscar:</strong> ' . ($buscar != "" ? htmlspecialchars($buscar) : "Todos") . '
&nbsp;&nbsp;&nbsp;
<strong>Desde:</strong> ' . ($fecha_desde != "" ? date("d/m/Y", strtotime($fecha_desde)) : "Sin límite") . '
&nbsp;&nbsp;&nbsp;
<strong>Hasta:</strong> ' . ($fecha_hasta != "" ? date("d/m/Y", strtotime($fecha_hasta)) : "Sin límite") . '
&nbsp;&nbsp;&nbsp;
<strong>Veterinario:</strong> ' . ($veterinario != "" ? htmlspecialchars($veterinario) : "Todos") . '
</div>

<div class="seccion">RESUMEN</div>
<table class="resumen">
<tr>
<td>
<div class="numero">' . $total_consultas . '</div>
<div class="label">CONSULTAS ENCONTRADAS</div>
</td>
<td>
<div class="numero" style="color:#059669;">$' . number_format($costo_total_filtro, 2, ',', '.') . '</div>
<div class="label">COSTO TOTAL (FILTRO)</div>
</td>
<td>
<div class="numero" style="color:#1F4E79;">' . $consultas_hoy . '</div>
<div class="label">CONSULTAS DE HOY</div>
</td>
<td>
<div class="numero" style="color:#166534;">' . $proximas_citas . '</div>
<div class="label">PRÓXIMAS CITAS</div>
</td>
</tr>
</table>

<div class="seccion">DETALLE DE CONSULTAS</div>
<table class="tabla">
<thead>
<tr>
<th>Mascota / Propietario</th>
<th>Fecha / Hora</th>
<th>Especie / Raza</th>
<th>Motivo / Diagnóstico</th>
<th>Tratamiento</th>
<th>Signos Vitales</th>
<th>Costo</th>
<th>Próxima Cita</th>
<th>Veterinario</th>
</tr>
</thead>
<tbody>';

if ($total_consultas > 0) {
    foreach ($consultas as $consulta) {
        $fecha = !empty($consulta["fecha"]) ? date("d/m/Y", strtotime($consulta["fecha"])) : "No registrada";
        $hora = !empty($consulta["hora"]) ? date("H:i", strtotime($consulta["hora"])) : "";
        $proxima_cita = !empty($consulta["proxima_cita"]) ? date("d/m/Y", strtotime($consulta["proxima_cita"])) : "Sin programar";
        $precio = isset($consulta["precio"]) ? floatval($consulta["precio"]) : 0;

        $peso = ($consulta["peso"] !== null && $consulta["peso"] !== "") ? htmlspecialchars($consulta["peso"]) . " kg" : "N/R";
        $temperatura = ($consulta["temperatura"] !== null && $consulta["temperatura"] !== "") ? htmlspecialchars($consulta["temperatura"]) . " °C" : "N/R";
        $frecuencia_cardiaca = ($consulta["frecuencia_cardiaca"] !== null && $consulta["frecuencia_cardiaca"] !== "") ? htmlspecialchars($consulta["frecuencia_cardiaca"]) . " lpm" : "N/R";
        $frecuencia_respiratoria = ($consulta["frecuencia_respiratoria"] !== null && $consulta["frecuencia_respiratoria"] !== "") ? htmlspecialchars($consulta["frecuencia_respiratoria"]) . " rpm" : "N/R";

        $html .= '
<tr>
<td>
<div class="mascota">' . htmlspecialchars($consulta["mascota"] ?? "Sin mascota") . '</div>
<div class="propietario">Propietario: ' . htmlspecialchars($consulta["propietario"] ?? "Sin propietario") . '</div>
</td>

<td>
' . $fecha . '<br>
<span class="badge">' . ($hora ?: "Sin hora") . '</span>
</td>

<td>
' . htmlspecialchars($consulta["especie"] ?: "Sin especificar") . '<br>
' . htmlspecialchars($consulta["raza"] ?: "Sin especificar") . '
</td>

<td class="texto">
<strong>Motivo:</strong> ' . htmlspecialchars($consulta["motivo"] ?: "No registrado") . '<br>
<strong>Diagnóstico:</strong> ' . htmlspecialchars($consulta["diagnostico"] ?: "No registrado") . '
</td>

<td class="texto">
' . htmlspecialchars($consulta["tratamiento"] ?: "No registrado") . '<br>
<strong>Obs:</strong> ' . htmlspecialchars($consulta["observaciones"] ?: "Sin observaciones") . '
</td>

<td>
<strong>Peso:</strong> ' . $peso . '<br>
<strong>Temp:</strong> ' . $temperatura . '<br>
<strong>F.C.:</strong> ' . $frecuencia_cardiaca . '<br>
<strong>F.R.:</strong> ' . $frecuencia_respiratoria . '
</td>

<td style="color: #059669; font-weight: bold;">
$' . number_format($precio, 2, ',', '.') . '
</td>

<td>
' . $proxima_cita . '
</td>

<td>
' . htmlspecialchars($consulta["veterinario"] ?: "No registrado") . '
</td>
</tr>';
    }
} else {
    $html .= '
<tr>
<td colspan="9" style="text-align:center; padding:15px;">
No se encontraron consultas con los filtros seleccionados.
</td>
</tr>';
}

$html .= '
</tbody>
</table>

<div class="pie">
LOS CRIOLLOS VET - Reporte de Consultas Veterinarias
</div>

</body>
</html>';

$options = new Options();
$options->set("isRemoteEnabled", true);
$options->setIsHtml5ParserEnabled(true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, "UTF-8");
$dompdf->setPaper("A4", "landscape");
$dompdf->render();

$dompdf->stream(
    "Reporte_Consultas_" . date("Y-m-d") . ".pdf",
    ["Attachment" => false]
);

exit();