<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


$id = $_GET["id"] ?? null;


if (!$id) {
    header("Location: clientes.php");
    exit();
}



// ACTUALIZAR CLIENTE

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $nombre = trim($_POST["nombre"]);
    $documento = trim($_POST["documento"]);
    $telefono = trim($_POST["telefono"]);
    $correo = trim($_POST["correo"]);
    $direccion = trim($_POST["direccion"]);
    $estado = $_POST["estado"];



    $sql = "UPDATE clientes SET

        nombre=?,
        documento=?,
        telefono=?,
        correo=?,
        direccion=?,
        estado=?

        WHERE id_cliente=?";



    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "ssssssi",
        $nombre,
        $documento,
        $telefono,
        $correo,
        $direccion,
        $estado,
        $id
    );



    if ($stmt->execute()) {

        header("Location: clientes.php");
        exit();
    }
}






// CONSULTAR CLIENTE

$sql = "SELECT * FROM clientes WHERE id_cliente=?";


$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();


$resultado = $stmt->get_result();


$cliente = $resultado->fetch_assoc();


?>




<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar Cliente</title>

    <link rel="stylesheet" href="../assets/css/global.css">

    <link rel="stylesheet" href="../assets/css/usuarios.css">

</head>


<body>


    <?php include("../includes/header.php"); ?>

    <?php include("../includes/sidebar.php"); ?>


    <div class="contenido">


        <h1>Editar Cliente</h1>



        <form method="POST">






            <div class="card-form">


                <h2>Información del Cliente</h2>



                <div class="form-grid">


                    <div class="form-group">

                        <label>Nombre Completo</label>

                        <input
                            type="text"
                            name="nombre"
                            value="<?php echo $cliente['nombre']; ?>"
                            required>

                    </div>



                    <div class="form-group">

                        <label>Documento</label>

                        <input
                            type="text"
                            name="documento"
                            value="<?php echo $cliente['documento']; ?>"
                            required>

                    </div>



                    <div class="form-group">

                        <label>Teléfono</label>

                        <input
                            type="text"
                            name="telefono"
                            value="<?php echo $cliente['telefono']; ?>"
                            required>

                    </div>



                    <div class="form-group">

                        <label>Correo</label>

                        <input
                            type="email"
                            name="correo"
                            value="<?php echo $cliente['correo']; ?>">

                    </div>



                    <div class="form-group">

                        <label>Dirección</label>

                        <input
                            type="text"
                            name="direccion"
                            value="<?php echo $cliente['direccion']; ?>">

                    </div>



                    <div class="form-group">

                        <label>Estado</label>


                        <select name="estado">


                            <option value="Activo"
                                <?php if ($cliente["estado"] == "Activo") echo "selected"; ?>>
                                Activo
                            </option>


                            <option value="Inactivo"
                                <?php if ($cliente["estado"] == "Inactivo") echo "selected"; ?>>
                                Inactivo
                            </option>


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

                        Actualizar Cliente

                    </button>

                </div>



            </div>



        </form>



    </div>


</body>

</html>