<?php
session_start();

include("../database/conexion.php");

$sqlClientes = "SELECT id_cliente, nombre 
                FROM clientes 
                WHERE estado='Activo' 
                ORDER BY nombre ASC";

$clientes = $conn->query($sqlClientes);

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["id_cliente"])) {
        $error = "Debe seleccionar un propietario.";
    } else {
        $sql = "INSERT INTO mascotas (id_cliente, nombre, especie, raza, sexo, color, fecha_nacimiento, peso, observaciones, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        $id_cliente = $_POST["id_cliente"];
        $nombre = trim($_POST["nombre"]);
        $especie = $_POST["especie"];
        $raza = trim($_POST["raza"]);
        $sexo = $_POST["sexo"];
        $color = trim($_POST["color"]);
        $fecha_nacimiento = $_POST["fecha_nacimiento"];
        $peso = $_POST["peso"];
        $observaciones = trim($_POST["observaciones"]);
        $estado = $_POST["estado"];

        $stmt->bind_param(
            "isssssssss",
            $id_cliente,
            $nombre,
            $especie,
            $raza,
            $sexo,
            $color,
            $fecha_nacimiento,
            $peso,
            $observaciones,
            $estado
        );

        if ($stmt->execute()) {
            header("Location: mascotas.php");
            exit();
        } else {
            $error = "No fue posible registrar la mascota.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva Mascota</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/usuarios.css">
</head>

<body>
    <?php include("../includes/header.php"); ?>
    <?php include("../includes/sidebar.php"); ?>

    <div class="contenido">

        <!-- ENCABEZADO CON TÍTULO Y BOTÓN VOLVER ARRIBA A LA DERECHA -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Nueva Mascota</h1>
            <div>
                <a href="mascotas.php" style="
                    background: #6b7280;
                    color: white;
                    padding: 12px 18px;
                    border-radius: 6px;
                    text-decoration: none;
                    font-size: 18px;
                    font-weight: 600;
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                    transition: background 0.2s;
                "
                    onmouseover="this.style.background='#4b5563';"
                    onmouseout="this.style.background='#6b7280';">
                    ← Volver
                </a>
            </div>
        </div>

        <?php
        if ($error != "") {
            echo "<p style='color:red; font-weight:bold; margin-bottom: 15px;'>$error</p>";
        }
        ?>

        <form method="POST">
            <div class="card-form">

                <h2>Nueva Mascota</h2>
                <p>Complete la información de la mascota.</p>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Propietario</label>
                        <select name="id_cliente" required>
                            <option value="">Seleccione un propietario</option>
                            <?php while ($fila = $clientes->fetch_assoc()) { ?>
                                <option value="<?php echo $fila["id_cliente"]; ?>">
                                    <?php echo $fila["nombre"]; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nombre de la mascota</label>
                        <input type="text" name="nombre" placeholder="Ej. Max" required>
                    </div>

                    <div class="form-group">
                        <label>Especie</label>
                        <select name="especie" id="especie" required onchange="cambiarRazas()">
                            <option value="">Seleccione</option>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Raza</label>
                        <select id="select_raza" onchange="verificarOtraRaza()">
                            <option value="">Seleccione primero la especie</option>
                        </select>
                        <input type="text" id="input_otra_raza" placeholder="Especifique la raza" style="display: none; margin-top: 8px;">
                        <input type="hidden" name="raza" id="raza_final" required>

                    </div>

                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="sexo">
                            <option value="">Seleccione</option>
                            <option value="Macho">Macho</option>
                            <option value="Hembra">Hembra</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" placeholder="Ej. Negro">
                    </div>

                    <div class="form-group">
                        <label>Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento">
                    </div>

                    <div class="form-group">
                        <label>Peso (Kg)</label>
                        <input type="number" step="0.01" name="peso" placeholder="Ej. 12.50">
                    </div>

                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="Saludable">Saludable</option>
                            <option value="En tratamiento">En tratamiento</option>
                            <option value="Crítico">Crítico</option>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:1/3;">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="4" placeholder="Información adicional de la mascota..."></textarea>
                    </div>
                </div> <!-- Fin form-grid -->

                <div class="botones">
                    <a href="mascotas.php" class="btn-cancelar">Cancelar</a>
                    <button type="submit" class="btn-guardar">Guardar Mascota</button>
                </div>
            </div> <!-- card-form -->
        </form>
    </div> <!-- contenido -->



    <script>
        const razasPorEspecie = {
            Perro: [
                "Labrador Retriever", "Pastor Alemán", "Golden Retriever", "Bulldog Francés",
                "Bulldog Inglés", "Beagle", "Poodle / Caniche", "Rottweiler", "Yorkshire Terrier",
                "Boxer", "Husky Siberiano", "Dachshund (Salchicha)", "Gran Danés", "Doberman",
                "Schnauzer", "Shih Tzu", "Pug", "Chihuahua", "Border Collie", "Pitbull","pinscher miniatura", 
                "Cocker Spaniel", "Bichón Frisé", "Mastín Napolitano", "Akita Inu",
                "Criollo / Mestizo"
            ],
            Gato: [
                "Doméstico Común / Criollo", "Persa", "Siamés", "Maine Coon", "Bengalí",
                "Ragdoll", "Sphynx (Esfinge)", "British Shorthair", "Azul Ruso", "Angora",
                "Abisinio", "Birmano", "Scottish Fold", "Bombay"
            ]
        };

        function cambiarRazas() {
            const especie = document.getElementById("especie").value;
            const selectRaza = document.getElementById("select_raza");
            const inputOtra = document.getElementById("input_otra_raza");
            const razaFinal = document.getElementById("raza_final");

            // Limpiar opciones
            selectRaza.innerHTML = '<option value="">Seleccione una raza</option>';
            inputOtra.style.display = "none";
            inputOtra.value = "";
            razaFinal.value = "";

            if (razasPorEspecie[especie]) {
                // Agregar las razas según especie
                razasPorEspecie[especie].forEach(raza => {
                    const opt = document.createElement("option");
                    opt.value = raza;
                    opt.textContent = raza;
                    selectRaza.appendChild(opt);
                });

                // Agregar la opción "Otro"
                const optOtro = document.createElement("option");
                optOtro.value = "Otro";
                optOtro.textContent = "Otro / Otra raza...";
                selectRaza.appendChild(optOtro);
            } else {
                selectRaza.innerHTML = '<option value="">Seleccione primero la especie</option>';
            }
        }

        function verificarOtraRaza() {
            const selectRaza = document.getElementById("select_raza");
            const inputOtra = document.getElementById("input_otra_raza");
            const razaFinal = document.getElementById("raza_final");

            if (selectRaza.value === "Otro") {
                inputOtra.style.display = "block";
                inputOtra.required = true;
                inputOtra.focus();
                razaFinal.value = inputOtra.value.trim();
            } else {
                inputOtra.style.display = "none";
                inputOtra.required = false;
                inputOtra.value = "";
                razaFinal.value = selectRaza.value;
            }
        }

        // Actualizar el valor final si escribe en el campo "Otro"
        document.getElementById("input_otra_raza").addEventListener("input", function() {
            document.getElementById("raza_final").value = this.value.trim();
        });
    </script>
</body>

</html>