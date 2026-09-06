<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id_consulta = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$id_mascota = isset($_GET["mascota"]) ? intval($_GET["mascota"]) : 0;

if ($id_consulta > 0) {
    // Opcional: si quieres asegurar el id_mascota por seguridad antes de borrar
    $sql = "DELETE FROM consultas WHERE id_consulta = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_consulta);
    $stmt->execute();
    $stmt->close();
}

// Redireccionar de vuelta a la historia clínica de la mascota si viene el parámetro, o al listado general si no
if ($id_mascota > 0) {
    header("Location: historia_ver.php?id=" . $id_mascota);
} else {
    header("Location: historia_clinica.php");
}
exit();
?>