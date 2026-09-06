<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: inventario.php");
    exit();
}


// Recibir datos del formulario

$categoria = trim($_POST["categoria"]);
$marca = trim($_POST["marca"]);
$nombre = trim($_POST["nombre"]);
$presentacion = trim($_POST["presentacion"]);

$precio_compra = floatval($_POST["precio_compra"]);
$precio_venta = floatval($_POST["precio_venta"]);

$stock = intval($_POST["stock"]);
$stock_minimo = intval($_POST["stock_minimo"]);


// Validaciones básicas

if (
    empty($categoria) ||
    empty($marca) ||
    empty($nombre)
) {
    die("Los campos categoría, marca y nombre son obligatorios.");
}

if ($precio_compra < 0 || $precio_venta < 0) {
    die("Los precios no pueden ser negativos.");
}

if ($stock < 0 || $stock_minimo < 0) {
    die("El stock no puede ser negativo.");
}


// Insertar producto

$sql = "INSERT INTO inventario (
            categoria,
            marca,
            nombre,
            presentacion,
            precio_compra,
            precio_venta,
            stock,
            stock_minimo
        ) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}


$stmt->bind_param(
    "ssssddii",
    $categoria,
    $marca,
    $nombre,
    $presentacion,
    $precio_compra,
    $precio_venta,
    $stock,
    $stock_minimo
);


// Ejecutar

if (!$stmt->execute()) {
    die("Error al guardar el producto: " . $stmt->error);
}


// Regresar al inventario

header("Location: inventario.php");
exit();
