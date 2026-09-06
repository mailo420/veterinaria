<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


// Verificar ID

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: inventario.php");
    exit();
}

$id = intval($_GET["id"]);


// Buscar producto

$sql = "SELECT *
        FROM inventario
        WHERE id_producto=?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

$producto = $resultado->fetch_assoc();


// Verificar que exista

if (!$producto) {
    die("Producto no encontrado.");
}


include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">

        <h1>Editar Producto</h1>

        <a
            href="inventario.php"
            class="btn-cancelar">
            ← Volver
        </a>

    </div>


    <div class="card-form">

        <h2>Actualizar Producto</h2>

        <form
            method="POST"
            action="producto_actualizar.php">

            <!-- ID DEL PRODUCTO -->

            <input
                type="hidden"
                name="id_producto"
                value="<?php echo $producto["id_producto"]; ?>"
            >


            <div class="seccion-formulario">

                <h3>Información del producto</h3>

                <div class="grid-consulta">


                    <!-- CATEGORÍA -->

                    <div class="campo">

                        <label for="categoria">
                            Categoría
                        </label>

                        <select
                            name="categoria"
                            id="categoria"
                            required>

                            <option value="">
                                Seleccione una categoría
                            </option>

                            <option
                                value="Concentrado"
                                <?php if ($producto["categoria"] == "Concentrado") echo "selected"; ?>>
                                Concentrado
                            </option>

                            <option
                                value="Medicamento"
                                <?php if ($producto["categoria"] == "Medicamento") echo "selected"; ?>>
                                Medicamento
                            </option>

                            <option
                                value="Comida húmeda"
                                <?php if ($producto["categoria"] == "Comida húmeda") echo "selected"; ?>>
                                Comida húmeda
                            </option>

                            <option
                                value="Juguete"
                                <?php if ($producto["categoria"] == "Juguete") echo "selected"; ?>>
                                Juguete
                            </option>

                            <option
                                value="Accesorio"
                                <?php if ($producto["categoria"] == "Accesorio") echo "selected"; ?>>
                                Accesorio
                            </option>

                            <option
                                value="Cama"
                                <?php if ($producto["categoria"] == "Cama") echo "selected"; ?>>
                                Cama
                            </option>

                            <option
                                value="Arena"
                                <?php if ($producto["categoria"] == "Arena") echo "selected"; ?>>
                                Arena
                            </option>

                            <option
                                value="Higiene"
                                <?php if ($producto["categoria"] == "Higiene") echo "selected"; ?>>
                                Higiene
                            </option>

                            <option
                                value="Vitaminas"
                                <?php if ($producto["categoria"] == "Vitaminas") echo "selected"; ?>>
                                Vitaminas
                            </option>

                            <option
                                value="Antiparasitarios"
                                <?php if ($producto["categoria"] == "Antiparasitarios") echo "selected"; ?>>
                                Antiparasitarios
                            </option>

                            <option
                                value="Otros"
                                <?php if ($producto["categoria"] == "Otros") echo "selected"; ?>>
                                Otros
                            </option>

                        </select>

                    </div>


                    <!-- MARCA -->

                    <div class="campo">

                        <label for="marca">
                            Marca
                        </label>

                        <input
                            type="text"
                            name="marca"
                            id="marca"
                            value="<?php echo htmlspecialchars($producto["marca"]); ?>"
                            required>

                    </div>


                    <!-- NOMBRE -->

                    <div class="campo">

                        <label for="nombre">
                            Nombre del producto
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            id="nombre"
                            value="<?php echo htmlspecialchars($producto["nombre"]); ?>"
                            required>

                    </div>


                    <!-- PRESENTACIÓN -->

                    <div class="campo">

                        <label for="presentacion">
                            Presentación
                        </label>

                        <input
                            type="text"
                            name="presentacion"
                            id="presentacion"
                            value="<?php echo htmlspecialchars($producto["presentacion"]); ?>">

                    </div>


                    <!-- PRECIO COMPRA -->

                    <div class="campo">

                        <label for="precio_compra">
                            Precio de compra
                        </label>

                        <input
                            type="number"
                            name="precio_compra"
                            id="precio_compra"
                            min="0"
                            step="0.01"
                            value="<?php echo $producto["precio_compra"]; ?>"
                            required>

                    </div>


                    <!-- PRECIO VENTA -->

                    <div class="campo">

                        <label for="precio_venta">
                            Precio de venta
                        </label>

                        <input
                            type="number"
                            name="precio_venta"
                            id="precio_venta"
                            min="0"
                            step="0.01"
                            value="<?php echo $producto["precio_venta"]; ?>"
                            required>

                    </div>


                    <!-- STOCK -->

                    <div class="campo">

                        <label for="stock">
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            id="stock"
                            min="0"
                            value="<?php echo $producto["stock"]; ?>"
                            required>

                    </div>


                    <!-- STOCK MÍNIMO -->

                    <div class="campo">

                        <label for="stock_minimo">
                            Stock mínimo
                        </label>

                        <input
                            type="number"
                            name="stock_minimo"
                            id="stock_minimo"
                            min="0"
                            value="<?php echo $producto["stock_minimo"]; ?>"
                            required>

                    </div>


                </div>

            </div>


            <!-- BOTONES -->

            <div class="botones-consulta">

                <a
                    href="inventario.php"
                    class="btn-cancelar">
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn-guardar">
                    Actualizar Producto
                </button>

            </div>

        </form>

    </div>

</div>

