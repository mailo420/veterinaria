<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM consultas WHERE id_consulta=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$consulta = $stmt->get_result()->fetch_assoc();

if (!$consulta) {
    header("Location: historia_clinica.php");
    exit();
}

// 1. DEFINIMOS LA VARIABLE AQUÍ ARRIBA PARA QUE EXISTA TANTO PARA EL HTML COMO PARA EL POST
$valor_proxima_cita = $consulta['proxima_cita'];
if ($valor_proxima_cita === null || $valor_proxima_cita == '0000-00-00') {
    $valor_proxima_cita = '';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $motivo = $_POST["motivo"];
    $diagnostico = $_POST["diagnostico"];
    $tratamiento = $_POST["tratamiento"];
    $peso = $_POST["peso"];
    $temperatura = $_POST["temperatura"];
    $frecuencia_cardiaca = $_POST["frecuencia_cardiaca"];
    $frecuencia_respiratoria = $_POST["frecuencia_respiratoria"];
    $veterinario = $_POST["veterinario"];
    $fecha = $_POST["fecha"];
    
    // Campo de precio opcional
    $precio = empty($_POST["precio"]) ? null : floatval($_POST["precio"]);
    
    $proxima_cita = $_POST["proxima_cita"];
    $valor_a_guardar = (!empty($proxima_cita)) ? $proxima_cita : null;

    $sql = "UPDATE consultas SET 
            motivo=?, diagnostico=?, tratamiento=?, peso=?, temperatura=?, 
            frecuencia_cardiaca=?, frecuencia_respiratoria=?, veterinario=?,
            fecha=?, precio=?, proxima_cita=? 
            WHERE id_consulta=?";

    $stmt = $conn->prepare($sql);

    if ($valor_a_guardar === null) {
        // Se añade una 'd' para el precio y cambia la estructura de tipos
        $stmt->bind_param(
            "sssddiissdsi",
            $motivo, $diagnostico, $tratamiento, $peso, $temperatura,
            $frecuencia_cardiaca, $frecuencia_respiratoria, $veterinario,
            $fecha, $precio, $valor_a_guardar, $id
        );
    } else {
        $stmt->bind_param(
            "sssddiissssi",
            $motivo, $diagnostico, $tratamiento, $peso, $temperatura,
            $frecuencia_cardiaca, $frecuencia_respiratoria, $veterinario,
            $fecha, $precio, $valor_a_guardar, $id
        );
    }

    $stmt->execute();
    header("Location: historia_ver.php?id=" . $consulta["id_mascota"]);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <form method="POST">
        <div class="card-consulta">
            <h2>Editar Consulta</h2>
            <div class="seccion-formulario">
                <h3>Información General</h3>
                <div class="grid-consulta">

                    <div class="campo">
                        <label>Fecha de atención</label>
                        <input type="date" name="fecha" value="<?php echo $consulta["fecha"]; ?>" required>
                    </div>

                    <div class="campo">
                        <label>Próxima cita</label>
                        <input type="date" name="proxima_cita" value="<?php echo htmlspecialchars($valor_proxima_cita); ?>">
                    </div>

                    <div class="campo">
                        <label>Veterinario</label>
                        <input type="text" name="veterinario" value="<?php echo htmlspecialchars($consulta["veterinario"]); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Precio / Costo (Opcional)</label>
                        <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($consulta["precio"] ?? ''); ?>" placeholder="Ej. 50000">
                    </div>

                    <div class="campo">
                        <label>Motivo de consulta</label>
                        <input type="text" name="motivo" value="<?php echo htmlspecialchars($consulta["motivo"]); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Peso (kg)</label>
                        <input type="number" step="0.01" name="peso" value="<?php echo $consulta["peso"]; ?>" required>
                    </div>

                    <div class="campo">
                        <label>Temperatura (°C)</label>
                        <input type="number" step="0.1" name="temperatura" value="<?php echo $consulta["temperatura"]; ?>" required>
                    </div>

                    <div class="campo">
                        <label>Frecuencia Cardiaca (lpm)</label>
                        <input type="number" name="frecuencia_cardiaca" value="<?php echo $consulta["frecuencia_cardiaca"]; ?>">
                    </div>

                    <div class="campo">
                        <label>Frecuencia Respiratoria (rpm)</label>
                        <input type="number" name="frecuencia_respiratoria" value="<?php echo $consulta["frecuencia_respiratoria"]; ?>">
                    </div>

                    <div class="campo campo-completo">
                        <label>Diagnóstico</label>
                        <textarea name="diagnostico" rows="4" required><?php echo htmlspecialchars($consulta["diagnostico"]); ?></textarea>
                    </div>

                    <div class="campo campo-completo">
                        <label>Tratamiento</label>
                        <textarea name="tratamiento" rows="4" required><?php echo htmlspecialchars($consulta["tratamiento"]); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="botones-consulta">
                <a href="historia_ver.php?id=<?php echo $consulta["id_mascota"]; ?>" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-guardar">Actualizar Consulta</button>
            </div>
        </div>
    </form>
</div>
