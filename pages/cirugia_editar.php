<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = intval($_GET["id"]);

$sql = "SELECT * FROM cirugias WHERE id_cirugia=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$cirugia = $stmt->get_result()->fetch_assoc();

if (!$cirugia) {
    header("Location: historia_clinica.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fecha = $_POST["fecha"];
    $tipo_cirugia = $_POST["tipo_cirugia"];
    $diagnostico = $_POST["diagnostico"];
    $procedimiento = $_POST["procedimiento"];
    $anestesia = $_POST["anestesia"];
    $cirujano = $_POST["cirujano"];
    $observaciones = $_POST["observaciones"];
    $fecha_control = $_POST["fecha_control"];

    $sql = "UPDATE cirugias SET

            fecha=?,
            tipo_cirugia=?,
            diagnostico=?,
            procedimiento=?,
            anestesia=?,
            cirujano=?,
            observaciones=?,
            fecha_control=?

            WHERE id_cirugia=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "ssssssssi",

        $fecha,
        $tipo_cirugia,
        $diagnostico,
        $procedimiento,
        $anestesia,
        $cirujano,
        $observaciones,
        $fecha_control,
        $id

    );

    $stmt->execute();

    header("Location: cirugias_ver.php?id=" . $cirugia["id_mascota"]);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Editar Cirugía</h2>

            <div class="seccion-formulario">

                <h3>Información de la cirugía</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Fecha</label>

                        <input
                            type="date"
                            name="fecha"
                            value="<?php echo $cirugia["fecha"]; ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Tipo de cirugía</label>

                        <input
                            type="text"
                            name="tipo_cirugia"
                            value="<?php echo htmlspecialchars($cirugia["tipo_cirugia"]); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Anestesia</label>

                        <input
                            type="text"
                            name="anestesia"
                            value="<?php echo htmlspecialchars($cirugia["anestesia"]); ?>">

                    </div>

                    <div class="campo">

                        <label>Cirujano</label>

                        <input
                            type="text"
                            name="cirujano"
                            value="<?php echo htmlspecialchars($cirugia["cirujano"]); ?>"
                            required>

                    </div>

                    <div class="campo campo-completo">

                        <label>Diagnóstico</label>

                        <textarea
                            name="diagnostico"
                            rows="4"
                            required><?php echo htmlspecialchars($cirugia["diagnostico"]); ?></textarea>

                    </div>

                    <div class="campo campo-completo">

                        <label>Procedimiento realizado</label>

                        <textarea
                            name="procedimiento"
                            rows="4"
                            required><?php echo htmlspecialchars($cirugia["procedimiento"]); ?></textarea>

                    </div>

                    <div class="campo campo-completo">

                        <label>Observaciones</label>

                        <textarea
                            name="observaciones"
                            rows="4"><?php echo htmlspecialchars($cirugia["observaciones"]); ?></textarea>

                    </div>

                    <div class="campo">

                        <label>Fecha de control</label>

                        <input
                            type="date"
                            name="fecha_control"
                            value="<?php echo $cirugia["fecha_control"]; ?>">

                    </div>

                </div>

            </div>

            <div class="botones-consulta">

                <a
                    href="cirugias_ver.php?id=<?php echo $cirugia["id_mascota"]; ?>"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Actualizar Cirugía

                </button>

            </div>

        </div>

    </form>

</div>

