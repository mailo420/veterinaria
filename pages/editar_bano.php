<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: banos.php");
    exit();
}

/* CONSULTAR MASCOTAS */

$sqlMascotas = "SELECT

mascotas.id_mascota,

mascotas.nombre,

mascotas.raza,

clientes.nombre AS propietario,

clientes.telefono

FROM mascotas

INNER JOIN clientes
ON mascotas.id_cliente=clientes.id_cliente

ORDER BY mascotas.nombre";

$mascotas = $conn->query($sqlMascotas);

/* CONSULTAR CITA */

$sql = "SELECT *
FROM banos
WHERE id_bano=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();

$bano = $resultado->fetch_assoc();

if (!$bano) {
    header("Location: banos.php");
    exit();
}

$error = "";

/* ACTUALIZAR */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tipo = $_POST["tipoRegistro"];

    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $servicio = $_POST["servicio"];
    $precio = $_POST["precio"];
    $descripcion = trim($_POST["descripcion"]);

    if ($tipo == "registrada") {

        $id_mascota = $_POST["id_mascota"];

        $sql = "UPDATE banos SET

            id_mascota=?,
            mascota_manual=NULL,
            propietario_manual=NULL,
            telefono_manual=NULL,
            especie_manual=NULL,
            raza_manual=NULL,

            fecha=?,
            hora=?,
            servicio=?,
            precio=?,
            descripcion=?

            WHERE id_bano=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(

            "isssdsi",

            $id_mascota,
            $fecha,
            $hora,
            $servicio,
            $precio,
            $descripcion,
            $id

        );
    } else {

        $mascota = $_POST["mascota_manual"];
        $propietario = $_POST["propietario_manual"];
        $telefono = $_POST["telefono_manual"];
        $especie = $_POST["especie_manual"];
        $raza = $_POST["raza_manual"];

        $sql = "UPDATE banos SET

            id_mascota=NULL,

            mascota_manual=?,
            propietario_manual=?,
            telefono_manual=?,
            especie_manual=?,
            raza_manual=?,

            fecha=?,
            hora=?,
            servicio=?,
            precio=?,
            descripcion=?

            WHERE id_bano=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(

            "ssssssssdsi",

            $mascota,
            $propietario,
            $telefono,
            $especie,
            $raza,
            $fecha,
            $hora,
            $servicio,
            $precio,
            $descripcion,
            $id

        );
    }

    if ($stmt->execute()) {

        header("Location: banos.php");

        exit();
    } else {

        $error = "No fue posible actualizar la cita.";
    }
}
?>




<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar Cita</title>

    <link rel="stylesheet" href="../assets/css/global.css">

    <link rel="stylesheet" href="../assets/css/banos.css?v=<?php echo time(); ?>">

</head>

