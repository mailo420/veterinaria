<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Verificar ID

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: ventas.php");
    exit();
}

$id_venta = intval($_GET["id"]);


// Iniciar transacción

$conn->begin_transaction();

try {


    // ==========================================
    // BUSCAR PRODUCTOS DE LA VENTA
    // ==========================================

    $sql = "SELECT
                id_producto,
                cantidad
            FROM detalle_venta
            WHERE id_venta=?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("i", $id_venta);
    $stmt->execute();

    $detalles = $stmt->get_result();


    // ==========================================
    // DEVOLVER PRODUCTOS AL INVENTARIO
    // ==========================================

    while ($detalle = $detalles->fetch_assoc()) {

        $id_producto = intval($detalle["id_producto"]);
        $cantidad = intval($detalle["cantidad"]);


        $sql_stock = "UPDATE inventario
                      SET stock = stock + ?
                      WHERE id_producto=?";

        $stmt_stock = $conn->prepare($sql_stock);

        if ($stmt_stock === false) {
            throw new Exception($conn->error);
        }

        $stmt_stock->bind_param(
            "ii",
            $cantidad,
            $id_producto
        );

        $stmt_stock->execute();
    }


    // ==========================================
    // ELIMINAR DETALLE DE LA VENTA
    // ==========================================

    $sql_detalle = "DELETE FROM detalle_venta
                    WHERE id_venta=?";

    $stmt_detalle = $conn->prepare($sql_detalle);

    if ($stmt_detalle === false) {
        throw new Exception($conn->error);
    }

    $stmt_detalle->bind_param(
        "i",
        $id_venta
    );

    $stmt_detalle->execute();


    // ==========================================
    // ELIMINAR VENTA
    // ==========================================

    $sql_venta = "DELETE FROM ventas
                  WHERE id_venta=?";

    $stmt_venta = $conn->prepare($sql_venta);

    if ($stmt_venta === false) {
        throw new Exception($conn->error);
    }

    $stmt_venta->bind_param(
        "i",
        $id_venta
    );

    $stmt_venta->execute();


    // ==========================================
    // CONFIRMAR
    // ==========================================

    $conn->commit();


    header("Location: ventas.php?eliminada=1");
    exit();
} catch (Exception $e) {

    // Si algo falla, deshacer todo

    $conn->rollback();

    die("No se pudo eliminar la venta: "
        . $e->getMessage());
}
