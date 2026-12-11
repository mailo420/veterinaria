<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");
require_once("../dompdf/autoload.inc.php");

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("Mascota no encontrada.");
}

$id_mascota = intval($_GET["id"]);

// Consultar propietario y mascota
$sql = "SELECT
mascotas.*,
clientes.nombre AS propietario,
clientes.documento,
clientes.telefono,
clientes.correo,
clientes.direccion
FROM mascotas
INNER JOIN clientes
ON mascotas.id_cliente=clientes.id_cliente
WHERE mascotas.id_mascota=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_mascota);
$stmt->execute();

$mascota = $stmt->get_result()->fetch_assoc();

if (!$mascota) {
    die("Mascota no encontrada");
}

// CONSULTAS
$sql_consultas = "SELECT *
FROM consultas
WHERE id_mascota=?
ORDER BY fecha DESC";
$stmt_c = $conn->prepare($sql_consultas);
$stmt_c->bind_param("i", $id_mascota);
$stmt_c->execute();

$consultas = $stmt_c->get_result();

// VACUNAS
$sql_vacunas = "SELECT *
FROM vacunas
WHERE id_mascota=?
ORDER BY fecha_aplicacion DESC";

$stmt_v = $conn->prepare($sql_vacunas);
$stmt_v->bind_param("i", $id_mascota);
$stmt_v->execute();

$vacunas = $stmt_v->get_result();

// CIRUGÍAS
$sql_cirugias = "SELECT *
FROM cirugias
WHERE id_mascota=?
ORDER BY fecha DESC";

$stmt_ci = $conn->prepare($sql_cirugias);
$stmt_ci->bind_param("i", $id_mascota);
$stmt_ci->execute();

$cirugias = $stmt_ci->get_result();

// MEDICAMENTOS
$sql_medicamentos = "SELECT *
FROM medicamentos
WHERE id_mascota=?
ORDER BY fecha_inicio DESC";

$stmt_m = $conn->prepare($sql_medicamentos);
$stmt_m->bind_param("i", $id_mascota);
$stmt_m->execute();

$medicamentos = $stmt_m->get_result();

// LABORATORIOS
$sql_laboratorios = "SELECT *
FROM laboratorios
WHERE id_mascota=?
ORDER BY fecha DESC";

$stmt_l = $conn->prepare($sql_laboratorios);
$stmt_l->bind_param("i", $id_mascota);
$stmt_l->execute();

$laboratorios = $stmt_l->get_result();
//LABORATORIO
$sql_rad = "SELECT fecha, zona_estudio, centro_imagen, archivo, hallazgos, veterinario 
            FROM radiografias 
            WHERE id_mascota = $id_mascota 
            ORDER BY fecha DESC";
$res_rad = $conn->query($sql_rad);

// Bloque de estilos CSS
$html = '<style>body{
    font-family: DejaVu Sans, sans-serif;
    font-size:11px;
    color:#333;
    margin:20px;
}

.encabezado{
    width:100%;
    border-bottom:3px solid #7A1FA2;
    padding-bottom:10px;
    margin-bottom:20px;
}

.logo{
    float:left;
    width:90px;
}

.titulo{
    text-align:center;
}

.titulo h1{
    color:#7A1FA2;
    margin:0;
    font-size:26px;
}

.titulo h2{
    margin:4px;
    font-size:16px;
    color:#444;
}

.fecha{
    text-align:right;
    font-size:10px;
    color:#777;
}

.clear{
    clear:both;
}

.seccion{
    margin-top:20px;
}

.titulo-seccion{
    background:#7A1FA2;
    color:white;
    padding:8px;
    font-size:14px;
    font-weight:bold;
    text-align: center;
}

.tabla{
    width:100%;
    border-collapse:collapse;
}

.tabla td{
    border:1px solid #d9d9d9;
    padding:8px;
}

.etiqueta{
    width:28%;
    font-weight:bold;
    background:#f4f4f4;
}

