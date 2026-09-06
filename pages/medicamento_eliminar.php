<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id_medicamento = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$id_mascota = isset($_GET["mascota"]) ? intval($_GET["mascota"]) : 0;

if ($id_medicamento > 0) {

    $sql = "DELETE FROM medicamentos WHERE id_medicamento=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_medicamento);
    $stmt->execute();
    $stmt->close();
}

if ($id_mascota > 0) {

    header("Location: medicamentos_ver.php?id=".$id_mascota);

} else {

    header("Location: historia_clinica.php");

}

exit();
?>