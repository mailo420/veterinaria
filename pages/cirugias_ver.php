<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: historia_clinica.php");
    exit();
}

$id_mascota = intval($_GET["id"]);

$sqlMascota = "SELECT
                mascotas.*,
                clientes.nombre AS propietario,
                clientes.telefono
              FROM mascotas
              INNER JOIN clientes
              ON mascotas.id_cliente = clientes.id_cliente
              WHERE mascotas.id_mascota=?";

$stmt = $conn->prepare($sqlMascota);
$stmt->bind_param("i", $id_mascota);
$stmt->execute();

$mascota = $stmt->get_result()->fetch_assoc();

$stmt->close();

$sql = "SELECT *
        FROM cirugias
        WHERE id_mascota=?
        ORDER BY fecha DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_mascota);
$stmt->execute();

$cirugias = $stmt->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">

        <h1>Historial de Cirugías</h1>

        <a
            href="historia_ver.php?id=<?php echo $id_mascota; ?>"
            class="btn-nuevo"
            style="background:#6b7280;">

            ← Volver

        </a>

    </div>

    <div class="card-form" style="margin-bottom:25px;">

        <h2 style="color:#7A1FA2;margin-bottom:15px;">

            Información de la Mascota

        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:15px;">

            <div>

                <strong>Nombre:</strong>

                <?php echo htmlspecialchars($mascota["nombre"]); ?>

            </div>

            <div>

                <strong>Especie:</strong>

                <?php echo htmlspecialchars($mascota["especie"]); ?>

            </div>

            <div>

                <strong>Raza:</strong>

                <?php echo htmlspecialchars($mascota["raza"]); ?>

            </div>

            <div>

                <strong>Propietario:</strong>

                <?php echo htmlspecialchars($mascota["propietario"]); ?>

            </div>

            <div>

                <strong>Teléfono:</strong>

                <?php echo htmlspecialchars($mascota["telefono"]); ?>

            </div>

        </div>

    </div>

    <div class="card-form">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <h2 style="color:#1F4E79;">

                Cirugías Registradas

            </h2>

            <a
                href="cirugia_nueva.php?id=<?php echo $id_mascota; ?>"
                class="btn-nuevo">

                + Nueva Cirugía

            </a>

        </div>

        <?php if ($cirugias->num_rows > 0) { ?>

            <table class="tabla">

                <thead>

                    <tr>
                        <th>Fecha</th>
                        <th>Tipo de cirugía</th>
                        <th>Diagnóstico</th>
                        <th>Procedimiento realizado</th>
                        <th>Cirujano</th>
                        <th>Control</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($cirugia = $cirugias->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo date("d/m/Y", strtotime($cirugia["fecha"])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cirugia["tipo_cirugia"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cirugia["diagnostico"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cirugia["procedimiento"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cirugia["cirujano"]); ?>
                            </td>

                            <td>

                                <?php

                                if (!empty($cirugia["fecha_control"])) {
                                    echo date("d/m/Y", strtotime($cirugia["fecha_control"]));
                                } else {
                                    echo "-";
                                }

                                ?>

                            </td>

                            <td>

                                <div style="display:flex; gap:6px;">

                                    <a href="cirugia_editar.php?id=<?php echo $cirugia["id_cirugia"]; ?>"
                                        style="background:#2563eb; color:white; padding:6px 12px; border-radius:6px; text-decoration:none;">

                                        Editar

                                    </a>

                                    <a href="cirugia_eliminar.php?id=<?php echo $cirugia["id_cirugia"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                        onclick="return confirm('¿Eliminar esta cirugía?');"
                                        style="background:#dc2626; color:white; padding:6px 12px; border-radius:6px; text-decoration:none;">

                                        Eliminar

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="sin-registros" style="padding:25px; text-align:center;">

                Esta mascota aún no tiene cirugías registradas.

            </div>

        <?php } ?>

    </div>

</div>

<?php

$stmt->close();



?>