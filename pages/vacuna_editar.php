<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

$sql = "SELECT * FROM vacunas WHERE id_vacuna=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

$vacuna = $stmt->get_result()->fetch_assoc();

$stmt->close();

if(!$vacuna){
    header("Location: historia_clinica.php");
    exit();
}


if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre_vacuna=$_POST["nombre_vacuna"];
    $fecha_aplicacion=$_POST["fecha_aplicacion"];
    $proxima_dosis=empty($_POST["proxima_dosis"]) ? NULL : $_POST["proxima_dosis"];
    $lote=$_POST["lote"];
    $laboratorio=$_POST["laboratorio"];
    $veterinario=$_POST["veterinario"];
    $observaciones=$_POST["observaciones"];

    $sql="UPDATE vacunas SET

            nombre_vacuna=?,
            fecha_aplicacion=?,
            proxima_dosis=?,
            lote=?,
            laboratorio=?,
            veterinario=?,
            observaciones=?

          WHERE id_vacuna=?";

    $stmt=$conn->prepare($sql);

    $stmt->bind_param(

        "sssssssi",

        $nombre_vacuna,
        $fecha_aplicacion,
        $proxima_dosis,
        $lote,
        $laboratorio,
        $veterinario,
        $observaciones,
        $id

    );

    $stmt->execute();

    header("Location: vacunas_ver.php?id=".$vacuna["id_mascota"]);
    exit();

}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

<form method="POST">

<div class="card-consulta">

<h2>Editar Vacuna</h2>

<div class="seccion-formulario">

<h3>Información de la Vacuna</h3>

<div class="grid-consulta">

<div class="campo">

<label>Nombre de la vacuna</label>

<input
type="text"
name="nombre_vacuna"
value="<?php echo htmlspecialchars($vacuna["nombre_vacuna"]); ?>"
required>

</div>

<div class="campo">

<label>Fecha aplicación</label>

<input
type="date"
name="fecha_aplicacion"
value="<?php echo $vacuna["fecha_aplicacion"]; ?>"
required>

</div>

<div class="campo">

<label>Próxima dosis</label>

<input
type="date"
name="proxima_dosis"
value="<?php echo $vacuna["proxima_dosis"]; ?>">

</div>

<div class="campo">

<label>Lote</label>

<input
type="text"
name="lote"
value="<?php echo htmlspecialchars($vacuna["lote"]); ?>">

</div>

<div class="campo">

<label>Laboratorio</label>

<input
type="text"
name="laboratorio"
value="<?php echo htmlspecialchars($vacuna["laboratorio"]); ?>">

</div>

<div class="campo">

<label>Veterinario</label>

<input
type="text"
name="veterinario"
value="<?php echo htmlspecialchars($vacuna["veterinario"]); ?>">

</div>

<div class="campo campo-completo">

<label>Observaciones</label>

<textarea
name="observaciones"
rows="5"><?php echo htmlspecialchars($vacuna["observaciones"]); ?></textarea>

</div>

</div>

</div>

<div class="botones-consulta">

<a
href="vacunas_ver.php?id=<?php echo $vacuna["id_mascota"]; ?>"
class="btn-cancelar">

Cancelar

</a>

<button
type="submit"
class="btn-guardar">

Actualizar Vacuna

</button>

</div>

</div>

</form>

</div>

