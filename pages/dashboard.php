<?php
session_start();
include("../database/conexion.php");

// 1. Rango de fechas: Hoy y los próximos 2 días (Total 3 días)
$hoy = date('Y-m-d');
$fecha_fin = date('Y-m-d', strtotime('+2 days'));

// Total de baños 
$sql_banos_rango = "SELECT COUNT(*) AS total FROM banos WHERE DATE(fecha) BETWEEN '$hoy' AND '$fecha_fin'";
$res_banos_rango = $conn->query($sql_banos_rango);
$row_banos_rango = $res_banos_rango->fetch_assoc();
$total_banos_rango = $row_banos_rango['total'] ?? 0;

// 2. Total de Mascotas Registradas
$sql_mascotas = "SELECT COUNT(*) AS total FROM mascotas";
$res_mascotas = $conn->query($sql_mascotas);
$row_mascotas = $res_mascotas->fetch_assoc();
$total_mascotas = $row_mascotas['total'] ?? 0;

// 3. Total de Próximas Citas 
$sql_consultas_rango = "SELECT COUNT(*) AS total FROM consultas WHERE DATE(proxima_cita) BETWEEN '$hoy' AND '$fecha_fin'";
$res_consultas_rango = $conn->query($sql_consultas_rango);
$total_consultas_rango = 0;
if ($res_consultas_rango) {
    $row_consultas_rango = $res_consultas_rango->fetch_assoc();
    $total_consultas_rango = $row_consultas_rango['total'] ?? 0;
}

// 4. Total de Cirugias 
$sql_cirugias_rango = "SELECT COUNT(*) AS total FROM cirugias WHERE DATE(fecha) BETWEEN '$hoy' AND '$fecha_fin'";
$res_cirugias_rango = $conn->query($sql_cirugias_rango);
$total_cirugias_rango = 0;
if ($res_cirugias_rango) {
    $row_cirugias_rango = $res_cirugias_rango->fetch_assoc();
    $total_cirugias_rango = $row_cirugias_rango['total'] ?? 0;
}

// 5. Ventas del Mes Actual
$mes_actual = date('m');
$anio_actual = date('Y');
$sql_ventas = "SELECT SUM(total) AS total_mes FROM ventas WHERE MONTH(fecha) = '$mes_actual' AND YEAR(fecha) = '$anio_actual'";
$res_ventas = $conn->query($sql_ventas);
$row_ventas = $res_ventas->fetch_assoc();
$total_ventas_mes = $row_ventas['total_mes'] ?? 0;

// 6. Listado de Baños 
$sql_lista_citas = "SELECT b.*, m.nombre AS nombre_mascota, c.nombre AS nombre_cliente 
                    FROM banos b 
                    LEFT JOIN mascotas m ON b.id_mascota = m.id_mascota 
                    LEFT JOIN clientes c ON m.id_cliente = c.id_cliente 
                    WHERE DATE(b.fecha) BETWEEN '$hoy' AND '$fecha_fin' 
                    ORDER BY b.fecha ASC, b.hora ASC";
$resultado_citas = $conn->query($sql_lista_citas);

// 7. Listado de Próximas Citas Médicas para Hoy y los próximos 2 días (Basado en proxima_cita)
$sql_lista_consultas = "SELECT co.*, m.nombre AS nombre_mascota, cl.nombre AS nombre_cliente 
                        FROM consultas co 
                        LEFT JOIN mascotas m ON co.id_mascota = m.id_mascota 
                        LEFT JOIN clientes cl ON m.id_cliente = cl.id_cliente 
                        WHERE DATE(co.proxima_cita) BETWEEN '$hoy' AND '$fecha_fin' 
                        ORDER BY co.proxima_cita ASC, co.hora ASC";
$resultado_consultas = $conn->query($sql_lista_consultas);

// 8. Listado de Cirugias 
$sql_lista_cirugias = "SELECT ci.*, m.nombre AS nombre_mascota, cl.nombre AS nombre_cliente 
                       FROM cirugias ci 
                       LEFT JOIN mascotas m ON ci.id_mascota = m.id_mascota 
                       LEFT JOIN clientes cl ON m.id_cliente = cl.id_cliente 
                       WHERE DATE(ci.fecha) BETWEEN '$hoy' AND '$fecha_fin' 
                       ORDER BY ci.fecha ASC";
$resultado_cirugias = $conn->query($sql_lista_cirugias);

// Incluir la cabecera y el menú lateral
include("../includes/header.php"); 
include("../includes/sidebar.php"); 
?>

