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

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$especie = isset($_GET["especie"]) ? trim($_GET["especie"]) : "";
$estado = isset($_GET["estado"]) ? trim($_GET["estado"]) : "";


/* ==========================================
   CONSULTA PRINCIPAL
========================================== */

$condiciones = [];
$parametros = [];
$tipos = "";


/* BÚSQUEDA */

if ($buscar != "") {
    $condiciones[] = "
        (
            m.nombre LIKE ?
            OR c.nombre LIKE ?
            OR m.raza LIKE ?
        )
    ";
    $texto = "%" . $buscar . "%";
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $tipos .= "sss";
}


/* ESPECIE */

if ($especie != "") {
    $condiciones[] = "m.especie = ?";
    $parametros[] = $especie;
    $tipos .= "s";
}


/* ESTADO */

if ($estado != "") {
    $condiciones[] = "m.estado = ?";
    $parametros[] = $estado;
    $tipos .= "s";
}


/* ==========================================
   SQL
========================================== */

$sql = "
    SELECT
        m.nombre,
        c.nombre AS propietario,
        m.especie,
        m.raza,
        m.sexo,
        m.color,
        m.fecha_nacimiento,
        m.peso,
        m.estado,
        m.fecha_registro
    FROM mascotas m
    LEFT JOIN clientes c
        ON m.id_cliente = c.id_cliente
";

if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}

$sql .= " ORDER BY m.nombre ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

if (count($parametros) > 0) {
    $stmt->bind_param($tipos, ...$parametros);
}

$stmt->execute();
$resultado = $stmt->get_result();


/* ==========================================
   OBTENER MASCOTAS
========================================== */

$mascotas = [];
while ($fila = $resultado->fetch_assoc()) {
    $mascotas[] = $fila;
}


/* ==========================================
   TOTAL
========================================== */

$total_mascotas = count($mascotas);


/* ==========================================
   ESTADÍSTICAS POR ESPECIE
========================================== */

$estadisticas_especie = [];
foreach ($mascotas as $mascota) {
    $nombre_especie = !empty($mascota["especie"]) ? $mascota["especie"] : "Sin especificar";
    if (!isset($estadisticas_especie[$nombre_especie])) {
        $estadisticas_especie[$nombre_especie] = 0;
    }
    $estadisticas_especie[$nombre_especie]++;
}


/* ==========================================
   LISTA DE ESPECIES
========================================== */

