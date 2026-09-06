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
$especie = isset($_GET["especie"]) ? trim($_GET["especie"]) : "";
$estado = isset($_GET["estado"]) ? trim($_GET["estado"]) : "";
$condiciones = [];
$parametros = [];
$tipos = "";
if ($buscar != "") {
    $condiciones[] = "(m.nombre LIKE ? OR c.nombre LIKE ? OR m.raza LIKE ?)";
    $texto = "%" . $buscar . "%";
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $tipos .= "sss";
}
if ($especie != "") {
    $condiciones[] = "m.especie = ?";
    $parametros[] = $especie;
    $tipos .= "s";
}
if ($estado != "") {
    $condiciones[] = "m.estado = ?";
    $parametros[] = $estado;
    $tipos .= "s";
}
$sql = "SELECT m.nombre, c.nombre AS propietario, m.especie, m.raza, m.sexo, m.color, m.fecha_nacimiento, m.peso, m.estado, m.fecha_registro FROM mascotas m LEFT JOIN clientes c ON m.id_cliente = c.id_cliente";
if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}
$sql .= " ORDER BY m.nombre ASC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}
if (count($parametros) > 0) {
    $stmt->bind_param($tipos, ...$parametros);
}
$stmt->execute();
$resultado = $stmt->get_result();
$mascotas = [];
$estadisticas_especie = [];
$mascotas_saludables = 0;
$mascotas_tratamiento = 0;
$mascotas_critico = 0;
while ($mascota = $resultado->fetch_assoc()) {
    $mascotas[] = $mascota;
    $nombre_especie = !empty($mascota["especie"]) ? $mascota["especie"] : "Sin especificar";
    if (!isset($estadisticas_especie[$nombre_especie])) {
        $estadisticas_especie[$nombre_especie] = 0;
    }
    $estadisticas_especie[$nombre_especie]++;
    $estado_actual = strtolower(trim($mascota["estado"] ?? ""));
    if ($estado_actual == "saludable") {
        $mascotas_saludables++;
    } elseif ($estado_actual == "en tratamiento") {
        $mascotas_tratamiento++;
    } elseif ($estado_actual == "crítico" || $estado_actual == "critico") {
        $mascotas_critico++;
    }
}
$total_mascotas = count($mascotas);
$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page { margin: 35px 35px 45px 35px; }
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; }
.encabezado { width: 100%; border-bottom: 3px solid #7A1FA2; padding-bottom: 10px; margin-bottom: 15px; }
.titulo { color: #7A1FA2; font-size: 22px; font-weight: bold; margin: 0; }
.subtitulo { color: #555; font-size: 11px; margin-top: 4px; }
.fecha { text-align: right; font-size: 9px; color: #666; }
.seccion { background: #7A1FA2; color: white; padding: 7px; font-size: 11px; font-weight: bold; margin-top: 15px; margin-bottom: 8px; }
.resumen { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
.resumen td { border: 1px solid #ddd; padding: 8px; text-align: center; }
.resumen .numero { font-size: 17px; font-weight: bold; color: #7A1FA2; }
.resumen .label { font-size: 9px; color: #666; }
.tabla { width: 100%; border-collapse: collapse; }
.tabla th { background: #7A1FA2; color: white; padding: 6px; font-size: 8px; text-align: left; }
.tabla td { border: 1px solid #ddd; padding: 5px; font-size: 8px; }
.tabla tr:nth-child(even) { background: #f7f7f7; }
.mascota { font-weight: bold; color: #1F4E79; }
.estado-saludable { color: #166534; font-weight: bold; }
.estado-tratamiento { color: #2563eb; font-weight: bold; }
.estado-critico { color: #dc2626; font-weight: bold; }
.filtro { background: #f4f6f9; border: 1px solid #ddd; padding: 7px; font-size: 9px; }
.pie { position: fixed; bottom: -25px; left: 0; right: 0; text-align: center; font-size: 8px; color: #777; }
</style>
</head>
<body>
<div class="encabezado">
<table width="100%">
<tr>
<td width="70%">
<div class="titulo">LOS CRIOLLOS VET</div>
<div class="subtitulo">Sistema Integral Veterinario</div>
<div class="subtitulo">Reporte de Mascotas</div>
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
<strong>Especie:</strong> ' . ($especie != "" ? htmlspecialchars($especie) : "Todas") . '
&nbsp;&nbsp;&nbsp;
<strong>Estado:</strong> ' . ($estado != "" ? htmlspecialchars($estado) : "Todos") . '
</div>
<div class="seccion">RESUMEN</div>
<table class="resumen">
<tr>
<td width="25%">
<div class="numero">' . $total_mascotas . '</div>
<div class="label">TOTAL</div>
</td>
<td width="25%">
<div class="numero" style="color:#166534;">' . $mascotas_saludables . '</div>
<div class="label">SALUDABLES</div>
</td>
<td width="25%">
<div class="numero" style="color:#2563eb;">' . $mascotas_tratamiento . '</div>
<div class="label">EN TRATAMIENTO</div>
</td>
<td width="25%">
<div class="numero" style="color:#dc2626;">' . $mascotas_critico . '</div>
<div class="label">CRÍTICOS</div>
</td>
</tr>
</table>
<div class="seccion">MASCOTAS POR ESPECIE</div>
<table class="tabla">
<thead>
<tr>
<th>Especie</th>
<th>Cantidad</th>
</tr>
</thead>
<tbody>';
if (count($estadisticas_especie) > 0) {
    foreach ($estadisticas_especie as $nombre_especie => $cantidad) {
        $html .= '<tr><td>' . htmlspecialchars($nombre_especie) . '</td><td><strong>' . $cantidad . '</strong></td></tr>';
    }
} else {
    $html .= '<tr><td colspan="2">No hay información disponible.</td></tr>';
}
$html .= '
</tbody>
</table>
<div class="seccion">DETALLE DE MASCOTAS</div>
<table class="tabla">
<thead>
<tr>
<th>Mascota</th>
<th>Propietario</th>
<th>Especie</th>
<th>Raza</th>
<th>Sexo</th>
<th>Color</th>
<th>Nacimiento</th>
<th>Peso</th>
<th>Estado</th>
<th>Registro</th>
</tr>
</thead>
<tbody>';
if ($total_mascotas > 0) {
    foreach ($mascotas as $mascota) {
        $fecha_nacimiento = !empty($mascota["fecha_nacimiento"]) ? date("d/m/Y", strtotime($mascota["fecha_nacimiento"])) : "No registrada";
        $fecha_registro = !empty($mascota["fecha_registro"]) ? date("d/m/Y", strtotime($mascota["fecha_registro"])) : "";
        $estado_actual = strtolower(trim($mascota["estado"] ?? ""));
        $clase_estado = "estado-saludable";
        if ($estado_actual == "en tratamiento") {
            $clase_estado = "estado-tratamiento";
        } elseif ($estado_actual == "crítico" || $estado_actual == "critico") {
            $clase_estado = "estado-critico";
        }
        $html .= '<tr>
        <td class="mascota">' . htmlspecialchars($mascota["nombre"]) . '</td>
        <td>' . htmlspecialchars($mascota["propietario"] ?? "Sin propietario") . '</td>
        <td>' . htmlspecialchars($mascota["especie"] ?: "Sin especificar") . '</td>
        <td>' . htmlspecialchars($mascota["raza"] ?: "Sin especificar") . '</td>
        <td>' . htmlspecialchars($mascota["sexo"] ?: "No registrado") . '</td>
        <td>' . htmlspecialchars($mascota["color"] ?: "No registrado") . '</td>
        <td>' . $fecha_nacimiento . '</td>
        <td>' . ($mascota["peso"] !== null && $mascota["peso"] !== "" ? htmlspecialchars($mascota["peso"]) . " kg" : "No registrado") . '</td>
        <td class="' . $clase_estado . '">' . htmlspecialchars($mascota["estado"] ?: "No registrado") . '</td>
        <td>' . $fecha_registro . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="10" style="text-align:center; padding:15px;">No se encontraron mascotas con los filtros seleccionados.</td></tr>';
}
$html .= '
</tbody>
</table>
<div class="pie">LOS CRIOLLOS VET - Reporte de Mascotas</div>
</body>
</html>';
$options = new Options();
$options->set("isRemoteEnabled", true);
$options->setIsHtml5ParserEnabled(true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, "UTF-8");
$dompdf->setPaper("A4", "landscape");
$dompdf->render();
$dompdf->stream("Reporte_Mascotas_" . date("Y-m-d") . ".pdf", ["Attachment" => false]);
exit();
?>