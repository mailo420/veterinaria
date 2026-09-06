<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

// Solo Administrador o Jefe puedan ver esta sección
$rol_usuario = $_SESSION["rol"] ?? ""; 
if ($rol_usuario !== "Administrador" && $rol_usuario !== "Jefe") {
    header("Location: ../dashboard/dashboard.php?error=acceso_denegado");
    exit();
}

include("../database/conexion.php");

$buscar = "";

if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

if ($buscar == "") {
    $sql = "SELECT * FROM usuarios
            ORDER BY id_usuario ASC";
} else {
    $sql = "SELECT * FROM usuarios
            WHERE nombre LIKE ?
               OR usuario LIKE ?
               OR rol LIKE ?
            ORDER BY id_usuario ASC";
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
        <h1>Usuarios</h1>
        <a href="usuario_nuevo.php" class="btn-nuevo">
            + Nuevo Usuario
        </a>
    </div>

    <form method="GET" class="busqueda" id="formBusqueda">
        <input
            type="text"
            id="buscar"
            name="buscar"
            placeholder="Buscar usuario..."
            value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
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
                        <td><?php echo $fila["id_usuario"]; ?></td>

                        <td><?php echo htmlspecialchars($fila["nombre"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["usuario"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["rol"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td><?php echo htmlspecialchars($fila["estado"], ENT_QUOTES, 'UTF-8'); ?></td>

                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a
                                    href="editar_usuario.php?id=<?php echo $fila['id_usuario']; ?>"
                                    style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                    Editar
                                </a>

                                <a
                                    href="eliminar_usuario.php?id=<?php echo $fila['id_usuario']; ?>"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                    onclick="return confirm('¿Está seguro de eliminar este usuario?');">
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
                    <td colspan="6" class="sin-registros" style="text-align: center; padding: 20px;">
                        No se encontraron usuarios.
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