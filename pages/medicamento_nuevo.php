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

    $nombre_medicamento = $_POST["nombre_medicamento"];
    $dosis = $_POST["dosis"];
    $frecuencia = $_POST["frecuencia"];
    $duracion = $_POST["duracion_tratamiento"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = empty($_POST["fecha_fin"]) ? NULL : $_POST["fecha_fin"];
    $via_administracion = $_POST["via_administracion"];
    $veterinario = $_POST["veterinario"];
    $observaciones = $_POST["observaciones"];

    $sql = "INSERT INTO medicamentos(

        id_mascota,
        nombre_medicamento,
        dosis,
        frecuencia,
        duracion_tratamiento,
        fecha_inicio,
        fecha_fin,
        via_administracion,
        veterinario,
        observaciones

    ) VALUES(?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "isssssssss",

        $id_mascota,
        $nombre_medicamento,
        $dosis,
        $frecuencia,
        $duracion,
        $fecha_inicio,
        $fecha_fin,
        $via_administracion,
        $veterinario,
        $observaciones

    );

    $stmt->execute();

    header("Location: medicamentos_ver.php?id=" . $id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Registrar Medicamento</h2>

            <div class="seccion-formulario">

                <h3>Información del medicamento</h3>

                <div class="grid-consulta">

                    <div class="campo">

                        <label>Medicamento</label>

                        <input
                            type="text"
                            name="nombre_medicamento"
                            required>

                    </div>

                    <div class="campo">

                        <label>Dosis</label>

                        <input
                            type="text"
                            name="dosis"
                            placeholder="Ej: 500 mg"
                            required>

                    </div>

                    <div class="campo">

                        <label>Frecuencia</label>

                        <input
                            type="text"
                            name="frecuencia"
                            placeholder="Cada 12 horas"
                            required>

                    </div>

                    <div class="campo">

                        <label>Duración</label>

                        <input
                            type="text"
                            name="duracion_tratamiento"
                            placeholder="7 días"
                            required>

                    </div>

                    <div class="campo">

                        <label>Fecha inicio</label>

                        <input
                            type="date"
                            name="fecha_inicio"
                            value="<?php echo date("Y-m-d"); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Fecha finalización</label>

                        <input
                            type="date"
                            name="fecha_fin">

                    </div>

                    <div class="campo">

                        <label>Vía de administración</label>

                        <select name="via_administracion">

                            <option value="">Seleccione...</option>

                            <option>Oral</option>

                            <option>Intramuscular</option>

                            <option>Intravenosa</option>

                            <option>Subcutánea</option>

                            <option>Tópica</option>

                            <option>Ótica</option>

                            <option>Oftálmica</option>

                        </select>

                    </div>

                    <div class="campo">

                        <label>Veterinario</label>

                        <input
                            type="text"
                            name="veterinario"
                            required>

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
                    href="medicamentos_ver.php?id=<?php echo $id_mascota; ?>"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Guardar Medicamento

                </button>

            </div>

        </div>

    </form>

</div>

