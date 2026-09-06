<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");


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

    $fecha_inicio = date("Y-m-01");
}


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
            OR documento LIKE ?
            OR telefono LIKE ?
            OR correo LIKE ?
        )
    ";

    $texto = "%" . $buscar . "%";

    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;

    $tipos .= "ssss";
}


/* PERÍODO */

if ($periodo != "todos") {

    $condiciones[] = "
        DATE(fecha_registro)
        BETWEEN ? AND ?
    ";

    $parametros[] = $fecha_inicio;
    $parametros[] = $fecha_fin;

    $tipos .= "ss";
}


/* SQL */

$sql = "
    SELECT
        nombre,
        documento,
        telefono,
        correo,
        direccion,
        estado,
        fecha_registro

    FROM clientes
";


if (count($condiciones) > 0) {

    $sql .= " WHERE "
        . implode(" AND ", $condiciones);
}


$sql .= "
    ORDER BY fecha_registro DESC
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
   NOMBRE DEL ARCHIVO
========================================== */

$nombre_archivo =
    "Reporte_Clientes_"
    . date("Y-m-d")
    . ".xls";


/* ==========================================
   CABECERAS PARA EXCEL
========================================== */

header(
    "Content-Type: application/vnd.ms-excel; charset=UTF-8"
);

header(
    "Content-Disposition: attachment; filename=\""
        . $nombre_archivo
        . "\""
);

header("Pragma: no-cache");
header("Expires: 0");


/* ==========================================
   EXCEL
========================================== */

echo "\xEF\xBB\xBF";

?>

<table border="1">

    <tr>

        <th colspan="7"
            style="
                background:#7A1FA2;
                color:white;
                font-size:16px;
                padding:10px;
            ">

            LOS CRIOLLOS VET
            - REPORTE DE CLIENTES

        </th>

    </tr>


    <tr>

        <td colspan="7">

            <strong>
                Fecha de generación:
            </strong>

            <?= date("d/m/Y H:i") ?>

        </td>

    </tr>


    <?php if ($buscar != ""): ?>

        <tr>

            <td colspan="7">

                <strong>
                    Búsqueda:
                </strong>

                <?= htmlspecialchars($buscar) ?>

            </td>

        </tr>

    <?php endif; ?>


    <tr>

        <td colspan="7">

            <strong>
                Período:
            </strong>

            <?php

            if ($periodo == "hoy") {

                echo "Hoy";
            } elseif ($periodo == "semana") {

                echo "Últimos 7 días";
            } elseif ($periodo == "mes") {

                echo "Este mes";
            } else {

                echo "Todos los registros";
            }

            ?>

        </td>

    </tr>


    <tr>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Nombre
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Documento
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Teléfono
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Correo
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Dirección
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Estado
        </th>

        <th
            style="
                background:#7A1FA2;
                color:white;
            ">
            Fecha de registro
        </th>

    </tr>


    <?php if ($resultado->num_rows > 0): ?>

        <?php while ($cliente = $resultado->fetch_assoc()): ?>

            <tr>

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
                    <?= htmlspecialchars(
                        $cliente["estado"]
                    ) ?>
                </td>

                <td>

                    <?php

                    if (
                        !empty($cliente["fecha_registro"])
                    ) {

                        echo date(
                            "d/m/Y",
                            strtotime(
                                $cliente["fecha_registro"]
                            )
                        );
                    }

                    ?>

                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>

            <td colspan="7">

                No se encontraron clientes
                con los filtros seleccionados.

            </td>

        </tr>

    <?php endif; ?>

</table>