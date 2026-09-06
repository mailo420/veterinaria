<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

$mes = date("m");
$anio = date("Y");

if (isset($_GET["mes"])) {
    $mes = $_GET["mes"];
}

if (isset($_GET["anio"])) {
    $anio = $_GET["anio"];
}

$sql = "SELECT
            banos.*,
            mascotas.nombre AS mascota,
            mascotas.raza,
            clientes.nombre AS propietario,
            clientes.telefono
        FROM banos
        LEFT JOIN mascotas ON banos.id_mascota = mascotas.id_mascota
        LEFT JOIN clientes ON mascotas.id_cliente = clientes.id_cliente
        WHERE MONTH(fecha) = ?
        AND YEAR(fecha) = ?
        ORDER BY fecha, hora";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $mes, $anio);
$stmt->execute();
$resultado = $stmt->get_result();

// Array para mapear los números de mes a sus nombres en español
$meses_espanol = [
    1 => "Enero",
    2 => "Febrero",
    3 => "Marzo",
    4 => "Abril",
    5 => "Mayo",
    6 => "Junio",
    7 => "Julio",
    8 => "Agosto",
    9 => "Septiembre",
    10 => "Octubre",
    11 => "Noviembre",
    12 => "Diciembre"
];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Mensual</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/banos.css">
    <style>
        .barra-agendas {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 20px;
        }

        .barra-agendas a {
            background-color: #f3f4f6;
            color: #374151;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .barra-agendas a:hover {
            background-color: #e5e7eb;
        }

        .barra-agendas a.activo {
            background-color: #7A1FA2;
            color: white;
        }

        .barra-agendas a.nuevo {
            background-color: #10b981;
            color: white;
        }

        .barra-agendas a.nuevo:hover {
            background-color: #059669;
        }

        /* Estilos para los estados del select */
        .select-estado {
            border-radius: 8px;
            padding: 6px 12px;
            cursor: pointer;
            font-weight: 600;
            outline: none;
            transition: all 0.3s ease;
        }

        .estado-pendiente {
            background-color: #fef08a !important;
            color: #854d0e !important;
            border: 1px solid #facc15 !important;
        }

        .estado-proceso {
            background-color: #bfdbfe !important;
            color: #1e40af !important;
            border: 1px solid #60a5fa !important;
        }

        .estado-finalizado {
            background-color: #bbf7d0 !important;
            color: #166534 !important;
            border: 1px solid #4ade80 !important;
        }
    </style>
</head>

