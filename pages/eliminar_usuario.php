<?php

include("../database/conexion.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM usuarios WHERE id_usuario=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i",$id);

    if($stmt->execute()){

        header("Location: usuarios.php");

        exit();

    }else{

        echo "Error al eliminar el usuario.";

    }

}else{

    header("Location: usuarios.php");

}