.card{
    border:1px solid #d8d8d8;
    margin-top:12px;
    padding:12px;
    border-radius:5px;
}
.consulta{

    border:1px solid #d8d8d8;

    background:#fafafa;

    padding:15px;

    margin-top:15px;

    margin-bottom:20px;

    border-radius:6px;

}

.consulta h3{

    margin:0 0 12px 0;

    color:#1F4E79;

    font-size:16px;

    border-bottom:2px solid #7A1FA2;

    padding-bottom:6px;

}

.tabla{

    width:100%;

    border-collapse:collapse;

}

.tabla td{

    border:1px solid #dcdcdc;

    padding:7px;

    vertical-align:top;

}

.etiqueta{

    background:#f3f3f3;

    font-weight:bold;

    width:20%;

}

.footer{
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    text-align:center;
    font-size:10px;
    color:#777;
}</style>';

// Encabezado
date_default_timezone_set('America/Bogota');
$html .= '
<div class="encabezado">
<table width="100%">
<tr>
<td width="15%"></td>
<td width="70%" style="text-align:center;">
    <h1 style="color:#7A1FA2;margin:0;">LOS CRIOLLOS VET</h1>
    <h2 style="margin:4px 0;">Sistema Integral Veterinario</h2>
    <h3 style="margin:0;">Historia Clínica Veterinaria</h3>
</td>

<td width="15%" style="text-align:right;font-size:11px;vertical-align:top;">
    <strong>Generado</strong><br>
    '.date("d/m/Y").'<br>
    '.date("H:i").'
</td>

</tr>
</table>
<hr>
</div>';

// Información del propietario
$html .= '<div class="seccion"><div class="titulo-seccion">INFORMACIÓN DEL PROPIETARIO</div>
<table class="tabla"><tr><td class="etiqueta">Nombre</td>
<td>' . $mascota["propietario"] . '</td>
</tr><tr><td class="etiqueta">Documento</td><td>' . $mascota["documento"] . '</td>
</tr><tr><td class="etiqueta">Teléfono</td><td>' . $mascota["telefono"] . '</td></tr>
<tr><td class="etiqueta">Correo</td><td>' . $mascota["correo"] . '</td>
</tr><tr><td class="etiqueta">Dirección</td><td>' . $mascota["direccion"] . '</td></tr></table></div>';

// Información del paciente
$html .= '<div class="seccion"><div class="titulo-seccion">INFORMACIÓN DEL PACIENTE</div><table class="tabla">
<tr><td class="etiqueta">Nombre</td><td>' . $mascota["nombre"] . '</td></tr>
<tr><td class="etiqueta">Especie</td><td>' . $mascota["especie"] . '</td></tr>
<tr><td class="etiqueta">Raza</td><td>' . $mascota["raza"] . '</td></tr><tr><td class="etiqueta">Sexo</td>
<td>' . $mascota["sexo"] . '</td></tr><tr><td class="etiqueta">Color</td><td>' . $mascota["color"] . '</td>
</tr><tr><td class="etiqueta">Peso</td><td>' . $mascota["peso"] . ' Kg</td></tr>
<tr><td class="etiqueta">Estado</td><td>' . $mascota["estado"] . '</td></tr></table></div>';

// Sección de consultas al HTML
$html .= '<div class="seccion">
<div class="titulo-seccion">
CONSULTAS MÉDICAS
</div>';

