<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

date_default_timezone_set("America/Bogota");

$periodo = isset($_GET["periodo"]) ? $_GET["periodo"] : "mes";
$fecha_inicio_custom = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : "";
$fecha_fin_custom = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : date("Y-m-d");

$fecha_inicio = "";
$fecha_fin = date("Y-m-d");

$anio_actual = date("Y");

switch ($periodo) {
    case "hoy":
        $fecha_inicio = date("Y-m-d");
        break;

    case "semana":
        $fecha_inicio = date("Y-m-d", strtotime("-6 days"));
        break;

    case "mes":
        $fecha_inicio = date("Y-m-01");
        break;

    case "anio":
        $fecha_inicio = date("Y-01-01");
        break;

    case "historico":
        $fecha_inicio = "2000-01-01";
        break;

    // Meses específicos del año actual
    case "enero":
        $fecha_inicio = "$anio_actual-01-01";
        $fecha_fin = "$anio_actual-01-31";
        break;
    case "febrero":
        $bisiesto = (($anio_actual % 4 == 0 && $anio_actual % 100 != 0) || ($anio_actual % 400 == 0)) ? "29" : "28";
        $fecha_inicio = "$anio_actual-02-01";
        $fecha_fin = "$anio_actual-02-$bisiesto";
        break;
    case "marzo":
        $fecha_inicio = "$anio_actual-03-01";
        $fecha_fin = "$anio_actual-03-31";
        break;
    case "abril":
        $fecha_inicio = "$anio_actual-04-01";
        $fecha_fin = "$anio_actual-04-30";
        break;
    case "mayo":
        $fecha_inicio = "$anio_actual-05-01";
        $fecha_fin = "$anio_actual-05-31";
        break;
    case "junio":
        $fecha_inicio = "$anio_actual-06-01";
        $fecha_fin = "$anio_actual-06-30";
        break;
    case "julio":
        $fecha_inicio = "$anio_actual-07-01";
        $fecha_fin = "$anio_actual-07-31";
        break;
    case "agosto":
        $fecha_inicio = "$anio_actual-08-01";
        $fecha_fin = "$anio_actual-08-31";
        break;
    case "septiembre":
        $fecha_inicio = "$anio_actual-09-01";
        $fecha_fin = "$anio_actual-09-30";
        break;
    case "octubre":
        $fecha_inicio = "$anio_actual-10-01";
        $fecha_fin = "$anio_actual-10-31";
        break;
    case "noviembre":
        $fecha_inicio = "$anio_actual-11-01";
        $fecha_fin = "$anio_actual-11-30";
        break;
    case "diciembre":
        $fecha_inicio = "$anio_actual-12-01";
        $fecha_fin = "$anio_actual-12-31";
        break;

    case "rango":
        $fecha_inicio = !empty($fecha_inicio_custom) ? $fecha_inicio_custom : date("Y-m-01");
        $fecha_fin = !empty($fecha_fin_custom) ? $fecha_fin_custom : date("Y-m-d");
        break;

    default:
        $fecha_inicio = date("Y-m-01");
        $periodo = "mes";
        break;
}

/* =========================================================
   INGRESOS POR VENTAS
   ========================================================= */

$sql_ventas = "
    SELECT 
        COUNT(*) AS cantidad_ventas,
        COALESCE(SUM(total), 0) AS total_ventas,
        COALESCE(SUM(descuento), 0) AS total_descuentos
    FROM ventas
    WHERE fecha BETWEEN ? AND ?
";

$stmt_ventas = $conn->prepare($sql_ventas);
$stmt_ventas->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_ventas->execute();

$resultado_ventas = $stmt_ventas->get_result();
$datos_ventas = $resultado_ventas->fetch_assoc();

$cantidad_ventas = (int)$datos_ventas["cantidad_ventas"];
$total_ventas = (float)$datos_ventas["total_ventas"];
$total_descuentos = (float)$datos_ventas["total_descuentos"];

/* =========================================================
   INGRESOS POR SPA / BAÑOS
   ========================================================= */

$sql_banos = "
    SELECT 
        COUNT(*) AS cantidad_banos,
        COALESCE(SUM(precio), 0) AS total_banos
    FROM banos
    WHERE fecha BETWEEN ? AND ?
    AND LOWER(estado) = 'finalizado'
";

$stmt_banos = $conn->prepare($sql_banos);
$stmt_banos->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_banos->execute();

$resultado_banos = $stmt_banos->get_result();
$datos_banos = $resultado_banos->fetch_assoc();

$cantidad_banos = (int)$datos_banos["cantidad_banos"];
$total_banos = (float)$datos_banos["total_banos"];

/* =========================================================
   CONSULTAS REALIZADAS Y SUS INGRESOS
   ========================================================= */

$sql_consultas = "
    SELECT 
        COUNT(*) AS cantidad_consultas,
        COALESCE(SUM(precio), 0) AS total_consultas
    FROM consultas
    WHERE fecha BETWEEN ? AND ?
";

$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_consultas->execute();

