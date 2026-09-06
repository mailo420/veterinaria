<?php
include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

$hoy = date("Y-m-d");
$fecha_limite = date("Y-m-d", strtotime("+7 days"));

// CAMBIO: Ahora seleccionamos la columna 'proxima_cita' y filtramos por ella
$sql = "
    SELECT
        c.id_consulta,
        c.id_mascota,
        c.proxima_cita AS fecha, 
        '10:00:00' AS hora, -- Ajusta si tienes una columna hora específica para la próxima cita
        m.nombre AS mascota
    FROM consultas c
    INNER JOIN mascotas m ON c.id_mascota = m.id_mascota
    WHERE c.proxima_cita BETWEEN ? AND ?
    AND c.proxima_cita IS NOT NULL AND c.proxima_cita != '0000-00-00'
    ORDER BY c.proxima_cita ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar consultas próximas: " . $conn->error);
}

$stmt->bind_param("ss", $hoy, $fecha_limite);
$stmt->execute();
$resultado = $stmt->get_result();
while ($consulta = $resultado->fetch_assoc()) {
    $id_consulta = intval($consulta["id_consulta"]);
    $id_mascota = intval($consulta["id_mascota"]);
    $mascota = $consulta["mascota"];
    $fecha = $consulta["fecha"];
    $hora = $consulta["hora"];
    $fecha_evento = $fecha . " " . $hora;

    // Crear el mensaje formateado con la nueva fecha
    $fecha_formateada = date("d/m/Y", strtotime($fecha));
    $mensaje = "La próxima consulta de " . $mascota . " está programada para el " . $fecha_formateada . ".";

    // Verificar si ya existe una alerta para esta consulta
    $buscar_alerta = $conn->prepare("
        SELECT id_alerta, fecha_evento FROM alertas 
        WHERE id_consulta = ? AND tipo = 'Cita próxima' LIMIT 1
    ");
    $buscar_alerta->bind_param("i", $id_consulta);
    $buscar_alerta->execute();
    $resultado_alerta = $buscar_alerta->get_result();

    if ($resultado_alerta->num_rows > 0) {
        // Si ya existe, obtenemos sus datos para ver si cambió la fecha
        $alerta_existente = $resultado_alerta->fetch_assoc();
        $buscar_alerta->close();

        // Actualizamos la alerta existente con la nueva fecha y mensaje
     
        $actualizar = $conn->prepare("
            UPDATE alertas 
            SET mensaje = ?, fecha_evento = ? 
            WHERE id_consulta = ? AND tipo = 'Cita próxima'
        ");
        $actualizar->bind_param("ssi", $mensaje, $fecha_evento, $id_consulta);
        $actualizar->execute();
        $actualizar->close();

    } else {
        $buscar_alerta->close();

        // Si no existe, la creamos por primera vez
        $insertar = $conn->prepare("
            INSERT INTO alertas (modulo, tipo, prioridad, titulo, mensaje, id_mascota, id_consulta, fecha_evento, leida)
            VALUES ('Consultas', 'Cita próxima', 'Media', 'Cita próxima', ?, ?, ?, ?, 0)
        ");
        $insertar->bind_param("siis", $mensaje, $id_mascota, $id_consulta, $fecha_evento);
        $insertar->execute();
        $insertar->close();
    }
}
$stmt->close();