<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Verificar ID de venta

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: ventas.php");
    exit();
}

$id_venta = intval($_GET["id"]);


// =====================================================
// INFORMACIÓN GENERAL DE LA VENTA
// =====================================================

$sql = "SELECT
            v.id_venta,
            v.fecha,
            v.total,
            v.descuento,
            v.metodo_pago,
            u.nombre AS usuario
        FROM ventas v
        INNER JOIN usuarios u
            ON v.id_usuario = u.id_usuario
        WHERE v.id_venta = ?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_venta);
$stmt->execute();

$venta = $stmt->get_result()->fetch_assoc();


// Si no existe la venta

if (!$venta) {
    die("Venta no encontrada.");
}


// =====================================================
// PRODUCTOS DE LA VENTA
// =====================================================

$sql_detalle = "SELECT
                    dv.id_detalle,
                    dv.id_producto,
                    dv.cantidad,
                    dv.precio,
                    dv.subtotal,
                    i.nombre AS producto,
                    i.marca,
                    i.presentacion
                FROM detalle_venta dv
                INNER JOIN inventario i
                    ON dv.id_producto = i.id_producto
                WHERE dv.id_venta = ?
                ORDER BY dv.id_detalle ASC";

$stmt_detalle = $conn->prepare($sql_detalle);

if ($stmt_detalle === false) {
    die("Error en la consulta de productos: " . $conn->error);
}

$stmt_detalle->bind_param("i", $id_venta);
$stmt_detalle->execute();

$detalles = $stmt_detalle->get_result();


// =====================================================
// HEADER Y SIDEBAR
// =====================================================

include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="contenido">

    <!-- ENCABEZADO -->

    <div class="encabezado">

        <div>

            <h1>
                Venta #<?php echo $venta["id_venta"]; ?>
            </h1>

            <p>
                Detalle de la venta registrada
            </p>

        </div>


        <a
            href="ventas.php"
            class="btn-cancelar">

            ← Volver a ventas

        </a>

    </div>


    <!-- INFORMACIÓN DE LA VENTA -->

    <div class="card-form">

        <h2 style="margin-bottom:20px;">
            Información de la venta
        </h2>


        <div
            style="
                display:grid;
                grid-template-columns:repeat(3, 1fr);
                gap:15px;
                margin-bottom:25px;
            ">

            <!-- FECHA -->

            <div
                style="
                    padding:15px;
                    background:#f8fafc;
                    border-radius:8px;
                    border:1px solid #e5e7eb;
                ">

                <strong>Fecha</strong>

                <br>

                <?php

                echo date(
                    "d/m/Y H:i",
                    strtotime($venta["fecha"])
                );

                ?>

            </div>


            <!-- USUARIO -->

            <div
                style="
                    padding:15px;
                    background:#f8fafc;
                    border-radius:8px;
                    border:1px solid #e5e7eb;
                ">

                <strong>Usuario</strong>

                <br>

                <?php

                echo htmlspecialchars(
                    $venta["usuario"]
                );

                ?>

            </div>


            <!-- MÉTODO DE PAGO -->

            <div
                style="
                    padding:15px;
                    background:#f8fafc;
                    border-radius:8px;
                    border:1px solid #e5e7eb;
                ">

                <strong>Método de pago</strong>

                <br>

                <?php

                echo htmlspecialchars(
                    $venta["metodo_pago"]
                );

                ?>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- PRODUCTOS -->
        <!-- ================================================= -->

        <h2 style="margin-bottom:15px;">
            Productos vendidos
        </h2>


        <?php if ($detalles->num_rows > 0) { ?>

            <div style="overflow-x:auto;">

                <table class="tabla">

                    <thead>

                        <tr>

                            <th>Producto</th>

                            <th>Marca</th>

                            <th>Presentación</th>

                            <th>Cantidad</th>

                            <th>Precio</th>

                            <th>Subtotal</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        while ($detalle = $detalles->fetch_assoc()) {

                        ?>

                            <tr>

                                <!-- PRODUCTO -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $detalle["producto"]
                                    );

                                    ?>

                                </td>


                                <!-- MARCA -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $detalle["marca"]
                                    );

                                    ?>

                                </td>


                                <!-- PRESENTACIÓN -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $detalle["presentacion"]
                                    );

                                    ?>

                                </td>


                                <!-- CANTIDAD -->

                                <td>

                                    <?php

                                    echo $detalle["cantidad"];

                                    ?>

                                </td>


                                <!-- PRECIO -->

                                <td>

                                    $

                                    <?php

                                    echo number_format(
                                        $detalle["precio"],
                                        0,
                                        ",",
                                        "."
                                    );

                                    ?>

                                </td>


                                <!-- SUBTOTAL -->

                                <td>

                                    <strong>

                                        $

                                        <?php

                                        echo number_format(
                                            $detalle["subtotal"],
                                            0,
                                            ",",
                                            "."
                                        );

                                        ?>

                                    </strong>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="sin-registros">

                No existen productos asociados a esta venta.

            </div>

        <?php } ?>


        <!-- ================================================= -->
        <!-- TOTALES -->
        <!-- ================================================= -->

        <div
            style="
                display:flex;
                justify-content:flex-end;
                margin-top:25px;
            ">

            <div
                style="
                    width:320px;
                    border-top:2px solid #e5e7eb;
                    padding-top:15px;
                ">

                <!-- DESCUENTO -->
                <div
                    style="
        display:flex;
        justify-content:space-between;
        margin-bottom:10px;
    ">
                    <span>
                        Descuento aplicado:
                    </span>

                    <span>
                        <?php echo floatval($venta["descuento"]); ?>%
                    </span>
                </div>


                <!-- TOTAL -->
                <div
                    style="
                display:flex;
                justify-content:space-between;
                font-size:20px;
                font-weight:bold;
                color:#7A1FA2;    ">
                    <span>
                        TOTAL:
                    </span>

                    <span>
                        $<?php
                            echo number_format(
                                $venta["total"],
                                0,
                                ",",
                                "."
                            );
                            ?>
                    </span>
                </div>
            </div>

        </div>


        <!-- BOTONES -->

        <div
            class="botones-consulta"
            style="margin-top:25px;">

            <a
                href="ventas.php"
                class="btn-cancelar">

                Volver

            </a>

            <button
                type="button"
                onclick="window.print();"
                class="btn-guardar">

                Imprimir

            </button>

        </div>

    </div>

</div>


