<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: historia_clinica.php");
    exit();
}

$id_mascota = intval($_GET["id"]);

// Obtener datos de la mascota y su propietario
$sql_mascota = "SELECT m.*, c.nombre AS propietario, c.telefono 
                FROM mascotas m 
                INNER JOIN clientes c ON m.id_cliente = c.id_cliente 
                WHERE m.id_mascota = ?";
$stmt_m = $conn->prepare($sql_mascota);
$stmt_m->bind_param("i", $id_mascota);
$stmt_m->execute();
$mascota = $stmt_m->get_result()->fetch_assoc();
$stmt_m->close();

if (!$mascota) {
    header("Location: historia_clinica.php");
    exit();
}

// Consultar radiografías de esta mascota
$sql_rad = "SELECT * FROM radiografias WHERE id_mascota = ? ORDER BY fecha DESC, id_radiografia DESC";
$stmt_r = $conn->prepare($sql_rad);
$stmt_r->bind_param("i", $id_mascota);
$stmt_r->execute();
$res_rad = $stmt_r->get_result();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <!-- Encabezado y botón volver -->
    <div class="encabezado" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h1 style="color: #7A1FA2; margin: 0; font-size: 26px;">Radiografías del Paciente</h1>
            <p style="margin: 4px 0 0; color: #555; font-size: 15px;">
                Paciente: <strong><?php echo htmlspecialchars($mascota["nombre"]); ?></strong>
                (<?php echo htmlspecialchars($mascota["especie"] . " - " . $mascota["raza"]); ?>) |
                Propietario: <strong><?php echo htmlspecialchars($mascota["propietario"]); ?></strong>
            </p>
        </div>

        <a href="historia_ver.php?id=<?php echo $id_mascota; ?>"
            style="background-color: #6B7280; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Volver a Historia
        </a>
    </div>

    <!-- Tarjeta 1: Subir nueva radiografía -->
    <div class="card-form" style="background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 25px;">
        <h2 style="color: #7A1FA2; margin-bottom: 15px; font-size: 18px;">Registrar Nuevo Estudio Radiográfico</h2>

        <form action="radiografia_guardar.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_mascota" value="<?php echo $id_mascota; ?>">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <div class="campo">
                    <label>Fecha del Estudio *</label>
                    <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="campo">
                    <label>Zona / Tipo de Radiografía *</label>
                    <input type="text" name="zona_estudio" placeholder="Ej. Tórax, Cadera, Extremidad..." required>
                </div>

                <div class="campo">
                    <label>Centro Radiológico / Equipo</label>
                    <input type="text" name="centro_imagen" placeholder="Ej. Clínica Los Criollos Vet">
                </div>

                <div class="campo">
                    <label>Veterinario Responsable *</label>
                    <input type="text" name="veterinario" placeholder="Nombre del médico" required>
                </div>

                <div class="campo" style="grid-column: 1 / -1;">
                    <label>Archivo de Placa (JPG, PNG, WEBP o PDF) *</label>
                    <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.pdf,.webp" required style="background: #F9FAFB; padding: 8px;">
                </div>

                <div class="campo" style="grid-column: 1 / -1;">
                    <label>Hallazgos Radiográficos / Interpretación</label>
                    <textarea name="hallazgos" rows="3" placeholder="Describa hallazgos óseos, tejidos blandos, cuerpos extraños..."></textarea>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button type="submit" style="background-color: #7A1FA2; color: white; padding: 11px 22px; border: none; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer;">
                    Guardar Radiografía
                </button>
            </div>
        </form>
    </div>

    <!-- Tarjeta 2: Historial de radiografías -->
    <div class="card-form" style="background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
        <h2 style="color: #7A1FA2; margin-bottom: 15px; font-size: 18px;">Historial de Radiografías</h2>

        <?php if ($res_rad->num_rows > 0) { ?>
            <table class="tabla" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #7A1FA2, #5E1780); color: white;">
                        <th style="padding: 12px 14px;">Fecha</th>
                        <th style="padding: 12px 14px;">Zona / Estudio</th>
                        <th style="padding: 12px 14px;">Centro</th>
                        <th style="padding: 12px 14px;">Hallazgos</th>
                        <th style="padding: 12px 14px;">Veterinario</th>
                        <th style="padding: 12px 14px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($rad = $res_rad->fetch_assoc()) { ?>
                        <tr style="border-bottom: 1px solid #ececec;">
                            <td style="padding: 12px 14px;"><?php echo htmlspecialchars($rad["fecha"]); ?></td>
                            <td style="padding: 12px 14px; font-weight: 600; color: #7A1FA2;"><?php echo htmlspecialchars($rad["zona_estudio"]); ?></td>
                            <td style="padding: 12px 14px;"><?php echo htmlspecialchars($rad["centro_imagen"]); ?></td>
                            <td style="padding: 12px 14px;"><?php echo nl2br(htmlspecialchars($rad["hallazgos"])); ?></td>
                            <td style="padding: 12px 14px;"><?php echo htmlspecialchars($rad["veterinario"]); ?></td>
                            <td style="padding: 12px 14px; text-align: center;">
                                <div style="display: flex; justify-content: center; gap: 8px;">
                                    <a href="../<?php echo htmlspecialchars($rad["archivo"]); ?>" target="_blank"
                                        style="background-color: #7A1FA2; color: white; padding: 7px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
                                        Ver Placa
                                    </a>

                                    <a href="radiografia_editar.php?id=<?php echo $rad["id_radiografia"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                        style="background-color: #2563eb; color: white; padding: 7px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
                                        Editar
                                    </a>

                                    <a href="radiografia_eliminar.php?id=<?php echo $rad["id_radiografia"]; ?>&mascota=<?php echo $id_mascota; ?>"
                                        onclick="return confirm('¿Eliminar esta radiografía?');"
                                        style="background-color: #DC2626; color: white; padding: 7px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p style="color: #6b7280; text-align: center; padding: 20px;">No hay radiografías registradas para este paciente.</p>
        <?php } ?>
    </div>

</div>

</body>

</html>