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

$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "todos";


/* ==========================================
   FECHAS
========================================== */

$fecha_inicio = "";
$fecha_fin = date("Y-m-d");


if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");
} elseif ($periodo == "semana") {

    $fecha_inicio = date(
        "Y-m-d",
        strtotime("-6 days")
    );
} elseif ($periodo == "mes") {

    $fecha_inicio = date(
        "Y-m-01"
    );
}


/* ==========================================
   ESTADÍSTICAS
========================================== */

$sql_total = "
    SELECT COUNT(*) AS total
    FROM clientes
";

$resultado_total = $conn->query($sql_total);
$total_clientes = $resultado_total->fetch_assoc()["total"];


/* CLIENTES ACTIVOS */

$sql_activos = "
    SELECT COUNT(*) AS total
    FROM clientes
    WHERE estado = 'Activo'
";

$resultado_activos = $conn->query($sql_activos);
$clientes_activos = $resultado_activos->fetch_assoc()["total"];


/* CLIENTES INACTIVOS */

$sql_inactivos = "
    SELECT COUNT(*) AS total
    FROM clientes
    WHERE estado = 'Inactivo'
";

$resultado_inactivos = $conn->query($sql_inactivos);
$clientes_inactivos = $resultado_inactivos->fetch_assoc()["total"];


/* ==========================================
   CLIENTES DEL PERÍODO
========================================== */

if ($periodo == "todos") {

    $sql_periodo = "
        SELECT COUNT(*) AS total
        FROM clientes
    ";

    $stmt_periodo = $conn->prepare($sql_periodo);
} else {

    $sql_periodo = "
        SELECT COUNT(*) AS total
        FROM clientes
        WHERE DATE(fecha_registro)
        BETWEEN ? AND ?
    ";

    $stmt_periodo = $conn->prepare($sql_periodo);

    $stmt_periodo->bind_param(
        "ss",
        $fecha_inicio,
        $fecha_fin
    );
}


$stmt_periodo->execute();

$resultado_periodo = $stmt_periodo->get_result();

$clientes_periodo =
    $resultado_periodo->fetch_assoc()["total"];


/* ==========================================
   LISTADO DE CLIENTES
========================================== */

if ($buscar != "") {

    $texto = "%" . $buscar . "%";

    $sql_clientes = "
        SELECT *
        FROM clientes
        WHERE
            nombre LIKE ?
            OR documento LIKE ?
            OR telefono LIKE ?
            OR correo LIKE ?
        ORDER BY id_cliente DESC
    ";

    $stmt_clientes = $conn->prepare($sql_clientes);

    $stmt_clientes->bind_param(
        "ssss",
        $texto,
        $texto,
        $texto,
        $texto
    );
} else {

    $sql_clientes = "
        SELECT *
        FROM clientes
        ORDER BY id_cliente DESC
    ";

    $stmt_clientes = $conn->prepare($sql_clientes);
}


$stmt_clientes->execute();

$clientes = $stmt_clientes->get_result();

?>

