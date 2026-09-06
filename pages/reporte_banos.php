<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");
// =====================================================
// FILTRO DE PERÍODO
// =====================================================
$periodo = isset($_GET["periodo"])
    ? $_GET["periodo"]
    : "hoy";

$fecha_inicio = date("Y-m-d");
$fecha_fin = date("Y-m-d");


// HOY
if ($periodo == "hoy") {

    $fecha_inicio = date("Y-m-d");
    $fecha_fin = date("Y-m-d");
}


// SEMANA
elseif ($periodo == "semana") {

    $fecha_inicio = date(
        "Y-m-d",
        strtotime("monday this week")
    );

    $fecha_fin = date(
        "Y-m-d",
        strtotime("sunday this week")
    );
}


// MES
elseif ($periodo == "mes") {

    $fecha_inicio = date("Y-m-01");

    $fecha_fin = date("Y-m-t");
}


// PERSONALIZADO
elseif ($periodo == "personalizado") {

    if (
        isset($_GET["fecha_inicio"]) &&
        isset($_GET["fecha_fin"]) &&
        !empty($_GET["fecha_inicio"]) &&
        !empty($_GET["fecha_fin"])
    ) {

        $fecha_inicio = $_GET["fecha_inicio"];
        $fecha_fin = $_GET["fecha_fin"];
    }
}


// =====================================================
// RESUMEN GENERAL
// =====================================================

$sql_resumen = "SELECT

    COUNT(*) AS total_banos,

    COALESCE(SUM(precio), 0) AS ingresos,

    SUM(
        CASE
            WHEN estado = 'Pendiente'
            THEN 1
            ELSE 0
        END
    ) AS pendientes,

    SUM(
        CASE
            WHEN estado = 'En proceso'
            THEN 1
            ELSE 0
        END
    ) AS en_proceso,

    SUM(
        CASE
            WHEN estado = 'Finalizado'
            THEN 1
            ELSE 0
        END
    ) AS finalizados

FROM banos

WHERE fecha BETWEEN ? AND ?";


$stmt_resumen = $conn->prepare($sql_resumen);

if ($stmt_resumen === false) {

    die("Error en resumen de baños: "
        . $conn->error);
}

$stmt_resumen->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_resumen->execute();

$resumen = $stmt_resumen
    ->get_result()
    ->fetch_assoc();


// =====================================================
// DETALLE DE BAÑOS
// =====================================================
$sql_banos = "SELECT

    b.id_bano,
    b.id_mascota,
    b.fecha,
    b.hora,
    b.servicio,
    b.precio,
    b.descripcion,
    b.estado,

    b.mascota_manual,
    b.propietario_manual,
    b.telefono_manual,
    b.especie_manual,
    b.raza_manual,

    m.nombre AS nombre_mascota,
    c.nombre AS nombre_propietario,
    c.telefono AS telefono_propietario

FROM banos b

LEFT JOIN mascotas m
    ON b.id_mascota = m.id_mascota

LEFT JOIN clientes c
    ON m.id_cliente = c.id_cliente

WHERE b.fecha BETWEEN ? AND ?

ORDER BY
    b.fecha DESC,
    b.hora DESC";


$stmt_banos = $conn->prepare($sql_banos);

if ($stmt_banos === false) {

    die("Error en consulta de baños: "
        . $conn->error);
}

$stmt_banos->bind_param(
    "ss",
    $fecha_inicio,
    $fecha_fin
);

$stmt_banos->execute();

$banos = $stmt_banos->get_result();

// =====================================================
// INCLUDES
// =====================================================

include("../includes/header.php");
include("../includes/sidebar.php");

?>


