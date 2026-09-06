<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");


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

$total_productos = 0;
$productos_stock_bajo = 0;
$valor_inventario = 0;

$productos = [];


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

?>

<div class="contenido" style="padding: 25px; background: #f8fafc; min-height: 100vh;">

    <!-- ==========================================
         ENCABEZADO 
    =========================================== -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0;">
                Reporte de Inventario
            </h1>
            <p style="font-size: 14px; color: #64748b; margin: 0;">
                Control de existencias y productos con stock bajo
            </p>
        </div>

        <div>
            <a
                href="reportes.php"
                style="
                    background:#6b7280;
                    color:white;
                    padding:12px 18px;
                    border-radius:6px;
                    text-decoration:none;
                    font-size:16px;
                    font-weight:600;
                    display:inline-flex;
                    align-items:center;
                    gap:5px;
                    transition:background 0.2s;
                "
                onmouseover="this.style.background='#4b5563';"
                onmouseout="this.style.background='#6b7280';">
                ← Volver
            </a>
        </div>
    </div>


    <!-- ==========================================
         FILTROS MODERNOS
    =========================================== -->
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <form method="GET" id="formFiltros">
            <div style="display: grid; grid-template-columns: 2fr 1.2fr 1.2fr auto auto; gap: 15px; align-items: end;">

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Buscar producto
                    </label>
                    <input
                        type="text"
                        name="buscar"
                        id="inputBuscar"
                        value="<?= htmlspecialchars($buscar) ?>"
                        placeholder="Nombre, marca, categoría..."
                        style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s;"
                        onfocus="this.style.borderColor='#7A1FA2';"
                        onblur="this.style.borderColor='#cbd5e1';">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Categoría
                    </label>
                    <select
                        name="categoria"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff; outline: none;">
                        <option value="">Todas</option>
                        <?php
                        $categorias = [
                            "Concentrado",
                            "Medicamento",
                            "Comida húmeda",
                            "Juguete",
                            "Accesorio",
                            "Cama",
                            "Arena",
                            "Higiene",
                            "Vitaminas",
                            "Antiparasitarios",
                            "Otros"
                        ];
                        foreach ($categorias as $cat):
                        ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $categoria == $cat ? "selected" : "" ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Stock
                    </label>
                    <select
                        name="stock"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff; outline: none;">
                        <option value="">Todos</option>
                        <option value="bajo" <?= $stock == "bajo" ? "selected" : "" ?>>Stock bajo</option>
                    </select>
                </div>

                <div>
                    <button
                        type="submit"
                        style="background: #7A1FA2; color: white; border: none; padding: 10px 20px; font-size: 14px; font-weight: 600; border-radius: 8px; cursor: pointer; transition: background 0.2s; display: inline-flex; align-items: center; justify-content: center; height: 41px;"
                        onmouseover="this.style.background='#6a1b9a';"
                        onmouseout="this.style.background='#7A1FA2';">
                        Filtrar
                    </button>
                </div>

                <div>
                    <a
                        href="?"
                        style="background: #64748b; color: white; border: none; padding: 10px 16px; font-size: 14px; font-weight: 600; border-radius: 8px; cursor: pointer; text-decoration: none; transition: background 0.2s; display: inline-flex; align-items: center; justify-content: center; height: 41px;"
                        onmouseover="this.style.background='#475569';"
                        onmouseout="this.style.background='#64748b';">
                        Limpiar
                    </a>
                </div>

            </div>
        </form>
    </div>


    <!-- ==========================================
         RESUMEN (TARJETAS KPI)
    =========================================== -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">

        <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #7A1FA2;">
            <span style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Productos Encontrados</span>
            <h2 style="font-size: 28px; font-weight: 700; color: #7A1FA2; margin: 8px 0 0 0;">
                <?= $total_productos ?>
            </h2>
        </div>

        <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #dc2626;">
            <span style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Stock Bajo</span>
            <h2 style="font-size: 28px; font-weight: 700; color: #dc2626; margin: 8px 0 0 0;">
                <?= $productos_stock_bajo ?>
            </h2>
        </div>

        <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #1F4E79;">
            <span style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Valor del Inventario</span>
            <h2 style="font-size: 26px; font-weight: 700; color: #1F4E79; margin: 8px 0 2px 0;">
                $ <?= number_format($valor_inventario, 0, ",", ".") ?>
            </h2>
            <small style="font-size: 11px; color: #94a3b8;">Calculado según precio de compra</small>
        </div>

    </div>


    <!-- ==========================================
         BOTONES DE EXPORTACIÓN
    =========================================== -->
    <div style="margin-bottom: 20px; display: flex; gap: 12px; flex-wrap: wrap;">
        <a
            href="reporte_inventario_pdf.php?<?= http_build_query($_GET) ?>"
            target="_blank"
            style="background: #7A1FA2; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: background 0.2s;"
            onmouseover="this.style.background='#6a1b9a';"
            onmouseout="this.style.background='#7A1FA2';">
            Generar PDF
        </a>

        <a
            href="reporte_inventario_excel.php?<?= http_build_query($_GET) ?>"
            style="background: #7A1FA2; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: background 0.2s;"
            onmouseover="this.style.background='#6a1b9a';"
            onmouseout="this.style.background='#7A1FA2';">
            Generar Excel
        </a>
    </div>


    <!-- ==========================================
         TABLA DE DETALLE
    =========================================== -->
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

        <h2 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 15px 0;">
            Detalle del inventario
        </h2>

        <div style="overflow-x:auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #f1f5f9; color: #334155; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 10px; font-weight: 600;">Categoría</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Marca</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Nombre</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Presentación</th>
                        <th style="padding: 12px 10px; font-weight: 600;">P. Compra</th>
                        <th style="padding: 12px 10px; font-weight: 600;">P. Venta</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Stock</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Mín.</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Estado</th>
                        <th style="padding: 12px 10px; font-weight: 600;">Registro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_productos > 0): ?>
                        <?php foreach ($productos as $producto): ?>
                            <?php
                            $stock_bajo = $producto["stock"] <= $producto["stock_minimo"];
                            ?>
                            <tr style="border-bottom: 1px solid #f1f5f9; <?= $stock_bajo ? 'background:#fef2f2;' : '' ?>">
                                <td style="padding: 12px 10px; color: #475569;"><?= htmlspecialchars($producto["categoria"]) ?></td>
                                <td style="padding: 12px 10px; color: #475569;"><?= htmlspecialchars($producto["marca"]) ?></td>
                                <td style="padding: 12px 10px; color: #1e293b; font-weight: 600;"><?= htmlspecialchars($producto["nombre"]) ?></td>
                                <td style="padding: 12px 10px; color: #475569;"><?= htmlspecialchars($producto["presentacion"]) ?></td>
                                <td style="padding: 12px 10px; color: #475569;">$ <?= number_format($producto["precio_compra"], 0, ",", ".") ?></td>
                                <td style="padding: 12px 10px; color: #475569;">$ <?= number_format($producto["precio_venta"], 0, ",", ".") ?></td>
                                <td style="padding: 12px 10px; font-weight: bold; color: <?= $stock_bajo ? '#dc2626' : '#166534' ?>;">
                                    <?= $producto["stock"] ?>
                                </td>
                                <td style="padding: 12px 10px; color: #64748b;"><?= $producto["stock_minimo"] ?></td>
                                <td style="padding: 12px 10px;">
                                    <?php if ($stock_bajo): ?>
                                        <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                            STOCK BAJO
                                        </span>
                                    <?php else: ?>
                                        <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                            Disponible
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 10px; color: #64748b;">
                                    <?= !empty($producto["fecha_registro"]) ? date("d/m/Y", strtotime($producto["fecha_registro"])) : "" ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 30px; color: #94a3b8;">
                                No se encontraron productos con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
document.getElementById('inputBuscar').addEventListener('input', function() {
    if (this.value.trim() === '') {
        const url = new URL(window.location.href);
        url.searchParams.delete('buscar');
        window.location.href = url.pathname + (url.search ? url.search : '');
    }
});
</script>