<div class="contenido">

    <!-- ENCABEZADO CON BOTÓN VOLVER -->

    <div class="encabezado" style="display:flex; justify-content:space-between; align-items:center;">

        <div>

            <h1>Reporte de Clientes</h1>

            <p>
                Información y estadísticas de los clientes registrados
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
         ESTADÍSTICAS
    ========================================== -->

    <div
        style="
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:20px;
            margin-top:20px;
        ">

        <div class="card-reporte">



            <div class="contenido-reporte">

                <h3>
                    Total clientes
                </h3>

                <strong style="font-size:25px;">
                    <?= $total_clientes ?>
                </strong>

            </div>

        </div>


        <div class="card-reporte">



            <div class="contenido-reporte">

                <h3>
                    Clientes activos
                </h3>

                <strong
                    style="
                        font-size:25px;
                        color:#16a34a;
                    ">
                    <?= $clientes_activos ?>
                </strong>

            </div>

        </div>


        <div class="card-reporte">


            <div class="contenido-reporte">

                <h3>
                    Clientes inactivos
                </h3>

                <strong
                    style="
                        font-size:25px;
                        color:#dc2626;
                    ">
                    <?= $clientes_inactivos ?>
                </strong>

            </div>

        </div>


        <div class="card-reporte">

            <div class="contenido-reporte">

                <h3>
                    Registrados en período
                </h3>

                <strong
                    style="
                        font-size:25px;
                        color:#7A1FA2;
                    ">
                    <?= $clientes_periodo ?>
                </strong>

            </div>

        </div>

    </div>


    <!-- ==========================================
         FILTROS (CON DETECCIÓN AUTOMÁTICA AL BORRAR)
    ========================================== -->

    <div
        class="card-form"
        style="
            margin-top:25px; 
            background:#ffffff; 
            border:1px solid #e9d5ff; 
            border-top:4px solid #7A1FA2; 
            border-radius:8px; 
            padding:20px; 
            box-shadow:0 4px 6px -1px rgba(122, 31, 162, 0.05);
        ">

        <h2 style="color:#7A1FA2; font-size:18px; margin-bottom:5px; display:flex; align-items:center; gap:8px;">
            Consultar clientes
        </h2>
        <p style="color:#6b7280; font-size:13px; margin-bottom:15px;">Filtra y busca registros de manera rápida.</p>

        <form
            id="formFiltroClientes"
            method="GET"
            style="
                display:grid;
                grid-template-columns:2fr 1fr auto;
                gap:15px;
                align-items:end;
            ">

            <div style="display:flex; flex-direction:column; gap:5px;">

                <label style="font-size:13px; font-weight:600; color:#4b5563;">
                    Buscar cliente
                </label>

                <input
                    type="text"
                    id="inputBuscarCliente"
                    name="buscar"
                    placeholder="Nombre, documento, teléfono o correo"
                    value="<?= htmlspecialchars($buscar) ?>"
                    style="
                        width:100%;
                        padding:10px 12px;
                        border:1px solid #d1d5db;
                        border-radius:6px;
                        font-size:14px;
                        outline:none;
                        transition:all 0.2s;
                        box-sizing:border-box;
                    "
                    onfocus="this.style.borderColor='#7A1FA2'; this.style.boxShadow='0 0 0 3px rgba(122,31,162,0.1)';"
                    onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none';">

            </div>


            <div style="display:flex; flex-direction:column; gap:5px;">

                <label style="font-size:13px; font-weight:600; color:#4b5563;">
                    Período
                </label>

                <select
                    name="periodo"
                    style="
                        width:100%;
                        padding:10px 12px;
                        border:1px solid #d1d5db;
                        border-radius:6px;
                        font-size:14px;
                        background:#fff;
                        outline:none;
                        cursor:pointer;
                        box-sizing:border-box;
                    "
                    onfocus="this.style.borderColor='#7A1FA2'; this.style.boxShadow='0 0 0 3px rgba(122,31,162,0.1)';"
                    onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none';"
                    onchange="this.form.submit()">

                    <option
                        value="todos"
                        <?= $periodo == "todos" ? "selected" : "" ?>>
                        Todos
                    </option>

                    <option
                        value="hoy"
                        <?= $periodo == "hoy" ? "selected" : "" ?>>
                        Hoy
                    </option>

                    <option
                        value="semana"
                        <?= $periodo == "semana" ? "selected" : "" ?>>
                        Últimos 7 días
                    </option>

                    <option
                        value="mes"
                        <?= $periodo == "mes" ? "selected" : "" ?>>
                        Este mes
                    </option>

                </select>

            </div>


            <div>
                <button
                    type="submit"
                    class="btn-nuevo"
                    style="
                        background:#7A1FA2;
                        color:white;
                        padding:10px 20px;
                        border:none;
                        border-radius:6px;
                        font-size:14px;
                        font-weight:600;
                        cursor:pointer;
                        transition:background 0.2s;
                        display:inline-flex;
                        align-items:center;
                        justify-content:center;
                        height:41px;
                    "
                    onmouseover="this.style.background='#6a1b9a';"
                    onmouseout="this.style.background='#7A1FA2';">
                    Consultar
                </button>
            </div>

        </form>

    </div>


    <!-- ==========================================
         TABLA
    ========================================== -->

    <div
        class="card-form"
        style="margin-top:25px;">

        <div
            style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:15px;
            ">

            <div>

                <h2>
                    Clientes registrados
                </h2>

                <p style="color:#6b7280;">
                    <?= $clientes->num_rows ?>
                    cliente(s) encontrado(s)
                </p>

            </div>

        </div>


        <div style="overflow-x:auto;">

            <table
                width="100%"
                cellpadding="8"
                cellspacing="0"
                style="
                    border-collapse:collapse;
                ">

                <thead>

                    <tr
                        style="
                            background:#7A1FA2;
                            color:white;
                        ">

                        <th>
                            ID
                        </th>

                        <th>
                            Nombre
                        </th>

                        <th>
                            Documento
                        </th>

                        <th>
                            Teléfono
                        </th>

                        <th>
                            Correo
                        </th>

                        <th>
                            Dirección
                        </th>

                        <th>
                            Estado
                        </th>

                        <th>
                            Fecha registro
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if ($clientes->num_rows > 0): ?>

                        <?php while ($cliente = $clientes->fetch_assoc()): ?>

                            <tr
                                style="
                                border-bottom:1px solid #e5e7eb;
                            ">

                                <td>
                                    <?= $cliente["id_cliente"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $cliente["nombre"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $cliente["documento"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $cliente["telefono"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $cliente["correo"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $cliente["direccion"]
                                    ) ?>
                                </td>

                                <td>

                                    <?php if (
                                        strtolower(
                                            $cliente["estado"]
                                        ) == "activo"
                                    ): ?>

                                        <span
                                            style="
                                            background:#dcfce7;
                                            color:#166534;
                                            padding:4px 8px;
                                            border-radius:5px;
                                            font-size:12px;
                                        ">
                                            Activo
                                        </span>

                                    <?php else: ?>

                                        <span
                                            style="
                                            background:#fee2e2;
                                            color:#991b1b;
                                            padding:4px 8px;
                                            border-radius:5px;
                                            font-size:12px;
                                        ">
                                            Inactivo
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= date(
                                        "d/m/Y",
                                        strtotime(
                                            $cliente["fecha_registro"]
                                        )
                                    ) ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="8"
                                style="
                                text-align:center;
                                padding:30px;
                                color:#6b7280;
                            ">
                                No se encontraron clientes.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- ==========================================
         EXPORTACIONES
    ========================================== -->

    <div
        class="card-form"
        style="margin-top:25px;">

        <h2>
            Exportar reporte
        </h2>

        <p style="color:#6b7280;">
            Genera el reporte de clientes en diferentes formatos.
        </p>


        <div
            style="display:flex; gap:10px; margin-top:15px;">

            <a
                href="reporte_clientes_pdf.php?periodo=<?= urlencode($periodo) ?>&buscar=<?= urlencode($buscar) ?>"
                class="btn-nuevo"
                target="_blank">
                Generar PDF
            </a>


            <a
                href="reporte_clientes_excel.php?periodo=<?= urlencode($periodo) ?>&buscar=<?= urlencode($buscar) ?>"
                class="btn-nuevo">
                Exportar Excel
            </a>

        </div>

    </div>

</div>

<!-- Script JavaScript para actualizar automáticamente la tabla al borrar el texto del buscador -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const inputBuscar = document.getElementById("inputBuscarCliente");
        const formFiltro = document.getElementById("formFiltroClientes");
        let timeoutId = null;

        if (inputBuscar && formFiltro) {
            inputBuscar.addEventListener("input", function() {
                clearTimeout(timeoutId);
                // Si el usuario borra todo el contenido (queda vacío), recarga inmediatamente para mostrar todos
                if (inputBuscar.value.trim() === "") {
                    formFiltro.submit();
                    return;
                }
                // Opcional: si escribe, espera un breve momento de pausa para buscar sin presionar el botón
                timeoutId = setTimeout(() => {
                    if (inputBuscar.value.trim() === "") {
                        formFiltro.submit();
                    }
                }, 600);
            });
        }
    });
</script>

<?php



?>