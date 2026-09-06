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

$sql_mascota = "SELECT
                    mascotas.*,
                    clientes.nombre AS propietario,
                    clientes.telefono
                FROM mascotas
                INNER JOIN clientes
                ON mascotas.id_cliente = clientes.id_cliente
                WHERE mascotas.id_mascota=?";

$stmt = $conn->prepare($sql_mascota);
$stmt->bind_param("i", $id_mascota);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header("Location: historia_clinica.php");
    exit();
}

$mascota = $resultado->fetch_assoc();

$stmt->close();

$sql = "SELECT *
      FROM medicamentos
      WHERE id_mascota=?
      ORDER BY fecha_inicio DESC";

$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $id_mascota);
$stmt2->execute();

$medicamentos = $stmt2->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>



<div class="contenido">

    <div class="encabezado">

        <h1>Historial de Medicamentos</h1>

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

        <div style="display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:15px;">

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

        <div style="display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;">

            <h2 style="color:#1F4E79;">

                Medicamentos Formulados

            </h2>

            <a
                href="medicamento_nuevo.php?id=<?php echo $id_mascota; ?>"
                class="btn-nuevo">

                + Nuevo Medicamento

            </a>

        </div>

        <?php if ($medicamentos->num_rows > 0) { ?>

            <table class="tabla">

                <thead>

                    <tr>

                        <th>Medicamento</th>

                        <th>Dosis</th>

                        <th>Frecuencia</th>

                        <th>Duración</th>

                        <th>Inicio</th>

                        <th>Fin</th>

                        <th>Veterinario</th>                                                

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($med = $medicamentos->fetch_assoc()) { ?>

                        <tr>

                            <td>

                                <?php echo htmlspecialchars($med["nombre_medicamento"]); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($med["dosis"]); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($med["frecuencia"]); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($med["duracion_tratamiento"]); ?>

                            </td>

                            <td>

                                <?php echo date("d/m/Y", strtotime($med["fecha_inicio"])); ?>

                            </td>

                            <td>

                                <?php echo date("d/m/Y", strtotime($med["fecha_fin"])); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($med["veterinario"]); ?>

                            </td>

                            <td>

                                <div style="display:flex;gap:6px;">

                                    <a
                                        href="medicamento_editar.php?id=<?php echo $med["id_medicamento"]; ?>"
                                        style="background:#2563eb;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;">
                                        Editar
                                    </a>

                                    <a
                                        href="medicamento_eliminar.php?id=<?php echo $med["id_medicamento"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                        onclick="return confirm('¿Eliminar este medicamento?');"
                                        style="background:#dc2626;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;">
                                        Eliminar
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="sin-registros" style="padding:25px;text-align:center;">

                Esta mascota aún no tiene medicamentos registrados.

            </div>

        <?php } ?>

    </div>

</div>

<?php

$stmt2->close();



?>