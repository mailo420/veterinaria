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
$especie = isset($_GET["especie"]) ? trim($_GET["especie"]) : "";
$estado = isset($_GET["estado"]) ? trim($_GET["estado"]) : "";

$condiciones = [];
$parametros = [];
$tipos = "";


/*
|--------------------------------------------------------------------------
| BUSCADOR
|--------------------------------------------------------------------------
*/

if ($buscar != "") {

    $condiciones[] = "(m.nombre LIKE ? OR c.nombre LIKE ? OR m.raza LIKE ?)";

    $texto = "%" . $buscar . "%";

    $parametros[] = $texto;
    $parametros[] = $texto;
    $parametros[] = $texto;

    $tipos .= "sss";
}


/*
|--------------------------------------------------------------------------
| FILTRO ESPECIE
|--------------------------------------------------------------------------
*/

if ($especie != "") {

    $condiciones[] = "m.especie = ?";

    $parametros[] = $especie;

    $tipos .= "s";
}


/*
|--------------------------------------------------------------------------
| FILTRO ESTADO
|--------------------------------------------------------------------------
*/

if ($estado != "") {

    $condiciones[] = "m.estado = ?";

    $parametros[] = $estado;

    $tipos .= "s";
}


/*
|--------------------------------------------------------------------------
| CONSULTA
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| CONFIGURACIÓN EXCEL
|--------------------------------------------------------------------------
*/

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");

header(
    "Content-Disposition: attachment; filename=Reporte_Mascotas_" .
    date("Y-m-d") .
    ".xls"
);

header("Pragma: no-cache");
header("Expires: 0");


/*
|--------------------------------------------------------------------------
| EXCEL
|--------------------------------------------------------------------------
*/

echo "\xEF\xBB\xBF";

?>

<table border="1">

    <!-- ENCABEZADO -->

    <tr>
        <th colspan="10"
            style="
                background-color:#7A1FA2;
                color:white;
                font-size:18px;
                font-weight:bold;
                text-align:center;
                padding:10px;
            ">

            LOS CRIOLLOS VET

        </th>
    </tr>

    <tr>

        <th colspan="10"
            style="
                background-color:#7A1FA2;
                color:white;
                text-align:center;
                padding:7px;
            ">

            Sistema Integral Veterinario - Reporte de Mascotas

        </th>

    </tr>


    <!-- FECHA -->

    <tr>

        <td colspan="10"
            style="
                text-align:right;
                font-size:10px;
            ">

            Generado:
            <?php echo date("d/m/Y H:i"); ?>

        </td>

    </tr>


    <!-- FILTROS -->

    <tr>

        <td colspan="10"
            style="
                background-color:#F4F6F9;
                font-weight:bold;
            ">

            Filtros aplicados:

            Buscar:
            <?php echo $buscar != "" ? htmlspecialchars($buscar) : "Todos"; ?>

            |

            Especie:
            <?php echo $especie != "" ? htmlspecialchars($especie) : "Todas"; ?>

            |

            Estado:
            <?php echo $estado != "" ? htmlspecialchars($estado) : "Todos"; ?>

        </td>

    </tr>


    <!-- ESPACIO -->

    <tr>
        <td colspan="10"></td>
    </tr>


    <!-- TÍTULOS -->

    <tr>

        <th style="background-color:#7A1FA2;color:white;">
            Mascota
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Propietario
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Especie
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Raza
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Sexo
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Color
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Fecha nacimiento
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Peso
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Estado
        </th>

        <th style="background-color:#7A1FA2;color:white;">
            Fecha registro
        </th>

    </tr>


<?php

/*
|--------------------------------------------------------------------------
| DATOS
|--------------------------------------------------------------------------
*/

while ($mascota = $resultado->fetch_assoc()) {

    $fecha_nacimiento = !empty($mascota["fecha_nacimiento"])
        ? date("d/m/Y", strtotime($mascota["fecha_nacimiento"]))
        : "No registrada";


    $fecha_registro = !empty($mascota["fecha_registro"])
        ? date("d/m/Y", strtotime($mascota["fecha_registro"]))
        : "No registrada";


    $peso = (
        $mascota["peso"] !== null &&
        $mascota["peso"] !== ""
    )
        ? $mascota["peso"] . " kg"
        : "No registrado";


    $estado_mascota = !empty($mascota["estado"])
        ? $mascota["estado"]
        : "No registrado";

?>

    <tr>

        <td>
            <strong>
                <?php echo htmlspecialchars($mascota["nombre"]); ?>
            </strong>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $mascota["propietario"] ?? "Sin propietario"
            );
            ?>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $mascota["especie"] ?: "Sin especificar"
            );
            ?>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $mascota["raza"] ?: "Sin especificar"
            );
            ?>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $mascota["sexo"] ?: "No registrado"
            );
            ?>
        </td>

        <td>
            <?php
            echo htmlspecialchars(
                $mascota["color"] ?: "No registrado"
            );
            ?>
        </td>

        <td>
            <?php echo $fecha_nacimiento; ?>
        </td>

        <td>
            <?php echo htmlspecialchars($peso); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($estado_mascota); ?>
        </td>

        <td>
            <?php echo $fecha_registro; ?>
        </td>

    </tr>

<?php

}

?>

</table>

<?php

$stmt->close();

$conn->close();

exit();

?>