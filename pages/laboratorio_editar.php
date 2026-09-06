<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: historia_clinica.php");
    exit();
}
$id = intval($_GET["id"]);

// Consulta adaptada a la tabla 'laboratorios'
$sql = "SELECT * FROM laboratorios WHERE id_laboratorio=?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id);$stmt->execute();
$laboratorio =$stmt->get_result()->fetch_assoc();

if (!$laboratorio) {
    die("Registro no encontrado");
}

$id_mascota =$laboratorio["id_mascota"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tipo_examen =$_POST["tipo_examen"];
    $fecha =$_POST["fecha"];
    $laboratorio_nombre =$_POST["laboratorio"];
    $observaciones =$_POST["observaciones"];

    $rutaArchivo =$laboratorio["archivo"];

    // Si el usuario sube un nuevo archivo
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

        // Eliminar el archivo anterior si existe físicamente
        if (!empty($rutaArchivo) && file_exists("../" . $rutaArchivo)) {
            unlink("../" . $rutaArchivo);
        }

        $carpeta = "../uploads/laboratorio/";

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        // Obtener la extensión del archivo de forma segura y en minúsculas
        $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));

        // Generar un nombre único y 100% seguro (sin espacios, %, tildes ni símbolos raros)
        $nombreArchivo = "LAB_" . date("YmdHis") . "_" . rand(1000, 9999) . "." . $extension;

        // Mover el nuevo archivo al servidor
        move_uploaded_file(
            $_FILES["archivo"]["tmp_name"],
            $carpeta .$nombreArchivo
        );

        // Guardar la nueva ruta limpia
        $rutaArchivo = "uploads/laboratorio/" . $nombreArchivo;
    }

    // Actualizar la BD en la tabla 'laboratorios'
    $sql = "UPDATE laboratorios SET
        tipo_examen=?,
        fecha=?,
        laboratorio=?,
        observaciones=?,
        archivo=?
        WHERE id_laboratorio=?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error al preparar la actualización: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssi",
        $tipo_examen,$fecha,
        $laboratorio_nombre,$observaciones,
        $rutaArchivo,$id
    );

    $stmt->execute();

    header("Location: laboratorio_ver.php?id=" . $id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <form method="POST" enctype="multipart/form-data">
        <div class="card-consulta">
            <h2>Editar Examen de Laboratorio</h2>

            <div class="seccion-formulario">
                <h3>Información</h3>
                <div class="grid-consulta">

                    <div class="campo">
                        <label>Tipo de examen</label>
                        <input type="text" name="tipo_examen" value="<?php echo htmlspecialchars($laboratorio["tipo_examen"]); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Fecha</label>
                        <input type="date" name="fecha" value="<?php echo $laboratorio["fecha"]; ?>" required>
                    </div>

                    <div class="campo">
                        <label>Laboratorio</label>
                        <input type="text" name="laboratorio" value="<?php echo htmlspecialchars($laboratorio["laboratorio"]); ?>">
                    </div>

                    <div class="campo">
                        <label>Nuevo archivo (opcional)</label>
                        <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="campo campo-completo">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="5"><?php echo htmlspecialchars($laboratorio["observaciones"]); ?></textarea>
                    </div>

                </div>
            </div>

            <?php if (!empty($laboratorio["archivo"])) { ?>
                <p style="margin-top:20px;">
                    Archivo actual:
                    <a href="../<?php echo $laboratorio["archivo"]; ?>" target="_blank">Ver archivo</a>
                </p>
            <?php } ?>

            <div class="botones-consulta">
                <a href="laboratorio_ver.php?id=<?php echo $id_mascota; ?>" class="btn-cancelar">
                    Cancelar
                </a>
                <button type="submit" class="btn-guardar">
                    Actualizar Examen
                </button>
            </div>

        </div>
    </form>
</div>

