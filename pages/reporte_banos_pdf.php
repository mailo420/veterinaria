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


// =====================================================
// ZONA HORARIA
// =====================================================

date_default_timezone_set('America/Bogota');


// =====================================================
// PERÍODO
// =====================================================

$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "hoy";

$fecha_inicio = date("Y-m-d");
$fecha_fin = date("Y-m-d");


// =====================================================
// HOY
// =====================================================

if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");
    $fecha_fin = date("Y-m-d");
}


// =====================================================
// SEMANA
// =====================================================

elseif ($periodo == "semana") {

    $fecha_inicio = date(
        "Y-m-d",
        strtotime("monday this week")
    );

    $fecha_fin = date(
        "Y-m-d",
        strtotime("sunday this week")
    );
}


// =====================================================
// MES
// =====================================================

elseif ($periodo == "mes") {

    $fecha_inicio = date("Y-m-01");
    $fecha_fin = date("Y-m-t");
}


// =====================================================
// PERSONALIZADO
// =====================================================

elseif ($periodo == "personalizado") {

    if (
        isset($_GET["fecha_inicio"]) &&
        isset($_GET["fecha_fin"]) &&
        !empty($_GET["fecha_inicio"]) &&
        !empty($_GET["fecha_fin"])
    ) {

        $fecha_inicio = $_GET["fecha_inicio"];
        $fecha_fin = $_GET["fecha_fin"];
    } 
}


// =====================================================
// RESUMEN
// =====================================================

$sql_resumen = "SELECT

    COUNT(*) AS total_banos,

    COALESCE(SUM(precio), 0) AS ingresos,

    SUM(
        CASE
            WHEN estado = 'Pendiente'
            THEN 1
            ELSE 0
        END
    ) AS pendientes,

    SUM(
        CASE
            WHEN estado = 'En proceso'
            THEN 1
            ELSE 0
        END
    ) AS en_proceso,

    SUM(
        CASE
            WHEN estado = 'Finalizado'
            THEN 1
            ELSE 0
        END
    ) AS finalizados

FROM banos

WHERE fecha BETWEEN ? AND ?";


$stmt_resumen = $conn->prepare($sql_resumen);

if ($stmt_resumen === false) {

    die("Error en resumen: "
        . $conn->error);
}

$stmt_resumen->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_resumen->execute();

$resumen = $stmt_resumen
    ->get_result()
    ->fetch_assoc();


// =====================================================
// CONSULTA DE BAÑOS
// =====================================================

$sql_banos = "SELECT

    b.id_bano,
    b.id_mascota,
    b.fecha,
    b.hora,
    b.servicio,
    b.precio,
    b.descripcion,
    b.estado,

    b.mascota_manual,
    b.propietario_manual,
    b.telefono_manual,

    m.nombre AS nombre_mascota,
    c.nombre AS nombre_propietario,
    c.telefono AS telefono_propietario

FROM banos b

LEFT JOIN mascotas m
    ON b.id_mascota = m.id_mascota

LEFT JOIN clientes c
    ON m.id_cliente = c.id_cliente

WHERE b.fecha BETWEEN ? AND ?

ORDER BY
    b.fecha DESC,
    b.hora DESC";


$stmt_banos = $conn->prepare($sql_banos);

if ($stmt_banos === false) {

    die("Error en consulta de baños: "
        . $conn->error);
}

$stmt_banos->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_banos->execute();

$banos = $stmt_banos->get_result();


// =====================================================
// HTML DEL PDF
// =====================================================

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

    color: #333;

}

.encabezado {

    text-align: center;

    border-bottom: 3px solid #7A1FA2;

    padding-bottom: 10px;

    margin-bottom: 15px;

}

.titulo {

    color: #7A1FA2;

    font-size: 20px;

    font-weight: bold;

    margin: 0;

}

.subtitulo {

    color: #444;

    font-size: 12px;

    margin-top: 4px;

}

.info {

    width: 100%;

    margin-bottom: 15px;

}

.info td {

    padding: 4px;

}