if ($consultas->num_rows > 0) {
    $numero = 1;
    while ($consulta = $consultas->fetch_assoc()) {
        $html .= '
        <div class="consulta">
        <h3>Consulta #' . $numero . '</h3>
        <table class="tabla">
        <tr>

            <td class="etiqueta">Fecha</td>
            <td>' . date("d/m/Y", strtotime($consulta["fecha"])) . '</td>
            <td class="etiqueta">Hora</td>
            <td>' . $consulta["hora"] . '</td>
        </tr>

        <tr>
            <td class="etiqueta">Veterinario</td>
            <td colspan="3">' . $consulta["veterinario"] . '</td>
        </tr>

        <tr>
            <td class="etiqueta">Motivo de consulta</td>
            <td colspan="3">' . nl2br(htmlspecialchars($consulta["motivo"])) . '</td>
        </tr>

        <tr>
            <td class="etiqueta">Diagnóstico</td>
            <td colspan="3">' . nl2br(htmlspecialchars($consulta["diagnostico"])) . '</td>
        </tr>

        <tr>
            <td class="etiqueta">Tratamiento</td>
            <td colspan="3">' . nl2br(htmlspecialchars($consulta["tratamiento"])) . '</td>
        </tr>

        <tr>
            <td class="etiqueta">Observaciones</td>
            <td colspan="3">' . nl2br(htmlspecialchars($consulta["observaciones"])) . '</td>
        </tr>
        </table>

        <br>
        <table class="tabla">
        <tr>
            <td class="etiqueta">Peso</td>
            <td>' . $consulta["peso"] . ' Kg</td>
            <td class="etiqueta">Temperatura</td>
            <td>' . $consulta["temperatura"] . ' °C</td>
        </tr>

        <tr>
            <td class="etiqueta">Frecuencia cardíaca</td>
            <td>' . $consulta["frecuencia_cardiaca"] . ' lpm</td>
            <td class="etiqueta">Frecuencia respiratoria</td>
            <td>' . $consulta["frecuencia_respiratoria"] . ' rpm</td>
        </tr>

        <tr>
            <td class="etiqueta">Próxima cita</td>
            <td colspan="3">' . $consulta["proxima_cita"] . '</td>
        </tr>
        </table>
        </div>';

        $numero++;
    }
} else {

    $html .= '
    <div class="card">
    No existen consultas registradas.
    </div>';
}

$html .= '</div>';

// Sección de vacunas al HTML
$html .= '
<div class="seccion">
<div class="titulo-seccion">
VACUNAS
</div>';

if ($vacunas->num_rows > 0) {

    $numero = 1;
    while ($vacuna = $vacunas->fetch_assoc()) {
        $html .= '
        <div class="consulta">
        <h3>Vacuna #' . $numero . '</h3>
        <table class="tabla">
            <tr>
                <td class="etiqueta">Fecha</td>
                <td>' . date("d/m/Y", strtotime($vacuna["fecha_aplicacion"])) . '</td>
                <td class="etiqueta">Próxima dosis</td>
                <td>' . (!empty($vacuna["proxima_dosis"]) ? date("d/m/Y", strtotime($vacuna["proxima_dosis"])) : "No registrada") . '</td>
            </tr>
            <tr>
                <td class="etiqueta">Vacuna</td>
                <td colspan="3">' . htmlspecialchars($vacuna["nombre_vacuna"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Lote</td>
                <td>' . $vacuna["lote"] . '</td>
                <td class="etiqueta">Veterinario</td>
                <td>' . $vacuna["veterinario"] . '</td>
            </tr>
            
            <tr>
                <td class="etiqueta">Observaciones</td>
                <td colspan="3">' . nl2br(htmlspecialchars($vacuna["observaciones"])) . '</td>
            </tr>
        </table>
        </div>
        ';
        $numero++;
    }
} else {
    $html .= '
    <div class="card">
    No existen vacunas registradas.
    </div>
    ';
}
$html .= '
</div>';


// Sección de cirugías al HTML
$html .= '
<div class="seccion">
<div class="titulo-seccion">
CIRUGÍAS
</div>';

