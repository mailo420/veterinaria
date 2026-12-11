<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_mascota = intval($_POST["id_mascota"]);
    $fecha = $_POST["fecha"];
    $zona_estudio = trim($_POST["zona_estudio"]);
    $centro_imagen = trim($_POST["centro_imagen"] ?? "");
    $hallazgos = trim($_POST["hallazgos"] ?? "");
    $veterinario = trim($_POST["veterinario"] ?? "");

    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
        $permitidos = ["jpg", "jpeg", "png", "pdf", "webp"];

        if (in_array($extension, $permitidos)) {
            $directorio_destino = "../uploads/radiografias/";
            if (!is_dir($directorio_destino)) {
                mkdir($directorio_destino, 0777, true);
            }

            $nombre_archivo = "RAD_" . date("YmdHis") . "_" . rand(1000, 9999) . "." . $extension;
            $ruta_fisica = $directorio_destino . $nombre_archivo;
            $ruta_bd = "uploads/radiografias/" . $nombre_archivo;

            if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_fisica)) {
                $stmt = $conn->prepare("INSERT INTO radiografias (id_mascota, fecha, zona_estudio, centro_imagen, archivo, hallazgos, veterinario) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("issssss", $id_mascota, $fecha, $zona_estudio, $centro_imagen, $ruta_bd, $hallazgos, $veterinario);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    header("Location: radiografia_ver.php?id=" . $id_mascota);
    exit();
}
?>