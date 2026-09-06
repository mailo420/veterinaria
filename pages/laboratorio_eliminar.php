<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || !isset($_GET["mascota"])) {
    header("Location: historia_clinica.php");
    exit();
}

$id_laboratorio = intval($_GET["id"]);
$id_mascota = intval($_GET["mascota"]);

/* Obtener la ruta del archivo */

$sql = "SELECT archivo
        FROM laboratorios
        WHERE id_laboratorio=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_laboratorio);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $laboratorio = $resultado->fetch_assoc();

    if (!empty($laboratorio["archivo"])) {

        $ruta = "../" . $laboratorio["archivo"];

        if (file_exists($ruta)) {
            unlink($ruta);
        }
    }
}

$stmt->close();

/* Eliminar el registro */

$sql = "DELETE FROM laboratorios
        WHERE id_laboratorio=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_laboratorio);
$stmt->execute();

$stmt->close();

header("Location: laboratorio_ver.php?id=" . $id_mascota);
exit();