.seccion {

    background-color: #7A1FA2;

    color: white;

    font-size: 12px;

    font-weight: bold;

    padding: 7px;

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

.resumen .numero {

    font-size: 16px;

    font-weight: bold;

    color: #7A1FA2;

}

.tabla {

    width: 100%;

    border-collapse: collapse;

    margin-top: 8px;

}

.tabla th {

    background-color: #1F4E79;

    color: white;

    padding: 6px;

    font-size: 8px;

    text-align: center;

}

.tabla td {

    border: 1px solid #ddd;

    padding: 5px;

    font-size: 8px;

}

.tabla tr:nth-child(even) {

    background-color: #f5f5f5;

}

.estado {

    font-weight: bold;

}

.pendiente {

    color: #b45309;

}

.proceso {

    color: #1d4ed8;

}

.finalizado {

    color: #15803d;

}

.ingresos {

    background-color: #f5eef8;

    border: 1px solid #7A1FA2;

    text-align: center;

    padding: 10px;

    margin-top: 10px;

}

.ingresos-titulo {

    font-size: 10px;

    color: #666;

}

.ingresos-valor {

    font-size: 18px;

    color: #7A1FA2;

    font-weight: bold;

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


<div class="encabezado">

    <div class="titulo">
        LOS CRIOLLOS VET
    </div>

    <div class="subtitulo">
        Sistema Integral Veterinario SIGVET
    </div>

    <div class="subtitulo">
        Reporte de Baños SPA
    </div>

</div>


<table class="info">

<tr>

<td width="50%">

<strong>Período:</strong>

';

$html .= date(
    "d/m/Y",
    strtotime($fecha_inicio)
);

$html .= '

al

';

$html .= date(
    "d/m/Y",
    strtotime($fecha_fin)
);

$html .= '

</td>


<td width="50%" style="text-align:right;">

<strong>Generado:</strong>

';

$html .= date("d/m/Y H:i");

$html .= '

</td>

</tr>

</table>


<div class="seccion">

RESUMEN DEL PERÍODO

</div>


<table class="resumen">

<tr>

<td>

<div>BAÑOS REGISTRADOS</div>

<div class="numero">

';

$html .= $resumen["total_banos"];

$html .= '

</div>

</td>


<td>

<div>PENDIENTES</div>

<div class="numero">

';

$html .= $resumen["pendientes"];

$html .= '

</div>

</td>


<td>

<div>EN PROCESO</div>

<div class="numero">

';

$html .= $resumen["en_proceso"];

$html .= '

</div>

</td>


<td>

<div>FINALIZADOS</div>

<div class="numero">

';

$html .= $resumen["finalizados"];

$html .= '

</div>

</td>

</tr>

</table>


<div class="ingresos">

<div class="ingresos-titulo">

INGRESOS GENERADOS POR BAÑOS SPA

</div>

<div class="ingresos-valor">

$ ';

$html .= number_format(
    $resumen["ingresos"],
    0,
    ",",
    "."
);

$html .= '

</div>

</div>


<div class="seccion">

DETALLE DE BAÑOS SPA

</div>


<table class="tabla">

<thead>

<tr>

<th>
Fecha
</th>

<th>
Hora
</th>

<th>
Mascota
</th>

<th>
Propietario
</th>

<th>
Teléfono
</th>

<th>
Servicio
</th>

<th>
Precio
</th>

<th>
Estado
</th>

</tr>

</thead>

<tbody>
';


// =====================================================
// FILAS
// =====================================================

if ($banos->num_rows > 0) {

    while ($bano = $banos->fetch_assoc()) {


        // =============================================
        // MASCOTA
        // =============================================

        if (!empty($bano["nombre_mascota"])) {

            $nombre_mascota =
                $bano["nombre_mascota"];
        } elseif (
            !empty($bano["mascota_manual"])
        ) {

            $nombre_mascota =
                $bano["mascota_manual"];
        } else {

            $nombre_mascota =
                "No especificada";
        }


        // =============================================
        // PROPIETARIO
        // =============================================

        if (
            !empty($bano["nombre_propietario"])
        ) {

            $propietario =
                $bano["nombre_propietario"];
        } elseif (
            !empty($bano["propietario_manual"])
        ) {

            $propietario =
                $bano["propietario_manual"];
        } else {

            $propietario =
                "No especificado";
        }


        // =============================================
        // TELEFONO
        // =============================================

        if (
            !empty($bano["telefono_propietario"])
        ) {

            $telefono =
                $bano["telefono_propietario"];
        } elseif (
            !empty($bano["telefono_manual"])
        ) {

            $telefono =
                $bano["telefono_manual"];
        } else {

            $telefono =
                "No registrado";
        }


        // =============================================
        // ESTADO
        // =============================================

        $estado =
            $bano["estado"];

        $clase_estado = "estado";


        if ($estado == "Pendiente") {

            $clase_estado .= " pendiente";
        } elseif ($estado == "En proceso") {

            $clase_estado .= " proceso";
        } elseif ($estado == "Finalizado") {

            $clase_estado .= " finalizado";
        }


        // =============================================
        // HTML
        // =============================================

        $html .= '

        <tr>

            <td>
                ' .
            date(
                "d/m/Y",
                strtotime(
                    $bano["fecha"]
                )
            )
            . '
            </td>


            <td>
                ' .
            date(
                "H:i",
                strtotime(
                    $bano["hora"]
                )
            )
            . '
            </td>


            <td>
                <strong>
                    ' .
            htmlspecialchars(
                $nombre_mascota
            )
            . '
                </strong>
            </td>


            <td>
                ' .
            htmlspecialchars(
                $propietario
            )
            . '
            </td>


            <td>
                ' .
            htmlspecialchars(
                $telefono
            )
            . '
            </td>


            <td>
                ' .
            htmlspecialchars(
                $bano["servicio"]
            )
            . '
            </td>


            <td>
                $ ' .
            number_format(
                $bano["precio"],
                0,
                ",",
                "."
            )
            . '
            </td>


            <td class="' .
            $clase_estado .
            '">

                ' .
            htmlspecialchars(
                $estado
            )
            . '

            </td>

        </tr>

        ';
    }
} else {

    $html .= '

    <tr>

        <td
            colspan="8"
            style="
                text-align:center;
                padding:15px;
            "
        >

            No existen baños registrados
            durante este período.

        </td>

    </tr>

    ';
}


$html .= '

</tbody>

</table>


<div class="pie">

    LOS CRIOLLOS VET -
    Sistema Integral Veterinario SIGVET

</div>


</body>

</html>
';


// =====================================================
// DOMPDF
// =====================================================

$options = new Options();

$options->set(
    "isRemoteEnabled",
    true
);

$options->setIsHtml5ParserEnabled(
    true
);


$dompdf = new Dompdf(
    $options
);


$dompdf->loadHtml(
    $html,
    "UTF-8"
);


$dompdf->setPaper(
    "A4",
    "landscape"
);


$dompdf->render();


$dompdf->stream(

    "Reporte_Banos_SPA_"
        . date("Y-m-d")
        . ".pdf",

    [
        "Attachment" => false
    ]

);
