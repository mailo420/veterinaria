<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $id_mascota = intval($_GET["id"]);

    // 1. Elimina los registros clínicos de la mascota
    $stmt_hc = $conn->prepare("DELETE FROM historia_clinica WHERE id_mascota = ?");
    $stmt_hc->bind_param("i", $id_mascota);
    $stmt_hc->execute();
    $stmt_hc->close();

    // 2. Elimina la mascota para que desaparezca de la lista de Historia Clínica
    $stmt_m = $conn->prepare("DELETE FROM mascotas WHERE id_mascota = ?");
    $stmt_m->bind_param("i", $id_mascota);
    $stmt_m->execute();
    $stmt_m->close();
}

header("Location: historia_clinica.php");
exit();
