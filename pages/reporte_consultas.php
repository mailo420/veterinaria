<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

date_default_timezone_set("America/Bogota");


/*
|--------------------------------------------------------------------------
| FILTROS
|--------------------------------------------------------------------------
*/

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$fecha_desde = isset($_GET["fecha_desde"]) ? trim($_GET["fecha_desde"]) : "";
$fecha_hasta = isset($_GET["fecha_hasta"]) ? trim($_GET["fecha_hasta"]) : "";
$veterinario = isset($_GET["veterinario"]) ? trim($_GET["veterinario"]) : "";


$condiciones = [];
$parametros = [];
$tipos = "";


/*
|--------------------------------------------------------------------------
| BUSCADOR
|--------------------------------------------------------------------------
*/

if ($buscar != "") {

    $condiciones[] = "
        (
            m.nombre LIKE ?
            OR c.nombre LIKE ?
            OR co.motivo LIKE ?
            OR co.diagnostico LIKE ?
            OR co.veterinario LIKE ?
        )
    ";

    $texto = "%" . $buscar . "%";

    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;

    $tipos .= "sssss";
}


/*
|--------------------------------------------------------------------------
| FECHA DESDE
|--------------------------------------------------------------------------
*/

if ($fecha_desde != "") {

    $condiciones[] = "co.fecha >= ?";

    $parametros[] = $fecha_desde;

    $tipos .= "s";
}


/*
|--------------------------------------------------------------------------
| FECHA HASTA
|--------------------------------------------------------------------------
*/

if ($fecha_hasta != "") {

    $condiciones[] = "co.fecha <= ?";

    $parametros[] = $fecha_hasta;

    $tipos .= "s";
}


/*
|--------------------------------------------------------------------------
| VETERINARIO
|--------------------------------------------------------------------------
*/

if ($veterinario != "") {

    $condiciones[] = "co.veterinario = ?";

    $parametros[] = $veterinario;

    $tipos .= "s";
}


/*
|--------------------------------------------------------------------------
| CONSULTA PRINCIPAL
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    co.fecha,
    co.hora,
    m.nombre AS mascota,
    c.nombre AS propietario,
    m.especie,
    m.raza,
    co.motivo,
    co.diagnostico,
    co.tratamiento,
    co.observaciones,
    co.peso,
    co.temperatura,
    co.frecuencia_cardiaca,
    co.frecuencia_respiratoria,
    co.proxima_cita,
    co.veterinario,
    co.precio,
    co.fecha_registro

FROM consultas co

LEFT JOIN mascotas m
    ON co.id_mascota = m.id_mascota

LEFT JOIN clientes c
    ON m.id_cliente = c.id_cliente
";


if (count($condiciones) > 0) {

    $sql .= " WHERE " . implode(" AND ", $condiciones);
}


$sql .= "
ORDER BY
    co.fecha DESC,
    co.hora DESC
";


$stmt = $conn->prepare($sql);


if (!$stmt) {

    die("Error al preparar la consulta: " . $conn->error);
}


if (count($parametros) > 0) {

    $stmt->bind_param($tipos, ...$parametros);
}


$stmt->execute();

$resultado = $stmt->get_result();


/*
|--------------------------------------------------------------------------
| OBTENER VETERINARIOS
|--------------------------------------------------------------------------
*/

$sql_veterinarios = "
    SELECT DISTINCT veterinario
    FROM consultas
    WHERE veterinario IS NOT NULL
    AND veterinario != ''
    ORDER BY veterinario ASC
";

$resultado_veterinarios = $conn->query($sql_veterinarios);

?>

<?php include("../includes/header.php"); ?>