$resultado_consultas = $stmt_consultas->get_result();
$datos_consultas = $resultado_consultas->fetch_assoc();

$cantidad_consultas = (int)$datos_consultas["cantidad_consultas"];
$total_consultas = (float)$datos_consultas["total_consultas"];

/* =========================================================
   INGRESO TOTAL (Ventas + Baños + Consultas)
   ========================================================= */

$ingreso_total = $total_ventas + $total_banos + $total_consultas;

/* =========================================================
   VENTAS POR MÉTODO DE PAGO
   ========================================================= */

$sql_metodos = "
    SELECT 
        metodo_pago,
        COUNT(*) AS cantidad,
        COALESCE(SUM(total), 0) AS total
    FROM ventas
    WHERE fecha BETWEEN ? AND ?
    GROUP BY metodo_pago
    ORDER BY total DESC
";

$stmt_metodos = $conn->prepare($sql_metodos);
$stmt_metodos->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_metodos->execute();

$resultado_metodos = $stmt_metodos->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <!-- ENCABEZADO -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0;">
                Reporte Financiero
            </h1>
            <p style="font-size: 14px; color: #64748b; margin: 0;">
                Balance general de ingresos del período seleccionado
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <!-- Botón Generar PDF -->
            <a href="reporte_financiero_pdf.php?periodo=<?= $periodo ?>&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>" 
               target="_blank"
               style="background: #7A1FA2; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;"
               onmouseover="this.style.background='#6a1b9a';" onmouseout="this.style.background='#7A1FA2';">
                 Generar PDF
            </a>

            <!-- Botón Generar Excel -->
            <a href="reporte_financiero_excel.php?periodo=<?= $periodo ?>&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>" 
               target="_blank"
               style="background: #7A1FA2; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;"
               onmouseover="this.style.background='#6a1b9a';" onmouseout="this.style.background='#7A1FA2';">
                 Generar Excel
            </a>

            <!-- Botón Volver -->
            <a href="reportes.php"
               style="background: #6b7280; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; transition: background 0.2s;"
               onmouseover="this.style.background='#4b5563';" onmouseout="this.style.background='#6b7280';">
                ← Volver
            </a>
        </div>
    </div>
    
    <!-- BARRA DE FILTROS ESTÉTICA -->
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0; margin-bottom: 25px;">
        <form method="GET" style="display: flex; flex-direction: column; gap: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                
                <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 280px;">
                    <label style="font-size: 14px; font-weight: 600; color: #334155; white-space: nowrap;">Período:</label>
                    <select name="periodo" id="select_periodo" class="form-control" onchange="toggleRangoFechas(this.value)" style="flex: 1; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background-color: #f8fafc; color: #1e293b; outline: none;">
                        <optgroup label="Generales">
                            <option value="hoy" <?= $periodo == "hoy" ? "selected" : "" ?>>Hoy</option>
                            <option value="semana" <?= $periodo == "semana" ? "selected" : "" ?>>Últimos 7 días</option>
                            <option value="mes" <?= $periodo == "mes" ? "selected" : "" ?>>Este mes (Actual)</option>
                            <option value="anio" <?= $periodo == "anio" ? "selected" : "" ?>>Este año (<?= $anio_actual ?>)</option>
                            <option value="historico" <?= $periodo == "historico" ? "selected" : "" ?>>Histórico</option>
                        </optgroup>
                        <optgroup label="Meses del año (<?= $anio_actual ?>)">
                            <option value="enero" <?= $periodo == "enero" ? "selected" : "" ?>>Enero</option>
                            <option value="febrero" <?= $periodo == "febrero" ? "selected" : "" ?>>Febrero</option>
                            <option value="marzo" <?= $periodo == "marzo" ? "selected" : "" ?>>Marzo</option>
                            <option value="abril" <?= $periodo == "abril" ? "selected" : "" ?>>Abril</option>
                            <option value="mayo" <?= $periodo == "mayo" ? "selected" : "" ?>>Mayo</option>
                            <option value="junio" <?= $periodo == "junio" ? "selected" : "" ?>>Junio</option>
                            <option value="julio" <?= $periodo == "julio" ? "selected" : "" ?>>Julio</option>
                            <option value="agosto" <?= $periodo == "agosto" ? "selected" : "" ?>>Agosto</option>
                            <option value="septiembre" <?= $periodo == "septiembre" ? "selected" : "" ?>>Septiembre</option>
                            <option value="octubre" <?= $periodo == "octubre" ? "selected" : "" ?>>Octubre</option>
                            <option value="noviembre" <?= $periodo == "noviembre" ? "selected" : "" ?>>Noviembre</option>
                            <option value="diciembre" <?= $periodo == "diciembre" ? "selected" : "" ?>>Diciembre</option>
                        </optgroup>
                        <optgroup label="Personalizado">
                            <option value="rango" <?= $periodo == "rango" ? "selected" : "" ?>>Rango de fechas específico...</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-nuevo" style="background: #7A1FA2; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#6a1b9a';" onmouseout="this.style.background='#7A1FA2';">
                        Generar reporte
                    </button>
                </div>
            </div>

            <!-- CONTENEDOR DE RANGO DE FECHAS PERSONALIZADO -->
            <div id="div_rango_fechas" style="display: <?= $periodo == 'rango' ? 'flex' : 'none' ?>; gap: 15px; align-items: center; background: #f1f5f9; padding: 12px; border-radius: 8px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 13px; font-weight: 600; color: #334155;">Desde:</label>
                    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio_custom) ?>" style="padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: white;">
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 13px; font-weight: 600; color: #334155;">Hasta:</label>
                    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin_custom) ?>" style="padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: white;">
                </div>
                <span style="font-size: 12px; color: #64748b;">* Selecciona las fechas de inicio y fin para ajustar el balance a tu medida.</span>
            </div>
        </form>
    </div>

    <!-- SCRIPT JS PARA MOSTRAR/OCULTAR LOS INPUTS DE FECHA PERSONALIZADA -->
    <script>
    function toggleRangoFechas(valor) {
        const contenedor = document.getElementById('div_rango_fechas');
        if (valor === 'rango') {
            contenedor.style.display = 'flex';
        } else {
            contenedor.style.display = 'none';
        }
    }
    </script>

    <!-- TARJETAS DE MÉTRICAS -->
    <div style="
        display:grid;
        grid-template-columns:repeat(4, 1fr);
        gap:20px;
        margin-top:20px;
    ">
        <div class="card-reporte">
            <div class="contenido-reporte">
                <h3>Ingresos Totales</h3>
                <p>Ventas + SPA + Consultas</p>
                <strong style="font-size:22px; color:#7A1FA2;">
                    $ <?= number_format($ingreso_total, 0, ",", ".") ?>
                </strong>
            </div>
        </div>

        <div class="card-reporte">
            <div class="contenido-reporte">
                <h3>Ventas</h3>
                <p><?= $cantidad_ventas ?> ventas realizadas</p>
                <strong style="font-size:22px; color:#1F4E79;">
                    $ <?= number_format($total_ventas, 0, ",", ".") ?>
                </strong>
            </div>
        </div>

        <div class="card-reporte">
            <div class="contenido-reporte">
                <h3>Servicios SPA</h3>
                <p><?= $cantidad_banos ?> baños finalizados</p>
                <strong style="font-size:22px; color:#166534;">
                    $ <?= number_format($total_banos, 0, ",", ".") ?>
                </strong>
            </div>
        </div>

        <div class="card-reporte">
            <div class="contenido-reporte">
                <h3>Consultas</h3>
                <p><?= $cantidad_consultas ?> consultas registradas</p>
                <strong style="font-size:22px; color:#7A1FA2;">
                    $ <?= number_format($total_consultas, 0, ",", ".") ?>
                </strong>
            </div>
        </div>
    </div>

    <!-- RESUMEN FINANCIERO -->
    <div class="card-form" style="margin-top:25px;">
        <h2>Resumen financiero</h2>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Cantidad</th>
                    <th>Ingresos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ventas de productos</td>
                    <td><?= $cantidad_ventas ?></td>
                    <td>$ <?= number_format($total_ventas, 0, ",", ".") ?></td>
                </tr>
                <tr>
                    <td>Servicios de SPA</td>
                    <td><?= $cantidad_banos ?></td>
                    <td>$ <?= number_format($total_banos, 0, ",", ".") ?></td>
                </tr>
                <tr>
                    <td>Consultas veterinarias</td>
                    <td><?= $cantidad_consultas ?></td>
                    <td>$ <?= number_format($total_consultas, 0, ",", ".") ?></td>
                </tr>
                <tr style="font-weight:bold; background:#f4f6f9;">
                    <td>Ingresos totales</td>
                    <td><?= $cantidad_ventas + $cantidad_banos + $cantidad_consultas ?></td>
                    <td style="color:#7A1FA2;">$ <?= number_format($ingreso_total, 0, ",", ".") ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- VENTAS POR MÉTODO DE PAGO -->
    <div class="card-form" style="margin-top:25px;">
        <h2>Ventas por método de pago</h2>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Método de pago</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado_metodos->num_rows > 0): ?>
                    <?php while ($metodo = $resultado_metodos->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($metodo["metodo_pago"]) ?></td>
                            <td><?= $metodo["cantidad"] ?></td>
                            <td>$ <?= number_format($metodo["total"], 0, ",", ".") ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center;">No hay ventas registradas en este período.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- INFORMACIÓN DEL PERÍODO -->
    <div class="card-form" style="margin-top:25px;">
        <h2>Información del período</h2>
        <p><strong>Desde:</strong> <?= date("d/m/Y", strtotime($fecha_inicio)) ?></p>
        <p><strong>Hasta:</strong> <?= date("d/m/Y", strtotime($fecha_fin)) ?></p>
        <p><strong>Descuentos aplicados en ventas:</strong> $ <?= number_format($total_descuentos, 0, ",", ".") ?></p>
    </div>
</div>