<div class="contenido">


    <!-- ================================================= -->
    <!-- ENCABEZADO -->
    <!-- ================================================= -->

    <div class="encabezado">

        <div>

            <h1>
                Reporte de Baños SPA
            </h1>

            <p>
                Resumen y detalle de los servicios de baño y SPA
            </p>

        </div>


        <div>

            <a
                href="reportes.php"
                class="btn-cancelar">
                ← Volver
            </a>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- FILTROS -->
    <!-- ================================================= -->

    <div class="card-form">

        <h2>
            Período del reporte
        </h2>


        <div
            style="
                display:flex;
                flex-wrap:wrap;
                gap:10px;
                margin-top:15px;
            ">

            <a
                href="reporte_banos.php?periodo=hoy"
                class="btn-nuevo">
                Hoy
            </a>


            <a
                href="reporte_banos.php?periodo=semana"
                class="btn-nuevo">
                Esta semana
            </a>


            <a
                href="reporte_banos.php?periodo=mes"
                class="btn-nuevo">
                Este mes
            </a>

        </div>


        <!-- PERSONALIZADO -->

        <form
            method="GET"
            style="
                display:flex;
                flex-wrap:wrap;
                gap:15px;
                margin-top:20px;
                align-items:end;
            ">

            <input
                type="hidden"
                name="periodo"
                value="personalizado">


            <div class="campo">

                <label>
                    Fecha inicial
                </label>

                <input
                    type="date"
                    name="fecha_inicio"
                    value="<?php
                            echo htmlspecialchars(
                                $fecha_inicio
                            );
                            ?>"
                    required>

            </div>


            <div class="campo">

                <label>
                    Fecha final
                </label>

                <input
                    type="date"
                    name="fecha_fin"
                    value="<?php
                            echo htmlspecialchars(
                                $fecha_fin
                            );
                            ?>"
                    required>

            </div>


            <button
                type="submit"
                class="btn-guardar">
                Generar reporte
            </button>

        </form>

    </div>


    <!-- ================================================= -->
    <!-- PERÍODO -->
    <!-- ================================================= -->

    <div
        style="
            margin:20px 0;
            color:#6b7280;
        ">

        <strong>
            Período:
        </strong>

        <?php

        echo date(
            "d/m/Y",
            strtotime($fecha_inicio)
        );

        ?>

        al

        <?php

        echo date(
            "d/m/Y",
            strtotime($fecha_fin)
        );

        ?>

    </div>


    <!-- ================================================= -->
    <!-- RESUMEN -->
    <!-- ================================================= -->

    <div
        style="
            display:grid;
            grid-template-columns:
                repeat(4, 1fr);
            gap:15px;
        ">


        <!-- TOTAL -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Baños registrados
            </p>

            <h2 style="color:#7A1FA2;">

                <?php
                echo $resumen["total_banos"];
                ?>

            </h2>

        </div>


        <!-- PENDIENTES -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Pendientes
            </p>

            <h2 style="color:#d97706;">

                <?php
                echo $resumen["pendientes"];
                ?>

            </h2>

        </div>


        <!-- EN PROCESO -->

        <div class="card-form">

            <p style="color:#6b7280;">
                En proceso
            </p>

            <h2 style="color:#1F4E79;">

                <?php
                echo $resumen["en_proceso"];
                ?>

            </h2>

        </div>


        <!-- FINALIZADOS -->

        <div class="card-form">

            <p style="color:#6b7280;">
                Finalizados
            </p>

            <h2 style="color:#15803d;">

                <?php
                echo $resumen["finalizados"];
                ?>

            </h2>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- INGRESOS -->
    <!-- ================================================= -->

    <div
        class="card-form"
        style="
            margin-top:15px;
            text-align:center;
        ">

        <p style="color:#6b7280;">
            Ingresos generados por baños SPA
        </p>

        <h2 style="color:#7A1FA2;">

            $

            <?php

            echo number_format(
                $resumen["ingresos"],
                0,
                ",",
                "."
            );

            ?>

        </h2>

    </div>


    <!-- ================================================= -->
    <!-- TABLA -->
    <!-- ================================================= -->

    <div
        class="card-form"
        style="
            margin-top:25px;
        ">

        <div
            style="
                margin-bottom:15px;
            ">

            <h2>
                Detalle de Baños SPA
            </h2>

            <p style="color:#6b7280;">

                Servicios registrados durante el período seleccionado.

            </p>

        </div>


        <?php if ($banos->num_rows > 0) { ?>


            <div
                style="
                    overflow-x:auto;
                ">

                <table class="tabla">

                    <thead>

                        <tr>

                            <th>
                                Fecha
                            </th>

                            <th>
                                Hora
                            </th>

                            <th>
                                Mascota
                            </th>

                            <th>
                                Propietario
                            </th>

                            <th>
                                Teléfono
                            </th>

                            <th>
                                Servicio
                            </th>

                            <th>
                                Precio
                            </th>

                            <th>
                                Estado
                            </th>


                        </tr>

                    </thead>


                    <tbody>


                        <?php while (
                            $bano =
                            $banos->fetch_assoc()
                        ) { ?>


                            <?php

                            // =================================
                            // MASCOTA
                            // =================================

                            if (!empty($bano["nombre_mascota"])) {

                                $nombre_mascota =
                                    $bano["nombre_mascota"];
                            } elseif (!empty($bano["mascota_manual"])) {

                                $nombre_mascota =
                                    $bano["mascota_manual"];
                            } else {

                                $nombre_mascota =
                                    "No especificada";
                            }

                            // =================================
                            // PROPIETARIO
                            // =================================

                            if (!empty($bano["nombre_propietario"])) {
                                $propietario =
                                    $bano["nombre_propietario"];
                            } elseif (!empty($bano["propietario_manual"])) {
                                $propietario =
                                    $bano["propietario_manual"];
                            } else {
                                $propietario =
                                    "No especificado";
                            }

                            // =================================
                            // TELEFONO
                            // =================================

                            if (!empty($bano["telefono_propietario"])) {
                                $telefono =
                                    $bano["telefono_propietario"];
                            } elseif (!empty($bano["telefono_manual"])) {
                                $telefono =
                                    $bano["telefono_manual"];
                            } else {
                                $telefono =
                                    "No registrado";
                            }


                            // =================================
                            // ESTADO
                            // =================================

                            $estado =
                                $bano["estado"];


                            $clase_estado = "";


                            if (
                                $estado == "Pendiente"
                            ) {

                                $clase_estado =
                                    "estado-pendiente";
                            } elseif (
                                $estado == "En proceso"
                            ) {

                                $clase_estado =
                                    "estado-proceso";
                            } elseif (
                                $estado == "Finalizado"
                            ) {

                                $clase_estado =
                                    "estado-finalizado";
                            }

                            ?>


                            <tr>


                                <!-- FECHA -->

                                <td>

                                    <?php

                                    echo date(
                                        "d/m/Y",
                                        strtotime(
                                            $bano["fecha"]
                                        )
                                    );

                                    ?>

                                </td>


                                <!-- HORA -->

                                <td>

                                    <?php

                                    echo date(
                                        "H:i",
                                        strtotime(
                                            $bano["hora"]
                                        )
                                    );

                                    ?>

                                </td>


                                <!-- MASCOTA -->

                                <td>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $nombre_mascota
                                        );

                                        ?>

                                    </strong>

                                </td>


                                <!-- PROPIETARIO -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $propietario
                                    );

                                    ?>

                                </td>


                                <!-- TELEFONO -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $telefono
                                    );

                                    ?>

                                </td>


                                <!-- SERVICIO -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $bano["servicio"]
                                    );

                                    ?>

                                </td>


                                <!-- PRECIO -->

                                <td>

                                    <strong>

                                        $

                                        <?php

                                        echo number_format(
                                            $bano["precio"],
                                            0,
                                            ",",
                                            "."
                                        );

                                        ?>

                                    </strong>

                                </td>


                                <!-- ESTADO -->

                                <td>

                                    <span
                                        class="<?php
                                                echo $clase_estado;
                                                ?>">

                                        <?php

                                        echo htmlspecialchars(
                                            $estado
                                        );

                                        ?>

                                    </span>

                                </td>




                            </tr>


                        <?php } ?>


                    </tbody>

                </table>

            </div>


        <?php } else { ?>


            <div class="sin-registros">

                No existen baños registrados
                durante este período.

            </div>


        <?php } ?>


    </div>


    <!-- ================================================= -->
    <!-- ACCIONES -->
    <!-- ================================================= -->

    <div
        style="
            display:flex;
            justify-content:flex-end;
            gap:10px;
            margin-top:20px;
        ">

        <button
            type="button"
            class="btn-cancelar"
            onclick="window.print();">

            Imprimir

        </button>



        <!-- EXPORTAR PDF -->
        <a
            href="reporte_banos_pdf.php?periodo=<?php echo urlencode($periodo); ?>&fecha_inicio=<?php echo urlencode($fecha_inicio); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>"
            class="btn-nuevo"
            target="_blank">
            Exportar PDF
        </a>




        <a
            href="reporte_banos_excel.php?periodo=<?php echo urlencode($periodo); ?>&fecha_inicio=<?php echo urlencode($fecha_inicio); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>"
            class="btn-nuevo">
            Exportar Excel
        </a>
    </div>


</div>


<?php



?>