<?php
include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

$hoy = date("Y-m-d");
$fecha_limite = date("Y-m-d", strtotime("+30 days"));

$sql = "
    SELECT
        v.id_vacuna,
        v.id_mascota,
        v.nombre_vacuna,
        v.proxima_dosis,
        m.nombre AS mascota,
        c.nombre AS propietario
    FROM vacunas v
    INNER JOIN mascotas m ON v.id_mascota = m.id_mascota
    INNER JOIN clientes c ON m.id_cliente = c.id_cliente
    WHERE v.proxima_dosis BETWEEN ? AND ?
    AND v.proxima_dosis IS NOT NULL
    AND v.proxima_dosis != '0000-00-00'
    ORDER BY v.proxima_dosis ASC
";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar vacunas próximas: " . $conn->error);
}

$stmt->bind_param("ss", $hoy, $fecha_limite);
$stmt->execute();

$resultado = $stmt->get_result();

while ($vacuna = $resultado->fetch_assoc()) {

    $id_vacuna = intval($vacuna["id_vacuna"]);
    $id_mascota = intval($vacuna["id_mascota"]);
    $mascota = $vacuna["mascota"];
    $nombre_vacuna = $vacuna["nombre_vacuna"];
    $fecha = $vacuna["proxima_dosis"];

    $fecha_evento = $fecha . " 10:00:00";

    $fecha_formateada = date("d/m/Y", strtotime($fecha));

    $propietario = $vacuna["propietario"];

    $mensaje = "La vacuna de " . $mascota .
        " (propietario: " . $propietario .
        ") está programada para el " . $fecha_formateada . ".";

    $buscar_alerta = $conn->prepare("
        SELECT id_alerta
        FROM alertas
        WHERE id_vacuna = ?
        AND tipo = 'Vacuna próxima'
        LIMIT 1
    ");

    $buscar_alerta->bind_param("i", $id_vacuna);
    $buscar_alerta->execute();

    $resultado_alerta = $buscar_alerta->get_result();

    if ($resultado_alerta->num_rows > 0) {

        $buscar_alerta->close();

        // AQUÍ SE QUITÓ 'leida = 0' PARA PRESERVAR EL ESTADO QUE EL USUARIO CAMBIÓ
        $actualizar = $conn->prepare("
            UPDATE alertas
            SET mensaje = ?,
                fecha_evento = ?
            WHERE id_vacuna = ?
            AND tipo = 'Vacuna próxima'
        ");

        $actualizar->bind_param(
            "ssi",
            $mensaje,
            $fecha_evento,
            $id_vacuna
        );

        $actualizar->execute();
        $actualizar->close();
    } else {

        $buscar_alerta->close();

        $insertar = $conn->prepare("
            INSERT INTO alertas
            (
                modulo,
                tipo,
                prioridad,
                titulo,
                mensaje,
                id_mascota,
                id_vacuna,
                fecha_evento,
                leida
            )
            VALUES
            (
                'Vacunas',
                'Vacuna próxima',
                'Alta',
                'Vacuna próxima',
                ?,
                ?,
                ?,
                ?,
                0
            )
        ");

        $insertar->bind_param(
            "siis",
            $mensaje,
            $id_mascota,
            $id_vacuna,
            $fecha_evento
        );

        $insertar->execute();
        $insertar->close();
    }
}

$stmt->close();