<body>

    <?php include("../includes/header.php"); ?>
    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Agenda Mensual</h1>

        <div class="barra-agendas">
            <a href="agenda_dia.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'agenda_dia.php' ? 'activo' : ''; ?>">
                Agenda del Día
            </a>

            <a href="agenda_semana.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'agenda_semana.php' ? 'activo' : ''; ?>">
                Agenda Semanal
            </a>

            <a href="agenda_mes.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'agenda_mes.php' ? 'activo' : ''; ?>">
                Agenda Mensual
            </a>

            <a href="banos.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'banos.php' ? 'activo' : ''; ?>">
                Listado General
            </a>

            <a href="bano_nuevo.php" class="nuevo">
                + Nueva Cita
            </a>
        </div>

        <div class="card-form" style="background: linear-gradient(135deg, #fdf4ff 0%, #f0fdf4 100%); border-left: 6px solid #7A1FA2;">
            <h2 style="color: #7A1FA2; margin-bottom: 5px;">
                Agenda de <?php echo $meses_espanol[(int)$mes] . " de " . htmlspecialchars($anio, ENT_QUOTES, 'UTF-8'); ?>
            </h2>
        </div>

        <div class="card-form">
            <form method="GET">
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; align-items: end;">
                    <div class="form-group">
                        <label>Mes</label>
                        <select name="mes" class="select-estado" style="width: 100%;">
                            <?php
                            foreach ($meses_espanol as $numero => $nombre_mes) {
                            ?>
                                <option value="<?php echo $numero; ?>" <?php if ($mes == $numero) echo "selected"; ?>>
                                    <?php echo $nombre_mes; ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Año</label>
                        <input type="number" name="anio" value="<?php echo htmlspecialchars($anio, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <button class="btn-guardar" type="submit" style="width: 100%; height: 46px; display: flex; align-items: center; justify-content: center; gap: 8px; background-color: #7A1FA2; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                        Consultar
                    </button>
                </div>
            </form>
        </div>

        <div class="card-form">
            <h2>Listado de Citas del Mes</h2>

            <table class="tabla">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Mascota</th>
                        <th>Propietario</th>
                        <th>Teléfono</th>
                        <th>Servicio</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows > 0) { ?>
                        <?php while ($fila = $resultado->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo date("d/m/Y", strtotime($fila["fecha"])); ?></td>

                                <td><?php echo substr($fila["hora"], 0, 5); ?></td>

                                <td>
                                    <?php
                                    if ($fila["id_mascota"] != NULL) {
                                        echo htmlspecialchars($fila["mascota"], ENT_QUOTES, 'UTF-8');
                                    } else {
                                        echo htmlspecialchars($fila["mascota_manual"], ENT_QUOTES, 'UTF-8');
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if ($fila["id_mascota"] != NULL) {
                                        echo htmlspecialchars($fila["propietario"], ENT_QUOTES, 'UTF-8');
                                    } else {
                                        echo htmlspecialchars($fila["propietario_manual"], ENT_QUOTES, 'UTF-8');
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if ($fila["id_mascota"] != NULL) {
                                        echo htmlspecialchars($fila["telefono"], ENT_QUOTES, 'UTF-8');
                                    } else {
                                        echo htmlspecialchars($fila["telefono_manual"], ENT_QUOTES, 'UTF-8');
                                    }
                                    ?>
                                </td>

                                <td><?php echo htmlspecialchars($fila["servicio"], ENT_QUOTES, 'UTF-8'); ?></td>

                                <td>
                                    <?php
                                    if (!empty($fila["descripcion"])) {
                                        echo htmlspecialchars($fila["descripcion"], ENT_QUOTES, 'UTF-8');
                                    } else {
                                        echo "-";
                                    }
                                    ?>
                                </td>

                                <td>
                                    <form action="cambiar_estado_bano.php" method="POST">
                                        <input
                                            type="hidden"
                                            name="id_bano"
                                            value="<?php echo $fila["id_bano"]; ?>">
                                        <input
                                            type="hidden"
                                            name="origen"
                                            value="agenda_mes.php?mes=<?php echo $mes; ?>&anio=<?php echo $anio; ?>">
                                        <select
                                            name="estado"
                                            class="select-estado <?php
                                                if ($fila["estado"] == "Pendiente") {
                                                    echo "estado-pendiente";
                                                } elseif ($fila["estado"] == "En proceso") {
                                                    echo "estado-proceso";
                                                } else {
                                                    echo "estado-finalizado";
                                                }
                                            ?>"
                                            onchange="this.form.submit()">
                                            <option value="Pendiente" <?php if ($fila["estado"] == "Pendiente") echo "selected"; ?>>Pendiente</option>
                                            <option value="En proceso" <?php if ($fila["estado"] == "En proceso") echo "selected"; ?>>En proceso</option>
                                            <option value="Finalizado" <?php if ($fila["estado"] == "Finalizado") echo "selected"; ?>>Finalizado</option>
                                        </select>
                                    </form>
                                </td>

                                <td>
                                    $<?php echo number_format($fila["precio"], 0, ",", "."); ?>
                                </td>

                                <td>
                                    <div style="display: flex; gap: 6px; align-items: center;">
                                        <a
                                            href="editar_bano.php?id=<?php echo $fila["id_bano"]; ?>"
                                            style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;">
                                            Editar
                                        </a>
                                        <a
                                            href="eliminar_bano.php?id=<?php echo $fila["id_bano"]; ?>"
                                            style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; transition: background 0.3s;"
                                            onclick="return confirm('¿Desea eliminar esta cita?');">
                                            Eliminar
                                        </a>
                                    </div>
                                </td>

                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="10" class="sin-registros" style="text-align: center; padding: 20px;">
                                No existen citas para este mes.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

    <?php
    $stmt->close();
    
    ?>

</body>

</html>