if ($cirugias->num_rows > 0) {
    $numero = 1;

    while ($cirugia = $cirugias->fetch_assoc()) {
        $html .= '
        <div class="consulta">
        <h3>Cirugía #' . $numero . '</h3>
        <table class="tabla">

            <tr>
                <td class="etiqueta">Fecha</td>
                <td>' . date("d/m/Y", strtotime($cirugia["fecha"])) . '</td>
                <td class="etiqueta">Control</td>
                <td>' . (!empty($cirugia["fecha_control"]) ? date("d/m/Y", strtotime($cirugia["fecha_control"])) : "No registrado") . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Tipo de cirugía</td>
                <td colspan="3">' . htmlspecialchars($cirugia["tipo_cirugia"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Diagnóstico</td>
                <td colspan="3">' . nl2br(htmlspecialchars($cirugia["diagnostico"])) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Procedimiento realizado</td>
                <td colspan="3">' . nl2br(htmlspecialchars($cirugia["procedimiento"])) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Anestesia</td>
                <td>' . htmlspecialchars($cirugia["anestesia"]) . '</td>
                <td class="etiqueta">Cirujano</td>
                <td>' . htmlspecialchars($cirugia["cirujano"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Observaciones</td>
                <td colspan="3">' . nl2br(htmlspecialchars($cirugia["observaciones"])) . '</td>
            </tr>
        </table>
        </div>        ';
        $numero++;
    }
} else {
    $html .= '
    <div class="card">
        No existen cirugías registradas.
    </div>
    ';
}
$html .= '
</div>';

// Sección de medicamentos al HTML
$html .= '
<div class="seccion">
<div class="titulo-seccion">
MEDICAMENTOS
</div>';

if ($medicamentos->num_rows > 0) {
    $numero = 1;

    while ($medicamento = $medicamentos->fetch_assoc()) {

        $html .= '
        <div class="consulta">
        <h3>Medicamento #' . $numero . '</h3>
        <table class="tabla">
            <tr>
                <td class="etiqueta">Fecha de inicio</td>
                <td>' . (!empty($medicamento["fecha_inicio"]) ? date("d/m/Y", strtotime($medicamento["fecha_inicio"])) : "No registrada") . '</td>
                <td class="etiqueta">Fecha de fin</td>
                <td>' . (!empty($medicamento["fecha_fin"]) ? date("d/m/Y", strtotime($medicamento["fecha_fin"])) : "No registrada") . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Medicamento</td>
                <td colspan="3">' . htmlspecialchars($medicamento["nombre_medicamento"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Dosis</td>
                <td>' . htmlspecialchars($medicamento["dosis"]) . '</td>
                <td class="etiqueta">Frecuencia</td>
                <td>' . htmlspecialchars($medicamento["frecuencia"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Duración</td>
                <td>' . htmlspecialchars($medicamento["duracion_tratamiento"]) . '</td>
                <td class="etiqueta">Vía de administración</td>
                <td>' . htmlspecialchars($medicamento["via_administracion"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Veterinario</td>
                <td colspan="3">' . htmlspecialchars($medicamento["veterinario"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Observaciones</td>
                <td colspan="3">' . nl2br(htmlspecialchars($medicamento["observaciones"])) . '</td>
            </tr>
        </table>
        </div>   ';
        $numero++;
    }
} else {
    $html .= '
    <div class="card">
        No existen medicamentos registrados.
    </div>    ';
}

$html .= '
</div>';


