<?php
include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

$hoy = date("Y-m-d");
$fecha_limite = date("Y-m-d", strtotime("+7 days")); // Puedes ajustar los días de anticipación aquí

$sql = "
    SELECT
        ci.id_cirugia,
        ci.id_mascota,
        ci.fecha,
        ci.tipo_cirugia,
        ci.cirujano,
        m.nombre AS mascota,
        c.nombre AS propietario
    FROM cirugias ci
    INNER JOIN mascotas m ON ci.id_mascota = m.id_mascota
    LEFT JOIN clientes c ON m.id_cliente = c.id_cliente
    WHERE ci.fecha BETWEEN ? AND ?
    AND ci.fecha IS NOT NULL
    AND ci.fecha != '0000-00-00'
    ORDER BY ci.fecha ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar cirugías próximas: " . $conn->error);
}

$stmt->bind_param("ss", $hoy, $fecha_limite);
$stmt->execute();
$resultado = $stmt->get_result();

while ($cirugia = $resultado->fetch_assoc()) {
    $id_cirugia = intval($cirugia["id_cirugia"]);
    $id_mascota = intval($cirugia["id_mascota"]);
    $mascota = $cirugia["mascota"];
    $propietario = !empty($cirugia["propietario"]) ? $cirugia["propietario"] : "Desconocido";
    $tipo_cirugia = $cirugia["tipo_cirugia"];
    $cirujano = !empty($cirugia["cirujano"]) ? $cirugia["cirujano"] : "Por asignar";
    $fecha = $cirugia["fecha"];

    $fecha_evento = $fecha . " 08:00:00"; // Hora estimada para la alerta de cirugía
    $fecha_formateada = date("d/m/Y", strtotime($fecha));

    $mensaje = "Cirugía programada (" . $tipo_cirugia . ") para la mascota " . $mascota . " (Propietario: " . $propietario . ") el día " . $fecha_formateada . ". Cirujano: " . $cirujano . ".";

    // Verificar si ya existe una alerta para esta cirugía
    $buscar_alerta = $conn->prepare("
        SELECT id_alerta 
        FROM alertas 
        WHERE id_mascota = ? AND tipo = 'Cirugía próxima' AND fecha_evento LIKE ? LIMIT 1
    ");

    // O bien, si planeas agregar un campo id_cirugia a tu tabla alertas, puedes buscar directamente por id_cirugia.
    // Usaremos el mismo enfoque de los otros módulos:
    $buscar_alerta->close();

    // Verificación exacta por id_cirugia (asegúrate de tener la columna id_cirugia en tu tabla alertas si usas esta opción, o usa el filtro por fecha/mascota)
    // Aquí usamos un campo relacional hipotético id_cirugia o adaptado al diseño anterior:
    $buscar_alerta = $conn->prepare("
        SELECT id_alerta FROM alertas 
        WHERE tipo = 'Cirugía próxima' AND fecha_evento LIKE ? AND id_mascota = ? LIMIT 1
    ");

    $fecha_like = $fecha . "%";
    $buscar_alerta->bind_param("si", $fecha_like, $id_mascota);
    $buscar_alerta->execute();
    $resultado_alerta = $buscar_alerta->get_result();

    if ($resultado_alerta->num_rows > 0) {
        $buscar_alerta->close();

        // Actualizamos la alerta existente sin tocar 'leida'
        $actualizar = $conn->prepare("
            UPDATE alertas 
            SET mensaje = ?, fecha_evento = ? 
            WHERE tipo = 'Cirugía próxima' AND id_mascota = ? AND fecha_evento LIKE ?
        ");
        $actualizar->bind_param("ssis", $mensaje, $fecha_evento, $id_mascota, $fecha_like);
        $actualizar->execute();
        $actualizar->close();
    } else {
        $buscar_alerta->close();

        // Si no existe, la creamos con prioridad Alta (las cirugías son críticas)
        $insertar = $conn->prepare("
            INSERT INTO alertas (modulo, tipo, prioridad, titulo, mensaje, id_mascota, fecha_evento, leida)
            VALUES ('Historia Clínica', 'Cirugía próxima', 'Alta', 'Cirugía próxima', ?, ?, ?, 0)
        ");
        $insertar->bind_param("sis", $mensaje, $id_mascota, $fecha_evento);
        $insertar->execute();
        $insertar->close();
    }
}
$stmt->close();
