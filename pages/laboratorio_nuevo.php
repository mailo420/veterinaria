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

$id_mascota = intval($_GET["id"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fecha = $_POST["fecha"];
    $tipo_examen = $_POST["tipo_examen"];
    $laboratorio = $_POST["laboratorio"];
    $veterinario = $_POST["veterinario"];
    $observaciones = $_POST["observaciones"];

    $rutaArchivo = "";

    // Procesar archivo adjunto de forma segura contra caracteres especiales y porcentajes
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

        $carpeta = "../uploads/laboratorio/";

        // Crear la carpeta si no existe
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        // Obtener la extensión del archivo de forma segura y en minúsculas
        $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));

        // Generar un nombre único y 100% seguro (sin espacios, %, tildes ni símbolos raros)
        $nombreArchivo = "LAB_" . date("YmdHis") . "_" . rand(1000, 9999) . "." . $extension;

        // Mover archivo al servidor
        move_uploaded_file(
            $_FILES["archivo"]["tmp_name"],
            $carpeta . $nombreArchivo
        );

        // Ruta limpia que se guardará en la base de datos
        $rutaArchivo = "uploads/laboratorio/" . $nombreArchivo;
    }

    // Insertar en la tabla 'laboratorios'
    $sql = "INSERT INTO laboratorios(
        id_mascota,
        fecha,
        tipo_examen,
        laboratorio,
        veterinario,
        archivo,
        observaciones
    ) VALUES(?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param(
        "issssss",
        $id_mascota,
        $fecha,
        $tipo_examen,
        $laboratorio,
        $veterinario,
        $rutaArchivo,
        $observaciones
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

            <h2>Registrar Resultado de Laboratorio</h2>

            <div class="seccion-formulario">

                <h3>Información del examen</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Fecha</label>
                        <input
                            type="date"
                            name="fecha"
                            value="<?php echo date("Y-m-d"); ?>"
                            required>
                    </div>

                    <div class="campo">
                        <label>Tipo de examen</label>
                        <input
                            type="text"
                            name="tipo_examen"
                            required>
                    </div>

                    <div class="campo">
                        <label>Laboratorio</label>
                        <input
                            type="text"
                            name="laboratorio">
                    </div>

                    <div class="campo">
                        <label>Veterinario</label>
                        <input
                            type="text"
                            name="veterinario">
                    </div>

                    <div class="campo campo-completo">
                        <label>Archivo (PDF o Imagen)</label>
                        <input
                            type="file"
                            name="archivo"
                            accept=".pdf,.jpg,.jpeg,.png">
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
                    href="laboratorio_ver.php?id=<?php echo $id_mascota; ?>"
                    class="btn-cancelar">
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn-guardar">
                    Guardar Resultado
                </button>

            </div>

        </div>

    </form>

</div>

