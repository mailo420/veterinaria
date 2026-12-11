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
            INNER JOIN clientes ON mascotas.id_cliente = clientes.id_cliente 
            WHERE mascotas.id_mascota = ?";

$stmt_mascota = $conn->prepare($sql_mascota);
$stmt_mascota->bind_param("i", $id_mascota);
$stmt_mascota->execute();
$resultado_mascota = $stmt_mascota->get_result();

if ($resultado_mascota->num_rows == 0) {
    header("Location: historia_clinica.php");
    exit();
}

$mascota = $resultado_mascota->fetch_assoc();
$stmt_mascota->close();




$sql_consultas = "SELECT * FROM consultas WHERE id_mascota = ? ORDER BY fecha DESC, hora DESC";
$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("i", $id_mascota);
$stmt_consultas->execute();
$consultas = $stmt_consultas->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">
    <div class="encabezado">
        <h1>Historia Clínica</h1>
        <a href="historia_clinica.php" class="btn-nuevo" style="background-color: #6b7280;">
            ← Volver
        </a>
    </div>

    <div class="card-form" style="margin-bottom: 20px;">
        <h2 style="color: #7A1FA2; margin-bottom: 15px;">Información de la Mascota</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <strong>Nombre:</strong> <?php echo htmlspecialchars($mascota["nombre"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div>
                <strong>Especie:</strong> <?php echo htmlspecialchars($mascota["especie"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div>
                <strong>Raza:</strong> <?php echo htmlspecialchars($mascota["raza"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div>
                <strong>Propietario:</strong> <?php echo htmlspecialchars($mascota["propietario"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div>
                <strong>Teléfono:</strong> <?php echo htmlspecialchars($mascota["telefono"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div>
                <strong>Sexo:</strong> <?php echo htmlspecialchars($mascota["sexo"], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        </div>
    </div>

    <div class="card-form" style="margin-bottom:20px;">
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="consulta_nueva.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                + Consulta
            </a>
            <a href="vacunas_ver.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                Vacunas
            </a>
            <a href="cirugias_ver.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                Cirugías
            </a>
            <a href="medicamentos_ver.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                Medicamentos
            </a>
            <a href="laboratorio_ver.php?id=<?php echo $mascota["id_mascota"]; ?>" class="btn-nuevo">
                Laboratorio
            </a>
            <a href="radiografia_ver.php?id=<?php echo $id_mascota; ?>" class="btn-nuevo">
                Radiografías
            </a>


            <a href="historia_pdf.php?id=<?php echo $id_mascota; ?>"

                class="btn-nuevo"
                target="_blank">
                Exportar PDF
            </a>
        </div>
    </div>

    <div style="margin-bottom:15px;">
        <h2 style="margin:0;color:#1F4E79;">
            Historial de Consultas
        </h2>
    </div>

    <?php if ($consultas->num_rows > 0) { ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Motivo</th>
                    <th>Diagnóstico</th>
                    <th>Tratamiento</th>
                    <th>Peso</th>
                    <th>Temperatura</th>
                    <th>Veterinario</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($consulta = $consultas->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo date("d/m/Y", strtotime($consulta["fecha"])); ?></td>
                        <td><?php echo substr($consulta["hora"], 0, 5); ?></td>
                        <td><?php echo htmlspecialchars($consulta["motivo"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($consulta["diagnostico"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($consulta["tratamiento"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($consulta["peso"], ENT_QUOTES, 'UTF-8'); ?> kg</td>
                        <td><?php echo htmlspecialchars($consulta["temperatura"], ENT_QUOTES, 'UTF-8'); ?> °C</td>
                        <td><?php echo htmlspecialchars($consulta["veterinario"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php
                            if (!empty($consulta["precio"]) && $consulta["precio"] > 0) {
                                echo "$" . number_format($consulta["precio"], 2);
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a
                                    href="consulta_editar.php?id=<?php echo $consulta["id_consulta"]; ?>"
                                    style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                    Editar
                                </a>

                                <a
                                    href="consulta_eliminar.php?id=<?php echo $consulta["id_consulta"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                    onclick="return confirm('¿Eliminar esta consulta?');">
                                    Eliminar
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="sin-registros" style="text-align: center; padding: 20px;">
            Esta mascota aún no tiene consultas registradas.
        </div>
    <?php } ?>
</div>

<?php
if (isset($stmt_consultas)) {
    $stmt_consultas->close();
}

?>