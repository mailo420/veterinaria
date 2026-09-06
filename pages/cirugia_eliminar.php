<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id_cirugia = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$id_mascota = isset($_GET["mascota"]) ? intval($_GET["mascota"]) : 0;

if ($id_cirugia > 0) {

    $sql = "DELETE FROM cirugias WHERE id_cirugia=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_cirugia);
    $stmt->execute();
    $stmt->close();
}

if ($id_mascota > 0) {

    header("Location: cirugias_ver.php?id=".$id_mascota);

} else {

    header("Location: historia_clinica.php");

}

exit();
?>