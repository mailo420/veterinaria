<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (isset($_GET["id"]) && is_numeric($_GET["id"]) && isset($_GET["mascota"])) {
    $id_rad = intval($_GET["id"]);
    $id_mascota = intval($_GET["mascota"]);

    // Buscar ruta del archivo para borrarlo del disco
    $stmt_bus = $conn->prepare("SELECT archivo FROM radiografias WHERE id_radiografia = ?");
    $stmt_bus->bind_param("i", $id_rad);
    $stmt_bus->execute();
    $res = $stmt_bus->get_result()->fetch_assoc();
    $stmt_bus->close();

    if ($res && !empty($res["archivo"])) {
        $ruta_fisica = "../" . $res["archivo"];
        if (file_exists($ruta_fisica)) {
            unlink($ruta_fisica);
        }
    }

    // Eliminar de la base de datos
    $stmt_del = $conn->prepare("DELETE FROM radiografias WHERE id_radiografia = ?");
    $stmt_del->bind_param("i", $id_rad);
    $stmt_del->execute();
    $stmt_del->close();

    header("Location: radiografia_ver.php?id=" . $id_mascota);
    exit();
}

header("Location: historia_clinica.php");
exit();
?>