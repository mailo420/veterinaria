<?php
include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

// Consulta apuntando a la tabla 'inventario'
$sql = "
    SELECT
        id_producto,
        categoria,
        marca,
        nombre,
        presentacion,
        stock,
        stock_minimo
    FROM inventario
    WHERE stock <= stock_minimo
    ORDER BY stock ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar inventario crítico: " . $conn->error);
}

$stmt->execute();
$resultado = $stmt->get_result();

while ($producto = $resultado->fetch_assoc()) {

    $id_producto = intval($producto["id_producto"]);
    $nombre = $producto["nombre"];
    $marca = !empty($producto["marca"]) ? " (" . $producto["marca"] . ")" : "";
    $presentacion = !empty($producto["presentacion"]) ? " - " . $producto["presentacion"] : "";
    $stock = intval($producto["stock"]);
    $stock_minimo = intval($producto["stock_minimo"]);

    $fecha_evento = date("Y-m-d H:i:s");

    $mensaje = "El producto " . $nombre . $marca . $presentacion . " tiene stock bajo. Unidades actuales: " . $stock . " (Stock mínimo requerido: " . $stock_minimo . ").";

    $buscar_alerta = $conn->prepare("
        SELECT id_alerta
        FROM alertas
        WHERE id_producto = ?
        AND tipo = 'Stock bajo'
        LIMIT 1
    ");

    $buscar_alerta->bind_param("i", $id_producto);
    $buscar_alerta->execute();
    $resultado_alerta = $buscar_alerta->get_result();

    if ($resultado_alerta->num_rows > 0) {
        $buscar_alerta->close();

        $actualizar = $conn->prepare("
            UPDATE alertas
            SET mensaje = ?,
                fecha_evento = ?
            WHERE id_producto = ?
            AND tipo = 'Stock bajo'
        ");

        $actualizar->bind_param(
            "ssi",
            $mensaje,
            $fecha_evento,
            $id_producto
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
                id_producto,
                fecha_evento,
                leida
            )
            VALUES
            (
                'Inventario',
                'Stock bajo',
                'Alta',
                'Stock bajo en inventario',
                ?,
                ?,
                ?,
                0
            )
        ");

        $insertar->bind_param(
            "sis",
            $mensaje,
            $id_producto,
            $fecha_evento
        );

        $insertar->execute();
        $insertar->close();
    }
}

$stmt->close();
?>