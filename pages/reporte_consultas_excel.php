<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");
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

$nombre_archivo = "Reporte_Consultas_" . date("Y-m-d") . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"" . $nombre_archivo . "\"");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF";
?>
<table border="1">
    <tr>
        <th colspan="17" style="background:#7A1FA2; color:white; font-size:16px; padding:10px; text-align:center;">
            LOS CRIOLLOS VET - REPORTE DE CONSULTAS
        </th>
    </tr>
    <tr>
        <td colspan="17"><strong>Fecha de generación:</strong> <?= date("d/m/Y H:i") ?></td>
    </tr>
    <tr>
        <td colspan="17">
            <strong>Filtros aplicados:</strong> 
            Buscar: <?= $buscar != "" ? htmlspecialchars($buscar) : "Todos" ?> | 
            Desde: <?= $fecha_desde != "" ? date("d/m/Y", strtotime($fecha_desde)) : "Sin límite" ?> | 
            Hasta: <?= $fecha_hasta != "" ? date("d/m/Y", strtotime($fecha_hasta)) : "Sin límite" ?> | 
            Veterinario: <?= $veterinario != "" ? htmlspecialchars($veterinario) : "Todos" ?>
        </td>
    </tr>
    <tr>
        <td colspan="17"><strong>Total de consultas:</strong> <?= $total_consultas ?></td>
    </tr>
    <tr>
        <td colspan="17"><strong>Costo Total (Filtro):</strong> $<?= number_format($costo_total_filtro, 2, ',', '.') ?></td>
    </tr>
    <tr>
        <th style="background:#7A1FA2; color:white;">Mascota</th>
        <th style="background:#7A1FA2; color:white;">Propietario</th>
        <th style="background:#7A1FA2; color:white;">Especie</th>
        <th style="background:#7A1FA2; color:white;">Raza</th>
        <th style="background:#7A1FA2; color:white;">Fecha</th>
        <th style="background:#7A1FA2; color:white;">Hora</th>
        <th style="background:#7A1FA2; color:white;">Motivo</th>
        <th style="background:#7A1FA2; color:white;">Diagnóstico</th>
        <th style="background:#7A1FA2; color:white;">Tratamiento</th>
        <th style="background:#7A1FA2; color:white;">Observaciones</th>
        <th style="background:#7A1FA2; color:white;">Peso</th>
        <th style="background:#7A1FA2; color:white;">Temperatura</th>
        <th style="background:#7A1FA2; color:white;">Frec. cardíaca</th>
        <th style="background:#7A1FA2; color:white;">Frec. respiratoria</th>
        <th style="background:#7A1FA2; color:white;">Costo</th>
        <th style="background:#7A1FA2; color:white;">Próxima cita</th>
        <th style="background:#7A1FA2; color:white;">Veterinario</th>
    </tr>

    <?php if ($total_consultas > 0): ?>
        <?php foreach ($consultas as $consulta): ?>
            <?php 
                $fecha = !empty($consulta["fecha"]) ? date("d/m/Y", strtotime($consulta["fecha"])) : "No registrada";
                $hora = !empty($consulta["hora"]) ? date("H:i", strtotime($consulta["hora"])) : "Sin hora";
                $proxima_cita = !empty($consulta["proxima_cita"]) ? date("d/m/Y", strtotime($consulta["proxima_cita"])) : "Sin programar";
                $precio = isset($consulta["precio"]) ? floatval($consulta["precio"]) : 0;
            ?>
            <tr>
                <td><?= htmlspecialchars($consulta["mascota"] ?? "Sin mascota") ?></td>
                <td><?= htmlspecialchars($consulta["propietario"] ?? "Sin propietario") ?></td>
                <td><?= htmlspecialchars($consulta["especie"] ?: "Sin especificar") ?></td>
                <td><?= htmlspecialchars($consulta["raza"] ?: "Sin especificar") ?></td>
                <td><?= $fecha ?></td>
                <td><?= $hora ?></td>
                <td><?= htmlspecialchars($consulta["motivo"] ?: "No registrado") ?></td>
                <td><?= htmlspecialchars($consulta["diagnostico"] ?: "No registrado") ?></td>
                <td><?= htmlspecialchars($consulta["tratamiento"] ?: "No registrado") ?></td>
                <td><?= htmlspecialchars($consulta["observaciones"] ?: "Sin observaciones") ?></td>
                <td><?= ($consulta["peso"] !== null && $consulta["peso"] !== "") ? $consulta["peso"] . " kg" : "N/R" ?></td>
                <td><?= ($consulta["temperatura"] !== null && $consulta["temperatura"] !== "") ? $consulta["temperatura"] . " °C" : "N/R" ?></td>
                <td><?= ($consulta["frecuencia_cardiaca"] !== null && $consulta["frecuencia_cardiaca"] !== "") ? $consulta["frecuencia_cardiaca"] . " lpm" : "N/R" ?></td>
                <td><?= ($consulta["frecuencia_respiratoria"] !== null && $consulta["frecuencia_respiratoria"] !== "") ? $consulta["frecuencia_respiratoria"] . " rpm" : "N/R" ?></td>
                <td>$<?= number_format($precio, 2, ',', '.') ?></td>
                <td><?= $proxima_cita ?></td>
                <td><?= htmlspecialchars($consulta["veterinario"] ?: "No registrado") ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="17" style="text-align: center;">No se encontraron consultas con los filtros seleccionados.</td>
        </tr>
    <?php endif; ?>
</table>