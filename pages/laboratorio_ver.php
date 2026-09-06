<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$id_mascota = intval($_GET["id"]);

/* Mascota */

$sql = "SELECT
mascotas.*,
clientes.nombre AS propietario
FROM mascotas
INNER JOIN clientes
ON mascotas.id_cliente=clientes.id_cliente
WHERE id_mascota=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_mascota);
$stmt->execute();

$mascota = $stmt->get_result()->fetch_assoc();

/* Laboratorios */

$sql = "SELECT *
FROM laboratorios
WHERE id_mascota=?
ORDER BY fecha DESC";

$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $id_mascota);
$stmt2->execute();

$laboratorios = $stmt2->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">

        <h1>Resultados de Laboratorio</h1>

        <a
            href="historia_ver.php?id=<?php echo $id_mascota; ?>"
            class="btn-nuevo"
            style="background:#6b7280;">

            ← Volver

        </a>

    </div>

    <div class="card-form">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

            <h2>Archivos registrados</h2>

            <a href="laboratorio_nuevo.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                + Nuevo Resultado
            </a>

        </div>

        <?php if ($laboratorios->num_rows > 0) { ?>

            <table class="tabla">

                <thead>

                    <tr>

                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Laboratorio</th>
                        <th>Veterinario</th>
                        <th>Archivo</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($fila = $laboratorios->fetch_assoc()) { ?>

                        <tr>

                            <td><?php echo date("d/m/Y", strtotime($fila["fecha"])); ?></td>

                            <td><?php echo htmlspecialchars($fila["tipo_examen"]); ?></td>

                            <td><?php echo htmlspecialchars($fila["laboratorio"]); ?></td>

                            <td><?php echo htmlspecialchars($fila["veterinario"]); ?></td>

                            <td>

                                <a
                                    href="../<?php echo $fila["archivo"]; ?>"
                                    target="_blank">

                                    Ver archivo

                                </a>
                            </td>

                            <td>

                                <div style="display:flex;gap:8px;">

                                    <a
                                        href="laboratorio_editar.php?id=<?php echo $fila["id_laboratorio"]; ?>"
                                        style="
                background:#2563eb;
                color:white;
                padding:8px 14px;
                border-radius:8px;
                text-decoration:none;
                font-weight:bold;
            ">

                                        Editar

                                    </a>

                                    <a
                                        href="laboratorio_eliminar.php?id=<?php echo $fila["id_laboratorio"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                        onclick="return confirm('¿Eliminar este resultado de laboratorio?');"
                                        style="background:#dc2626;color:white;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:bold;">

                                        Eliminar

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="sin-registros">

                No existen resultados registrados.

            </div>

        <?php } ?>

    </div>

</div>