<div class="contenido">
    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p>Sistema Integral de Gestion Veterinaria - Los Criollos Vet</p>
    </div>

    <!-- Tarjetas de Metricas Superiores -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon clients"></div>
            <div class="metric-info">
                <h3><?php echo number_format($total_banos_rango); ?></h3>
                <p>Banos Proximos (3 Dias)</p>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon pets"></div>
            <div class="metric-info">
                <h3><?php echo number_format($total_consultas_rango); ?></h3>
                <p>Consultas Proximas (3 Dias)</p>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon appointments"></div>
            <div class="metric-info">
                <h3><?php echo number_format($total_cirugias_rango); ?></h3>
                <p>Cirugias Proximas (3 Dias)</p>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon sales"></div>
            <div class="metric-info">
                <h3>$<?php echo number_format($total_ventas_mes, 2); ?></h3>
                <p>Ventas del Mes</p>
            </div>
        </div>
    </div>

    <!-- Seccion Inferior: Tablas de Baños, Consultas y Cirugias -->
    <div class="dashboard-lower-grid">
        <!-- Tabla de Baños -->
        <div class="card-section appointments-section">
            <h3>Baños Programados (Proximos 3 Dias)</h3>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Mascota</th>
                        <th>Cliente</th>
                        <th>Hora</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_citas && $resultado_citas->num_rows > 0): ?>
                        <?php $i = 1; while($cita = $resultado_citas->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo str_pad($i++, 3, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                            <td><?php echo htmlspecialchars($cita['nombre_mascota'] ?? $cita['mascota_manual']); ?></td>
                            <td><?php echo htmlspecialchars($cita['nombre_cliente'] ?? $cita['propietario_manual']); ?></td>
                            <td><?php echo date('h:i A', strtotime($cita['hora'])); ?></td>
                            <td><?php echo htmlspecialchars($cita['servicio']); ?></td>
                            <td>
                                <span class="badge status-<?php echo strtolower($cita['estado']); ?>">
                                    <?php echo $cita['estado']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #777;">No hay banos programados para los proximos 3 dias.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tabla de Consultas / Próximas Citas Médicas -->
        <div class="card-section appointments-section" style="margin-top: 20px;">
            <h3>Proximas Consultas Medicas (Proximos 3 Dias)</h3>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha Proxima Cita</th>
                        <th>Mascota</th>
                        <th>Cliente</th>
                        <th>Motivo Anterior</th>
                        <th>Veterinario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_consultas && $resultado_consultas->num_rows > 0): ?>
                        <?php $j = 1; while($consulta = $resultado_consultas->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo str_pad($j++, 3, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($consulta['proxima_cita'])); ?></td>
                            <td><?php echo htmlspecialchars($consulta['nombre_mascota'] ?? 'N/D'); ?></td>
                            <td><?php echo htmlspecialchars($consulta['nombre_cliente'] ?? 'N/D'); ?></td>
                            <td><?php echo htmlspecialchars($consulta['motivo']); ?></td>
                            <td><?php echo htmlspecialchars($consulta['veterinario']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #777;">No hay proximas consultas medicas programadas para los proximos 3 dias.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tabla de Cirugias -->
        <div class="card-section appointments-section" style="margin-top: 20px;">
            <h3>Cirugias Programadas (Proximos 3 Dias)</h3>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Mascota</th>
                        <th>Cliente</th>
                        <th>Tipo Cirugia</th>
                        <th>Cirujano</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_cirugias && $resultado_cirugias->num_rows > 0): ?>
                        <?php $k = 1; while($cirugia = $resultado_cirugias->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo str_pad($k++, 3, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($cirugia['fecha'])); ?></td>
                            <td><?php echo htmlspecialchars($cirugia['nombre_mascota'] ?? 'N/D'); ?></td>
                            <td><?php echo htmlspecialchars($cirugia['nombre_cliente'] ?? 'N/D'); ?></td>
                            <td><?php echo htmlspecialchars($cirugia['tipo_cirugia']); ?></td>
                            <td><?php echo htmlspecialchars($cirugia['cirujano']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #777;">No hay cirugias programadas para los proximos 3 dias.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Alertas Recientes -->
        <div class="card-section alerts-section" style="margin-top: 20px;">
            <h3>Alertas Recientes</h3>
            <ul class="alerts-list">
                <li>
                    <span class="alert-dot red"></span>
                    <div>
                        <strong>Control de inventario</strong>
                        <p>Revisar productos proximos a agotar.</p>
                    </div>
                </li>
                <li>
                    <span class="alert-dot yellow"></span>
                    <div>
                        <strong>Citas pendientes</strong>
                        <p>Validar confirmaciones de servicios.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>