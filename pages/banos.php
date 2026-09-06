<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$buscar = "";

if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

if ($buscar == "") {

    $sql = "SELECT
                banos.*,
                mascotas.nombre AS mascota,
                mascotas.raza,
                clientes.nombre AS propietario,
                clientes.telefono
            FROM banos
            LEFT JOIN mascotas
            ON banos.id_mascota = mascotas.id_mascota
            LEFT JOIN clientes
            ON mascotas.id_cliente = clientes.id_cliente
            ORDER BY fecha ASC, hora ASC";

    $resultado = $conn->query($sql);
} else {

    $sql = "SELECT
                banos.*,
                mascotas.nombre AS mascota,
                mascotas.raza,
                clientes.nombre AS propietario,
                clientes.telefono
            FROM banos
            LEFT JOIN mascotas
            ON banos.id_mascota = mascotas.id_mascota
            LEFT JOIN clientes
            ON mascotas.id_cliente = clientes.id_cliente
            WHERE
                mascotas.nombre LIKE ?
                OR banos.mascota_manual LIKE ?
                OR clientes.nombre LIKE ?
                OR banos.propietario_manual LIKE ?
                OR servicio LIKE ?
            ORDER BY fecha, hora";

    $stmt = $conn->prepare($sql);

    $texto = "%" . $buscar . "%";

    $stmt->bind_param(
        "sssss",
        $texto,
        $texto,
        $texto,
        $texto,
        $texto
    );

    $stmt->execute();

    $resultado = $stmt->get_result();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<style>
    /* Estilos actualizados para los estados del select */
    .select-estado {
        border-radius: 8px;
        padding: 6px 12px;
        cursor: pointer;
        font-weight: 600;
        outline: none;
        transition: all 0.3s ease;
    }

    .estado-pendiente {
        background-color: #fef08a !important;
        color: #854d0e !important;
        border: 1px solid #facc15 !important;
    }

    .estado-proceso {
        background-color: #bfdbfe !important;
        color: #1e40af !important;
        border: 1px solid #60a5fa !important;
    }

    .estado-finalizado {
        background-color: #bbf7d0 !important;
        color: #166534 !important;
        border: 1px solid #4ade80 !important;
    }
</style>

<div class="contenido">
    <div class="encabezado">

        <h1>Baños y Spa</h1>

        <div class="acciones" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">

            <a href="agenda_dia.php" class="btn-nuevo">
                Agenda del Día
            </a>

            <a href="agenda_semana.php" class="btn-nuevo">
                Agenda Semanal
            </a>

            <a href="agenda_mes.php" class="btn-nuevo">
                Agenda Mensual
            </a>

            <a href="bano_nuevo.php" class="btn-nuevo">
                + Nueva Cita
            </a>

        </div>

    </div>

    <form method="GET" id="formBusqueda" class="busqueda">

        <input
            type="text"
            id="buscar"
            name="buscar"
            placeholder="Buscar cita..."
            value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">

    </form>

    <table class="tabla">

        <thead>

            <tr>
                <th>Mascota</th>
                <th>Raza</th>
                <th>Servicio</th>
                <th>Propietario</th>
                <th>Telefono</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Precio</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            <?php

            if ($resultado->num_rows > 0) {

                while ($fila = $resultado->fetch_assoc()) {

            ?>

                    <tr>

                        <td>

                            <?php

                            if ($fila["id_mascota"] != NULL) {

                                echo htmlspecialchars($fila["mascota"], ENT_QUOTES, 'UTF-8');
                            } else {

                                echo htmlspecialchars($fila["mascota_manual"], ENT_QUOTES, 'UTF-8');
                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if ($fila["id_mascota"] != NULL) {

                                echo htmlspecialchars($fila["raza"], ENT_QUOTES, 'UTF-8');
                            } else {

                                echo htmlspecialchars($fila["raza_manual"], ENT_QUOTES, 'UTF-8');
                            }

                            ?>

                        </td>

                        <td><?php echo htmlspecialchars($fila["servicio"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>
                            <?php

                            if ($fila["id_mascota"] != NULL) {

                                echo htmlspecialchars($fila["propietario"], ENT_QUOTES, 'UTF-8');
                            } else {

                                echo htmlspecialchars($fila["propietario_manual"], ENT_QUOTES, 'UTF-8');
                            }

                            ?>
                        </td>
                        <td>

                            <?php

                            if ($fila["id_mascota"] != NULL) {

                                echo htmlspecialchars($fila["telefono"], ENT_QUOTES, 'UTF-8');
                            } else {

                                echo htmlspecialchars($fila["telefono_manual"], ENT_QUOTES, 'UTF-8');
                            }

                            ?>

                        </td>

                        <td><?php echo htmlspecialchars($fila["fecha"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["hora"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>$<?php echo number_format($fila["precio"], 0, ",", "."); ?></td>

                        <td>

                            <?php

                            if (!empty($fila["descripcion"])) {

                                echo htmlspecialchars($fila["descripcion"], ENT_QUOTES, 'UTF-8');
                            } else {

                                echo "-";
                            }

                            ?>

                        </td>
                        <td>

                            <form action="cambiar_estado_bano.php" method="POST">

                                <input
                                    type="hidden"
                                    name="id_bano"
                                    value="<?php echo $fila["id_bano"]; ?>">

                                <select
                                    name="estado"
                                    class="select-estado <?php 
                                        if ($fila["estado"] == "Pendiente") {
                                            echo "estado-pendiente";
                                        } elseif ($fila["estado"] == "En proceso") {
                                            echo "estado-proceso";
                                        } else {
                                            echo "estado-finalizado";
                                        }
                                    ?>"
                                    onchange="this.form.submit()">

                                    <option
                                        value="Pendiente"
                                        <?php if ($fila["estado"] == "Pendiente") echo "selected"; ?>>

                                        Pendiente

                                    </option>

                                    <option
                                        value="En proceso"
                                        <?php if ($fila["estado"] == "En proceso") echo "selected"; ?>>

                                        En proceso

                                    </option>

                                    <option
                                        value="Finalizado"
                                        <?php if ($fila["estado"] == "Finalizado") echo "selected"; ?>>

                                        Finalizado

                                    </option>

                                </select>

                            </form>

                        </td>


                        <td>

                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a
                                    href="editar_bano.php?id=<?php echo $fila["id_bano"]; ?>"
                                    style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                    Editar
                                </a>

                                <a
                                    href="eliminar_bano.php?id=<?php echo $fila["id_bano"]; ?>"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                    onclick="return confirm('¿Desea eliminar esta cita?');">
                                    Eliminar
                                </a>
                            </div>

                        </td>

                    </tr>

                <?php

                }
            } else {

                ?>

                <tr>

                    <td colspan="11" class="sin-registros" style="text-align: center; padding: 20px;">

                        No existen citas registradas.

                    </td>

                </tr>

            <?php

            }

            ?>

        </tbody>

    </table>

</div>

<script>
    const buscar = document.getElementById("buscar");

    let tiempo;

    buscar.addEventListener("keyup", function() {

        clearTimeout(tiempo);

        tiempo = setTimeout(function() {

            document.getElementById("formBusqueda").submit();

        }, 300);

    });
</script>

<?php

?>