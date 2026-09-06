<?php
session_start();
include("database/conexion.php");

if (isset($_SESSION['id_usuario'])) {
    header("Location: pages/dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["contrasena"];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $fila = $resultado->fetch_assoc();

        if (password_verify($password, $fila["password_hash"])) {

            $_SESSION["id_usuario"] = $fila["id_usuario"];
            $_SESSION["nombre"] = $fila["nombre"];
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["rol"] = $fila["rol"];

            header("Location: pages/dashboard.php");
            exit();

        } else {

            $error = "Usuario o contraseña incorrectos.";

        }

    } else {

        $error = "Usuario o contraseña incorrectos.";

    }

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Iniciar Sesión | SIGVET</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/login.css">

</head>

<body>

<div class="background-circle circle1"></div>
<div class="background-circle circle2"></div>

<div class="login-container">

    <div class="brand">

        <div class="logo-box">

            <img src="assets/img/logo3.png">

        </div>

        <h1>Los Criollos Vet</h1>

        <p>Sistema Integral de Gestión Veterinaria</p>

        <div class="tags">

            <span>Perros</span>

            <span>Gatos</span>

        </div>

    </div>

    <div class="card">

        <h2>Iniciar Sesión</h2>

        <p>Ingresa tus credenciales para continuar</p>

        <?php if($error!=""){ ?>

            <div class="error">

                <?php echo $error; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <label>Usuario</label>

            <input
            type="text"
            name="usuario"
            placeholder="Ingrese su usuario"
            required>

            <label>Contraseña</label>

            <input
            type="password"
            name="contrasena"
            placeholder="********"
            required>

            <button>

                Ingresar al Sistema

            </button>

        </form>

       

    </div>

</div>

</body>

</html>