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


/* ==========================================
   ZONA HORARIA
========================================== */

date_default_timezone_set("America/Bogota");


/* ==========================================
   FILTROS
========================================== */

$buscar = isset($_GET["buscar"])
    ? trim($_GET["buscar"])
    : "";

$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "todos";


/* ==========================================
   FECHAS
========================================== */

$fecha_inicio = "";
$fecha_fin = date("Y-m-d");


if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");

} elseif ($periodo == "semana") {

    $fecha_inicio = date(
        "Y-m-d",
        strtotime("-6 days")
    );

} elseif ($periodo == "mes") {

    $fecha_inicio = date("Y-m-01");

}


/* ==========================================
   NOMBRE DEL PERÍODO
========================================== */

if ($periodo == "hoy") {

    $nombre_periodo = "Hoy";

} elseif ($periodo == "semana") {

    $nombre_periodo = "Últimos 7 días";

} elseif ($periodo == "mes") {

    $nombre_periodo = "Este mes";

} else {

    $nombre_periodo = "Todos los registros";

}


/* ==========================================
   CONSULTA DE CLIENTES
========================================== */

$condiciones = [];
$parametros = [];
$tipos = "";


/* BÚSQUEDA */

if ($buscar != "") {

    $condiciones[] = "
        (
            nombre LIKE ?
            OR documento LIKE ?
            OR telefono LIKE ?
            OR correo LIKE ?
        )
    ";

    $texto = "%" . $buscar . "%";

    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;

    $tipos .= "ssss";
}


/* PERÍODO */

if ($periodo != "todos") {

    $condiciones[] = "
        DATE(fecha_registro)
        BETWEEN ? AND ?
    ";

    $parametros[] = $fecha_inicio;
    $parametros[] = $fecha_fin;

    $tipos .= "ss";
}


/* CONSTRUIR SQL */

$sql = "
    SELECT
        id_cliente,
        nombre,
        documento,
        telefono,
        correo,
        direccion,
        estado,
        fecha_registro
    FROM clientes
";


if (count($condiciones) > 0) {

    $sql .= " WHERE " .
        implode(" AND ", $condiciones);

}


$sql .= "
    ORDER BY fecha_registro DESC
";


/* ==========================================
   PREPARED STATEMENT
========================================== */

$stmt = $conn->prepare($sql);


if (!$stmt) {

    die(
        "Error al preparar la consulta: "
        . $conn->error
    );

}


if (count($parametros) > 0) {

    $stmt->bind_param(
        $tipos,
        ...$parametros
    );

}


$stmt->execute();

$resultado = $stmt->get_result();


/* ==========================================
   ESTADÍSTICAS DEL REPORTE
========================================== */

$total = $resultado->num_rows;

$activos = 0;
$inactivos = 0;


/*
   Guardamos los clientes para poder recorrer
   el resultado más de una vez.
*/

$clientes = [];

while ($cliente = $resultado->fetch_assoc()) {

    $clientes[] = $cliente;

    if (
        strtolower(
            trim($cliente["estado"])
        ) == "activo"
    ) {

        $activos++;

    } else {

        $inactivos++;

    }

}


/* ==========================================
   HTML DEL PDF
========================================== */

$html = '

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<style>

@page {

    margin: 35px 35px 45px 35px;

}

body {

    font-family: DejaVu Sans, sans-serif;

    font-size: 10px;

    color: #222;

}

.encabezado {

    width: 100%;

    border-bottom: 2px solid #7A1FA2;

    padding-bottom: 10px;

    margin-bottom: 18px;

}

.titulo {

    color: #7A1FA2;

    font-size: 21px;

    font-weight: bold;

    margin: 0;

}

.subtitulo {

    font-size: 13px;

    margin-top: 4px;

    color: #333;

}

.fecha {

    font-size: 9px;

    color: #555;

}

.seccion {

    background-color: #7A1FA2;

    color: white;

    padding: 7px;

    font-size: 12px;

    font-weight: bold;

    margin-top: 15px;

    margin-bottom: 8px;

}

.resumen {

    width: 100%;

    border-collapse: collapse;

    margin-bottom: 15px;

}

.resumen td {

    border: 1px solid #ddd;

    padding: 8px;

    text-align: center;

}

.resumen-titulo {

    font-size: 9px;

    color: #666;

}

.resumen-numero {

    font-size: 17px;

    font-weight: bold;

    color: #7A1FA2;

}

.tabla {

    width: 100%;

    border-collapse: collapse;

    margin-top: 8px;

}

.tabla th {

    background-color: #7A1FA2;

    color: white;

    padding: 6px;

    border: 1px solid #6b188f;

    font-size: 8px;

}

.tabla td {

    padding: 5px;

    border: 1px solid #ddd;

    font-size: 8px;

}

.tabla tr:nth-child(even) {

    background-color: #f7f7f7;

}

.estado-activo {

    color: #166534;

    font-weight: bold;

}

.estado-inactivo {

    color: #991b1b;

    font-weight: bold;

}

.filtros {

    background-color: #f4f6f9;

    border: 1px solid #ddd;

    padding: 8px;

    margin-bottom: 12px;

}

