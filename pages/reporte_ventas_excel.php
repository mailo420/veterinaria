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

    COUNT(*) AS total_ventas,

    COALESCE(SUM(total), 0) AS ingresos,

    COALESCE(SUM(descuento), 0) AS descuentos

FROM ventas

WHERE fecha BETWEEN ? AND ?";


$stmt_resumen = $conn->prepare($sql_resumen);

if ($stmt_resumen === false) {

    die("Error en resumen: " .
        $conn->error);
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
// PRODUCTOS VENDIDOS
// =====================================================

$sql_productos = "SELECT

    COALESCE(SUM(d.cantidad), 0)
    AS productos_vendidos

FROM detalle_venta d

INNER JOIN ventas v
    ON d.id_venta = v.id_venta

WHERE v.fecha BETWEEN ? AND ?";


$stmt_productos = $conn->prepare(
    $sql_productos
);

if ($stmt_productos === false) {

    die("Error en productos: " .
        $conn->error);
}

$stmt_productos->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_productos->execute();

$productos_vendidos = $stmt_productos
    ->get_result()
    ->fetch_assoc();


// =====================================================
// DETALLE (ACTUALIZADO)
// =====================================================

$sql = "SELECT

    v.id_venta,
    v.fecha,
    v.total,
    v.descuento,
    v.metodo_pago,
    v.id_usuario,

    GROUP_CONCAT(
        CONCAT(
            i.nombre,
            ' (x',
            d.cantidad,
            ')'
        )
        SEPARATOR ', '
    ) AS productos,

    SUM(d.cantidad) AS cantidad_productos

FROM ventas v

INNER JOIN detalle_venta d
    ON v.id_venta = d.id_venta

LEFT JOIN inventario i
    ON d.id_producto = i.id_producto

WHERE v.fecha BETWEEN ? AND ?

GROUP BY
    v.id_venta,
    v.fecha,
    v.total,
    v.descuento,
    v.metodo_pago,
    v.id_usuario

ORDER BY
    v.fecha DESC,
    v.id_venta DESC";


$stmt = $conn->prepare($sql);

if ($stmt === false) {

    die("Error en consulta: " .
        $conn->error);
}

$stmt->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt->execute();

$resultado = $stmt->get_result();


// =====================================================
// ENCABEZADOS EXCEL
// =====================================================

header(
    "Content-Type: application/vnd.ms-excel; charset=UTF-8"
);

header(
    "Content-Disposition: attachment; filename=Reporte_Ventas_" .
        date("Y-m-d") .
        ".xls"
);

header("Pragma: no-cache");
header("Expires: 0");


// =====================================================
// EXCEL
// =====================================================

echo "\xEF\xBB\xBF";

?>

<table border="1">

    <tr>
        <td colspan="7"
            style="
            background:#7A1FA2;
            color:white;
            font-size:18px;
            font-weight:bold;
            text-align:center;
        ">

            LOS CRIOLLOS VET

        </td>
    </tr>

    <tr>
        <td colspan="7"
            style="
            font-size:14px;
            font-weight:bold;
            text-align:center;
        ">

            Sistema Integral Veterinario SIGVET

        </td>
    </tr>

    <tr>
        <td colspan="7"
            style="
            font-size:13px;
            text-align:center;
        ">

            REPORTE DE VENTAS

        </td>
    </tr>


    <tr>
        <td colspan="7"></td>
    </tr>


    <tr>

        <td colspan="2">
            <strong>Período:</strong>
        </td>

        <td colspan="2">

            <?php
            echo date(
                "d/m/Y",
                strtotime($fecha_inicio)
            );
            ?>

            al

            <?php
            echo date(
                "d/m/Y",
                strtotime($fecha_fin)
            );
            ?>

        </td>

        <td colspan="1">
            <strong>Generado:</strong>
        </td>

        <td colspan="2">

            <?php
            echo date("d/m/Y H:i");
            ?>

        </td>

    </tr>


    <tr>
        <td colspan="7"></td>
    </tr>


    <!-- ================================================= -->
    <!-- RESUMEN -->
    <!-- ================================================= -->

    <tr>

        <td colspan="2"
            style="
            background:#1F4E79;
            color:white;
            font-weight:bold;
            text-align:center;
        ">

            VENTAS REALIZADAS

        </td>

        <td colspan="2"
            style="
            background:#1F4E79;
            color:white;
            font-weight:bold;
            text-align:center;
        ">

            PRODUCTOS VENDIDOS

        </td>

        <td colspan="3"
            style="
            background:#1F4E79;
            color:white;
            font-weight:bold;
            text-align:center;
        ">

            INGRESOS TOTALES

        </td>

    </tr>


    <tr>

        <td colspan="2"
            style="text-align:center;">

            <?php
            echo $resumen["total_ventas"];
            ?>

        </td>

        <td colspan="2"
            style="text-align:center;">

            <?php
            echo $productos_vendidos["productos_vendidos"];
            ?>

        </td>

        <td colspan="3"
            style="
            text-align:center;
            font-weight:bold;
        ">

            $ <?php

                echo number_format(
                    $resumen["ingresos"],
                    0,
                    ",",
                    "."
                );

                ?>

        </td>

    </tr>


    <tr>

        <td colspan="4"
            style="text-align:right;">

            <strong>Total descuentos:</strong>

        </td>

        <td colspan="3">

            $ <?php

                echo number_format(
                    $resumen["descuentos"],
                    0,
                    ",",
                    "."
                );

                ?>

        </td>

    </tr>


    <tr>
        <td colspan="7"></td>
    </tr>


    <!-- ================================================= -->
    <!-- TABLA -->
    <!-- ================================================= -->

    <tr>

        <th style="background:#1F4E79; color:white;">ID Venta</th>
        <th style="background:#1F4E79; color:white;">Fecha</th>
        <th style="background:#1F4E79; color:white;">Productos</th>
        <th style="background:#1F4E79; color:white;">Cantidad de productos</th>
        <th style="background:#1F4E79; color:white;">Descuento</th>
        <th style="background:#1F4E79; color:white;">Método de pago</th>
        <th style="background:#1F4E79; color:white;">Total venta</th>

    </tr>


    <?php

    if ($resultado->num_rows > 0) {

        while ($venta = $resultado->fetch_assoc()) {
    ?>

            <tr>

                <td>
                    <?php echo $venta["id_venta"]; ?>
                </td>

                <td>
                    <?php
                    echo date(
                        "d/m/Y",
                        strtotime($venta["fecha"])
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $venta["productos"]
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo $venta["cantidad_productos"];
                    ?>
                </td>

                <td>
                    $ <?php
                    echo number_format(
                        $venta["descuento"],
                        0,
                        ",",
                        "."
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $venta["metodo_pago"]
                    );
                    ?>
                </td>

                <td>
                    $ <?php
                    echo number_format(
                        $venta["total"],
                        0,
                        ",",
                        "."
                    );
                    ?>
                </td>

            </tr>

    <?php

        }
    } else {

    ?>

        <tr>

            <td colspan="7"
                style="
                text-align:center;
                padding:10px;
            ">

                No existen ventas
                registradas durante
                este período.

            </td>

        </tr>

    <?php

    }

    ?>

</table>

<?php
exit();
?>