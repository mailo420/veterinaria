<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");
include("generar_alertas.php");
include("generar_alertas_spa.php");
include("alertas_vacunas.php");
include("alertas_inventario.php");
include("alertas_cirugias.php");

date_default_timezone_set("America/Bogota");

/* =========================================================
   MARCAR UNA ALERTA COMO LEÍDA
   ========================================================= */
if (isset($_GET["leer"]) && is_numeric($_GET["leer"])) {
    $id_alerta = intval($_GET["leer"]);

    $stmt_leer = $conn->prepare("UPDATE alertas SET leida = 1 WHERE id_alerta = ?");
    $stmt_leer->bind_param("i", $id_alerta);
    $stmt_leer->execute();
    $stmt_leer->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

/* =========================================================
   ELIMINAR UNA ALERTA
   ========================================================= */
if (isset($_GET["eliminar"]) && is_numeric($_GET["eliminar"])) {
    $id_alerta_eliminar = intval($_GET["eliminar"]);

    $stmt_eliminar = $conn->prepare("DELETE FROM alertas WHERE id_alerta = ?");
    $stmt_eliminar->bind_param("i", $id_alerta_eliminar);
    $stmt_eliminar->execute();
    $stmt_eliminar->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

/* =========================================================
   MARCAR TODAS COMO LEÍDAS
   ========================================================= */
if (isset($_POST["marcar_todas"])) {
    $conn->query("UPDATE alertas SET leida = 1 WHERE leida = 0");

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

/* =========================================================
   FILTRO
   ========================================================= */
$filtro = isset($_GET["filtro"]) ? trim($_GET["filtro"]) : "todas";

$condicion = "";
$parametro = "";
$tipo_parametro = "";

if ($filtro == "sin_leer") {
    $condicion = "WHERE leida = 0";
} elseif ($filtro == "alta") {
    $condicion = "WHERE prioridad = ?";
    $parametro = "Alta";
    $tipo_parametro = "s";
} elseif ($filtro == "media") {
    $condicion = "WHERE prioridad = ?";
    $parametro = "Media";
    $tipo_parametro = "s";
} elseif ($filtro == "baja") {
    $condicion = "WHERE prioridad = ?";
    $parametro = "Baja";
    $tipo_parametro = "s";
}

/* =========================================================
   CONTADORES
   ========================================================= */
$resultado_contadores = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN leida = 0 THEN 1 ELSE 0 END) AS sin_leer,
        SUM(CASE WHEN prioridad = 'Alta' THEN 1 ELSE 0 END) AS alta,
        SUM(CASE WHEN prioridad = 'Media' THEN 1 ELSE 0 END) AS media
    FROM alertas
");

$contadores = $resultado_contadores->fetch_assoc();

$total_alertas = intval($contadores["total"] ?? 0);
$sin_leer = intval($contadores["sin_leer"] ?? 0);
$prioridad_alta = intval($contadores["alta"] ?? 0);
$prioridad_media = intval($contadores["media"] ?? 0);

/* =========================================================
   CONSULTAR ALERTAS
   ========================================================= */
$sql = "
    SELECT
        id_alerta,
        modulo,
        tipo,
        prioridad,
        titulo,
        mensaje,
        id_mascota,
        id_producto,
        id_consulta,
        id_bano,
        id_vacuna,
        fecha_evento,
        leida,
        fecha_generada
    FROM alertas
    $condicion
    ORDER BY leida ASC, fecha_generada DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

if ($parametro != "") {
    $stmt->bind_param($tipo_parametro, $parametro);
}

$stmt->execute();
$resultado = $stmt->get_result();

$alertas = [];

while ($alerta = $resultado->fetch_assoc()) {
    $alertas[] = $alerta;
}

$stmt->close();

/* =========================================================
   FUNCIONES AUXILIARES
   ========================================================= */
function iconoModulo($modulo)
{
    return "";
}

function clasePrioridad($prioridad)
{
    $prioridad = strtolower(trim($prioridad));

    if ($prioridad == "alta") {
        return "prioridad-alta";
    }

    if ($prioridad == "media") {
        return "prioridad-media";
    }

    return "prioridad-baja";
}

function tiempoTranscurrido($fecha)
{
    $ahora = new DateTime();
    $fecha_alerta = new DateTime($fecha);

    $diferencia = $ahora->getTimestamp() - $fecha_alerta->getTimestamp();

    if ($diferencia < 60) {
        return "Hace unos segundos";
    }

    if ($diferencia < 3600) {
        $minutos = floor($diferencia / 60);
        return "Hace " . $minutos . " " . ($minutos == 1 ? "minuto" : "minutos");
    }

    if ($diferencia < 86400) {
        $horas = floor($diferencia / 3600);
        return "Hace " . $horas . " " . ($horas == 1 ? "hora" : "horas");
    }

    $dias = floor($diferencia / 86400);

    if ($dias == 1) {
        return "Ayer";
    }

    return "Hace " . $dias . " días";
}

/* =========================================================
   HEADER Y SIDEBAR
   ========================================================= */
include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <div class="alertas-contenedor">

        <!-- ENCABEZADO -->
        <div class="alertas-encabezado">
            <div>
                <h1>Alertas</h1>
                <p>Notificaciones y avisos del sistema</p>
            </div>

            <?php if ($sin_leer > 0): ?>
                <form method="POST">
                    <button type="submit" name="marcar_todas" class="btn-marcar-todas">
                        Marcar todas como leídas
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- RESUMEN -->
        <div class="alertas-resumen">

            <div class="alerta-resumen-card">
                <div class="resumen-superior">
                    <div class="resumen-icono icono-sin-leer"></div>
                    <div>
                        <div class="resumen-numero">
                            <?php echo $sin_leer; ?>
                        </div>
                        <div class="resumen-label">
                            Alertas sin leer
                        </div>
                    </div>
                </div>
            </div>

            <div class="alerta-resumen-card">
                <div class="resumen-superior">
                    <div class="resumen-icono icono-alta"></div>
                    <div>
                        <div class="resumen-numero">
                            <?php echo $prioridad_alta; ?>
                        </div>
                        <div class="resumen-label">
                            Prioridad Alta
                        </div>
                    </div>
                </div>
            </div>

            <div class="alerta-resumen-card">
                <div class="resumen-superior">
                    <div class="resumen-icono icono-media"></div>
                    <div>
                        <div class="resumen-numero">
                            <?php echo $prioridad_media; ?>
                        </div>
                        <div class="resumen-label">
                            Prioridad Media
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- FILTROS -->
        <div class="alertas-filtros">
            <a href="alertas.php" class="filtro-alerta <?php echo $filtro == "todas" ? "activo" : ""; ?>">
                Todas
            </a>
            <a href="alertas.php?filtro=sin_leer" class="filtro-alerta <?php echo $filtro == "sin_leer" ? "activo" : ""; ?>">
                Sin leer
            </a>
            <a href="alertas.php?filtro=alta" class="filtro-alerta <?php echo $filtro == "alta" ? "activo" : ""; ?>">
                Alta
            </a>
            <a href="alertas.php?filtro=media" class="filtro-alerta <?php echo $filtro == "media" ? "activo" : ""; ?>">
                Media
            </a>
            <a href="alertas.php?filtro=baja" class="filtro-alerta <?php echo $filtro == "baja" ? "activo" : ""; ?>">
                Baja
            </a>
        </div>

        <!-- LISTA -->
        <div class="lista-alertas">
            <?php if (count($alertas) > 0): ?>
                <?php foreach ($alertas as $alerta): ?>
                    <?php
                    $clase_prioridad = clasePrioridad($alerta["prioridad"]);
                    $clase_no_leida = $alerta["leida"] == 0 ? "no-leida" : "";
                    ?>

                    <div class="alerta-item <?php echo $clase_prioridad . " " . $clase_no_leida; ?>">
                        <div class="alerta-punto"></div>

                        <div class="alerta-icono">
                            <?php echo iconoModulo($alerta["modulo"]); ?>
                        </div>

                        <div class="alerta-contenido">
                            <div class="alerta-linea-superior">
                                <span class="alerta-modulo">
                                    <?php echo htmlspecialchars($alerta["modulo"]); ?>
                                </span>

                                <span class="alerta-prioridad">
                                    Prioridad <?php echo htmlspecialchars($alerta["prioridad"]); ?>
                                </span>

                                <span class="alerta-fecha">
                                    <?php echo tiempoTranscurrido($alerta["fecha_generada"]); ?>
                                </span>
                            </div>

                            <div class="alerta-titulo">
                                <?php echo htmlspecialchars($alerta["titulo"]); ?>
                            </div>

                            <div class="alerta-mensaje">
                                <?php echo htmlspecialchars($alerta["mensaje"]); ?>
                            </div>
                        </div>

                        <!-- ACCIONES (Eliminar y Ver) -->
                        <div class="alerta-acciones">
                            <a href="alertas.php?eliminar=<?php echo $alerta["id_alerta"]; ?>" 
                               class="btn-eliminar" 
                               onclick="return confirm('¿Estás seguro de que deseas eliminar esta alerta?');">
                               Eliminar
                            </a>

                            <?php if ($alerta["leida"] == 0): ?>
                                <a href="alertas.php?leer=<?php echo $alerta["id_alerta"]; ?>" class="btn-ver-alerta">
                                    Ver
                                </a>
                            <?php else: ?>
                                <span style="font-size:11px; color:#9ca3af; padding:5px 8px;">
                                    Leída
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="sin-alertas">
                    <h3>No hay alertas</h3>
                    <p>No existen notificaciones para el filtro seleccionado.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<link rel="stylesheet" href="../assets/css/alertas.css">
