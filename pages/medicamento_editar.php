<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = intval($_GET["id"]);

$sql = "SELECT * FROM medicamentos WHERE id_medicamento=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$medicamento = $stmt->get_result()->fetch_assoc();

if (!$medicamento) {
    header("Location: historia_clinica.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_medicamento = $_POST["nombre_medicamento"];
    $dosis = $_POST["dosis"];
    $frecuencia = $_POST["frecuencia"];
    $duracion = $_POST["duracion_tratamiento"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = empty($_POST["fecha_fin"]) ? NULL : $_POST["fecha_fin"];
    $via = $_POST["via_administracion"];
    $veterinario = $_POST["veterinario"];
    $observaciones = $_POST["observaciones"];

    $sql = "UPDATE medicamentos SET

        nombre_medicamento=?,
        dosis=?,
        frecuencia=?,
        duracion_tratamiento=?,
        fecha_inicio=?,
        fecha_fin=?,
        via_administracion=?,
        veterinario=?,
        observaciones=?

        WHERE id_medicamento=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "sssssssssi",

        $nombre_medicamento,
        $dosis,
        $frecuencia,
        $duracion,
        $fecha_inicio,
        $fecha_fin,
        $via,
        $veterinario,
        $observaciones,
        $id

    );

    $stmt->execute();

    header("Location: medicamentos_ver.php?id=" . $medicamento["id_mascota"]);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Editar Medicamento</h2>

            <div class="seccion-formulario">

                <h3>Información del medicamento</h3>

                <div class="grid-consulta">

                    <div class="campo">

                        <label>Medicamento</label>

                        <input
                            type="text"
                            name="nombre_medicamento"
                            value="<?php echo htmlspecialchars($medicamento["nombre_medicamento"]); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Dosis</label>

                        <input
                            type="text"
                            name="dosis"
                            value="<?php echo htmlspecialchars($medicamento["dosis"]); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Frecuencia</label>

                        <input
                            type="text"
                            name="frecuencia"
                            value="<?php echo htmlspecialchars($medicamento["frecuencia"]); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Duración</label>

                        <input
                            type="text"
                            name="duracion_tratamiento"
                            value="<?php echo htmlspecialchars($medicamento["duracion_tratamiento"]); ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Fecha inicio</label>

                        <input
                            type="date"
                            name="fecha_inicio"
                            value="<?php echo $medicamento["fecha_inicio"]; ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label>Fecha finalización</label>

                        <input
                            type="date"
                            name="fecha_fin"
                            value="<?php echo $medicamento["fecha_fin"]; ?>">

                    </div>

                    <div class="campo">

                        <label>Vía de administración</label>

                        <select name="via_administracion">

                            <option value="Oral" <?php if ($medicamento["via_administracion"] == "Oral") echo "selected"; ?>>Oral</option>

                            <option value="Intramuscular" <?php if ($medicamento["via_administracion"] == "Intramuscular") echo "selected"; ?>>Intramuscular</option>

                            <option value="Intravenosa" <?php if ($medicamento["via_administracion"] == "Intravenosa") echo "selected"; ?>>Intravenosa</option>

                            <option value="Subcutánea" <?php if ($medicamento["via_administracion"] == "Subcutánea") echo "selected"; ?>>Subcutánea</option>

                            <option value="Tópica" <?php if ($medicamento["via_administracion"] == "Tópica") echo "selected"; ?>>Tópica</option>

                            <option value="Ótica" <?php if ($medicamento["via_administracion"] == "Ótica") echo "selected"; ?>>Ótica</option>

                            <option value="Oftálmica" <?php if ($medicamento["via_administracion"] == "Oftálmica") echo "selected"; ?>>Oftálmica</option>

                        </select>

                    </div>

                    <div class="campo">

                        <label>Veterinario</label>

                        <input
                            type="text"
                            name="veterinario"
                            value="<?php echo htmlspecialchars($medicamento["veterinario"]); ?>"
                            required>

                    </div>

                    <div class="campo campo-completo">

                        <label>Observaciones</label>

                        <textarea
                            name="observaciones"
                            rows="5"><?php echo htmlspecialchars($medicamento["observaciones"]); ?></textarea>

                    </div>

                </div>

            </div>

            <div class="botones-consulta">

                <a
                    href="medicamentos_ver.php?id=<?php echo $medicamento["id_mascota"]; ?>"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Actualizar Medicamento

                </button>

            </div>

        </div>

    </form>

</div>

