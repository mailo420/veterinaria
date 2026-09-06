<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// ==========================================
// FILTRO DE FECHAS
// ==========================================

$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "hoy";

$fecha_inicio = date("Y-m-d");
$fecha_fin = date("Y-m-d");


// Hoy
if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");
    $fecha_fin = date("Y-m-d");
}


// Esta semana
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


// Este mes
elseif ($periodo == "mes") {

    $fecha_inicio = date("Y-m-01");

    $fecha_fin = date(
        "Y-m-t"
    );
}


// Personalizado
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


// ==========================================
// RESUMEN
// ==========================================

$sql_resumen = "SELECT

    COUNT(*) AS cantidad_ventas,

    COALESCE(SUM(total), 0) AS ingresos,

    COALESCE(SUM(descuento), 0) AS descuentos

FROM ventas

WHERE DATE(fecha) BETWEEN ? AND ?";


$stmt_resumen = $conn->prepare($sql_resumen);

if ($stmt_resumen === false) {
    die("Error en resumen: " . $conn->error);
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


// ==========================================
// CANTIDAD DE PRODUCTOS VENDIDOS
// ==========================================

$sql_productos = "SELECT

    COALESCE(SUM(dv.cantidad), 0) AS productos_vendidos

FROM detalle_venta dv

INNER JOIN ventas v
    ON dv.id_venta = v.id_venta

WHERE DATE(v.fecha) BETWEEN ? AND ?";


$stmt_productos = $conn->prepare($sql_productos);

if ($stmt_productos === false) {
    die("Error en productos: " . $conn->error);
}

$stmt_productos->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_productos->execute();

$productos = $stmt_productos
    ->get_result()
    ->fetch_assoc();


// ==========================================
// VENTAS DETALLADAS (Con productos agrupados)
// ==========================================

$sql_ventas = "SELECT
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

WHERE DATE(v.fecha) BETWEEN ? AND ?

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


$stmt_ventas = $conn->prepare($sql_ventas);

if ($stmt_ventas === false) {
    die("Error en ventas: " . $conn->error);
}

$stmt_ventas->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_ventas->execute();

$ventas = $stmt_ventas->get_result();


// ==========================================
// INCLUDES
// ==========================================

include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="contenido">


    <!-- ===================================== -->
    <!-- ENCABEZADO -->
    <!-- ===================================== -->

    <div class="encabezado">

        <div>

            <h1>
                Reporte de Ventas
            </h1>

            <p>
                Resumen de ventas e ingresos
            </p>

        </div>


        <div>

            <a
                href="reportes.php"
                class="btn-cancelar">
                ← Volver
            </a>

        </div>

    </div>


    <!-- ===================================== -->
    <!-- FILTROS -->
    <!-- ===================================== -->

    <div class="card-form">

        <h2>
            Período del reporte
        </h2>


        <div
            style="
                display:flex;
                flex-wrap:wrap;
                gap:10px;
                margin-top:15px;
            ">

            <a
                href="reporte_ventas.php?periodo=hoy"
                class="btn-nuevo">
                Hoy
            </a>


            <a
                href="reporte_ventas.php?periodo=semana"
                class="btn-nuevo">
                Esta semana
            </a>


            <a
                href="reporte_ventas.php?periodo=mes"
                class="btn-nuevo">
                Este mes
            </a>

        </div>


        <!-- PERSONALIZADO -->

        <form
            method="GET"
            style="
                display:flex;
                flex-wrap:wrap;
                gap:15px;
                margin-top:20px;
                align-items:end;
            ">

            <input
                type="hidden"
                name="periodo"
                value="personalizado">


            <div class="campo">

                <label>
                    Fecha inicial
                </label>

                <input
                    type="date"
                    name="fecha_inicio"
                    value="<?php
                            echo htmlspecialchars(
                                $fecha_inicio
                            );
                            ?>"
                    required>

            </div>


            <div class="campo">

                <label>
                    Fecha final
                </label>

                <input
                    type="date"
                    name="fecha_fin"
                    value="<?php
                            echo htmlspecialchars(
                                $fecha_fin
                            );
                            ?>"
                    required>

            </div>


            <button
                type="submit"
                class="btn-guardar">
                Generar reporte
            </button>

        </form>

    </div>


    <!-- ===================================== -->
    <!-- PERÍODO SELECCIONADO -->
    <!-- ===================================== -->

    <div
        style="
            margin:20px 0;
            color:#6b7280;
        ">

        <strong>
            Período:
        </strong>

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

    </div>


    <!-- ===================================== -->
    <!-- RESUMEN -->
    <!-- ===================================== -->

    <div
        style="
            display:grid;
            grid-template-columns:
                repeat(4, 1fr);
            gap:15px;
        ">


        <!-- VENTAS -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Ventas realizadas
            </p>

            <h2 style="color:#7A1FA2;">

                <?php
                echo $resumen["cantidad_ventas"];
                ?>

            </h2>

        </div>


        <!-- PRODUCTOS -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Productos vendidos
            </p>

            <h2 style="color:#1F4E79;">

                <?php
                echo $productos["productos_vendidos"];
                ?>

            </h2>

        </div>


        <!-- INGRESOS -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Ingresos
            </p>

            <h2 style="color:#15803d;">

                $
                <?php
                echo number_format(
                    $resumen["ingresos"],
                    0,
                    ",",
                    "."
                );
                ?>

            </h2>

        </div>


        <!-- DESCUENTOS -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Descuentos
            </p>

            <h2 style="color:#dc2626;">

                $
                <?php
                echo number_format(
                    $resumen["descuentos"],
                    0,
                    ",",
                    "."
                );
                ?>

            </h2>

        </div>

    </div>


    <!-- ===================================== -->
    <!-- TABLA -->
    <!-- ===================================== -->

    <div
        class="card-form"
        style="margin-top:25px;">

        <div
            style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:15px;
            ">

            <div>

                <h2>
                    Detalle de ventas
                </h2>

                <p style="color:#6b7280;">
                    Ventas registradas durante el período seleccionado
                </p>

            </div>

        </div>


        <?php if ($ventas->num_rows > 0) { ?>


            <div style="overflow-x:auto;">
                <table class="tabla">

                    <thead>

                        <tr>

                            <th>Venta</th>
                            <th>Fecha</th>
                            <th>Productos</th>
                            <th>Descuento</th>
                            <th>Método de pago</th>
                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($ventas->num_rows > 0): ?>

                            <?php while ($venta = $ventas->fetch_assoc()): ?>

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
                                        <strong>
                                            $ <?php
                                                echo number_format(
                                                    $venta["total"],
                                                    0,
                                                    ",",
                                                    "."
                                                );
                                                ?>
                                        </strong>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6">
                                    No existen ventas
                                    registradas en este período.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


        <?php } else { ?>


            <div class="sin-registros">

                No existen ventas registradas
                durante este período.

            </div>


        <?php } ?>


    </div>


    <!-- ===================================== -->
    <!-- ACCIONES -->
    <!-- ===================================== -->

    <div
        style="
            display:flex;
            justify-content:flex-end;
            gap:10px;
            margin-top:20px;
        ">

        <button
            type="button"
            class="btn-cancelar"
            onclick="window.print();">

            Imprimir

        </button>


        <a
            href="reporte_ventas_pdf.php?periodo=<?php echo urlencode($periodo); ?>&fecha_inicio=<?php echo urlencode($fecha_inicio); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>"
            class="btn-nuevo"
            target="_blank">
            Exportar PDF
        </a>

        <a
            href="reporte_ventas_excel.php?periodo=<?php echo urlencode($periodo); ?>&fecha_inicio=<?php echo urlencode($fecha_inicio); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>"
            class="btn-nuevo">
            Exportar Excel
        </a>

    </div>


</div>


