<?php
session_start();

include("../database/conexion.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $documento = trim($_POST["documento"]);
    $telefono = trim($_POST["telefono"]);
    $correo = trim($_POST["correo"]);
    $direccion = trim($_POST["direccion"]);
    $estado = $_POST["estado"];




    $sql = "INSERT INTO clientes
(nombre,documento,telefono,correo,direccion,estado)

VALUES (?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $nombre,
        $documento,
        $telefono,
        $correo,
        $direccion,
        $estado
    );

    if ($stmt->execute()) {

        header("Location: clientes.php");

        exit();
    } else {

        $error = "No fue posible registrar el cliente.";
    }
}


?>


<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo Cliente</title>

    <link rel="stylesheet" href="../assets/css/global.css">

    <link rel="stylesheet" href="../assets/css/usuarios.css">

</head>

<body>

    <?php include("../includes/header.php"); ?>

    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Nuevo Cliente</h1>

        <?php

        if ($error != "") {
            echo "<p style='color:red;font-weight:bold;'>$error</p>";
        }

        ?>

        <form method="POST">

            <div class="card-form">

                <h2>Nuevo Cliente</h2>

                <p>Complete la información del propietario de la mascota.</p>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nombre Completo</label>

                        <input
                            type="text"
                            name="nombre"
                            placeholder="Ej. Juan Pérez"
                            required>
                    </div>

                    <div class="form-group">

                        <label>Documento</label>

                        <input
                            type="text"
                            name="documento"
                            placeholder="Ej. 123456789"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Teléfono</label>

                        <input
                            type="text"
                            name="telefono"
                            placeholder="Ej. 3101234567"
                            required>

                    </div>
                    <div class="form-group">

                        <label>Correo Electrónico</label>

                        <input
                            type="email"
                            name="correo"
                            placeholder="correo@gmail.com">

                    </div>

                    <div class="form-group">

                        <label>Dirección</label>

                        <input
                            type="text"
                            name="direccion"
                            placeholder="Dirección del cliente">

                    </div>
                    <div class="form-group">
                        <label>Estado</label>

                        <select name="estado">

                            <option value="Activo">Activo</option>

                            <option value="Inactivo">Inactivo</option>

                        </select>

                    </div>

                </div>

                <div class="botones">

                    <a href="clientes.php" class="btn-cancelar">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="btn-guardar">

                        Guardar Cliente

                    </button>

                </div>

            </div>

        </form>

    </div>

</body>

</html>