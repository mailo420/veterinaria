<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$buscar = "";

// Buscar producto
if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

if ($buscar == "") {

    $sql = "SELECT *
            FROM inventario
            ORDER BY id_producto ASC";

    $stmt = $conn->prepare($sql);
} else {

    $sql = "SELECT *
            FROM inventario
            WHERE categoria LIKE ?
               OR marca LIKE ?
               OR nombre LIKE ?
               OR presentacion LIKE ?
            ORDER BY id_producto ASC";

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

$productos = $stmt->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">

        <h1>Inventario</h1>

        <a href="producto_nuevo.php" class="btn-nuevo">
            + Nuevo Producto
        </a>

    </div>


    <!-- BUSCADOR -->

    <div class="card-form" style="margin-bottom:20px; padding: 15px 20px;">

        <form method="GET" style="display:flex; gap:12px; align-items:center;">

            <div style="position:relative; flex:1; display:flex; align-items:center;">
                <span style="position:absolute; left:14px; color:#9ca3af; font-size:14px; pointer-events:none;">

                </span>
                <input
                    type="text"
                    name="buscar"
                    placeholder="Buscar por producto, marca o categoría..."
                    value="<?php echo htmlspecialchars($buscar); ?>"
                    style="width:100%; padding:10px 14px 10px 38px; border:1px solid #d1d5db; border-radius:6px; font-size:13px; outline:none; background:#f9fafb; transition:all 0.2s;"
                    onfocus="this.style.background='#fff'; this.style.borderColor='#7A1FA2'; this.style.boxShadow='0 0 0 3px rgba(122, 31, 162, 0.1)';"
                    onblur="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db'; this.style.boxShadow='none';">
            </div>

            <button type="submit" class="btn-nuevo" style="padding:10px 20px; font-size:13px; cursor:pointer;">
                Buscar
            </button>

            <?php if ($buscar != "") { ?>

                <a
                    href="inventario.php"
                    class="btn-cancelar"
                    style="display:flex; align-items:center; padding:10px 16px; font-size:13px; text-decoration:none;">
                    Limpiar
                </a>

            <?php } ?>

        </form>

    </div>


    <!-- TABLA -->

    <div class="card-form">

        <h2 style="margin-bottom:20px;">
            Productos registrados
        </h2>

        <?php if ($productos->num_rows > 0) { ?>

            <table class="tabla">

                <thead>

                    <tr>

                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Nombre</th>
                        <th>Presentación</th>
                        <th>Stock</th>
                        <th>Precio Venta</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($fila = $productos->fetch_assoc()) { ?>

                        <?php

                        // Determinar si el stock está bajo
                        $stockBajo = $fila["stock"] <= $fila["stock_minimo"];

                        ?>

                        <tr
                            <?php if ($stockBajo) { ?>
                            style="background:#fee2e2;"
                            <?php } ?>>

                            <td>
                                <?php
                                echo htmlspecialchars($fila["categoria"]);
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars($fila["marca"]);
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars($fila["nombre"]);
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars($fila["presentacion"]);
                                ?>
                            </td>

                            <td>

                                <?php if ($stockBajo) { ?>

                                    <strong style="color:#dc2626;">
                                        <?php echo $fila["stock"]; ?>
                                    </strong>

                                    <span
                                        style="
                                        color:#dc2626;
                                        font-size:12px;
                                        display:block;
                                        ">
                                        Stock bajo
                                    </span>

                                <?php } else { ?>

                                    <?php echo $fila["stock"]; ?>

                                <?php } ?>

                            </td>

                            <td>
                                $
                                <?php
                                echo number_format(
                                    $fila["precio_venta"],
                                    0,
                                    ",",
                                    "."
                                );
                                ?>
                            </td>

                            <td>
                                <div style="display:flex; gap:8px;">
                                    <!-- Botón Editar (Azul) -->
                                    <a href="producto_editar.php?id=<?php echo $fila["id_producto"]; ?>"
                                        style="background-color: #2563eb; color: #ffffff; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; transition: background 0.2s;"
                                        onmouseover="this.style.background='#1d4ed8'"
                                        onmouseout="this.style.background='#2563eb'">
                                        Editar
                                    </a>

                                    <!-- Botón Eliminar (Rojo) -->
                                    <a href="producto_eliminar.php?id=<?php echo $fila["id_producto"]; ?>"
                                        style="background-color: #dc2626; color: #ffffff; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; transition: background 0.2s;"
                                        onclick="return confirm('¿Está seguro de eliminar este producto?');"
                                        onmouseover="this.style.background='#b91c1c'"
                                        onmouseout="this.style.background='#dc2626'">
                                        Eliminar
                                    </a>
                                </div>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="sin-registros">

                <?php if ($buscar != "") { ?>

                    No se encontraron productos para:
                    <strong>
                        <?php echo htmlspecialchars($buscar); ?>
                    </strong>

                <?php } else { ?>

                    No existen productos registrados.

                <?php } ?>

            </div>

        <?php } ?>

    </div>

</div>