// Sección de laboratorios al HTML
$html .= '
<div class="seccion">
<div class="titulo-seccion">
RESULTADOS DE LABORATORIO
</div>';
if ($laboratorios->num_rows > 0) {
    $numero = 1;
    while ($laboratorio = $laboratorios->fetch_assoc()) {
        $nombreArchivo = "";
        if (!empty($laboratorio["archivo"])) {
            $nombreArchivo = basename($laboratorio["archivo"]);
        } else {
            $nombreArchivo = "No adjunto";
        }
        $html .= '
        <div class="consulta">
        <h3>Resultado #' . $numero . '</h3>
        <table class="tabla">

            <tr>
                <td class="etiqueta">Fecha</td>
                <td>' . date("d/m/Y", strtotime($laboratorio["fecha"])) . '</td>
                <td class="etiqueta">Veterinario</td>
                <td>' . htmlspecialchars($laboratorio["veterinario"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Tipo de examen</td>
                <td colspan="3">' . htmlspecialchars($laboratorio["tipo_examen"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Laboratorio</td>
                <td colspan="3">' . htmlspecialchars($laboratorio["laboratorio"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Archivo adjunto</td>
                <td colspan="3">' . $nombreArchivo . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Observaciones</td>
                <td colspan="3">' . nl2br(htmlspecialchars($laboratorio["observaciones"])) . '</td>
            </tr>
        </table>
        </div>
        ';
        $numero++;
    }
} else {
    $html .= '
    <div class="card">
        No existen resultados de laboratorio registrados.
    </div>
    ';
}


// Sección de radiografías al HTML
// Sección de radiografías al HTML
$html .= '
<div class="seccion">
<div class="titulo-seccion">
RADIOGRAFÍAS E IMAGENOLOGÍA
</div>';

if ($res_rad && $res_rad->num_rows > 0) {
    $numero_rad = 1;
    while ($rad = $res_rad->fetch_assoc()) {
        $nombreArchivoRad = !empty($rad["archivo"]) ? basename($rad["archivo"]) : "No adjunto";

        $html .= '
        <div class="consulta">
        <h3>Estudio #' . $numero_rad . '</h3>
        <table class="tabla">

            <tr>
                <td class="etiqueta">Fecha</td>
                <td>' . date("d/m/Y", strtotime($rad["fecha"])) . '</td>
                <td class="etiqueta">Veterinario</td>
                <td>' . htmlspecialchars($rad["veterinario"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Zona / Estudio</td>
                <td colspan="3">' . htmlspecialchars($rad["zona_estudio"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Centro radiológico</td>
                <td colspan="3">' . htmlspecialchars($rad["centro_imagen"]) . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Archivo adjunto</td>
                <td colspan="3">' . $nombreArchivoRad . '</td>
            </tr>

            <tr>
                <td class="etiqueta">Hallazgos</td>
                <td colspan="3">' . nl2br(htmlspecialchars($rad["hallazgos"])) . '</td>
            </tr>
        </table>
        </div>
        ';
        $numero_rad++;
    }
} else {
    $html .= '
    <div class="card">
        No existen estudios radiográficos registrados.
    </div>
    ';
}

$html .= '
</div>';

// Firmas y notas institucionales
$html .= '<br><br><br>';
$html .= '
<hr style="margin-top:40px;">
<table width="100%" style="margin-top:50px;">
<tr>
<td width="45%" align="center">

_________________________________<br>
<b>Firma del Médico Veterinario</b><br><br>

Nombre: ________________________<br>

MVZ No.: _______________________

</td>

<td width="10%"></td>

<td width="45%" align="center">

_________________________________<br>
<b>Firma del Propietario</b><br><br>

Nombre: '.$mascota["propietario"].'

</td>

</tr>

</table>

';

// Nota institucional agregada debajo de las firmas
$html .= '<div style="margin-top:40px;
font-size:10px;
color:#666;
text-align:center;">

Este documento corresponde a la Historia Clínica Veterinaria generada por el Sistema Integral Veterinario <b>SIGVET</b> de <b>Los Criollos Vet</b>.<br>

La información aquí consignada es confidencial y pertenece exclusivamente al paciente y su propietario.</div>';

// Generar el PDF con Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->setIsHtml5ParserEnabled(true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Numeración de páginas
$canvas = $dompdf->getCanvas();

$canvas->page_text(
    520,
    810,
    "Página {PAGE_NUM} de {PAGE_COUNT}",
    null,
    9,
    array(0,0,0)
);

$dompdf->stream(
    "Historia_Clinica_" . $mascota["nombre"] . ".pdf",
    ["Attachment" => false]
);