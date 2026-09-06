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

    $tipo_cirugia = $_POST["tipo_cirugia"];
    $fecha = $_POST["fecha"];
    $diagnostico = $_POST["diagnostico"];
    $procedimiento = $_POST["procedimiento"];
    $anestesia = $_POST["anestesia"];
    $cirujano = $_POST["cirujano"];
    $observaciones = $_POST["observaciones"];
    $fecha_control = empty($_POST["fecha_control"]) ? NULL : $_POST["fecha_control"];


    $sql = "INSERT INTO cirugias(

id_mascota,
fecha,
tipo_cirugia,
diagnostico,
procedimiento,
anestesia,
cirujano,
observaciones,
fecha_control

)

VALUES(?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);


    $stmt->bind_param(

        "issssssss",

        $id_mascota,
        $fecha,
        $tipo_cirugia,
        $diagnostico,
        $procedimiento,
        $anestesia,
        $cirujano,
        $observaciones,
        $fecha_control

    );

    $stmt->execute();

    header("Location: cirugias_ver.php?id=" . $id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Registrar Cirugía</h2>

            <div class="seccion-formulario">

                <h3>Información de la cirugía</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Tipo de cirugía</label>
                        <input
                            type="text"
                            name="tipo_cirugia"
                            required>
                    </div>

                    <div class="campo">
                        <label>Fecha</label>
                        <input
                            type="date"
                            name="fecha"
                            value="<?php echo date("Y-m-d"); ?>"
                            required>
                    </div>

                    <div class="campo">
                        <label>Cirujano</label>
                        <input
                            type="text"
                            name="cirujano"
                            required>
                    </div>

                    <div class="campo">
                        <label>Anestesia utilizada</label>
                        <input
                            type="text"
                            name="anestesia">
                    </div>

                    <div class="campo campo-completo">

                        <label>Diagnóstico</label>
                        <textarea
                            name="diagnostico"
                            rows="4"
                            required></textarea>
                    </div>

                    <div class="campo campo-completo">
                        <label>Procedimiento realizado</label>
                        <textarea
                            name="procedimiento"
                            rows="4"
                            required></textarea>
                    </div>

                    <div class="campo">
                        <label>Fecha de control</label>
                        <input
                            type="date"
                            name="fecha_control">
                    </div>

                    <div class="campo campo-completo">
                        <label>Observaciones</label>
                        <textarea
                            name="observaciones"
                            rows="5"></textarea>
                    </div>
                </div>

            </div>

            <div class="botones-consulta">

                <a
                    href="cirugias_ver.php?id=<?php echo $id_mascota; ?>"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Guardar Cirugía

                </button>

            </div>

        </div>

    </form>

</div>

