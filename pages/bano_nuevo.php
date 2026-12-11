<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

/* CONSULTAR MASCOTAS */

$sqlMascotas = "SELECT 
                    mascotas.id_mascota,
                    mascotas.nombre,
                    mascotas.raza,
                    clientes.nombre AS propietario,
                    clientes.telefono
                FROM mascotas
                INNER JOIN clientes
                ON mascotas.id_cliente = clientes.id_cliente
                ORDER BY mascotas.nombre";

$mascotas = $conn->query($sqlMascotas);

$error = "";

/* GUARDAR CITA */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tipo = $_POST["tipoRegistro"];

    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $servicio = $_POST["servicio"];
    $precio = $_POST["precio"];
    $descripcion = trim($_POST["descripcion"]);

    if ($tipo == "registrada") {

        $id_mascota = $_POST["id_mascota"];

        $sql = "INSERT INTO banos(
                    id_mascota,
                    fecha,
                    hora,
                    servicio,
                    precio,
                    descripcion
                ) VALUES(?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "isssds",
            $id_mascota,
            $fecha,
            $hora,
            $servicio,
            $precio,
            $descripcion
        );
    } else {


        $mascota = $_POST["mascota_manual"];
        $propietario = $_POST["propietario_manual"];
        $telefono = $_POST["telefono_manual"];
        $especie = $_POST["especie_manual"];
        $raza = $_POST["raza_manual"];

        $sql = "INSERT INTO banos(
                    mascota_manual,
                    propietario_manual,
                    telefono_manual,
                    especie_manual,
                    raza_manual,
                    fecha,
                    hora,
                    servicio,
                    precio,
                    descripcion
                ) VALUES(?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssssds",
            $mascota,
            $propietario,
            $telefono,
            $especie,
            $raza,
            $fecha,
            $hora,
            $servicio,
            $precio,
            $descripcion
        );
    }

    if (!$stmt) {
        die("Error al preparar: " . $conn->error);
    }

    if (!$stmt->execute()) {
        die("Error al ejecutar: " . $stmt->error);
    }

    header("Location: banos.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agendar Baño y Spa</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/banos.css?v=<?php echo time(); ?>">
</head>

<body>

    <?php include("../includes/header.php"); ?>
    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <h1>Agendar Baño y Spa</h1>

        <?php
        if ($error != "") {
            echo "<p style='color:red;font-weight:bold;'>$error</p>";
        }
        ?>

        <form method="POST">

            <!-- Tarjeta 1: Tipo de Registro -->
            <div class="card-form" style="background: #f8fafc; border-left: 4px solid #3b82f6; margin-bottom: 20px;">
                <div class="card-form">
                    <h2> Agendar Baño y Spa</h2>
                    <p>
                        Seleccione si la mascota ya está registrada o desea crear una cita rápida.
                    </p>
                    <div class="form-grid">
                        <div class="form-group" style="grid-column:1/-1">
                            <label>¿La mascota ya está registrada?</label>
                            <div style="display:flex;gap:40px;margin-top:8px;">
                                <label>
                                    <input type="radio" name="tipoRegistro"
                                        value="registrada"
                                        checked>
                                    Sí
                                </label>
                                <label>
                                    <input
                                        type="radio"
                                        name="tipoRegistro"
                                        value="nueva">
                                    No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Información de la Mascota -->
                <div class="card-form" style="margin-bottom: 20px;">
                    <h2>Información de la Mascota</h2>

                    <!-- Datos Registrados -->
                    <div id="datosRegistrados">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Mascota</label>
                                <select id="mascota" name="id_mascota" required>
                                    <option value="">Seleccione una mascota</option>
                                    <?php
                                    mysqli_data_seek($mascotas, 0);
                                    while ($fila = $mascotas->fetch_assoc()) {
                                    ?>
                                        <option value="<?php echo $fila["id_mascota"]; ?>"
                                            data-propietario="<?php echo $fila["propietario"]; ?>"
                                            data-telefono="<?php echo $fila["telefono"]; ?>"
                                            data-raza="<?php echo $fila["raza"]; ?>">
                                            <?php echo $fila["nombre"]; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Raza</label>
                                <input type="text" id="raza" readonly>
                            </div>

                            <div class="form-group">
                                <label>Propietario</label>
                                <input type="text" id="propietario" readonly>
                            </div>

                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" id="telefono" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Datos Nuevos (Manuales) -->
                    <div id="datosNuevos" style="display:none;">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nombre de la mascota</label>
                                <input type="text" name="mascota_manual">
                            </div>

                            <div class="form-group">
                                <label>Especie</label>
                                <select name="especie_manual" id="especie_manual" onchange="cambiarRazas()">
                                    <option value="">Seleccione</option>
                                    <option value="Perro">Perro</option>
                                    <option value="Gato">Gato</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Raza</label>
                                <select id="select_raza" onchange="verificarOtraRaza()">
                                    <option value="">Primero seleccione una especie</option>
                                </select>
                                <input type="text" id="input_otra_raza" placeholder="Especifique la raza" style="display: none; margin-top: 8px;">
                                <input type="hidden" name="raza_manual" id="raza_final">
                            </div>



                            <div class="form-group">
                                <label>Nombre del propietario</label>
                                <input type="text" name="propietario_manual">
                            </div>

                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" name="telefono_manual">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Tarjeta 3: Información del Servicio -->
                <div class="card-form" style="margin-bottom: 20px;">
                    <h2> Información del Servicio </h2>
                    <p>
                        Seleccione el tipo de servicio y la fecha de la cita.
                    </p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Servicio</label>
                            <select id="servicio" name="servicio" required>
                                <option value="">Seleccione</option>
                                <option value="Baño Básico">Baño Básico</option>
                                <option value="Baño Completo">Baño Completo</option>
                                <option value="Spa Premium">Spa Premium</option>
                                <option value="Corte de Uñas">Corte de Uñas</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Fecha</label>
                            <input type="date" name="fecha" required>
                        </div>

                        <div class="form-group">
                            <label>Hora</label>
                            <input type="time" name="hora" required>
                        </div>

                        <div class="form-group">
                            <label>Precio ($)</label>
                            <input type="number" step="0.01" name="precio" id="precio" placeholder="Ej. 45000" required>
                        </div>

                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" disabled>
                                <option selected>Pendiente</option>
                            </select>
                        </div>

                        <div class="form-group" style="grid-column:1/3;">
                            <label>Descripción / Indicaciones</label>
                            <textarea
                                name="descripcion"
                                rows="5"
                                placeholder="Ej. Corte estilo cachorro, limpieza de oídos, perfume, baño medicado..."></textarea>
                        </div>
                    </div>

                    <div class="botones">
                        <a href="banos.php" class="btn-cancelar">Cancelar</a>
                        <button type="submit" class="btn-guardar">Guardar Cita</button>
                    </div>

                </div>

        </form>

    </div>



    <script>
        // --- SOLO LÓGICA DE RAZAS ---
        const razasPorEspecie = {
            Perro: [
                "Labrador Retriever", "Pastor Alemán", "Golden Retriever", "Bulldog Francés",
                "Bulldog Inglés", "Beagle", "Poodle / Caniche", "Rottweiler", "Yorkshire Terrier",
                "Boxer", "Husky Siberiano", "Dachshund (Salchicha)", "Gran Danés", "Doberman",
                "Schnauzer", "Shih Tzu", "Pug", "Chihuahua", "Border Collie", "Pitbull",
                "Criollo / Mestizo"
            ],
            Gato: [
                "Doméstico Común / Criollo", "Persa", "Siamés", "Maine Coon", "Bengalí",
                "Ragdoll", "Sphynx (Esfinge)", "British Shorthair", "Azul Ruso", "Angora",
                "Abisinio", "Birmano", "Scottish Fold", "Bombay"
            ]
        };

        function cambiarRazas() {
            const especie = document.getElementById("especie_manual").value;
            const selectRaza = document.getElementById("select_raza");
            const inputOtra = document.getElementById("input_otra_raza");
            const razaFinal = document.getElementById("raza_final");

            selectRaza.innerHTML = '<option value="">Seleccione una raza</option>';
            inputOtra.style.display = "none";
            inputOtra.value = "";
            razaFinal.value = "";

            if (razasPorEspecie[especie]) {
                razasPorEspecie[especie].forEach(razaItem => {
                    const opt = document.createElement("option");
                    opt.value = razaItem;
                    opt.textContent = razaItem;
                    selectRaza.appendChild(opt);
                });

                const optOtro = document.createElement("option");
                optOtro.value = "Otro";
                optOtro.textContent = "Otro / Otra raza...";
                selectRaza.appendChild(optOtro);
            }
        }

        function verificarOtraRaza() {
            const selectRaza = document.getElementById("select_raza");
            const inputOtra = document.getElementById("input_otra_raza");
            const razaFinal = document.getElementById("raza_final");

            if (selectRaza.value === "Otro") {
                inputOtra.style.display = "block";
                inputOtra.focus();
                razaFinal.value = inputOtra.value.trim();
            } else {
                inputOtra.style.display = "none";
                inputOtra.value = "";
                razaFinal.value = selectRaza.value;
            }
        }

        document.getElementById("input_otra_raza").addEventListener("input", function() {
            document.getElementById("raza_final").value = this.value.trim();
        });



        const selectMascota = document.getElementById("mascota");
        const propietario = document.getElementById("propietario");
        const telefono = document.getElementById("telefono");
        const raza = document.getElementById("raza");

        selectMascota.addEventListener("change", function() {
            let opcion = this.options[this.selectedIndex];
            propietario.value = opcion.dataset.propietario || "";
            telefono.value = opcion.dataset.telefono || "";
            raza.value = opcion.dataset.raza || "";
        });

        const servicio = document.getElementById("servicio");
        const precio = document.getElementById("precio");

        servicio.addEventListener("change", function() {
            switch (this.value) {
                case "Baño Básico":
                    precio.value = 30000;
                    break;
                case "Baño Completo":
                    precio.value = 45000;
                    break;
                case "Spa Premium":
                    precio.value = 65000;
                    break;
                case "Corte de Uñas":
                    precio.value = 15000;
                    break;
                default:
                    precio.value = "";
            }
        });

        const radios = document.getElementsByName("tipoRegistro");
        const registrados = document.getElementById("datosRegistrados");
        const nuevos = document.getElementById("datosNuevos");

        radios.forEach(function(radio) {
            radio.addEventListener("change", function() {
                if (this.value == "registrada") {
                    registrados.style.display = "block";
                    nuevos.style.display = "none";
                    selectMascota.required = true;
                } else {
                    registrados.style.display = "none";
                    nuevos.style.display = "block";
                    selectMascota.required = false;
                }
            });
        });
    </script>



</body>

</html>