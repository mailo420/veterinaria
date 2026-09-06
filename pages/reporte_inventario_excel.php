<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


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
   NOMBRE DEL ARCHIVO
========================================== */

$nombre_archivo =
    "Reporte_Inventario_"
    . date("Y-m-d")
    . ".xls";


/* ==========================================
   CABECERAS
========================================== */

header(
    "Content-Type: application/vnd.ms-excel; charset=UTF-8"
);

header(
    "Content-Disposition: attachment; filename=\""
        . $nombre_archivo
        . "\""
);

header("Pragma: no-cache");

header("Expires: 0");


/* UTF-8 */

echo "\xEF\xBB\xBF";

?>


<table border="1"
    cellpadding="5"
    cellspacing="0"
    width="100%">


    <!-- ==========================================
         ENCABEZADO
    =========================================== -->

    <tr>

        <th
            colspan="10"
            style="
                background:#7A1FA2;
                color:white;
                font-size:18px;
                padding:12px;
            ">

            LOS CRIOLLOS VET
            - REPORTE DE INVENTARIO

        </th>

    </tr>


    <tr>

        <td colspan="10">

            <strong>
                Fecha de generación:
            </strong>

            <?= date("d/m/Y H:i") ?>

        </td>

    </tr>


    <!-- ==========================================
         FILTROS
    =========================================== -->

    <tr>

        <td colspan="10">

            <strong>
                Búsqueda:
            </strong>

            <?php

            echo $buscar != ""
                ? htmlspecialchars($buscar)
                : "Todos los productos";

            ?>

        </td>

    </tr>


    <tr>

        <td colspan="10">

            <strong>
                Categoría:
            </strong>

            <?php

            echo $categoria != ""
                ? htmlspecialchars($categoria)
                : "Todas";

            ?>

        </td>

    </tr>


    <tr>

        <td colspan="10">

            <strong>
                Filtro de stock:
            </strong>

            <?php

            echo $stock == "bajo"
                ? "Productos con stock bajo"
                : "Todos";

            ?>

        </td>

    </tr>


    <!-- ==========================================
         RESUMEN
    =========================================== -->

    <tr>

        <th
            colspan="10"
            style="
                background:#1F4E79;
                color:white;
                padding:8px;
            ">

            RESUMEN DEL INVENTARIO

        </th>

    </tr>


    <tr>

        <td colspan="3">

            <strong>
                Total de productos
            </strong>

        </td>

        <td colspan="2">

            <?= $total_productos ?>

        </td>


        <td colspan="3">

            <strong>
                Productos con stock bajo
            </strong>

        </td>

        <td colspan="2"
            style="
                color:#dc2626;
                font-weight:bold;
            ">

            <?= $productos_stock_bajo ?>

        </td>

    </tr>


    <tr>

        <td colspan="8">

            <strong>
                Valor total del inventario
            </strong>

        </td>

        <td colspan="2">

            $
            <?= number_format(
                $valor_inventario,
                0,
                ",",
                "."
            ) ?>

        </td>

    </tr>


    <!-- ==========================================
         TÍTULOS DE LA TABLA
    =========================================== -->

    <tr>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Categoría
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Marca
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Nombre
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Presentación
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Precio Compra
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Precio Venta
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Stock
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Stock Mínimo
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Estado
        </th>


        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Fecha Registro
        </th>

    </tr>


    <!-- ==========================================
         PRODUCTOS
    =========================================== -->

    <?php if ($total_productos > 0): ?>


        <?php foreach ($productos as $producto): ?>


            <?php

            $stock_bajo =
                $producto["stock"]
                <=
                $producto["stock_minimo"];

            $estado =
                $stock_bajo
                ? "STOCK BAJO"
                : "Disponible";

            $fondo =
                $stock_bajo
                ? "#fee2e2"
                : "#ffffff";

            $color_estado =
                $stock_bajo
                ? "#dc2626"
                : "#166534";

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

            ?>


            <tr
                style="
                    background:<?= $fondo ?>;
                ">


                <td>

                    <?= htmlspecialchars(
                        $producto["categoria"]
                    ) ?>

                </td>


                <td>

                    <?= htmlspecialchars(
                        $producto["marca"]
                    ) ?>

                </td>


                <td>

                    <strong>

                        <?= htmlspecialchars(
                            $producto["nombre"]
                        ) ?>

                    </strong>

                </td>


                <td>

                    <?= htmlspecialchars(
                        $producto["presentacion"]
                    ) ?>

                </td>


                <td>

                    $
                    <?= number_format(
                        $producto["precio_compra"],
                        0,
                        ",",
                        "."
                    ) ?>

                </td>


                <td>

                    $
                    <?= number_format(
                        $producto["precio_venta"],
                        0,
                        ",",
                        "."
                    ) ?>

                </td>


                <td
                    style="
                        font-weight:bold;
                        color:<?= $color_estado ?>;
                    ">

                    <?= $producto["stock"] ?>

                </td>


                <td>

                    <?= $producto["stock_minimo"] ?>

                </td>


                <td
                    style="
                        color:<?= $color_estado ?>;
                        font-weight:bold;
                    ">

                    <?= $estado ?>

                </td>


                <td>

                    <?= $fecha ?>

                </td>


            </tr>


        <?php endforeach; ?>


    <?php else: ?>


        <tr>

            <td
                colspan="10"
                style="
                    text-align:center;
                    padding:15px;
                ">

                No se encontraron productos
                con los filtros seleccionados.

            </td>

        </tr>


    <?php endif; ?>


</table>