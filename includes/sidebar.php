<div class="sidebar" id="sidebarMenu">
    <div class="logo-area">
        <div class="logo-container">
            <img src="../assets/img/logo3.png" alt="Los Criollos Vet" class="logo">
        </div>
        <h2>Los Criollos Vet</h2>
    </div>

    <ul class="menu">
        <li><a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>

        <?php
        $rol_actual = trim($_SESSION["rol"] ?? "");
        if ($rol_actual === "Administrador" || $rol_actual === "administrador" || $rol_actual === "Jefe" || $rol_actual === "jefe" || $rol_actual === "admin"):
        ?>
            <li><a href="usuarios.php"><i class="fa-solid fa-user"></i><span>Usuarios</span></a></li>
        <?php endif; ?>

        <li><a href="clientes.php"><i class="fa-solid fa-users"></i><span>Clientes</span></a></li>
        <li><a href="mascotas.php"><i class="fa-solid fa-dog"></i><span>Mascotas</span></a></li>
        <li><a href="banos.php"><i class="fa-solid fa-shower"></i><span>Baños y Spa</span></a></li>
        <li><a href="historia_clinica.php"><i class="fa-solid fa-stethoscope"></i><span>Historia Clínica</span></a></li>
        <li><a href="inventario.php"><i class="fa-solid fa-box"></i><span>Inventario</span></a></li>
        <li><a href="venta.php"><i class="fa-solid fa-cart-shopping"></i><span>Ventas</span></a></li>
        <li><a href="reportes.php"><i class="fa-solid fa-chart-column"></i><span>Reportes</span></a></li>
        <li><a href="alertas.php"><i class="fa-solid fa-bell"></i><span>Alertas</span></a></li>
    </ul>

    <div class="logout">
        <a href="../logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Cerrar sesión</span>
        </a>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btnMenu = document.getElementById("btnMenu");
        const sidebar = document.getElementById("sidebarMenu");

        if (btnMenu && sidebar) {
            btnMenu.onclick = function(e) {
                e.stopPropagation();
                sidebar.classList.toggle("activo");
            };

            document.addEventListener("click", function(e) {
                if (!sidebar.contains(e.target) && !btnMenu.contains(e.target)) {
                    sidebar.classList.remove("activo");
                }
            });
        }
    });
</script>