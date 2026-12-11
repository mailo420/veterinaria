<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: historia_clinica.php");
    exit();
}

$id_rad = intval($_GET["id"]);

// Consultar datos actuales de la radiografía
$stmt = $conn->prepare("SELECT * FROM radiografias WHERE id_radiografia = ?");
$stmt->bind_param("i", $id_rad);
$stmt->execute();
$rad = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$rad) {
    header("Location: historia_clinica.php");
    exit();
}

$id_mascota = $rad["id_mascota"];

// Procesar actualización al enviar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fecha = $_POST["fecha"];
    $zona_estudio = trim($_POST["zona_estudio"]);
    $centro_imagen = trim($_POST["centro_imagen"] ?? "");
    $hallazgos = trim($_POST["hallazgos"] ?? "");
    $veterinario = trim($_POST["veterinario"] ?? "");
    $ruta_bd = $rad["archivo"]; // Mantiene el archivo actual por defecto

    // Si el usuario subió una placa nueva para reemplazar la anterior
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
        $permitidos = ["jpg", "jpeg", "png", "pdf", "webp"];

        if (in_array($extension, $permitidos)) {
            $directorio_destino = "../uploads/radiografias/";
            if (!is_dir($directorio_destino)) {
                mkdir($directorio_destino, 0777, true);
            }

            $nombre_archivo = "RAD_" . date("YmdHis") . "_" . rand(1000, 9999) . "." . $extension;
            $ruta_fisica = $directorio_destino . $nombre_archivo;

            if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_fisica)) {
                // Borrar archivo anterior del servidor si existe
                if (!empty($rad["archivo"]) && file_exists("../" . $rad["archivo"])) {
                    unlink("../" . $rad["archivo"]);
                }
                $ruta_bd = "uploads/radiografias/" . $nombre_archivo;
            }
        }
    }

    $stmt_upd = $conn->prepare("UPDATE radiografias SET fecha = ?, zona_estudio = ?, centro_imagen = ?, archivo = ?, hallazgos = ?, veterinario = ? WHERE id_radiografia = ?");
    $stmt_upd->bind_param("ssssssi", $fecha, $zona_estudio, $centro_imagen, $ruta_bd, $hallazgos, $veterinario, $id_rad);
    $stmt_upd->execute();
    $stmt_upd->close();

    header("Location: radiografia_ver.php?id=" . $id_mascota);
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <div class="encabezado" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="color: #7A1FA2; margin: 0; font-size: 26px;">Editar Estudio Radiográfico</h1>

        <a href="radiografia_ver.php?id=<?php echo $id_mascota; ?>" 
           style="background-color: #6B7280; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px;">
            Cancelar y Volver
        </a>
    </div>

    <div class="card-form" style="background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
        <form method="POST" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <div class="campo">
                    <label>Fecha del Estudio *</label>
                    <input type="date" name="fecha" value="<?php echo htmlspecialchars($rad['fecha']); ?>" required>
                </div>

                <div class="campo">
                    <label>Zona / Tipo de Radiografía *</label>
                    <input type="text" name="zona_estudio" value="<?php echo htmlspecialchars($rad['zona_estudio']); ?>" required>
                </div>

                <div class="campo">
                    <label>Centro Radiológico / Equipo</label>
                    <input type="text" name="centro_imagen" value="<?php echo htmlspecialchars($rad['centro_imagen']); ?>">
                </div>

                <div class="campo">
                    <label>Veterinario Responsable *</label>
                    <input type="text" name="veterinario" value="<?php echo htmlspecialchars($rad['veterinario']); ?>" required>
                </div>

                <div class="campo" style="grid-column: 1 / -1;">
                    <label>Reemplazar Placa (Opcional - Actual: <strong><?php echo basename($rad['archivo']); ?></strong>)</label>
                    <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.pdf,.webp" style="background: #F9FAFB; padding: 8px;">
                </div>

                <div class="campo" style="grid-column: 1 / -1;">
                    <label>Hallazgos Radiográficos / Interpretación</label>
                    <textarea name="hallazgos" rows="4"><?php echo htmlspecialchars($rad['hallazgos']); ?></textarea>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button type="submit" style="background-color: #7A1FA2; color: white; padding: 11px 22px; border: none; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer;">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>