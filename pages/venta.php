<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Buscar productos

$buscar = "";

if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

if ($buscar == "") {

    $sql = "SELECT *
            FROM inventario
            WHERE stock > 0
            ORDER BY nombre ASC";

    $stmt = $conn->prepare($sql);
} else {

    $texto = "%" . $buscar . "%";

    $sql = "SELECT *
            FROM inventario
            WHERE stock > 0
            AND (
                nombre LIKE ?
                OR marca LIKE ?
                OR categoria LIKE ?
            )
            ORDER BY nombre ASC";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sss",
        $texto,
        $texto,
        $texto
    );
}

$stmt->execute();

$productos = $stmt->get_result();

$mensaje = "";

if (isset($_GET["success"]) && $_GET["success"] == "1") {

    $id_venta = isset($_GET["id_venta"])
        ? intval($_GET["id_venta"])
        : 0;

    $mensaje = "Venta registrada correctamente.";

    if ($id_venta > 0) {
        $mensaje .= " Número de venta: #" . $id_venta;
    }
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>


<div class="contenido">

    <?php if (!empty($mensaje)) { ?>

        <div
            style="
            background:#dcfce7;
            color:#166534;
            border:1px solid #86efac;
            padding:12px 15px;
            border-radius:8px;
            margin-bottom:20px;
            font-weight:600;
        ">

            <?php echo htmlspecialchars($mensaje); ?>

        </div>

    <?php } ?>

    <div class="encabezado">

        <div>
            <h1>Ventas</h1>
            <p>Registrar y consultar ventas</p>
        </div>

        <div style="display:flex; gap:10px;">

            <a
                href="ventas.php"
                class="btn-nuevo">

                Historial de ventas

            </a>

            <a
                href="inventario.php"
                class="btn-cancelar">

                Inventario

            </a>

        </div>

    </div>


    <div class="card-form">

        <h2>Registrar Venta</h2>


        <!-- BUSCADOR -->


        <form method="GET" style="margin-bottom:25px; background: #f9fafb; padding: 20px; border-radius: 10px; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display:flex; gap:12px; align-items: center;">
                <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>"
                    placeholder="Buscar producto por nombre, marca o categoría..."
                    style="flex:1; padding: 12px 16px; border: 1px solid #d1d5db; border-radius: 8px; outline: none; font-size: 14px; background-color: #ffffff; transition: all 0.3s;">

                <button type="submit" class="btn-nuevo" style="padding: 12px 24px; font-size: 14px; border-radius: 8px; cursor: pointer; border: none; font-weight: 600;">
                    Buscar
                </button>
            </div>
        </form>


        <!-- PRODUCTOS -->

        <h3>Productos disponibles</h3>


        <?php if ($productos->num_rows > 0) { ?>

            <table class="tabla">

                <thead>

                    <tr>

                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Presentación</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Agregar</th>

                    </tr>

                </thead>


                <tbody>

                    <?php while ($producto = $productos->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars($producto["nombre"]);
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars($producto["categoria"]);
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars($producto["marca"]);
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars($producto["presentacion"]);
                                ?>
                            </td>


                            <td>
                                $
                                <?php
                                echo number_format(
                                    $producto["precio_venta"],
                                    0,
                                    ",",
                                    "."
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo $producto["stock"];
                                ?>
                            </td>


                            <td>
                                <button
                                    type="button"
                                    style="background-color: #7A1FA2; color: white; border: none; padding: 8px 14px; font-size: 13px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background-color 0.2s, transform 0.1s;"
                                    onmouseover="this.style.backgroundColor='#7A1FA2'"
                                    onmouseout="this.style.backgroundColor='#7A1FA2'"
                                    onmousedown="this.style.transform='scale(0.96)'"
                                    onmouseup="this.style.transform='scale(1)'"
                                    onclick="agregarProducto(
                                    <?php echo $producto['id_producto']; ?>,
                                    '<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES); ?>',
                                    <?php echo $producto['precio_venta']; ?>,
                                    <?php echo $producto['stock']; ?>
                                    )">
                                    Agregar
                                </button>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="sin-registros">

                No se encontraron productos disponibles.

            </div>

        <?php } ?>


        <br>


        <!-- DETALLE DE LA VENTA -->

        <h3>Detalle de la venta</h3>


        <form method="POST" action="venta_guardar.php" id="formVenta">


            <table class="tabla">

                <thead>

                    <tr>

                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                        <th>Acción</th>

                    </tr>

                </thead>


                <tbody id="detalleVenta">

                    <!-- Los productos aparecerán aquí -->

                </tbody>

            </table>


            <br>


            <!-- DESCUENTO POR PORCENTAJE -->

            <div class="campo">

                <label>Descuento (%)</label>

                <input
                    type="number"
                    name="descuento"
                    id="descuento"
                    value="0"
                    min="0"
                    max="100"
                    step="1"
                    oninput="calcularTotal()"
                    placeholder="Ej. 10 para 10%">

            </div>


            <!-- MÉTODO DE PAGO -->

            <div class="campo">

                <label>Método de pago</label>

                <select name="metodo_pago" required>

                    <option value="">
                        Seleccione
                    </option>

                    <option value="Efectivo">
                        Efectivo
                    </option>

                    <option value="Tarjeta">
                        Tarjeta
                    </option>

                    <option value="Transferencia">
                        Transferencia
                    </option>

                    <option value="Nequi">
                        Nequi
                    </option>

                    <option value="Bancolombia">
                        Bancolombia
                    </option>

                    <option value="Sistecredito">
                        Sistecredito
                    </option>

                </select>

            </div>


            <!-- TOTAL -->

            <div
                style="
                    text-align:right;
                    margin-top:20px;
                    font-size:20px;
                    font-weight:bold;
                ">

                Total:

                $

                <span id="totalVenta">
                    0
                </span>

            </div>


            <br>


            <button
                type="submit"
                class="btn-guardar">

                Guardar Venta

            </button>


        </form>

    </div>

</div>


<script>
    let productosVenta = [];


    // Agregar producto

    function agregarProducto(
        id,
        nombre,
        precio,
        stock
    ) {

        let existente = productosVenta.find(
            producto => producto.id === id
        );


        if (existente) {

            if (existente.cantidad < stock) {

                existente.cantidad++;

            } else {

                alert("No hay suficiente stock.");

            }

        } else {

            productosVenta.push({

                id: id,
                nombre: nombre,
                precio: precio,
                stock: stock,
                cantidad: 1

            });

        }


        mostrarVenta();

    }


    // Mostrar productos

    function mostrarVenta() {

        let tbody =
            document.getElementById("detalleVenta");

        tbody.innerHTML = "";


        productosVenta.forEach(
            (producto, indice) => {

                let subtotal =
                    producto.precio *
                    producto.cantidad;


                tbody.innerHTML += `

                <tr>

                    <td>

                        ${producto.nombre}

                        <input
                            type="hidden"
                            name="productos[${indice}][id]"
                            value="${producto.id}">

                    </td>


                    <td>

                        <input
                            type="number"
                            name="productos[${indice}][cantidad]"
                            value="${producto.cantidad}"
                            min="1"
                            max="${producto.stock}"
                            onchange="cambiarCantidad(
                                ${indice},
                                this.value
                            )"
                            style="width:80px;">

                    </td>


                    <td>

                        $
                        ${formatearPrecio(
                            producto.precio
                        )}

                        <input
                            type="hidden"
                            name="productos[${indice}][precio]"
                            value="${producto.precio}">

                    </td>


                    <td>

                        $
                        ${formatearPrecio(
                            subtotal
                        )}

                    </td>
                    <td>
                        <button
                            type="button"
                            class="btn-eliminar"
                            style="background-color: #dc2626; color: white; border: none; padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background-color 0.2s;"
                            onmouseover="this.style.backgroundColor='#b91c1c'"
                            onmouseout="this.style.backgroundColor='#dc2626'"
                            onclick="eliminarProducto(
                                ${indice}
                            )">
                            Eliminar
                        </button>
                    </td>
                </tr>

            `;

            }
        );


        calcularTotal();

    }


    // Cambiar cantidad

    function cambiarCantidad(
        indice,
        cantidad
    ) {

        cantidad = parseInt(cantidad);


        if (
            cantidad < 1 ||
            cantidad > productosVenta[indice].stock
        ) {

            alert("Cantidad no válida.");

            mostrarVenta();

            return;

        }


        productosVenta[indice].cantidad =
            cantidad;


        mostrarVenta();

    }


    // Eliminar producto

    function eliminarProducto(indice) {

        productosVenta.splice(
            indice,
            1
        );

        mostrarVenta();

    }


    // Calcular total con porcentaje

    function calcularTotal() {

        let subtotal = 0;


        productosVenta.forEach(
            producto => {

                subtotal +=
                    producto.precio *
                    producto.cantidad;

            }
        );


        let porcentajeDescuento =
            parseFloat(
                document.getElementById(
                    "descuento"
                ).value
            ) || 0;


        // Validar que el porcentaje esté entre 0 y 100
        if (porcentajeDescuento < 0) porcentajeDescuento = 0;
        if (porcentajeDescuento > 100) porcentajeDescuento = 100;


        // Calcular el valor del descuento en dinero basado en el porcentaje
        let valorDescuento = (subtotal * porcentajeDescuento) / 100;


        let total =
            subtotal - valorDescuento;


        if (total < 0) {
            total = 0;
        }


        document.getElementById(
                "totalVenta"
            ).innerText =
            formatearPrecio(total);

    }


    // Formatear precio

    function formatearPrecio(numero) {

        return new Intl.NumberFormat(
            "es-CO"
        ).format(numero);

    }
</script>


