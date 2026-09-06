<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Verificar que la petición sea POST

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: venta.php");
    exit();
}


// Obtener datos

$productos = $_POST["productos"] ?? [];
$porcentaje_descuento = isset($_POST["descuento"])
    ? floatval($_POST["descuento"])
    : 0;

$metodo_pago = $_POST["metodo_pago"] ?? "";

$id_usuario = $_SESSION["id_usuario"];


// Validar productos

if (empty($productos)) {
    die("No se han agregado productos a la venta.");
}


// Validar método de pago

if (empty($metodo_pago)) {
    die("Debe seleccionar un método de pago.");
}


// Validar rangos del porcentaje de descuento (0 a 100)

if ($porcentaje_descuento < 0) {
    $porcentaje_descuento = 0;
}
if ($porcentaje_descuento > 100) {
    $porcentaje_descuento = 100;
}


// Iniciar transacción

$conn->begin_transaction();

try {

    $subtotal_general = 0;

    $productosProcesados = [];


    /*
    =====================================================
    1. VERIFICAR PRODUCTOS Y STOCK
    =====================================================
    */

    foreach ($productos as $producto) {

        $id_producto = intval($producto["id"]);
        $cantidad = intval($producto["cantidad"]);


        if ($id_producto <= 0) {
            throw new Exception("Producto inválido.");
        }


        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a cero.");
        }


        // Consultar producto y bloquear la fila

        $sql = "SELECT
                    id_producto,
                    nombre,
                    precio_venta,
                    stock
                FROM inventario
                WHERE id_producto=?
                FOR UPDATE";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception(
                "Error al consultar el producto: "
                    . $conn->error
            );
        }


        $stmt->bind_param(
            "i",
            $id_producto
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        $productoBD = $resultado->fetch_assoc();


        if (!$productoBD) {
            throw new Exception(
                "El producto con ID "
                    . $id_producto
                    . " no existe."
            );
        }


        // Verificar stock

        if ($cantidad > $productoBD["stock"]) {

            throw new Exception(
                "No hay suficiente stock de "
                    . $productoBD["nombre"]
                    . ". Stock disponible: "
                    . $productoBD["stock"]
            );
        }


        // Precio actual de la BD

        $precio = floatval(
            $productoBD["precio_venta"]
        );


        // Calcular subtotal

        $subtotal =
            $precio * $cantidad;


        $subtotal_general += $subtotal;


        // Guardar producto procesado

        $productosProcesados[] = [

            "id_producto" => $id_producto,

            "cantidad" => $cantidad,

            "precio" => $precio,

            "subtotal" => $subtotal

        ];
    }


    /*
    =====================================================
    2. APLICAR DESCUENTO POR PORCENTAJE
    =====================================================
    */

    // Calcular el valor monetario a descontar basado en el porcentaje
    $monto_descuento = ($subtotal_general * $porcentaje_descuento) / 100;

    $totalFinal =
        $subtotal_general - $monto_descuento;

    if ($totalFinal < 0) {
        $totalFinal = 0;
    }


    /*
    =====================================================
    3. CREAR LA VENTA
    Guardamos el porcentaje en la columna 'descuento' 
    para mantener la consistencia con tu vista de detalles.
    =====================================================
    */

    $sql = "INSERT INTO ventas (
                fecha,
                total,
                descuento,
                metodo_pago,
                id_usuario
            )
            VALUES (
                NOW(),
                ?,
                ?,
                ?,
                ?
            )";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception(
            "Error al preparar la venta: "
                . $conn->error
        );
    }


    $stmt->bind_param(
        "ddsi",
        $totalFinal,
        $porcentaje_descuento,
        $metodo_pago,
        $id_usuario
    );


    if (!$stmt->execute()) {

        throw new Exception(
            "No se pudo guardar la venta: "
                . $stmt->error
        );
    }


    // Obtener ID de la venta

    $id_venta =
        $conn->insert_id;


    /*
    =====================================================
    4. GUARDAR DETALLE Y DESCONTAR STOCK
    =====================================================
    */

    foreach ($productosProcesados as $producto) {

        $id_producto =
            $producto["id_producto"];

        $cantidad =
            $producto["cantidad"];

        $precio =
            $producto["precio"];

        $subtotal =
            $producto["subtotal"];


        /*
        ---------------------------------------------
        Guardar detalle de venta
        ---------------------------------------------
        */

        $sql = "INSERT INTO detalle_venta (
                    id_venta,
                    id_producto,
                    cantidad,
                    precio,
                    subtotal
                )
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception(
                "Error al preparar el detalle: "
                    . $conn->error
            );
        }


        $stmt->bind_param(
            "iiidd",
            $id_venta,
            $id_producto,
            $cantidad,
            $precio,
            $subtotal
        );


        if (!$stmt->execute()) {

            throw new Exception(
                "No se pudo guardar el detalle: "
                    . $stmt->error
            );
        }


        /*
        ---------------------------------------------
        Descontar stock
        ---------------------------------------------
        */

        $sql = "UPDATE inventario
                SET stock = stock - ?
                WHERE id_producto=?
                AND stock >= ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception(
                "Error al actualizar inventario: "
                    . $conn->error
            );
        }


        $stmt->bind_param(
            "iii",
            $cantidad,
            $id_producto,
            $cantidad
        );


        if (!$stmt->execute()) {

            throw new Exception(
                "No se pudo actualizar el stock: "
                    . $stmt->error
            );
        }


        // Verificar que realmente se modificó

        if ($stmt->affected_rows === 0) {

            throw new Exception(
                "No se pudo descontar el stock del producto."
            );
        }
    }


    /*
    =====================================================
    5. CONFIRMAR TRANSACCIÓN
    =====================================================
    */

    $conn->commit();


    /*
    =====================================================
    6. REGRESAR A VENTAS
    =====================================================
    */

    header(
        "Location: venta.php?success=1&id_venta=" . $id_venta
    );
    exit();

} catch (Exception $e) {


    /*
    SI ALGO FALLA, DESHACER TODO  
    */

    $conn->rollback();


    die("No se pudo registrar la venta.<br><br>"
        . htmlspecialchars($e->getMessage()));
}