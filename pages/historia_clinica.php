<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$sql = "SELECT
            mascotas.id_mascota,
            mascotas.nombre,
            mascotas.especie,
            mascotas.raza,
            clientes.nombre AS propietario
        FROM mascotas
        INNER JOIN clientes
        ON mascotas.id_cliente = clientes.id_cliente
        ORDER BY mascotas.nombre";

$resultado = $conn->query($sql);

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="color: #7A1FA2; margin: 0; font-size: 26px;">Historia Clínica</h1>

        <a href="paciente_nuevo.php"
            style="background-color: #7A1FA2; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; transition: background 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"
            onmouseover="this.style.backgroundColor='#5E1780'"
            onmouseout="this.style.backgroundColor='#7A1FA2'">
            + Nuevo Paciente
        </a>
    </div>

    <div class="card-form" style="background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">

        <?php if ($resultado->num_rows > 0) { ?>
            <table class="tabla" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #7A1FA2, #5E1780); color: white;">
                        <th style="padding: 14px 16px; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Mascota</th>
                        <th style="padding: 14px 16px;">Especie</th>
                        <th style="padding: 14px 16px;">Raza</th>
                        <th style="padding: 14px 16px;">Propietario</th>
                        <th style="padding: 14px 16px; text-align: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()) { ?>
                        <tr style="border-bottom: 1px solid #ececec; transition: background 0.2s;">
                            <td style="padding: 14px 16px; font-weight: 600; color: #1F4E79;"><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                            <td style="padding: 14px 16px; color: #444;"><?php echo htmlspecialchars($fila["especie"]); ?></td>
                            <td style="padding: 14px 16px; color: #444;"><?php echo htmlspecialchars($fila["raza"]); ?></td>
                            <td style="padding: 14px 16px; color: #444;"><?php echo htmlspecialchars($fila["propietario"]); ?></td>
                            <td style="padding: 14px 16px; text-align: center;">
                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">
                                    <a href="historia_ver.php?id=<?php echo $fila["id_mascota"]; ?>"
                                        style="background-color: #7A1FA2; color: white; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; transition: background 0.2s;"
                                        onmouseover="this.style.backgroundColor='#5E1780'"
                                        onmouseout="this.style.backgroundColor='#7A1FA2'">
                                        Ver Historia
                                    </a>

                                    <a href="historia_eliminar.php?id=<?php echo $fila["id_mascota"]; ?>"
                                        onclick="return confirm('¿Estás seguro de que deseas eliminar toda la historia clínica de <?php echo htmlspecialchars(addslashes($fila['nombre'])); ?>? Esta acción no se puede deshacer.');"
                                        style="background-color: #DC2626; color: white; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; transition: background 0.2s;"
                                        onmouseover="this.style.backgroundColor='#B91C1C'"
                                        onmouseout="this.style.backgroundColor='#DC2626'">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div style="padding: 30px; text-align: center; color: #6b7280; font-size: 16px;">
                No hay mascotas registradas en el sistema.
            </div>
        <?php } ?>

    </div>

</div>