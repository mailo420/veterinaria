<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: ../login.php");
    exit();

}

include("../database/conexion.php");

$id=$_POST["id_bano"];

$estado=$_POST["estado"];

$sql="UPDATE banos

SET estado=?

WHERE id_bano=?";

$stmt=$conn->prepare($sql);

$stmt->bind_param(

"si",

$estado,

$id

);

$stmt->execute();

if(isset($_POST["origen"])){

    header("Location: ".$_POST["origen"]);

}else{

    header("Location: banos.php");

}

exit();

?>