.filtros strong {

    color: #1F4E79;

}

.sin-registros {

    text-align: center;

    padding: 20px;

    color: #777;

}

.pie {

    position: fixed;

    bottom: -25px;

    left: 0;

    right: 0;

    text-align: center;

    font-size: 8px;

    color: #777;

}

</style>

</head>

<body>


<!-- ==========================================
     ENCABEZADO
========================================== -->

<div class="encabezado">

<table width="100%">

<tr>

<td width="65%">

<div class="titulo">
LOS CRIOLLOS VET
</div>

<div class="subtitulo">
Sistema Integral Veterinario
</div>

<div class="subtitulo">
Reporte de Clientes
</div>

</td>


<td width="35%" style="text-align:right;">

<div class="fecha">

<strong>Generado:</strong><br>

'.date("d/m/Y").'<br>

'.date("H:i").'

</div>

</td>

</tr>

</table>

</div>


<!-- ==========================================
     FILTROS
========================================== -->

<div class="filtros">

<strong>Período:</strong>
'.htmlspecialchars($nombre_periodo).'

<br>

<strong>Fecha de generación:</strong>
'.date("d/m/Y H:i").'

';


if ($buscar != "") {

    $html .= '

    <br>

    <strong>Búsqueda:</strong>
    '.htmlspecialchars($buscar).'

    ';

}


$html .= '

</div>


<!-- ==========================================
     RESUMEN
========================================== -->

<div class="seccion">

RESUMEN DEL REPORTE

</div>


<table class="resumen">

<tr>

<td width="33%">

<div class="resumen-titulo">
CLIENTES ENCONTRADOS
</div>

<div class="resumen-numero">
'.$total.'
</div>

</td>


<td width="33%">

<div class="resumen-titulo">
CLIENTES ACTIVOS
</div>

<div
    class="resumen-numero"
    style="color:#16a34a;"
>
'.$activos.'
</div>

</td>


<td width="33%">

<div class="resumen-titulo">
CLIENTES INACTIVOS
</div>

<div
    class="resumen-numero"
    style="color:#dc2626;"
>
'.$inactivos.'
</div>

</td>

</tr>

</table>


<!-- ==========================================
     TABLA DE CLIENTES
========================================== -->

<div class="seccion">

DETALLE DE CLIENTES

</div>
';


if ($total > 0) {

    $html .= '

    <table class="tabla">

    <thead>

    <tr>

     

        <th width="16%">
            NOMBRE
        </th>

        <th width="12%">
            DOCUMENTO
        </th>

        <th width="12%">
            TELÉFONO
        </th>

        <th width="17%">
            CORREO
        </th>

        <th width="15%">
            DIRECCIÓN
        </th>

        <th width="10%">
            ESTADO
        </th>

        <th width="13%">
            FECHA REGISTRO
        </th>

    </tr>

    </thead>

    <tbody>

    ';


    foreach ($clientes as $cliente) {

        $estado = trim(
            $cliente["estado"]
        );


        $clase_estado =
            strtolower($estado) == "activo"
            ? "estado-activo"
            : "estado-inactivo";


        $fecha = "";

        if (
            !empty(
                $cliente["fecha_registro"]
            )
        ) {

            $fecha = date(
                "d/m/Y",
                strtotime(
                    $cliente["fecha_registro"]
                )
            );

        }


        $html .= '

        <tr>


            <td>
                '.htmlspecialchars(
                    $cliente["nombre"]
                ).'
            </td>

            <td>
                '.htmlspecialchars(
                    $cliente["documento"]
                ).'
            </td>

            <td>
                '.htmlspecialchars(
                    $cliente["telefono"]
                ).'
            </td>

            <td>
                '.htmlspecialchars(
                    $cliente["correo"]
                ).'
            </td>

            <td>
                '.htmlspecialchars(
                    $cliente["direccion"]
                ).'
            </td>

            <td
                class="'.$clase_estado.'"
                style="text-align:center;"
            >
                '.htmlspecialchars(
                    $estado
                ).'
            </td>

            <td style="text-align:center;">
                '.$fecha.'
            </td>

        </tr>

        ';

    }


    $html .= '

    </tbody>

    </table>

    ';

} else {

    $html .= '

    <div class="sin-registros">

        No se encontraron clientes
        con los filtros seleccionados.

    </div>

    ';

}


/* ==========================================
   PIE
========================================== */

$html .= '

<div class="pie">

Los Criollos Vet -
Sistema Integral Veterinario -
Reporte de Clientes

</div>


</body>

</html>

';


/* ==========================================
   GENERAR PDF
========================================== */

$options = new Options();

$options->set(
    "isRemoteEnabled",
    true
);

$options->setIsHtml5ParserEnabled(true);


$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper(
    "A4",
    "landscape"
);

$dompdf->render();


/* ==========================================
   MOSTRAR PDF
========================================== */

$dompdf->stream(

    "Reporte_Clientes_"
    .date("Y-m-d")
    .".pdf",

    [
        "Attachment" => false
    ]

);

?>