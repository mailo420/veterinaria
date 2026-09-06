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

$categoria = isset($_GET["categoria"])
    ? trim($_GET["categoria"])
    : "";

$stock = isset($_GET["stock"])
    ? trim($_GET["stock"])
    : "";


/* ==========================================
   CONSULTA
========================================== */

$condiciones = [];
$parametros = [];
$tipos = "";


/* BÚSQUEDA */

if ($buscar != "") {

    $condiciones[] = "
        (
            nombre LIKE ?
            OR marca LIKE ?
            OR categoria LIKE ?
            OR presentacion LIKE ?
        )
    ";

    $texto = "%" . $buscar . "%";

    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;

    $tipos .= "ssss";
}


/* CATEGORÍA */

if ($categoria != "") {

    $condiciones[] = "categoria = ?";

    $parametros[] = $categoria;

    $tipos .= "s";
}


/* STOCK BAJO */

if ($stock == "bajo") {

    $condiciones[] = "stock <= stock_minimo";
}


/* ==========================================
   SQL
========================================== */

$sql = "
    SELECT
        categoria,
        marca,
        nombre,
        presentacion,
        precio_compra,
        precio_venta,
        stock,
        stock_minimo,
        fecha_registro
    FROM inventario
";


if (count($condiciones) > 0) {

    $sql .= " WHERE "
        . implode(" AND ", $condiciones);
}


$sql .= "
    ORDER BY stock ASC, nombre ASC
";


$stmt = $conn->prepare($sql);


