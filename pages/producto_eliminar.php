<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Verificar que venga el ID

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: inventario.php");
    exit();
}

$id_producto = intval($_GET["id"]);


// Verificar que el producto exista

$sql = "SELECT id_producto
        FROM inventario
        WHERE id_producto=?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_producto);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("El producto no existe.");
}


// Eliminar producto

$sql = "DELETE FROM inventario
        WHERE id_producto=?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_producto);


// Ejecutar

if (!$stmt->execute()) {
    die("No se pudo eliminar el producto: " . $stmt->error);
}


// Regresar al inventario

header("Location: inventario.php");
exit();
?>