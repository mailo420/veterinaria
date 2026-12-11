<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Buscar venta

$buscar = "";

if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}


// Consulta de ventas

if ($buscar === "") {

    // Se agrega el GROUP_CONCAT para traer los nombres de los productos y la suma de cantidades
    $sql = "SELECT
                v.id_venta,
                v.fecha,
                v.total,
                v.descuento,
                v.metodo_pago,
                u.nombre AS usuario,
                COALESCE(SUM(d.cantidad), 0) AS total_articulos,
                GROUP_CONCAT(p.nombre SEPARATOR ', ') AS nombres_productos
            FROM ventas v
            INNER JOIN usuarios u
                ON v.id_usuario = u.id_usuario
            LEFT JOIN detalle_venta d 
                ON v.id_venta = d.id_venta
            LEFT JOIN inventario p 
                ON d.id_producto = p.id_producto
            GROUP BY v.id_venta
            ORDER BY v.id_venta DESC";

    $stmt = $conn->prepare($sql);
} else {

    $sql = "SELECT
                v.id_venta,
                v.fecha,
                v.total,
                v.descuento,
                v.metodo_pago,
                u.nombre AS usuario,
                COALESCE(SUM(d.cantidad), 0) AS total_articulos,
                GROUP_CONCAT(p.nombre SEPARATOR ', ') AS nombres_productos
            FROM ventas v
            INNER JOIN usuarios u
                ON v.id_usuario = u.id_usuario
            LEFT JOIN detalle_venta d 
                ON v.id_venta = d.id_venta
            LEFT JOIN inventario p 
                ON d.id_producto = p.id_producto
            WHERE v.id_venta LIKE ?
               OR v.metodo_pago LIKE ?
               OR u.nombre LIKE ?
               OR p.nombre LIKE ?
            GROUP BY v.id_venta
            ORDER BY v.id_venta DESC";

    $stmt = $conn->prepare($sql);

    $texto = "%" . $buscar . "%";

    $stmt->bind_param(
        "ssss",
        $texto,
        $texto,
        $texto,
        $texto
    );
}


$stmt->execute();

$ventas = $stmt->get_result();


include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="contenido">

    <div class="encabezado">
        <div>
            <h1>Ventas</h1>
            <p>Historial de ventas registradas</p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="venta.php" class="btn-cancelar" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                Volver
            </a>
            <a href="venta.php" class="btn-nuevo">
                + Nueva Venta
            </a>
        </div>
    </div>


    <!-- BUSCADOR -->

    <div class="card-form">

        <form
            method="GET"
            style="
                display:flex;
                gap:10px;
                align-items:center;
                margin-bottom:20px;
            ">

            <input
                type="text"
                name="buscar"
                value="<?php echo htmlspecialchars($buscar); ?>"
                placeholder="Buscar por número, método de pago, usuario o producto..."
                style="
                    flex:1;
                    padding:10px;
                    border:1px solid #d1d5db;
                    border-radius:6px;
                ">

            <button
                type="submit"
                class="btn-nuevo">

                Buscar

            </button>

            <?php if ($buscar !== "") { ?>

                <a
                    href="ventas.php"
                    class="btn-cancelar">

                    Limpiar

                </a>

            <?php } ?>

        </form>


        <!-- TABLA -->

        <?php if ($ventas->num_rows > 0) { ?>

            <div style="overflow-x:auto;">

                <table class="tabla">

                    <thead>

                        <tr>

                            <th>Fecha</th>

                            <th>Usuario</th>

                            <th>Producto(s)</th>

                            <th>Método de pago</th>

                            <th>Cantidad</th>

                            <th>Descuento</th>

                            <th>Total</th>

                            <th>Acciones</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php while ($venta = $ventas->fetch_assoc()) { ?>

                            <tr>

                                <td>

                                    <?php
                                    echo date(
                                        "d/m/Y H:i",
                                        strtotime($venta["fecha"])
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $venta["usuario"]
                                    );
                                    ?>

                                </td>

                                <!-- NUEVA COLUMNA: NOMBRE DEL PRODUCTO -->
                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $venta["nombres_productos"] ?? 'Sin productos'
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
                                    <?php echo $venta["total_articulos"]; ?>.
                                </td>

                                <td>

                                    <?php echo floatval($venta["descuento"]); ?>%

                                </td>


                                <td>

                                    <strong>

                                        $<?php
                                            echo number_format(
                                                $venta["total"],
                                                0,
                                                ",",
                                                "."
                                            );
                                            ?>

                                    </strong>

                                </td>


                                <td>
                                    <div style="display:flex; gap:8px; align-items: center;">

                                        <a href="venta_ver.php?id=<?php echo $venta["id_venta"]; ?>"
                                            style="background-color: #7A1FA2; color: white; padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 6px; text-decoration: none; transition: background-color 0.2s;"
                                            onmouseover="this.style.backgroundColor='#7A1FA2'"
                                            onmouseout="this.style.backgroundColor='#7A1FA2'">
                                            Ver
                                        </a>

                                        <a href="venta_editar.php?id=<?php echo $venta["id_venta"]; ?>"
                                            style="background-color: #2563eb; color: white; padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 6px; text-decoration: none; transition: background-color 0.2s;"
                                            onmouseover="this.style.backgroundColor='#1d4ed8'"
                                            onmouseout="this.style.backgroundColor='#2563eb'">
                                            Editar
                                        </a>

                                        <a href="venta_eliminar.php?id=<?php echo $venta["id_venta"]; ?>"
                                            style="background-color: #dc2626; color: white; padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 6px; text-decoration: none; transition: background-color 0.2s;"
                                            onmouseover="this.style.backgroundColor='#b91c1c'"
                                            onmouseout="this.style.backgroundColor='#dc2626'"
                                            onclick="return confirm('¿Está seguro de eliminar esta venta? Los productos serán devueltos al inventario.');">
                                            Eliminar
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="sin-registros">

                <?php if ($buscar !== "") { ?>

                    No se encontraron ventas para:

                    <strong>
                        <?php echo htmlspecialchars($buscar); ?>
                    </strong>

                <?php } else { ?>

                    No existen ventas registradas.

                <?php } ?>

            </div>

        <?php } ?>

    </div>

</div>