if (!$stmt) {

    die("Error al preparar la consulta: "
        . $conn->error);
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
   ESTADÍSTICAS
========================================== */

$productos = [];

$total_productos = 0;
$productos_stock_bajo = 0;
$valor_inventario = 0;


while ($producto = $resultado->fetch_assoc()) {

    $productos[] = $producto;

    $total_productos++;


    if (
        $producto["stock"]
        <=
        $producto["stock_minimo"]
    ) {

        $productos_stock_bajo++;
    }


    $valor_inventario +=
        $producto["stock"]
        *
        $producto["precio_compra"];
}


/* ==========================================
   HTML
========================================== */

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

@page {

    margin: 35px 30px 45px 30px;

}

body {

    font-family: DejaVu Sans, sans-serif;

    font-size: 9px;

    color: #222;

}

.encabezado {

    border-bottom: 2px solid #7A1FA2;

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

    font-size: 12px;

    margin-top: 4px;

    color: #333;

}

.fecha {

    font-size: 9px;

    color: #555;

}

.filtros {

    background: #f4f6f9;

    border: 1px solid #ddd;

    padding: 8px;

    margin-bottom: 12px;

    font-size: 9px;

}

.filtros strong {

    color: #1F4E79;

}

.seccion {

    background: #7A1FA2;

    color: white;

    padding: 7px;

    font-size: 11px;

    font-weight: bold;

    margin-top: 10px;

    margin-bottom: 8px;

}

.resumen {

    width: 100%;

    border-collapse: collapse;

    margin-bottom: 12px;

}

.resumen td {

    border: 1px solid #ddd;

    padding: 7px;

    text-align: center;

}

.resumen-titulo {

    font-size: 8px;

    color: #666;

}

.resumen-numero {

    font-size: 16px;

    font-weight: bold;

    color: #7A1FA2;

}

.tabla {

    width: 100%;

    border-collapse: collapse;

}

.tabla th {

    background: #7A1FA2;

    color: white;

    border: 1px solid #641782;

    padding: 5px;

    font-size: 7px;

}

.tabla td {

    border: 1px solid #ddd;

    padding: 4px;

    font-size: 7px;

}

.tabla tr:nth-child(even) {

    background: #f8f8f8;

}

.stock-bajo {

    background: #fee2e2;

    color: #991b1b;

    font-weight: bold;

}

.stock-normal {

    color: #166534;

    font-weight: bold;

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

<td width="70%">

<div class="titulo">
LOS CRIOLLOS VET
</div>

<div class="subtitulo">
Sistema Integral Veterinario
</div>

<div class="subtitulo">
Reporte de Inventario
</div>

</td>


<td width="30%" style="text-align:right;">

<div class="fecha">

<strong>Generado:</strong><br>

' . date("d/m/Y") . '<br>

' . date("H:i") . '

</div>

</td>

</tr>

</table>

</div>


<!-- ==========================================
     FILTROS
========================================== -->

<div class="filtros">

<strong>Búsqueda:</strong>

';


if ($buscar != "") {

    $html .= htmlspecialchars($buscar);
} else {

    $html .= "Todos los productos";
}


$html .= '

<br>

<strong>Categoría:</strong>

';


if ($categoria != "") {

    $html .= htmlspecialchars($categoria);
} else {

    $html .= "Todas";
}


$html .= '

<br>

<strong>Filtro de stock:</strong>

';


if ($stock == "bajo") {

    $html .= "Productos con stock bajo";
} else {

    $html .= "Todos";
}


$html .= '

</div>


<!-- ==========================================
     RESUMEN
========================================== -->

<div class="seccion">

RESUMEN DEL INVENTARIO

</div>


<table class="resumen">

<tr>

<td width="33%">

<div class="resumen-titulo">

PRODUCTOS

</div>

<div class="resumen-numero">

' . $total_productos . '

</div>

</td>


<td width="33%">

<div class="resumen-titulo">

STOCK BAJO

</div>

<div
    class="resumen-numero"
    style="color:#dc2626;"
>

' . $productos_stock_bajo . '

</div>

</td>


<td width="34%">

<div class="resumen-titulo">

VALOR DEL INVENTARIO

</div>

<div
    class="resumen-numero"
    style="color:#1F4E79;"
>

$
' . number_format(
    $valor_inventario,
    0,
    ",",
    "."
) . '

</div>

</td>

</tr>

</table>


<!-- ==========================================
     DETALLE
========================================== -->

<div class="seccion">

DETALLE DEL INVENTARIO

</div>
';


if ($total_productos > 0) {

    $html .= '

    <table class="tabla">

    <thead>

    <tr>

        <th width="10%">
            CATEGORÍA
        </th>

        <th width="10%">
            MARCA
        </th>

        <th width="15%">
            NOMBRE
        </th>

        <th width="11%">
            PRESENTACIÓN
        </th>

        <th width="11%">
            PRECIO COMPRA
        </th>

        <th width="11%">
            PRECIO VENTA
        </th>

        <th width="7%">
            STOCK
        </th>

        <th width="8%">
            STOCK MÍN.
        </th>

        <th width="9%">
            ESTADO
        </th>

        <th width="8%">
            FECHA
        </th>

    </tr>

    </thead>

    <tbody>

    ';


    foreach ($productos as $producto) {

        $stock_bajo =
            $producto["stock"]
            <=
            $producto["stock_minimo"];


        $clase_stock =
            $stock_bajo
            ? "stock-bajo"
            : "stock-normal";


        $estado =
            $stock_bajo
            ? "STOCK BAJO"
            : "Disponible";


        $fecha = "";

        if (
            !empty($producto["fecha_registro"])
        ) {

            $fecha = date(
                "d/m/Y",
                strtotime(
                    $producto["fecha_registro"]
                )
            );
        }


        $html .= '

        <tr
            class="' . $clase_stock . '"
        >

            <td>
                ' . htmlspecialchars(
            $producto["categoria"]
        ) . '
            </td>

            <td>
                ' . htmlspecialchars(
            $producto["marca"]
        ) . '
            </td>

            <td>
                <strong>
                    ' . htmlspecialchars(
            $producto["nombre"]
        ) . '
                </strong>
            </td>

            <td>
                ' . htmlspecialchars(
            $producto["presentacion"]
        ) . '
            </td>

            <td style="text-align:right;">

                $
                ' . number_format(
            $producto["precio_compra"],
            0,
            ",",
            "."
        ) . '

            </td>

            <td style="text-align:right;">

                $
                ' . number_format(
            $producto["precio_venta"],
            0,
            ",",
            "."
        ) . '

            </td>

            <td
                style="
                    text-align:center;
                    font-weight:bold;
                "
            >

                ' . $producto["stock"] . '

            </td>

            <td
                style="text-align:center;"
            >

                ' . $producto["stock_minimo"] . '

            </td>

            <td
                style="text-align:center;"
            >

                ' . $estado . '

            </td>

            <td
                style="text-align:center;"
            >

                ' . $fecha . '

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

        No se encontraron productos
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
Reporte de Inventario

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


/*
   Horizontal porque el inventario
   tiene varias columnas.
*/

$dompdf->setPaper(
    "A4",
    "landscape"
);


$dompdf->render();


/* ==========================================
   MOSTRAR PDF
========================================== */

$dompdf->stream(

    "Reporte_Inventario_"
        . date("Y-m-d")
        . ".pdf",

    [
        "Attachment" => false
    ]

);
