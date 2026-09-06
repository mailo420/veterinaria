<?php
session_start();

include("../database/conexion.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET["id"];

$sql = "SELECT * FROM usuarios WHERE id_usuario=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$id);

$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $usuarioNuevo=$_POST["usuario"];
    $rol=$_POST["rol"];
    $estado=$_POST["estado"];

    $sql="UPDATE usuarios
          SET
          nombre=?,
          usuario=?,
          rol=?,
          estado=?
          WHERE id_usuario=?";

    $stmt=$conn->prepare($sql);

    $stmt->bind_param(
        "ssssi",
        $nombre,
        $usuarioNuevo,
        $rol,
        $estado,
        $id
    );

    if($stmt->execute()){

        header("Location: usuarios.php");

        exit();

    }else{

        $error="No fue posible actualizar.";

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Usuario</title>

<link rel="stylesheet" href="../assets/css/global.css">

<link rel="stylesheet" href="../assets/css/usuarios.css">

</head>

<body>

<?php include("../includes/header.php"); ?>

<?php include("../includes/sidebar.php"); ?>

<div class="contenido">

<?php

if($error!=""){

echo "<p style='color:red;font-weight:bold;'>$error</p>";

}

?>

<form method="POST">

<div class="card-form">

<h2>Editar Usuario</h2>

<p>Actualice la información del usuario.</p>

<div class="form-grid">

<div class="form-group">

<label>Nombre Completo</label>

<input
type="text"
name="nombre"
value="<?php echo $usuario['nombre']; ?>"
required>

</div>

<div class="form-group">

<label>Usuario</label>

<input
type="text"
name="usuario"
value="<?php echo $usuario['usuario']; ?>"
required>

</div>

<div class="form-group">

<label>Rol</label>

<select name="rol">

<option value="Administrador" <?php if($usuario['rol']=="Administrador") echo "selected"; ?>>Administrador</option>

<option value="Jefe" <?php if($usuario['rol']=="Jefe") echo "selected"; ?>>Jefe</option>

<option value="Veterinario" <?php if($usuario['rol']=="Veterinario") echo "selected"; ?>>Veterinario</option>

</select>

</div>

<div class="form-group">

<label>Estado</label>

<select name="estado">

<option value="Activo" <?php if($usuario['estado']=="Activo") echo "selected"; ?>>Activo</option>

<option value="Inactivo" <?php if($usuario['estado']=="Inactivo") echo "selected"; ?>>Inactivo</option>

</select>

</div>

</div>

<div class="botones">

<a href="usuarios.php" class="btn-cancelar">

Cancelar

</a>

<button
type="submit"
class="btn-guardar">

Actualizar Usuario

</button>

</div>

</div>

</form>

</div>

</body>

</html>