<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

date_default_timezone_set("America/Bogota");


// =====================================================
// PERÍODO
// =====================================================

$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "hoy";

$fecha_inicio = date("Y-m-d");
$fecha_fin = date("Y-m-d");


// HOY
if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");
    $fecha_fin = date("Y-m-d");

}


// SEMANA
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


// MES
elseif ($periodo == "mes") {

    $fecha_inicio = date("Y-m-01");
    $fecha_fin = date("Y-m-t");

}


// PERSONALIZADO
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
// CONSULTAR BAÑOS
// =====================================================

$sql = "SELECT

    b.id_bano,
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


$stmt = $conn->prepare($sql);

if ($stmt === false) {

    die(
        "Error al preparar consulta: "
        . $conn->error
    );

}

$stmt->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt->execute();

$resultado = $stmt->get_result();


// =====================================================
// CABECERAS EXCEL
// =====================================================

header(
    "Content-Type: application/vnd.ms-excel; charset=UTF-8"
);

header(
    "Content-Disposition: attachment; filename=Reporte_Banos_SPA_"
    . date("Y-m-d")
    . ".xls"
);

header("Pragma: no-cache");
header("Expires: 0");


// BOM UTF-8
echo "\xEF\xBB\xBF";


// =====================================================
// TÍTULO
// =====================================================

echo "
<table border='1'>

<tr>
    <th colspan='9'
        style='
            background-color:#7A1FA2;
            color:white;
            font-size:16px;
        '>
        LOS CRIOLLOS VET - REPORTE DE BAÑOS SPA
    </th>
</tr>

<tr>
    <td colspan='9'>
        Período:
        " . date("d/m/Y", strtotime($fecha_inicio)) . "
        al
        " . date("d/m/Y", strtotime($fecha_fin)) . "
    </td>
</tr>

<tr>
    <td colspan='9'>
        Generado:
        " . date("d/m/Y H:i") . "
    </td>
</tr>

<tr>
    <td colspan='9'></td>
</tr>

";


// =====================================================
// ENCABEZADOS
// =====================================================

echo "

<tr style='
    background-color:#1F4E79;
    color:white;
    font-weight:bold;
'>

    <th>ID</th>

    <th>Fecha</th>

    <th>Hora</th>

    <th>Mascota</th>

    <th>Propietario</th>

    <th>Teléfono</th>

    <th>Servicio</th>

    <th>Precio</th>

    <th>Estado</th>

</tr>

";


// =====================================================
// DATOS
// =====================================================

$total = 0;
$pendientes = 0;
$en_proceso = 0;
$finalizados = 0;
$ingresos = 0;


while ($bano = $resultado->fetch_assoc()) {


    // =============================================
    // MASCOTA
    // =============================================

    if (!empty($bano["nombre_mascota"])) {

        $mascota =
            $bano["nombre_mascota"];

    } elseif (
        !empty($bano["mascota_manual"])
    ) {

        $mascota =
            $bano["mascota_manual"];

    } else {

        $mascota =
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
    // TELÉFONO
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
    // CONTADORES
    // =============================================

    $total++;

    $precio = floatval(
        $bano["precio"]
    );

    $ingresos += $precio;


    if ($bano["estado"] == "Pendiente") {

        $pendientes++;

    }

    elseif ($bano["estado"] == "En proceso") {

        $en_proceso++;

    }

    elseif ($bano["estado"] == "Finalizado") {

        $finalizados++;

    }


    // =============================================
    // FILA
    // =============================================

    echo "

    <tr>

        <td>
            " . $bano["id_bano"] . "
        </td>

        <td>
            " .
            date(
                "d/m/Y",
                strtotime($bano["fecha"])
            )
            . "
        </td>

        <td>
            " .
            date(
                "H:i",
                strtotime($bano["hora"])
            )
            . "
        </td>

        <td>
            " .
            htmlspecialchars($mascota)
            . "
        </td>

        <td>
            " .
            htmlspecialchars($propietario)
            . "
        </td>

        <td>
            " .
            htmlspecialchars($telefono)
            . "
        </td>

        <td>
            " .
            htmlspecialchars($bano["servicio"])
            . "
        </td>

        <td>
            " .
            number_format(
                $precio,
                0,
                ",",
                "."
            )
            . "
        </td>

        <td>
            " .
            htmlspecialchars($bano["estado"])
            . "
        </td>

    </tr>

    ";

}


// =====================================================
// RESUMEN
// =====================================================

echo "

<tr>
    <td colspan='9'></td>
</tr>

<tr style='
    background-color:#7A1FA2;
    color:white;
    font-weight:bold;
'>

    <td colspan='2'>
        RESUMEN
    </td>

    <td colspan='7'></td>

</tr>


<tr>

    <td colspan='2'>
        Baños registrados
    </td>

    <td colspan='7'>
        " . $total . "
    </td>

</tr>


<tr>

    <td colspan='2'>
        Pendientes
    </td>

    <td colspan='7'>
        " . $pendientes . "
    </td>

</tr>


<tr>

    <td colspan='2'>
        En proceso
    </td>

    <td colspan='7'>
        " . $en_proceso . "
    </td>

</tr>


<tr>

    <td colspan='2'>
        Finalizados
    </td>

    <td colspan='7'>
        " . $finalizados . "
    </td>

</tr>


<tr>

    <td colspan='2'>
        INGRESOS TOTALES
    </td>

    <td colspan='7'>
        $" .
        number_format(
            $ingresos,
            0,
            ",",
            "."
        )
        . "
    </td>

</tr>


</table>

";

?>