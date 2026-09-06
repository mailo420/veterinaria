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

    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $motivo = $_POST["motivo"];
    $diagnostico = $_POST["diagnostico"];
    $tratamiento = $_POST["tratamiento"];
    $observaciones = $_POST["observaciones"];
    $peso = $_POST["peso"];
    $temperatura = $_POST["temperatura"];
    $frecuencia_cardiaca = $_POST["frecuencia_cardiaca"];
    $frecuencia_respiratoria = $_POST["frecuencia_respiratoria"];
    $proxima_cita = empty($_POST["proxima_cita"]) ? NULL : $_POST["proxima_cita"];
    $veterinario = $_POST["veterinario"];
    
    // Campo de precio opcional (si está vacío, se guarda como NULL)
    $precio = empty($_POST["precio"]) ? NULL : floatval($_POST["precio"]);

    $sql = "INSERT INTO consultas(
        id_mascota,
        fecha,
        hora,
        motivo,
        diagnostico,
        tratamiento,
        observaciones,
        peso,
        temperatura,
        frecuencia_cardiaca,
        frecuencia_respiratoria,
        proxima_cita,
        veterinario,
        precio
    )
    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    // Ajustamos los tipos de parámetros: "issssssdiiissd" (añadimos 'd' para double/decimal al final)
    $stmt->bind_param(
        "issssssdiiissd",
        $id_mascota,
        $fecha,
        $hora,
        $motivo,
        $diagnostico,
        $tratamiento,
        $observaciones,
        $peso,
        $temperatura,
        $frecuencia_cardiaca,
        $frecuencia_respiratoria,
        $proxima_cita,
        $veterinario,
        $precio
    );

    $stmt->execute();

    header("Location: historia_ver.php?id=".$id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

<form method="POST">

<div class="card-consulta">

<h2>Registrar Consulta</h2>

<div class="seccion-formulario">

<h3>Información General</h3>

<div class="grid-consulta">

<div class="campo">
<label>Fecha</label>
<input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
</div>

<div class="campo">
<label>Hora</label>
<input type="time" name="hora" value="<?php echo date('H:i'); ?>" required>
</div>

<div class="campo">
<label>Veterinario</label>
<input type="text" name="veterinario" required>
</div>

<div class="campo">
<label>Precio / Costo (Opcional)</label>
<input type="number" step="0.01" name="precio" placeholder="Ej. 50000">
</div>

<div class="campo">
<label>Próxima cita</label>
<input type="date" name="proxima_cita">
</div>

</div>

</div>


<div class="seccion-formulario">

<h3>Signos Vitales</h3>

<div class="grid-consulta">

<div class="campo">
<label>Peso (kg)</label>
<input type="number" step="0.01" name="peso" required>
</div>

<div class="campo">
<label>Temperatura (°C)</label>
<input type="number" step="0.1" name="temperatura" required>
</div>

<div class="campo">
<label>Frecuencia Cardíaca</label>
<input type="number" name="frecuencia_cardiaca">
</div>

<div class="campo">
<label>Frecuencia Respiratoria</label>
<input type="number" name="frecuencia_respiratoria">
</div>

</div>

</div>


<div class="seccion-formulario">

<h3>Consulta</h3>

<div class="grid-consulta">

<div class="campo campo-completo">
<label>Motivo de consulta</label>
<input type="text" name="motivo" required>
</div>

<div class="campo campo-completo">
<label>Observaciones</label>
<textarea name="observaciones"></textarea>
</div>

<div class="campo campo-completo">
<label>Diagnóstico</label>
<textarea name="diagnostico" required></textarea>
</div>

<div class="campo campo-completo">
<label>Tratamiento</label>
<textarea name="tratamiento" required></textarea>
</div>

</div>

</div>

<div class="botones-consulta">

<a href="historia_ver.php?id=<?php echo $id_mascota; ?>" class="btn-cancelar">
Cancelar
</a>

<button type="submit" class="btn-guardar">
Guardar Consulta
</button>

</div>

</div>

</form>

</div>