<body>

    <?php include("../includes/header.php"); ?>

    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Editar Cita de Baño y Spa</h1>

        <?php

        if ($error != "") {

            echo "<p class='mensaje-error'>$error</p>";
        }

        ?>

        <form method="POST">



            <div class="card-form">

                <h2>Tipo de Registro</h2>

                <p>Seleccione si la mascota pertenece al sistema o fue registrada manualmente.</p>

                <div class="form-grid">

                    <div class="form-group" style="grid-column:1/3;">

                        <label>

                            <input
                                type="radio"
                                name="tipoRegistro"
                                value="registrada"

                                <?php if ($bano["id_mascota"] != NULL) echo "checked"; ?>>

                            Mascota registrada

                        </label>

                        &nbsp;&nbsp;&nbsp;

                        <label>

                            <input
                                type="radio"
                                name="tipoRegistro"
                                value="nueva"

                                <?php if ($bano["id_mascota"] == NULL) echo "checked"; ?>>

                            Mascota no registrada

                        </label>

                    </div>

                </div>

            </div>



            <div
                class="card-form"
                id="datosRegistrados">

                <h2>Mascota Registrada</h2>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Mascota</label>

                        <select
                            id="mascota"
                            name="id_mascota">

                            <option value="">Seleccione</option>

                            <?php

                            mysqli_data_seek($mascotas, 0);

                            while ($fila = $mascotas->fetch_assoc()) {

                            ?>

                                <option

                                    value="<?php echo $fila["id_mascota"]; ?>"

                                    data-propietario="<?php echo $fila["propietario"]; ?>"

                                    data-telefono="<?php echo $fila["telefono"]; ?>"

                                    data-raza="<?php echo $fila["raza"]; ?>"

                                    <?php

                                    if ($fila["id_mascota"] == $bano["id_mascota"]) echo "selected";

                                    ?>>

                                    <?php echo $fila["nombre"]; ?>

                                </option>

                            <?php

                            }

                            ?>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Raza</label>

                        <input
                            type="text"
                            id="raza"
                            readonly>

                    </div>

                    <div class="form-group">

                        <label>Propietario</label>

                        <input
                            type="text"
                            id="propietario"
                            readonly>

                    </div>

                    <div class="form-group">

                        <label>Teléfono</label>

                        <input
                            type="text"
                            id="telefono"
                            readonly>

                    </div>

                </div>

            </div>



            <div
                class="card-form"
                id="datosNuevos">

                <h2>Mascota No Registrada</h2>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Nombre mascota</label>

                        <input
                            type="text"
                            name="mascota_manual"
                            value="<?php echo $bano["mascota_manual"]; ?>">

                    </div>

                    <div class="form-group">

                        <label>Especie</label>

                        <select name="especie_manual">

                            <option value="Perro" <?php if ($bano["especie_manual"] == "Perro") echo "selected"; ?>>Perro</option>

                            <option value="Gato" <?php if ($bano["especie_manual"] == "Gato") echo "selected"; ?>>Gato</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Raza</label>

                        <input
                            type="text"
                            name="raza_manual"
                            value="<?php echo $bano["raza_manual"]; ?>">

                    </div>

                    <div class="form-group">

                        <label>Propietario</label>

                        <input
                            type="text"
                            name="propietario_manual"
                            value="<?php echo $bano["propietario_manual"]; ?>">

                    </div>

                    <div class="form-group">

                        <label>Teléfono</label>

                        <input
                            type="text"
                            name="telefono_manual"
                            value="<?php echo $bano["telefono_manual"]; ?>">

                    </div>

                </div>

            </div>
            

            <div class="card-form">

                <h2>Información del Servicio</h2>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Servicio</label>

                        <select
                            id="servicio"
                            name="servicio"
                            required>

                            <option value="Baño Básico" <?php if ($bano["servicio"] == "Baño Básico") echo "selected"; ?>>

                                Baño Básico
                            </option>

                            <option value="Baño Completo" <?php if ($bano["servicio"] == "Baño Completo") echo "selected"; ?>>

                                Baño Completo

                            </option>

                            <option value="Spa Premium" <?php if ($bano["servicio"] == "Spa Premium") echo "selected"; ?>>

                                Spa Premium

                            </option>

                            <option value="Corte de Uñas" <?php if ($bano["servicio"] == "Corte de Uñas") echo "selected"; ?>>

                                Corte de Uñas

                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Fecha</label>

                        <input
                            type="date"
                            name="fecha"
                            value="<?php echo $bano["fecha"]; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Hora</label>

                        <input
                            type="time"
                            name="hora"
                            value="<?php echo substr($bano["hora"], 0, 5); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Precio ($)</label>

                        <input
                            type="number"
                            step="0.01"
                            id="precio"
                            name="precio"
                            value="<?php echo $bano["precio"]; ?>"
                            required>

                    </div>

                    <div class="form-group" style="grid-column:1/3;">

                        <label>Descripción</label>

                        <textarea
                            name="descripcion"
                            rows="5"><?php echo $bano["descripcion"]; ?></textarea>

                    </div>

                </div>

                <div class="botones">

                    <a
                        href="banos.php"
                        class="btn-cancelar">

                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="btn-guardar">

                        Actualizar Cita

                    </button>

                </div>

            </div>

        </form>

    </div>

    

    <script>
        const radios = document.getElementsByName("tipoRegistro");

        const registrados = document.getElementById("datosRegistrados");

        const nuevos = document.getElementById("datosNuevos");

        const mascota = document.getElementById("mascota");

        const propietario = document.getElementById("propietario");

        const telefono = document.getElementById("telefono");

        const raza = document.getElementById("raza");

        function cambiarFormulario() {

            let tipo = document.querySelector('input[name="tipoRegistro"]:checked').value;

            if (tipo == "registrada") {

                registrados.style.display = "block";

                nuevos.style.display = "none";

                mascota.required = true;

            } else {

                registrados.style.display = "none";

                nuevos.style.display = "block";

                mascota.required = false;

            }

        }

        radios.forEach(function(r) {

            r.addEventListener("change", cambiarFormulario);

        });

        cambiarFormulario();

        mascota.addEventListener("change", function() {

            let opcion = this.options[this.selectedIndex];

            propietario.value = opcion.dataset.propietario || "";

            telefono.value = opcion.dataset.telefono || "";

            raza.value = opcion.dataset.raza || "";

        });

        window.onload = function() {

            mascota.dispatchEvent(new Event("change"));

        };

        const servicio = document.getElementById("servicio");

        const precio = document.getElementById("precio");

        servicio.addEventListener("change", function() {

            switch (this.value) {

                case "Baño Básico":

                    precio.value = 30000;

                    break;

                case "Baño Completo":

                    precio.value = 45000;

                    break;

                case "Spa Premium":

                    precio.value = 65000;

                    break;

                case "Corte de Uñas":

                    precio.value = 15000;

                    break;

            }

        });
    </script>

</body>

</html>