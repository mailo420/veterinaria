<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ===========================
    // DATOS DEL PROPIETARIO
    // ===========================

    $documento = trim($_POST["documento"]);
    $nombre_cliente = trim($_POST["nombre_cliente"]);
    $telefono = trim($_POST["telefono"]);
    $correo = trim($_POST["correo"]);
    $direccion = trim($_POST["direccion"]);

    // ===========================
    // DATOS DE LA MASCOTA
    // ===========================

    $nombre_mascota = trim($_POST["nombre_mascota"]);
    $especie = $_POST["especie"];
    $raza = trim($_POST["raza"]);
    $sexo = $_POST["sexo"];
    $color = trim($_POST["color"]);
    $fecha_nacimiento = empty($_POST["fecha_nacimiento"]) ? NULL : $_POST["fecha_nacimiento"];
    $peso = ($_POST["peso"] == "") ? NULL : $_POST["peso"];
    $estado = $_POST["estado"];
    $observaciones = trim($_POST["observaciones"]);

    // ===========================
    // ¿YA EXISTE EL CLIENTE?
    // ===========================

    $sql = "SELECT id_cliente FROM clientes WHERE documento=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $documento);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $cliente = $resultado->fetch_assoc();
        $id_cliente = $cliente["id_cliente"];
    } else {

        $sql = "INSERT INTO clientes
        (
            nombre,
            documento,
            telefono,
            correo,
            direccion
        )
        VALUES(?,?,?,?,?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(

            "sssss",

            $nombre_cliente,
            $documento,
            $telefono,
            $correo,
            $direccion

        );

        $stmt->execute();

        $id_cliente = $conn->insert_id;
    }

    // ===========================
    // REGISTRAR MASCOTA
    // ===========================

    $sql = "INSERT INTO mascotas(

        id_cliente,
        nombre,
        especie,
        raza,
        sexo,
        color,
        fecha_nacimiento,
        peso,
        observaciones,
        estado

    )

    VALUES(?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(

        "issssssdss",

        $id_cliente,
        $nombre_mascota,
        $especie,
        $raza,
        $sexo,
        $color,
        $fecha_nacimiento,
        $peso,
        $observaciones,
        $estado

    );

    $stmt->execute();

    $id_mascota = $conn->insert_id;

    header("Location: consulta_nueva.php?id=" . $id_mascota);

    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="contenido">

    <form method="POST">

        <div class="card-consulta">

            <h2>Admisión de Paciente</h2>

            <!-- ===================== -->
            <!-- DATOS DEL PROPIETARIO -->
            <!-- ===================== -->

            <div class="seccion-formulario">

                <h3>Datos del Propietario</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Documento *</label>
                        <input
                            type="text"
                            name="documento"
                            id="documento"
                            required>
                    </div>

                    <div class="campo">
                        <label>Nombre completo *</label>
                        <input
                            type="text"
                            name="nombre_cliente"
                            id="nombre_cliente"
                            required>
                    </div>

                    <div class="campo">
                        <label>Teléfono</label>
                        <input
                            type="text"
                            name="telefono"
                            id="telefono">
                    </div>

                    <div class="campo">
                        <label>Correo</label>
                        <input
                            type="email"
                            name="correo"
                            id="correo">
                    </div>

                    <div class="campo campo-completo">
                        <label>Dirección</label>
                        <input
                            type="text"
                            name="direccion"
                            id="direccion">
                    </div>

                </div>

            </div>


            <!-- ================= -->
            <!-- DATOS MASCOTA -->
            <!-- ================= -->

            <div class="seccion-formulario">

                <h3>Datos de la Mascota</h3>

                <div class="grid-consulta">

                    <div class="campo">
                        <label>Nombre *</label>
                        <input type="text" name="nombre_mascota" required>
                    </div>

                    <div class="campo">
                        <label>Especie *</label>
                        <select name="especie" id="especie_hc" required onchange="cambiarRazasHC()">
                            <option value="">Seleccione</option>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label>Raza</label>
                        <select id="select_raza_hc" required onchange="verificarOtraRazaHC()">
                            <option value="">Primero seleccione una especie</option>
                        </select>

                        <input type="text" id="input_otra_raza_hc" placeholder="Especifique la raza" style="display: none; margin-top: 8px;">
                        <input type="hidden" name="raza" id="raza_final_hc">
                    </div>

                    <div class="campo">

                        <label>Sexo</label>

                        <select name="sexo">

                            <option value="">Seleccione</option>

                            <option value="Macho">Macho</option>

                            <option value="Hembra">Hembra</option>

                        </select>

                    </div>

                    <div class="campo">

                        <label>Color</label>

                        <input type="text" name="color">

                    </div>

                    <div class="campo">

                        <label>Fecha nacimiento</label>

                        <input type="date" name="fecha_nacimiento">

                    </div>

                    <div class="campo">

                        <label>Peso (kg)</label>

                        <input
                            type="number"
                            step="0.01"
                            name="peso">

                    </div>

                    <div class="campo">

                        <label>Estado</label>

                        <select name="estado">

                            <option value="Saludable">Saludable</option>

                            <option value="En tratamiento">En tratamiento</option>

                            <option value="Crítico">Crítico</option>

                        </select>

                    </div>

                    <div class="campo campo-completo">

                        <label>Observaciones</label>

                        <textarea
                            name="observaciones"
                            rows="5"></textarea>

                    </div>

                </div>

            </div>

            <div class="botones-consulta">

                <a
                    href="historia_clinica.php"
                    class="btn-cancelar">

                    Cancelar

                </a>

                <button
                    type="submit"
                    class="btn-guardar">

                    Registrar Paciente

                </button>

            </div>

        </div>

    </form>

</div>
<script>
    const razasPorEspecieHC = {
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

    function cambiarRazasHC() {
        const especie = document.getElementById("especie_hc").value;
        const selectRaza = document.getElementById("select_raza_hc");
        const inputOtra = document.getElementById("input_otra_raza_hc");
        const razaFinal = document.getElementById("raza_final_hc");

        selectRaza.innerHTML = '<option value="">Seleccione una raza</option>';
        inputOtra.style.display = "none";
        inputOtra.required = false;
        inputOtra.value = "";
        razaFinal.value = "";

        if (razasPorEspecieHC[especie]) {
            razasPorEspecieHC[especie].forEach(raza => {
                const opt = document.createElement("option");
                opt.value = raza;
                opt.textContent = raza;
                selectRaza.appendChild(opt);
            });

            const optOtro = document.createElement("option");
            optOtro.value = "Otro";
            optOtro.textContent = "Otro / Otra raza...";
            selectRaza.appendChild(optOtro);
        }
    }

    function verificarOtraRazaHC() {
        const selectRaza = document.getElementById("select_raza_hc");
        const inputOtra = document.getElementById("input_otra_raza_hc");
        const razaFinal = document.getElementById("raza_final_hc");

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

    document.getElementById("input_otra_raza_hc").addEventListener("input", function() {
        document.getElementById("raza_final_hc").value = this.value.trim();
    });


    document.getElementById("documento").addEventListener("blur", function() {

        let documento = this.value.trim();

        if (documento == "") return;

        fetch("buscar_cliente.php?documento=" + encodeURIComponent(documento))

            .then(res => res.json())

            .then(cliente => {

                let nombre = document.getElementById("nombre_cliente");
                let telefono = document.getElementById("telefono");
                let correo = document.getElementById("correo");
                let direccion = document.getElementById("direccion");

                if (cliente) {

                    nombre.value = cliente.nombre;
                    telefono.value = cliente.telefono;
                    correo.value = cliente.correo;
                    direccion.value = cliente.direccion;

                    nombre.readOnly = true;
                    telefono.readOnly = true;
                    correo.readOnly = true;
                    direccion.readOnly = true;

                } else {

                    nombre.value = "";
                    telefono.value = "";
                    correo.value = "";
                    direccion.value = "";

                    nombre.readOnly = false;
                    telefono.readOnly = false;
                    correo.readOnly = false;
                    direccion.readOnly = false;

                }

            });

    });
</script>
<?php

?>