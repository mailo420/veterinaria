<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: ../login.php");
    exit();

}

include("../database/conexion.php");

if(isset($_GET["id"])){

    $id = $_GET["id"];

    $sql = "DELETE FROM banos WHERE id_bano=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i",$id);

    $stmt->execute();

}

header("Location: banos.php");

exit();

?>