$consulta_especies = $conn->query("
    SELECT DISTINCT especie
    FROM mascotas
    WHERE especie IS NOT NULL
      AND especie <> ''
    ORDER BY especie ASC
");

$lista_especies = [];
if ($consulta_especies) {
    while ($fila_especie = $consulta_especies->fetch_assoc()) {
        $lista_especies[] = $fila_especie["especie"];
    }
}


/* ==========================================
   LISTA DE ESTADOS
========================================== */

$consulta_estados = $conn->query("
    SELECT DISTINCT estado
    FROM mascotas
    WHERE estado IS NOT NULL
      AND estado <> ''
    ORDER BY estado ASC
");

$lista_estados = [];
if ($consulta_estados) {
    while ($fila_estado = $consulta_estados->fetch_assoc()) {
        $lista_estados[] = $fila_estado["estado"];
    }
}
?>

<div class="contenido">

    <!-- ==========================================
      ENCABEZADO
    =========================================== -->
    <div class="encabezado" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Reporte de Mascotas</h1>
            <p>Registro y estadísticas de las mascotas vinculadas a los clientes</p>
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
      FILTROS (Diseño Estético y Responsive)
    =========================================== -->
    <div class="card-form" style="margin-top:20px;">
        <h2>Filtrar reporte</h2>

        <form method="GET" style="display: grid; grid-template-columns: 2fr 1fr 1fr auto auto; gap: 15px; align-items: end; margin-top: 15px;">

            <!-- BUSCAR -->
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 500; font-size: 14px; color: #333;">Buscar</label>
                <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>" placeholder="Mascota, propietario o raza..." style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <!-- ESPECIE -->
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 500; font-size: 14px; color: #333;">Especie</label>
                <select name="especie" style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; background-color: #fff; box-sizing: border-box;">
                    <option value="">Todas</option>
                    <?php foreach ($lista_especies as $esp): ?>
                        <option value="<?= htmlspecialchars($esp) ?>" <?= $especie == $esp ? "selected" : "" ?>>
                            <?= htmlspecialchars($esp) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- ESTADO -->
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 500; font-size: 14px; color: #333;">Estado</label>
                <select name="estado" style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; background-color: #fff; box-sizing: border-box;">
                    <option value="">Todos</option>
                    <?php foreach ($lista_estados as $est): ?>
                        <option value="<?= htmlspecialchars($est) ?>" <?= $estado == $est ? "selected" : "" ?>>
                            <?= htmlspecialchars($est) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- BOTÓN BUSCAR -->
            <div>
                <button type="submit" class="btn-nuevo" style="height: 38px; padding: 0 20px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    Buscar
                </button>
            </div>

            <!-- BOTÓN LIMPIAR -->
            <div>
                <a href="reporte_mascotas.php" class="btn-cancelar" style="height: 38px; padding: 0 15px; display: flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">
                    Limpiar
                </a>
            </div>

        </form>
    </div>


    <!-- ==========================================
      ESTADÍSTICAS (Diseño horizontal y sin emojis)
    =========================================== -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">

        <!-- TOTAL -->
        <div class="card-reporte" style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div style="background: #F3E5F5; color: #7A1FA2; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold; font-size: 16px;">
                TOT
            </div>
            <div>
                <h3 style="margin: 0; font-size: 13px; color: #666;">Total de Mascotas</h3>
                <strong style="font-size: 20px; color: #7A1FA2;"><?= $total_mascotas ?></strong>
            </div>
        </div>

        <!-- ESPECIES -->
        <?php foreach ($estadisticas_especie as $nombre_especie => $cantidad): ?>
            <div class="card-reporte" style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <div style="background: #EBF3FB; color: #1F4E79; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold; font-size: 16px;">
                    <?= strtoupper(substr($nombre_especie, 0, 3)) ?>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 13px; color: #666;"><?= htmlspecialchars($nombre_especie) ?></h3>
                    <strong style="font-size: 20px; color: #1F4E79;"><?= $cantidad ?></strong>
                </div>
            </div>
        <?php endforeach; ?>

    </div>


    <!-- ==========================================
      BOTONES DE EXPORTACIÓN
    =========================================== -->
    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
        <a href="reporte_mascotas_pdf.php?<?= http_build_query($_GET) ?>" class="btn-nuevo" target="_blank">
            Generar PDF
        </a>
        <a href="reporte_mascotas_excel.php?<?= http_build_query($_GET) ?>" class="btn-nuevo">
            Exportar Excel
        </a>
    </div>


    <!-- ==========================================
      TABLA
    =========================================== -->
    <div class="card-form" style="margin-top:20px;">
        <h2>Detalle de Mascotas</h2>

        <div style="overflow-x:auto; margin-top:15px;">
            <table class="tabla" width="100%">
                <thead>
                    <tr>
                        <th>Mascota</th>
                        <th>Propietario</th>
                        <th>Especie</th>
                        <th>Raza</th>
                        <th>Sexo</th>
                        <th>Color</th>
                        <th>Fecha nacimiento</th>
                        <th>Peso</th>
                        <th>Estado</th>
                        <th>Fecha registro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_mascotas > 0): ?>
                        <?php foreach ($mascotas as $mascota): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($mascota["nombre"]) ?></strong></td>
                                <td><?= htmlspecialchars($mascota["propietario"] ?? "Sin propietario") ?></td>
                                <td><?= htmlspecialchars($mascota["especie"]) ?></td>
                                <td><?= htmlspecialchars($mascota["raza"] ?: "Sin especificar") ?></td>
                                <td><?= htmlspecialchars($mascota["sexo"]) ?></td>
                                <td><?= htmlspecialchars($mascota["color"]) ?></td>
                                <td>
                                    <?php
                                    if (!empty($mascota["fecha_nacimiento"])) {
                                        echo date("d/m/Y", strtotime($mascota["fecha_nacimiento"]));
                                    } else {
                                        echo "No registrada";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if ($mascota["peso"] !== null && $mascota["peso"] !== "") {
                                        echo htmlspecialchars($mascota["peso"]) . " kg";
                                    } else {
                                        echo "No registrado";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $estado_actual = strtolower(trim($mascota["estado"]));
                                    $clase_estado = ($estado_actual == "activo" || $estado_actual == "activa") ? "estado-activo" : "estado-inactivo";
                                    ?>
                                    <span class="<?= $clase_estado ?>">
                                        <?= htmlspecialchars($mascota["estado"]) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    if (!empty($mascota["fecha_registro"])) {
                                        echo date("d/m/Y", strtotime($mascota["fecha_registro"]));
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align:center; padding:25px; color:#777;">
                                No se encontraron mascotas con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

