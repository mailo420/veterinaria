<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: ventas.php");
    exit();
}

$id_venta = intval($_GET["id"]);


// Buscar venta

$sql = "SELECT
            id_venta,
            fecha,
            total,
            descuento,
            metodo_pago
        FROM ventas
        WHERE id_venta=?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_venta);
$stmt->execute();

$venta = $stmt->get_result()->fetch_assoc();

if (!$venta) {
    die("Venta no encontrada.");
}


// Actualizar

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $porcentaje_descuento = floatval($_POST["descuento"]);
    $metodo_pago = trim($_POST["metodo_pago"]);


    // Calcular subtotal real de los productos

    $sql_subtotal = "SELECT SUM(subtotal) AS subtotal
                     FROM detalle_venta
                     WHERE id_venta=?";

    $stmt_subtotal = $conn->prepare($sql_subtotal);
    $stmt_subtotal->bind_param("i", $id_venta);
    $stmt_subtotal->execute();

    $resultado = $stmt_subtotal->get_result()->fetch_assoc();

    $subtotal = floatval($resultado["subtotal"]);


    // Validar rangos del porcentaje de descuento (0 a 100)

    if ($porcentaje_descuento < 0) {
        $porcentaje_descuento = 0;
    }
    if ($porcentaje_descuento > 100) {
        $porcentaje_descuento = 100;
    }


    // Calcular el valor monetario a descontar basado en el porcentaje
    $monto_descuento = ($subtotal * $porcentaje_descuento) / 100;


    // Nuevo total

    $total = $subtotal - $monto_descuento;

    if ($total < 0) {
        $total = 0;
    }


    // Actualizar venta (guardamos el porcentaje en la columna 'descuento')

    $sql_update = "UPDATE ventas
                   SET descuento=?,
                       metodo_pago=?,
                       total=?
                   WHERE id_venta=?";

    $stmt_update = $conn->prepare($sql_update);

    if ($stmt_update === false) {
        die("Error al actualizar la venta: " . $conn->error);
    }

    $stmt_update->bind_param(
        "dsdi",
        $porcentaje_descuento,
        $metodo_pago,
        $total,
        $id_venta
    );

    $stmt_update->execute();


    header("Location: venta_ver.php?id=" . $id_venta);
    exit();
}


include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="contenido">

    <div class="encabezado">

        <div>

            <h1>
                Editar Venta #<?php echo $id_venta; ?>
            </h1>

            <p>
                Modificar información de la venta
            </p>

        </div>

    </div>


    <div class="card-form">

        <form method="POST">


            <!-- FECHA -->

            <div class="campo">

                <label>Fecha de la venta</label>

                <input
                    type="text"
                    value="<?php
                        echo date(
                            "d/m/Y H:i",
                            strtotime($venta["fecha"])
                        );
                    ?>"
                    readonly
                >

            </div>


            <!-- DESCUENTO -->

            <div class="campo">

                <label>Descuento (%)</label>

                <input
                    type="number"
                    name="descuento"
                    min="0"
                    max="100"
                    step="0.01"
                    value="<?php
                        echo htmlspecialchars(
                            $venta["descuento"]
                        );
                    ?>"
                    required
                >

            </div>


            <!-- MÉTODO DE PAGO -->

            <div class="campo">

                <label>Método de pago</label>

                <select
                    name="metodo_pago"
                    required
                >

                    <option value="">
                        Seleccione
                    </option>

                    <option
                        value="Efectivo"
                        <?php
                        if ($venta["metodo_pago"] == "Efectivo") {
                            echo "selected";
                        }
                        ?>
                    >
                        Efectivo
                    </option>

                    <option
                        value="Nequi"
                        <?php
                        if ($venta["metodo_pago"] == "Nequi") {
                            echo "selected";
                        }
                        ?>
                    >
                        Nequi
                    </option>

                    <option
                        value="Bancolombia"
                        <?php
                        if ($venta["metodo_pago"] == "Bancolombia") {
                            echo "selected";
                        }
                        ?>
                    >
                        Bancolombia
                    </option>

                    <option
                        value="Tarjeta"
                        <?php
                        if ($venta["metodo_pago"] == "Tarjeta") {
                            echo "selected";
                        }
                        ?>
                    >
                        Tarjeta
                    </option>

                    <option
                        value="Transferencia"
                        <?php
                        if ($venta["metodo_pago"] == "Transferencia") {
                            echo "selected";
                        }
                        ?>
                    >
                        Transferencia
                    </option>

                        <option
                        value="Sistecredito"
                        <?php
                        if ($venta["metodo_pago"] == "Sistecredito") {
                            echo "selected";
                        }
                        ?>
                    >
                        Sistecredito
                    </option>

                </select>

            </div>


            <!-- BOTONES -->

            <div class="botones-consulta">

                <a
                    href="venta_ver.php?id=<?php echo $id_venta; ?>"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Actualizar Venta

                </button>

            </div>

        </form>

    </div>

</div>

