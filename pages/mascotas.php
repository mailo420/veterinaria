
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
    $sql = "SELECT mascotas.*,
                clientes.nombre AS propietario,
                clientes.telefono
    FROM mascotas
    INNER JOIN clientes
    ON mascotas.id_cliente = clientes.id_cliente";
} else {
    $sql = "SELECT mascotas.*, 
        clientes.nombre AS propietario,
        clientes.telefono
        FROM mascotas
        INNER JOIN clientes
        ON mascotas.id_cliente = clientes.id_cliente
        WHERE mascotas.nombre LIKE ?
        OR mascotas.especie LIKE ?
        OR mascotas.raza LIKE ?
        ORDER BY mascotas.id_mascota ASC";
}

if ($buscar == "") {
    $resultado = $conn->query($sql);
} else {
    $stmt = $conn->prepare($sql);
    $texto = "%" . $buscar . "%";
    $stmt->bind_param("sss", $texto, $texto, $texto);
    $stmt->execute();
    $resultado = $stmt->get_result();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <div class="encabezado">
        <h1>Mascotas</h1>
        <a href="mascota_nueva.php" class="btn-nuevo">
            + Nueva Mascota
        </a>
    </div>

    <form method="GET" class="busqueda" id="formBusqueda">
        <input
            type="text"
            id="buscar"
            name="buscar"
            placeholder="Buscar mascota..."
            value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Propietario</th>
                <th>Teléfono</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Observaciones</th>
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
                        <td><?php echo htmlspecialchars($fila["nombre"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["propietario"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["telefono"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["especie"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["raza"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php
                            if (!empty($fila["fecha_nacimiento"])) {
                                $edad = date_diff(
                                    date_create($fila["fecha_nacimiento"]),
                                    date_create("today")
                                );
                                echo $edad->y . " años";
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>

                        <td><?php echo htmlspecialchars($fila["sexo"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>
                            <?php
                            if (!empty($fila["observaciones"])) {
                                echo htmlspecialchars(substr($fila["observaciones"], 0, 40), ENT_QUOTES, 'UTF-8') . "...";
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>

                        <td><?php echo htmlspecialchars($fila["estado"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a
                                    href="editar_mascota.php?id=<?php echo $fila['id_mascota']; ?>"
                                    style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                    Editar
                                </a>

                                <a
                                    href="eliminar_mascota.php?id=<?php echo $fila['id_mascota']; ?>"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                    onclick="return confirm('¿Está seguro de eliminar esta mascota?');">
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
                    <td colspan="10" class="sin-registros" style="text-align: center; padding: 20px;">
                        No se encontraron mascotas.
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
if (isset($stmt)) {
    $stmt->close();
}

?>