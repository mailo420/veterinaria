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
    $sql = "SELECT * FROM clientes
        ORDER BY id_cliente ASC";
} else {
    $sql = "SELECT * FROM clientes
        WHERE nombre LIKE ?
           OR documento LIKE ?
           OR telefono LIKE ?
        ORDER BY id_cliente ASC";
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
        <h1>Clientes</h1>
        <a href="cliente_nuevo.php" class="btn-nuevo">
            + Nuevo Cliente
        </a>
    </div>

    <form method="GET" class="busqueda" id="formBusqueda">
        <input
            type="text"
            id="buscar"
            name="buscar"
            placeholder="Buscar cliente..."
            value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Dirección</th>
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

                        <td><?php echo htmlspecialchars($fila["documento"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["telefono"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["correo"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["direccion"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["estado"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a
                                    href="editar_cliente.php?id=<?php echo $fila['id_cliente']; ?>"
                                    style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                    Editar
                                </a>

                                <a
                                    href="eliminar_cliente.php?id=<?php echo $fila['id_cliente']; ?>"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                    onclick="return confirm('¿Está seguro de eliminar este cliente?');">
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
                    <td colspan="7" class="sin-registros" style="text-align: center; padding: 20px;">
                        No se encontraron clientes.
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