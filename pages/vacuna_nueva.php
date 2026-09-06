<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"])) {
    header("Location: historia_clinica.php");
    exit();
}

$id_mascota = intval($_GET["id"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_vacuna = $_POST["nombre_vacuna"];
    $fecha_aplicacion = $_POST["fecha_aplicacion"];
    $proxima_dosis = empty($_POST["proxima_dosis"]) ? NULL : $_POST["proxima_dosis"];
    $lote = $_POST["lote"];
    $laboratorio = $_POST["laboratorio"];
    $veterinario = $_POST["veterinario"];
    $observaciones = $_POST["observaciones"];

    $sql = "INSERT INTO vacunas(
        id_mascota,
        nombre_vacuna,
        fecha_aplicacion,
        proxima_dosis,
        lote,
        laboratorio,
        veterinario,
        observaciones
    )
    VALUES(?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssssss",
        $id_mascota,
        $nombre_vacuna,
        $fecha_aplicacion,
        $proxima_dosis,
        $lote,
        $laboratorio,
        $veterinario,
        $observaciones
    );

    $stmt->execute();

    header("Location: historia_ver.php?id=" . $id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>



<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Registrar Vacuna</h2>

            <div class="seccion-formulario">

                <h3>Información de la Vacuna</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Nombre de la vacuna</label>
                        <input type="text" name="nombre_vacuna" required>
                    </div>

                    <div class="campo">
                        <label>Fecha aplicación</label>
                        <input type="date" name="fecha_aplicacion" value="<?php echo date("Y-m-d"); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Próxima dosis</label>
                        <input type="date" name="proxima_dosis">
                    </div>

                    <div class="campo">
                        <label>Lote</label>
                        <input type="text" name="lote">
                    </div>

                    <div class="campo">
                        <label>Laboratorio</label>
                        <input type="text" name="laboratorio">
                    </div>

                    <div class="campo">
                        <label>Veterinario</label>
                        <input type="text" name="veterinario" required>
                    </div>

                    <div class="campo campo-completo">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="5"></textarea>
                    </div>

                </div>

            </div>

            <div class="botones-consulta">

                <a href="historia_ver.php?id=<?php echo $id_mascota; ?>" class="btn-cancelar">
                    Cancelar
                </a>

                <button type="submit" class="btn-guardar">
                    Guardar Vacuna
                </button>

            </div>

        </div>

    </form>

</div>

