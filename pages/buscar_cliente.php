<?php
include("../database/conexion.php");

if (!isset($_GET["documento"])) {
    exit;
}

$documento = trim($_GET["documento"]);

$sql = "SELECT *
        FROM clientes
        WHERE documento=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $documento);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    echo json_encode($resultado->fetch_assoc());

} else {

    echo json_encode(null);

}