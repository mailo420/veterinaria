<?php
include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

$hoy = date("Y-m-d");
$fecha_limite = date("Y-m-d", strtotime("+7 days"));

$sql = "
    SELECT
        b.id_bano,
        b.id_mascota,
        b.fecha,
        b.hora,
        b.servicio,
        b.estado,
        COALESCE(m.nombre, b.mascota_manual) AS mascota,
        COALESCE(c_reg.nombre, b.propietario_manual, 'Sin propietario') AS propietario
    FROM banos b
    LEFT JOIN mascotas m ON b.id_mascota = m.id_mascota
    LEFT JOIN clientes c_reg ON m.id_cliente = c_reg.id_cliente
    WHERE b.fecha BETWEEN ? AND ?
    AND b.fecha IS NOT NULL
    AND b.fecha != '0000-00-00'
    AND b.estado NOT IN ('Finalizado', 'Cancelado')
    ORDER BY b.fecha ASC, b.hora ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar baños próximos: " . $conn->error);
}

$stmt->bind_param("ss", $hoy, $fecha_limite);
$stmt->execute();

$resultado = $stmt->get_result();

while ($bano = $resultado->fetch_assoc()) {

    $id_bano = intval($bano["id_bano"]);
    $id_mascota = !empty($bano["id_mascota"]) ? intval($bano["id_mascota"]) : null;

    $mascota = !empty($bano["mascota"])
        ? $bano["mascota"]
        : "Mascota sin nombre";

    $propietario = !empty($bano["propietario"])
        ? $bano["propietario"]
        : "Desconocido";

    $fecha = $bano["fecha"];
    $hora = !empty($bano["hora"])
        ? $bano["hora"]
        : "00:00:00";

    $servicio = !empty($bano["servicio"])
        ? $bano["servicio"]
        : "Baño SPA";

    $fecha_evento = $fecha . " " . $hora;
    $fecha_formateada = date("d/m/Y", strtotime($fecha));
    $hora_formateada = date("H:i", strtotime($hora));

    $mensaje = "El baño de SPA de " . $mascota . 
        " (Propietario: " . $propietario . ")" .
        " está programado para el " . $fecha_formateada .
        " a las " . $hora_formateada .
        ". Servicio: " . $servicio . ".";

    $buscar_alerta = $conn->prepare("
        SELECT id_alerta
        FROM alertas
        WHERE id_bano = ?
        AND tipo = 'SPA próximo'
        LIMIT 1
    ");

    $buscar_alerta->bind_param("i", $id_bano);
    $buscar_alerta->execute();
    $resultado_alerta = $buscar_alerta->get_result();

    if ($resultado_alerta->num_rows > 0) {
        $buscar_alerta->close();

        // AQUÍ SE QUITÓ 'leida = 0' PARA PRESERVAR EL ESTADO QUE EL USUARIO CAMBIÓ
        $actualizar = $conn->prepare("
            UPDATE alertas
            SET mensaje = ?,
                fecha_evento = ?,
                id_mascota = ?
            WHERE id_bano = ?
            AND tipo = 'SPA próximo'
        ");

        $actualizar->bind_param(
            "ssii",
            $mensaje,
            $fecha_evento,
            $id_mascota,
            $id_bano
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
                id_bano,
                fecha_evento,
                leida
            )
            VALUES
            (
                'SPA',
                'SPA próximo',
                'Media',
                'Baño SPA próximo',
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
            $id_bano,
            $fecha_evento
        );

        $insertar->execute();
        $insertar->close();
    }
}

$stmt->close();
?>