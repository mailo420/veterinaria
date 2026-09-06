<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

// Validar que solo Administrador o Jefe puedan crear usuarios
$rol_usuario = $_SESSION["rol"] ?? "";
if ($rol_usuario !== "Administrador" && $rol_usuario !== "Jefe") {
    header("Location: ../dashboard/dashboard.php?error=acceso_denegado");
    exit();
}

include("../database/conexion.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];
    $confirmar = $_POST["confirmar"];
    $rol = $_POST["rol"];
    $estado = $_POST["estado"];

    if ($password != $confirmar) {

        $error = "Las contraseñas no coinciden.";
    } else {

        // Verificar usuario repetido
        $sql = "SELECT id_usuario FROM usuarios WHERE usuario=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {

            $error = "El usuario ya existe.";
        } else {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios
            (nombre,usuario,password_hash,rol,estado)

            VALUES (?,?,?,?,?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssss",
                $nombre,
                $usuario,
                $passwordHash,
                $rol,
                $estado
            );

            if ($stmt->execute()) {

                header("Location: usuarios.php");

                exit();
            } else {

                $error = "No fue posible registrar el usuario.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo Usuario</title>

    <link rel="stylesheet" href="../assets/css/global.css">

    <link rel="stylesheet" href="../assets/css/usuarios.css">

</head>

<body>

    <?php include("../includes/header.php"); ?>

    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Nuevo Usuario</h1>

        <?php

        if ($error != "") {
            echo "<p style='color:red;font-weight:bold;'>$error</p>";
        }

        ?>

        <form method="POST">

            <div class="card-form">

                <h2>Nuevo Usuario</h2>

                <p>Complete la información del nuevo usuario del sistema.</p>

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
                        <label>Usuario</label>

                        <input
                            type="text"
                            name="usuario"
                            placeholder="Ej. jperez"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Contraseña</label>

                        <input
                            type="password"
                            name="password"
                            placeholder="********"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Confirmar contraseña</label>

                        <input
                            type="password"
                            name="confirmar"
                            placeholder="********"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Rol</label>

                        <select name="rol">

                            <option value="Administrador">Administrador</option>

                            <option value="Jefe">Jefe</option>

                            <option value="Veterinario">Veterinario</option>

                        </select>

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

                    <a href="usuarios.php" class="btn-cancelar">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="btn-guardar">

                        Guardar Usuario

                    </button>

                </div>

            </div>

        </form>

    </div>

</body>

</html>