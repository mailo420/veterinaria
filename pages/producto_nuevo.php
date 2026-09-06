<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">

        <h1>Nuevo Producto</h1>

        <a
            href="inventario.php"
            class="btn-cancelar">
            ← Volver
        </a>

    </div>


    <div class="card-form">

        <h2>Registrar Producto</h2>

        <form method="POST" action="producto_guardar.php">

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

                            <option value="Concentrado">
                                Concentrado
                            </option>

                            <option value="Medicamento">
                                Medicamento
                            </option>

                            <option value="Comida húmeda">
                                Comida húmeda
                            </option>

                            <option value="Juguete">
                                Juguete
                            </option>
 
                            <option value="Accesorio">
                                Accesorio
                            </option>

                            <option value="Cama">
                                Cama
                            </option>

                            <option value="Arena">
                                Arena
                            </option>

                            <option value="Higiene">
                                Higiene
                            </option>

                            <option value="Vitaminas">
                                Vitaminas
                            </option>

                            <option value="Antiparasitarios">
                                Antiparasitarios
                            </option>

                            <option value="Otros">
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
                            placeholder="Ej: Chunky"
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
                            placeholder="Ej: Adultos"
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
                            placeholder="Ej: 25 kg">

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
                            placeholder="0"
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
                            placeholder="0"
                            required>

                    </div>


                    <!-- STOCK -->

                    <div class="campo">

                        <label for="stock">
                            Stock inicial
                        </label>

                        <input
                            type="number"
                            name="stock"
                            id="stock"
                            min="0"
                            value="0"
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
                            value="5"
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
                    Guardar Producto
                </button>

            </div>

        </form>

    </div>

</div>

