<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: ../login.php");
    exit();

}

include("../database/conexion.php");

if(isset($_GET["id"])){

    $id = $_GET["id"];

    $sql = "DELETE FROM mascotas
            WHERE id_mascota=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

}

header("Location: mascotas.php");
exit();

?>