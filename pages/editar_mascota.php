<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: mascotas.php");
    exit();
}

/* CONSULTAR PROPIETARIOS */

$sqlClientes = "SELECT id_cliente, nombre 
                FROM clientes 
                WHERE estado='Activo' 
                ORDER BY nombre ASC";

$clientes = $conn->query($sqlClientes);

/* ACTUALIZAR */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_cliente = $_POST["id_cliente"];
    $nombre = trim($_POST["nombre"]);
    $especie = $_POST["especie"];
    $raza = trim($_POST["raza"]);
    $sexo = $_POST["sexo"];
    $color = trim($_POST["color"]);
    $fecha_nacimiento = $_POST["fecha_nacimiento"];
    $peso = $_POST["peso"];
    $observaciones = trim($_POST["observaciones"]);
    $estado = $_POST["estado"];

    $sql = "UPDATE mascotas SET 
        id_cliente=?, 
        nombre=?, 
        especie=?, 
        raza=?, 
        sexo=?, 
        color=?, 
        fecha_nacimiento=?, 
        peso=?, 
        observaciones=?, 
        estado=? 
        WHERE id_mascota=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssssssssi",
        $id_cliente,
        $nombre,
        $especie,
        $raza,
        $sexo,
        $color,
        $fecha_nacimiento,
        $peso,
        $observaciones,
        $estado,
        $id
    );

    if ($stmt->execute()) {
        header("Location: mascotas.php");
        exit();
    }
}

/* CONSULTAR MASCOTA */

$sql = "SELECT * FROM mascotas WHERE id_mascota=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();

$mascota = $resultado->fetch_assoc();

if (!$mascota) {
    header("Location: mascotas.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Mascota</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/usuarios.css">
</head>

<body>

    <?php include("../includes/header.php"); ?>
    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Editar Mascota</h1>

        <form method="POST">

            <div class="card-form">

                <h2>Información de la Mascota</h2>
                <p>Modifique la información de la mascota.</p>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Propietario</label>
                        <select name="id_cliente" required>
                            <?php while ($fila = $clientes->fetch_assoc()) { ?>
                                <option value="<?php echo $fila["id_cliente"]; ?>" <?php if ($fila["id_cliente"] == $mascota["id_cliente"]) echo "selected"; ?>>
                                    <?php echo $fila["nombre"]; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nombre de la mascota</label>
                        <input type="text" name="nombre" value="<?php echo $mascota["nombre"]; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Especie</label>
                        <select name="especie">
                            <option value="Perro" <?php if ($mascota["especie"] == "Perro") echo "selected"; ?>>Perro</option>
                            <option value="Gato" <?php if ($mascota["especie"] == "Gato") echo "selected"; ?>>Gato</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Raza</label>
                        <input type="text" name="raza" value="<?php echo $mascota["raza"]; ?>">
                    </div>

                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="sexo">
                            <option value="Macho" <?php if ($mascota["sexo"] == "Macho") echo "selected"; ?>>Macho</option>
                            <option value="Hembra" <?php if ($mascota["sexo"] == "Hembra") echo "selected"; ?>>Hembra</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" value="<?php echo $mascota["color"]; ?>">
                    </div>

                    <div class="form-group">
                        <label>Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="<?php echo $mascota["fecha_nacimiento"]; ?>">
                    </div>

                    <div class="form-group">
                        <label>Peso</label>
                        <input type="number" step="0.01" name="peso" value="<?php echo $mascota["peso"]; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="Saludable"
                                <?php if ($mascota["estado"] == "Saludable") echo "selected"; ?>>
                                Saludable
                            </option>
                            <option value="En tratamiento"
                                <?php if ($mascota["estado"] == "En tratamiento") echo "selected"; ?>>
                                En tratamiento
                            </option>
                            <option value="Crítico"
                                <?php if ($mascota["estado"] == "Crítico") echo "selected"; ?>>
                                Crítico
                            </option>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:1/3;">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="4"><?php echo $mascota["observaciones"]; ?></textarea>
                    </div>

                </div> <!-- form-grid -->

                <div class="botones">
                    <a href="mascotas.php" class="btn-cancelar">Cancelar</a>
                    <button type="submit" class="btn-guardar">Actualizar Mascota</button>
                </div>

            </div> <!-- card-form -->

        </form>

    </div> <!-- contenido -->



</body>

</html>