<?php include("../includes/sidebar.php"); ?>
<style>
    /* Estilo profesional para el contenedor de filtros */
    .card-form {
        background: #ffffff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }

    .card-form h2 {
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 18px;
        color: #1e293b;
        border-left: 4px solid #7A1FA2;
        padding-left: 12px;
    }

    /* Mejora de inputs y labels */
    .card-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
    }

    .card-form input,
    .card-form select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: #f8fafc;
        transition: all 0.2s;
    }

    .card-form input:focus,
    .card-form select:focus {
        outline: none;
        border-color: #7A1FA2;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(122, 31, 162, 0.1);
    }

    /* Estilo de la Tabla */
    .tabla-consultas {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        font-size: 14px;
        text-align: left;
    }

    .tabla-consultas th {
        background-color: #f8fafc;
        color: #334155;
        font-weight: 600;
        padding: 12px 10px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .tabla-consultas td {
        padding: 12px 10px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        vertical-align: top;
    }

    .tabla-consultas tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge-info-clinica {
        display: inline-block;
        background: #f1f5f9;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
        color: #475569;
        margin-top: 2px;
    }

    .texto-truncado {
        max-width: 250px;
        word-wrap: break-word;
    }

    /* Estilo de Botones */
    .btn-nuevo {
        background: #7A1FA2;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-nuevo:hover {
        background: #6b1a8f;
    }
</style>
<div class="contenido">
<!-- ENCABEZADO -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0;">
                Reporte de Consultas
            </h1>
            <p style="font-size: 14px; color: #64748b; margin: 0;">
                Historial de consultas veterinarias realizadas
            </p>
        </div>
        <div>
            <a href="reportes.php" style="background: #6b7280; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                ← Volver
            </a>
        </div>
    </div>

    <!-- FILTROS -->
    <div class="card-form">
        <h2>Filtros de búsqueda</h2>
        <form method="GET">
            <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1.5fr; gap:15px; margin-top:15px;">
                <div>
                    <label>Buscar</label>
                    <input type="text" name="buscar" placeholder="Mascota, propietario, motivo, diagnóstico..." value="<?php echo htmlspecialchars($buscar); ?>">
                </div>
                <div>
                    <label>Desde</label>
                    <input type="date" name="fecha_desde" value="<?php echo htmlspecialchars($fecha_desde); ?>">
                </div>
                <div>
                    <label>Hasta</label>
                    <input type="date" name="fecha_hasta" value="<?php echo htmlspecialchars($fecha_hasta); ?>">
                </div>
                <div>
                    <label>Veterinario</label>
                    <select name="veterinario">
                        <option value="">Todos</option>
                        <?php
                        if ($resultado_veterinarios) {
                            while ($vet = $resultado_veterinarios->fetch_assoc()) {
                                $seleccionado = ($veterinario == $vet["veterinario"]) ? "selected" : "";
                                echo '<option value="' . htmlspecialchars($vet["veterinario"]) . '" ' . $seleccionado . '>' . htmlspecialchars($vet["veterinario"]) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn-nuevo">Buscar</button>
                <a href="reporte_consultas.php" style="background: #e2e8f0; color: #475569; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">Limpiar filtros</a>
            </div>
        </form>
    </div>

    <!-- RESUMEN / TARJETAS SUPERIORES -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-top:20px;">
        <div class="card-form">
            <h3>Consultas encontradas</h3>
            <p style="font-size:28px; font-weight:bold; color:#7A1FA2; margin:5px 0;">
                <?php
                $sql_total = "SELECT COUNT(*) AS total FROM consultas co LEFT JOIN mascotas m ON co.id_mascota = m.id_mascota LEFT JOIN clientes c ON m.id_cliente = c.id_cliente";
                if (count($condiciones) > 0) {
                    $sql_total .= " WHERE " . implode(" AND ", $condiciones);
                }
                $stmt_total = $conn->prepare($sql_total);
                if (count($parametros) > 0) {
                    $stmt_total->bind_param($tipos, ...$parametros);
                }
                $stmt_total->execute();
                $resultado_total = $stmt_total->get_result();
                $fila_total = $resultado_total->fetch_assoc();
                $total_consultas = $fila_total["total"];
                echo $total_consultas;
                $stmt_total->close();
                ?>
            </p>
        </div>

        <div class="card-form">
            <h3>Costo Total (Filtro)</h3>
            <p style="font-size:24px; font-weight:bold; color:#059669; margin:5px 0;">
                <?php
                // Calculamos el costo total dinámicamente aplicando los mismos filtros actuales
                $sql_costo = "SELECT SUM(co.precio) AS costo_total FROM consultas co LEFT JOIN mascotas m ON co.id_mascota = m.id_mascota LEFT JOIN clientes c ON m.id_cliente = c.id_cliente";
                if (count($condiciones) > 0) {
                    $sql_costo .= " WHERE " . implode(" AND ", $condiciones);
                }
                $stmt_costo = $conn->prepare($sql_costo);
                if (count($parametros) > 0) {
                    $stmt_costo->bind_param($tipos, ...$parametros);
                }
                $stmt_costo->execute();
                $resultado_costo = $stmt_costo->get_result();
                $fila_costo = $resultado_costo->fetch_assoc();
                $costo_total_filtro = $fila_costo["costo_total"] ? floatval($fila_costo["costo_total"]) : 0;
                echo "$" . number_format($costo_total_filtro, 2, ',', '.');
                $stmt_costo->close();
                ?>
            </p>
        </div>

        <div class="card-form">
            <h3>Consultas de hoy</h3>
            <p style="font-size:28px; font-weight:bold; color:#1F4E79; margin:5px 0;">
                <?php
                $hoy = date("Y-m-d");
                $sql_hoy = "SELECT COUNT(*) AS total FROM consultas WHERE fecha = ?";
                $stmt_hoy = $conn->prepare($sql_hoy);
                $stmt_hoy->bind_param("s", $hoy);
                $stmt_hoy->execute();
                $resultado_hoy = $stmt_hoy->get_result();
                $fila_hoy = $resultado_hoy->fetch_assoc();
                echo $fila_hoy["total"];
                $stmt_hoy->close();
                ?>
            </p>
        </div>

        <div class="card-form">
            <h3>Próximas citas</h3>
            <p style="font-size:28px; font-weight:bold; color:#166534; margin:5px 0;">
                <?php
                $sql_proximas = "SELECT COUNT(*) AS total FROM consultas WHERE proxima_cita >= ?";
                $stmt_proximas = $conn->prepare($sql_proximas);
                $stmt_proximas->bind_param("s", $hoy);
                $stmt_proximas->execute();
                $resultado_proximas = $stmt_proximas->get_result();
                $fila_proximas = $resultado_proximas->fetch_assoc();
                echo $fila_proximas["total"];
                $stmt_proximas->close();
                ?>
            </p>
        </div>
    </div>

    <!-- TABLA -->
    <div class="card-form" style="margin-top:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <div>
                <h2>Historial de consultas</h2>
                <p style="color:#6b7280;"><?php echo $total_consultas; ?> consulta(s) encontrada(s)</p>
            </div>
            <div>
                <a href="reporte_consultas_pdf.php?buscar=<?php echo urlencode($buscar); ?>&fecha_desde=<?php echo urlencode($fecha_desde); ?>&fecha_hasta=<?php echo urlencode($fecha_hasta); ?>&veterinario=<?php echo urlencode($veterinario); ?>" class="btn-nuevo" style="margin-right: 5px;" target="_blank">Generar PDF</a>
                <a href="reporte_consultas_excel.php?buscar=<?php echo urlencode($buscar); ?>&fecha_desde=<?php echo urlencode($fecha_desde); ?>&fecha_hasta=<?php echo urlencode($fecha_hasta); ?>&veterinario=<?php echo urlencode($veterinario); ?>" class="btn-nuevo">Generar Excel</a>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="tabla-consultas">
                <thead>
                    <tr>
                        <th>Mascota / Propietario</th>
                        <th>Fecha y Hora</th>
                        <th>Motivo y Diagnóstico</th>
                        <th>Tratamiento</th>
                        <th>Signos Vitales</th>
                        <th>Costo Consulta</th>
                        <th>Próxima Cita</th>
                        <th>Veterinario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado->num_rows > 0) {
                        while ($consulta = $resultado->fetch_assoc()) {
                            $fecha = !empty($consulta["fecha"]) ? date("d/m/Y", strtotime($consulta["fecha"])) : "No registrada";
                            $proxima_cita = !empty($consulta["proxima_cita"]) ? date("d/m/Y", strtotime($consulta["proxima_cita"])) : "Sin programar";
                            $hora = !empty($consulta["hora"]) ? date("H:i", strtotime($consulta["hora"])) : "";
                            
                            $precio = isset($consulta["precio"]) ? floatval($consulta["precio"]) : 0;
                    ?>
                            <tr>
                                <!-- Mascota y Propietario -->
                                <td>
                                    <strong style="color: #7A1FA2; font-size: 15px;">
                                        <?php echo htmlspecialchars($consulta["mascota"] ?? "Sin mascota"); ?>
                                    </strong>
                                    <div style="font-size: 13px; color: #64748b; margin-top: 2px;">
                                        Propietario: <?php echo htmlspecialchars($consulta["propietario"] ?? "Sin propietario"); ?>
                                    </div>
                                </td>

                                <!-- Fecha y Hora -->
                                <td style="white-space: nowrap;">
                                    <div><?php echo $fecha; ?></div>
                                    <?php if ($hora): ?>
                                        <div class="badge-info-clinica"><?php echo $hora; ?></div>
                                    <?php endif; ?>
                                </td>

                                <!-- Motivo y Diagnóstico -->
                                <td class="texto-truncado">
                                    <div style="margin-bottom: 6px;">
                                        <strong>Motivo:</strong> <?php echo htmlspecialchars($consulta["motivo"] ?: "No registrado"); ?>
                                    </div>
                                    <div>
                                        <strong>Diagnóstico:</strong> <span style="color: #0f172a;"><?php echo htmlspecialchars($consulta["diagnostico"] ?: "No registrado"); ?></span>
                                    </div>
                                </td>

                                <!-- Tratamiento -->
                                <td class="texto-truncado">
                                    <?php echo htmlspecialchars($consulta["tratamiento"] ?: "No registrado"); ?>
                                </td>

                                <!-- Signos Vitales -->
                                <td style="white-space: nowrap;">
                                    <div style="line-height: 1.6;">
                                        <div><strong>Peso:</strong> <?php echo ($consulta["peso"] !== null && $consulta["peso"] !== "") ? htmlspecialchars($consulta["peso"]) . " kg" : "N/R"; ?></div>
                                        <div><strong>Temp:</strong> <?php echo ($consulta["temperatura"] !== null && $consulta["temperatura"] !== "") ? htmlspecialchars($consulta["temperatura"]) . " °C" : "N/R"; ?></div>
                                        <div><strong>F.C.:</strong> <?php echo ($consulta["frecuencia_cardiaca"] !== null && $consulta["frecuencia_cardiaca"] !== "") ? htmlspecialchars($consulta["frecuencia_cardiaca"]) . " lpm" : "N/R"; ?></div>
                                        <div><strong>F.R.:</strong> <?php echo ($consulta["frecuencia_respiratoria"] !== null && $consulta["frecuencia_respiratoria"] !== "") ? htmlspecialchars($consulta["frecuencia_respiratoria"]) . " rpm" : "N/R"; ?></div>
                                    </div>
                                </td>

                                <!-- Costo Individual -->
                                <td style="white-space: nowrap; font-weight: 600; color: #059669;">
                                    $<?php echo number_format($precio, 2, ',', '.'); ?>
                                </td>

                                <!-- Próxima cita -->
                                <td style="white-space: nowrap;">
                                    <span style="color: <?php echo ($consulta["proxima_cita"]) ? '#166534' : '#64748b'; ?>; font-weight: <?php echo ($consulta["proxima_cita"]) ? '600' : 'normal'; ?>;">
                                        <?php echo $proxima_cita; ?>
                                    </span>
                                </td>

                                <!-- Veterinario -->
                                <td style="white-space: nowrap;">
                                    <?php echo htmlspecialchars($consulta["veterinario"] ?: "No registrado"); ?>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:30px; color: #64748b;">
                                No se encontraron consultas con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>