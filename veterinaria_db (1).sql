-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 02:47:06
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `veterinaria_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas`
--

CREATE TABLE `alertas` (
  `id_alerta` int(11) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `prioridad` enum('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
  `titulo` varchar(150) NOT NULL,
  `mensaje` text NOT NULL,
  `id_mascota` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_consulta` int(11) DEFAULT NULL,
  `id_bano` int(11) DEFAULT NULL,
  `id_vacuna` int(11) DEFAULT NULL,
  `fecha_evento` datetime DEFAULT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_generada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alertas`
--

INSERT INTO `alertas` (`id_alerta`, `modulo`, `tipo`, `prioridad`, `titulo`, `mensaje`, `id_mascota`, `id_producto`, `id_consulta`, `id_bano`, `id_vacuna`, `fecha_evento`, `leida`, `fecha_generada`) VALUES
(1, 'Consultas', 'Cita próxima', 'Media', 'Cita próxima', 'La próxima consulta de Max está programada para el 21/08/2026.', 5, NULL, 5, NULL, NULL, '2026-08-21 10:00:00', 1, '2026-08-18 16:40:48'),
(2, 'SPA', 'SPA próximo', 'Media', 'Baño SPA próximo', 'El baño de SPA de Zeus (Propietario: Alejandro Duarte) está programado para el 22/08/2026 a las 09:00. Servicio: Baño Completo.', NULL, NULL, NULL, 14, NULL, '2026-08-22 09:00:00', 1, '2026-08-19 15:08:30'),
(4, 'Vacunas', 'Vacuna próxima', 'Alta', 'Vacuna próxima', 'La vacuna de Micky (propietario: Vianey) está programada para el 22/08/2026.', 6, NULL, NULL, NULL, 6, '2026-08-22 10:00:00', 0, '2026-08-19 15:13:13'),
(5, 'Inventario', 'Stock bajo', 'Alta', 'Stock bajo en inventario', 'El producto Pelota (ToyPet) - Circular tiene stock bajo. Unidades actuales: 3 (Stock mínimo requerido: 3).', NULL, 2, NULL, NULL, NULL, '2026-12-10 19:35:43', 0, '2026-08-19 16:20:39'),
(6, 'Historia Clínica', 'Cirugía próxima', 'Alta', 'Cirugía próxima', 'Cirugía programada (CASTRAR) para la mascota AZUL (Propietario: Vianey) el día 23/08/2026. Cirujano: ALEX.', 1, NULL, NULL, NULL, NULL, '2026-08-23 08:00:00', 0, '2026-08-19 16:28:23'),
(7, 'Consultas', 'Cita próxima', 'Media', 'Cita próxima', 'La próxima consulta de shen está programada para el 21/08/2026.', 2, NULL, 6, NULL, NULL, '2026-08-21 10:00:00', 0, '2026-08-19 19:22:17'),
(8, 'SPA', 'SPA próximo', 'Media', 'Baño SPA próximo', 'El baño de SPA de firulais (Propietario: juan perez) está programado para el 19/08/2026 a las 19:00. Servicio: Baño Completo.', 4, NULL, NULL, 15, NULL, '2026-08-19 19:00:00', 0, '2026-08-19 19:22:17'),
(9, 'Historia Clínica', 'Cirugía próxima', 'Alta', 'Cirugía próxima', 'Cirugía programada (CASTRAR) para la mascota Micky T (Propietario: juan perez) el día 22/08/2026. Cirujano: Laura.', 3, NULL, NULL, NULL, NULL, '2026-08-22 08:00:00', 0, '2026-08-19 19:22:17'),
(10, 'SPA', 'SPA próximo', 'Media', 'Baño SPA próximo', 'El baño de SPA de puchis (Propietario: freddy castellanos) está programado para el 05/09/2026 a las 14:00. Servicio: Baño Completo.', NULL, NULL, NULL, 16, NULL, '2026-09-05 14:00:00', 0, '2026-09-05 11:41:06'),
(11, 'Inventario', 'Stock bajo', 'Alta', 'Stock bajo en inventario', 'El producto Gato adulto (Dog chow) - Sobre 9kg tiene stock bajo. Unidades actuales: 4 (Stock mínimo requerido: 6).', NULL, 8, NULL, NULL, NULL, '2026-12-10 19:35:43', 0, '2026-10-29 19:52:14'),
(12, 'Consultas', 'Cita próxima', 'Media', 'Cita próxima', 'La próxima consulta de AZUL está programada para el 12/12/2026.', 1, NULL, 4, NULL, NULL, '2026-12-12 10:00:00', 0, '2026-12-10 19:35:19'),
(13, 'Inventario', 'Stock bajo', 'Alta', 'Stock bajo en inventario', 'El producto Pelota pet (Monello) - Redonda tiene stock bajo. Unidades actuales: 4 (Stock mínimo requerido: 5).', NULL, 9, NULL, NULL, NULL, '2026-12-10 19:35:43', 0, '2026-12-10 19:35:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banos`
--

CREATE TABLE `banos` (
  `id_bano` int(11) NOT NULL,
  `id_mascota` int(11) DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `servicio` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('Pendiente','En proceso','Finalizado') DEFAULT 'Pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `mascota_manual` varchar(100) DEFAULT NULL,
  `propietario_manual` varchar(100) DEFAULT NULL,
  `telefono_manual` varchar(20) DEFAULT NULL,
  `especie_manual` varchar(50) DEFAULT NULL,
  `raza_manual` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `banos`
--

INSERT INTO `banos` (`id_bano`, `id_mascota`, `fecha`, `hora`, `servicio`, `precio`, `descripcion`, `estado`, `fecha_registro`, `mascota_manual`, `propietario_manual`, `telefono_manual`, `especie_manual`, `raza_manual`) VALUES
(1, 1, '2026-07-28', '08:00:00', 'Baño Completo', 35000.00, 'quiero que no me corten las uñas', 'Finalizado', '2026-07-27 21:27:22', NULL, NULL, NULL, NULL, NULL),
(2, 2, '2026-08-01', '09:00:00', 'Baño Completo', 75000.00, 'EL SIETE', 'Finalizado', '2026-07-27 21:36:30', NULL, NULL, NULL, NULL, NULL),
(5, 3, '2026-07-28', '14:00:00', 'Baño Completo', 45000.00, '', 'Finalizado', '2026-07-27 22:04:17', NULL, NULL, NULL, NULL, NULL),
(9, NULL, '2026-07-28', '14:00:00', 'Baño Completo', 55000.00, 'cola de leon', 'Finalizado', '2026-07-27 22:23:07', 'PERRY', 'Laura Gomez', '3134610526', 'Perro', 'SHIPSU'),
(10, NULL, '2026-07-29', '09:00:00', 'Baño Completo', 40000.00, 'Bajarle pelo en las orejas', 'Finalizado', '2026-07-27 22:24:35', 'FLOR', 'maria Gomez', '313465784', 'Perro', 'COQUET'),
(11, NULL, '2026-07-28', '16:00:00', 'Baño Completo', 58000.00, 'Bajar con maquina, la cero', 'Finalizado', '2026-07-27 23:08:55', 'PLUMA', 'luis giraldo', '3215423634', 'Gato', 'criollo'),
(14, NULL, '2026-08-22', '09:00:00', 'Baño Completo', 40000.00, '', 'Pendiente', '2026-08-19 20:02:35', 'Zeus', 'Alejandro Duarte', '312535431', 'Perro', 'Criollo'),
(15, 4, '2026-08-19', '19:00:00', 'Baño Completo', 45000.00, '', 'Finalizado', '2026-08-19 23:22:41', NULL, NULL, NULL, NULL, NULL),
(16, NULL, '2026-09-05', '14:00:00', 'Baño Completo', 30000.00, 'Corte parejo-', 'Pendiente', '2026-09-05 16:14:43', 'puchis', 'freddy castellanos', '3124124321', 'Perro', 'pincher'),
(17, NULL, '2026-10-30', '08:50:00', 'Baño Completo', 35000.00, '', 'Finalizado', '2026-10-30 00:37:32', 'LUCY', 'Sofia Torres', '31117482923', 'Perro', 'Criollo'),
(18, 1, '2026-11-02', '08:30:00', 'Baño Completo', 55000.00, '', 'Pendiente', '2026-10-30 04:07:53', NULL, NULL, NULL, NULL, NULL),
(19, NULL, '2026-12-11', '09:00:00', 'Baño Básico', 45000.00, '', 'Finalizado', '2026-12-11 00:21:07', 'mario', 'Carlos Sanchez', '32144124124', 'Perro', 'Pug');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cirugias`
--

CREATE TABLE `cirugias` (
  `id_cirugia` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo_cirugia` varchar(150) NOT NULL,
  `diagnostico` text DEFAULT NULL,
  `procedimiento` text DEFAULT NULL,
  `anestesia` varchar(100) DEFAULT NULL,
  `cirujano` varchar(120) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_control` date DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cirugias`
--

INSERT INTO `cirugias` (`id_cirugia`, `id_mascota`, `fecha`, `tipo_cirugia`, `diagnostico`, `procedimiento`, `anestesia`, `cirujano`, `observaciones`, `fecha_control`, `fecha_registro`) VALUES
(1, 1, '2026-08-23', 'CASTRAR', 'Efectivo.', 'recorte y todo correcto.\r\n', '1 ml', 'ALEX', 'Ninguna complicación.', '2026-01-21', '2026-07-31 22:11:36'),
(3, 3, '2026-08-22', 'CASTRAR', 'Tratamiento', 'Bien', '1 ml', 'Laura', '', '2026-08-31', '2026-08-19 23:40:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `documento`, `telefono`, `correo`, `direccion`, `estado`, `fecha_registro`) VALUES
(1, 'Vianey', '1117510129', '3118310625', 'vianeytrujillo@gmail.com', '', 'Activo', '2026-07-24 02:34:56'),
(2, 'maria laura', '96043213', '3114932911', 'marai@gmail.com', 'Cra 6b # 5-10 el rosal', 'Activo', '2026-07-24 02:35:42'),
(4, 'Camilo Delgado', '1214322132', '3216736290', 'ca@gmail.com', 'cra octava # 20-10 alpes', 'Inactivo', '2026-07-24 21:54:30'),
(5, 'juan perez', '12345', '3154654542', 'juapis@gmail.com', 'octava 10 #13- 10 alpes', 'Activo', '2026-08-06 00:25:41'),
(6, 'Laura', '123214322', '32145532', 'laura@gmail.com', '', 'Activo', '2026-12-11 00:16:44'),
(7, 'Miguel sanchez', '12872712', '32321', 'carlos@gmail.com', 'cra 8va', 'Activo', '2026-12-11 00:24:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id_consulta` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `motivo` varchar(200) NOT NULL,
  `diagnostico` text NOT NULL,
  `tratamiento` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `temperatura` decimal(4,1) DEFAULT NULL,
  `frecuencia_cardiaca` int(11) DEFAULT NULL,
  `frecuencia_respiratoria` int(11) DEFAULT NULL,
  `proxima_cita` date DEFAULT NULL,
  `veterinario` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id_consulta`, `id_mascota`, `fecha`, `hora`, `motivo`, `diagnostico`, `tratamiento`, `observaciones`, `peso`, `temperatura`, `frecuencia_cardiaca`, `frecuencia_respiratoria`, `proxima_cita`, `veterinario`, `precio`, `fecha_registro`) VALUES
(1, 1, '2026-07-31', '08:50:00', 'DOLORSITO', 'MALITO DEL CORAZON ', 'TOMAR ACETAMINOFEN', 'BONITO', 4.00, 35.0, 50, 10, '2026-08-30', 'ALEX', NULL, '2026-07-31 01:29:15'),
(3, 4, '2026-08-05', '19:00:00', 'molestias al respirar', 'Se diagnostica sellamiento de las vias areas por obesidad', 'Caminar más.', '', 17.00, 43.0, 60, 0, NULL, 'ALEX', NULL, '2026-08-06 00:27:44'),
(4, 1, '2026-08-05', '10:00:00', 'Pelones en la cabeza', 'Hongo dermatofitosis, generado por posible contacto con otros felinos', 'Aplicar crema utópica  Restaderm Crema Dermatológica Mascotas 30g, cada dia hasta encontrar mejorar continuar aplicando por 2 semanas más. la zona debe estar previamente limpia para hacer la respectiva aplicación de la crema.', 'Se evidencia zonas calvas alrededor de la cabeza del felino', 5.00, 35.0, 60, 15, '2026-12-12', 'VALERIA', 30000.00, '2026-08-06 15:57:51'),
(5, 5, '2026-08-17', '11:00:00', 'Problemas respiratorios', 'Pulmonia', 'Terapia de conectar al aire cada 3 días.', 'Se observa que el canino cuenta con dificultad para respirar. posible tapamiento de vías aéreas', 12.00, 35.0, 60, 40, '2026-08-21', 'LAURA ROJAS', NULL, '2026-08-18 21:33:50'),
(6, 2, '2026-08-19', '09:00:00', 'Herida', 'Herida de grado tipo 2, por pelea con otro canino\r\n', 'Limpieza constante con gazas\r\n', '', 12.00, 35.0, 0, 0, '2026-08-21', 'ALEX', NULL, '2026-08-19 23:34:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio`, `subtotal`) VALUES
(2, 2, 4, 10, 9500.00, 95000.00),
(3, 3, 2, 10, 5000.00, 50000.00),
(4, 4, 1, 4, 18000.00, 72000.00),
(5, 5, 1, 1, 18000.00, 18000.00),
(6, 5, 4, 1, 9500.00, 9500.00),
(7, 6, 1, 1, 18000.00, 18000.00),
(8, 6, 4, 1, 9500.00, 9500.00),
(9, 6, 2, 1, 5000.00, 5000.00),
(10, 7, 1, 1, 18000.00, 18000.00),
(11, 7, 4, 3, 9500.00, 28500.00),
(12, 7, 2, 1, 5000.00, 5000.00),
(13, 8, 6, 1, 18859.00, 18859.00),
(14, 8, 4, 1, 9500.00, 9500.00),
(15, 9, 8, 8, 3500.00, 28000.00),
(16, 10, 9, 16, 7500.00, 120000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica`
--

CREATE TABLE `historia_clinica` (
  `id_historia` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `motivo_consulta` varchar(150) NOT NULL,
  `diagnostico` text NOT NULL,
  `tratamiento` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `temperatura` decimal(4,1) DEFAULT NULL,
  `frecuencia_cardiaca` int(11) DEFAULT NULL,
  `frecuencia_respiratoria` int(11) DEFAULT NULL,
  `proxima_cita` date DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id_producto` int(11) NOT NULL,
  `categoria` varchar(60) NOT NULL,
  `marca` varchar(60) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `presentacion` varchar(80) DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT 0.00,
  `precio_venta` decimal(10,2) DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 5,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id_producto`, `categoria`, `marca`, `nombre`, `presentacion`, `precio_compra`, `precio_venta`, `stock`, `stock_minimo`, `fecha_registro`) VALUES
(1, 'Concentrado', 'Monello', 'Adulto raza pequeña', '1 kg', 16000.00, 18000.00, 5, 4, '2026-08-12 01:19:20'),
(2, 'Juguete', 'ToyPet', 'Pelota', 'Circular', 3500.00, 5000.00, 3, 3, '2026-08-12 01:27:25'),
(4, 'Comida húmeda', 'Chunky', 'Pavo', '500 g', 5000.00, 9500.00, 19, 5, '2026-08-12 01:38:07'),
(5, 'Medicamento', 'Novacan', 'Novacan adulto', '500 mg', 45000.00, 65000.00, 15, 3, '2026-08-16 01:15:33'),
(6, 'Concentrado', 'Chunky', 'Chunky Adulto', '2 kg', 14000.00, 18859.00, 9, 3, '2026-08-16 01:25:30'),
(7, 'Juguete', 'ToyPet', 'pollo de ule', 'juguete', 8500.00, 10000.00, 10, 4, '2026-09-05 16:28:14'),
(8, 'Comida húmeda', 'Dog chow', 'Gato adulto', 'Sobre 9kg', 10000.00, 3500.00, 4, 6, '2026-10-30 00:47:13'),
(9, 'Juguete', 'Monello', 'Pelota pet', 'Redonda', 5000.00, 7500.00, 4, 5, '2026-12-11 00:30:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorios`
--

CREATE TABLE `laboratorios` (
  `id_laboratorio` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo_examen` varchar(120) NOT NULL,
  `laboratorio` varchar(100) DEFAULT NULL,
  `archivo` varchar(255) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `veterinario` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `laboratorios`
--

INSERT INTO `laboratorios` (`id_laboratorio`, `id_mascota`, `fecha`, `tipo_examen`, `laboratorio`, `archivo`, `observaciones`, `veterinario`, `fecha_registro`) VALUES
(6, 3, '2026-08-06', 'ORINA', 'ASMET SALUD', 'uploads/laboratorio/1785986784_Ecoturismo+Ambiental+en+el+Caquetá (1).pdf', '', 'ALEX', '2026-08-06 03:24:36'),
(9, 3, '2026-08-05', 'Ecografia', 'naxer', 'uploads/laboratorio/LAB_20260806060020_7847.pdf', '', 'VALERIA', '2026-08-06 03:57:11'),
(10, 1, '2026-08-06', 'HEMOGRAMA', 'NUEVA EPS', 'uploads/laboratorio/LAB_20260806060308_5019.pdf', '', 'ALEX', '2026-08-06 04:02:45'),
(11, 1, '2026-08-06', 'HEMOGRAMA', 'ASMET SALUD', 'uploads/laboratorio/LAB_20260806180025_2229.pdf', '', 'ALEX', '2026-08-06 16:00:25'),
(12, 1, '2026-08-01', 'Uroanálisis ', 'SECOP', 'uploads/laboratorio/LAB_20260806184213_4937.pdf', '', 'VALERIA', '2026-08-06 16:42:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id_mascota` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `especie` enum('Perro','Gato') NOT NULL,
  `raza` varchar(80) DEFAULT NULL,
  `sexo` enum('Macho','Hembra') DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` enum('Saludable','En tratamiento','Crítico') DEFAULT 'Saludable',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id_mascota`, `id_cliente`, `nombre`, `especie`, `raza`, `sexo`, `color`, `fecha_nacimiento`, `peso`, `observaciones`, `estado`, `fecha_registro`) VALUES
(1, 1, 'AZUL', 'Gato', 'Persa', 'Hembra', 'Blanco, gris, amarillo', '2024-02-10', 6.00, 'Cuenta con herida en el pulpejo.', 'Crítico', '2026-07-24 17:31:17'),
(2, 2, 'shen', 'Perro', 'labrador', 'Macho', 'Blanco', '2023-12-15', 8.00, '', 'Saludable', '2026-07-24 17:33:11'),
(3, 5, 'Micky T', 'Gato', 'Criollo', 'Macho', 'Blanco, gris, café', '2021-11-21', 6.00, '', 'En tratamiento', '2026-07-24 21:56:12'),
(4, 5, 'firulais', 'Perro', 'golden', 'Macho', 'amarillo', '2023-04-02', 17.00, '', 'Saludable', '2026-08-06 00:25:41'),
(5, 5, 'Max', 'Perro', 'Shipsu', 'Macho', '', NULL, NULL, '', 'Saludable', '2026-08-06 00:30:03'),
(6, 1, 'Micky', 'Gato', 'Criollo', 'Macho', '', NULL, NULL, '', 'Saludable', '2026-08-06 00:31:30'),
(8, 1, 'lucas', 'Perro', 'Doberman', 'Macho', 'negro', '2026-12-01', 1.50, '', 'Saludable', '2026-12-11 00:18:22'),
(9, 7, 'mateo', 'Perro', 'Boxer', 'Macho', 'amarillo', '2026-12-01', 10.00, '', 'Saludable', '2026-12-11 00:24:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicamentos`
--

CREATE TABLE `medicamentos` (
  `id_medicamento` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `nombre_medicamento` varchar(150) NOT NULL,
  `principio_activo` varchar(150) DEFAULT NULL,
  `presentacion` varchar(100) DEFAULT NULL,
  `dosis` varchar(100) DEFAULT NULL,
  `frecuencia` varchar(100) DEFAULT NULL,
  `via_administracion` varchar(100) DEFAULT NULL,
  `duracion_tratamiento` varchar(100) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `veterinario` varchar(120) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `medicamentos`
--

INSERT INTO `medicamentos` (`id_medicamento`, `id_mascota`, `nombre_medicamento`, `principio_activo`, `presentacion`, `dosis`, `frecuencia`, `via_administracion`, `duracion_tratamiento`, `fecha_inicio`, `fecha_fin`, `veterinario`, `observaciones`, `fecha_registro`) VALUES
(1, 1, 'DOXICAN', NULL, NULL, '250mg', 'Cada 12 horas', 'Oral', '14 días', '2026-08-01', '2026-08-15', 'ALEX', 'Cuidado', '2026-07-31 22:44:27'),
(3, 4, 'NOVACANT', NULL, NULL, '500mg', 'Cada 24 horas', 'Oral', '9 días', '2026-08-03', '2026-08-12', 'ALEX', '', '2026-08-06 16:24:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `radiografias`
--

CREATE TABLE `radiografias` (
  `id_radiografia` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `zona_estudio` varchar(120) NOT NULL,
  `centro_imagen` varchar(100) DEFAULT NULL,
  `archivo` varchar(255) NOT NULL,
  `hallazgos` text DEFAULT NULL,
  `veterinario` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `radiografias`
--

INSERT INTO `radiografias` (`id_radiografia`, `id_mascota`, `fecha`, `zona_estudio`, `centro_imagen`, `archivo`, `hallazgos`, `veterinario`, `fecha_registro`) VALUES
(2, 1, '2026-11-15', 'Torax', 'Home vet', 'uploads/radiografias/RAD_20261115002033_1720.pdf', '', 'ALEX', '2026-11-14 23:20:33'),
(3, 1, '2026-12-11', 'torax', 'Home vet', 'uploads/radiografias/RAD_20261211012726_8429.pdf', '', 'ALEX', '2026-12-11 00:27:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('Administrador','Jefe','Veterinario') NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `password_hash`, `rol`, `estado`, `fecha_creacion`) VALUES
(1, 'Administrador', 'admin', '$2y$10$x/3pz/H0XSRzdmSgPDg7ru1x67eFRSsy54uCxjbBtWE.kvnaG7eia', 'Administrador', 'Activo', '2026-07-24 00:38:46'),
(3, 'laura', 'laura', '$2y$10$Yuc1ZAGdzmmKo66GjkRxjOoawszDKr4OwGhHfqLOwHVvIl.pXojP2', 'Jefe', 'Activo', '2026-07-24 01:30:40'),
(14, 'alex', 'Alex10', '$2y$10$1.rwPP7MvrNxg17jyureZ.HB2FftlMYP0RlhK4T3mso1ob.dKzNM2', 'Administrador', 'Activo', '2026-12-11 00:15:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vacunas`
--

CREATE TABLE `vacunas` (
  `id_vacuna` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `nombre_vacuna` varchar(120) NOT NULL,
  `fecha_aplicacion` date NOT NULL,
  `proxima_dosis` date DEFAULT NULL,
  `lote` varchar(60) DEFAULT NULL,
  `laboratorio` varchar(100) DEFAULT NULL,
  `veterinario` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vacunas`
--

INSERT INTO `vacunas` (`id_vacuna`, `id_mascota`, `nombre_vacuna`, `fecha_aplicacion`, `proxima_dosis`, `lote`, `laboratorio`, `veterinario`, `observaciones`, `fecha_registro`) VALUES
(1, 1, 'LA RABIA', '2026-07-31', '2026-07-01', '3727E321A', 'ASMET SALUD', 'VALERIA', 'Estar atento a proximos sintomas', '2026-07-31 20:58:32'),
(5, 1, 'PARVOVIRUS', '2026-08-05', '2026-08-06', '32A54381', 'SECOP', 'ALEX', '', '2026-08-06 16:09:59'),
(6, 6, 'LA RABIA', '2025-08-19', '2026-08-22', '24312R123', 'NUEVA EPS', 'ALEX', '', '2026-08-19 20:12:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `metodo_pago` varchar(50) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `fecha`, `total`, `descuento`, `metodo_pago`, `id_usuario`) VALUES
(2, '2026-08-11 22:28:07', 95000.00, 0.00, 'Sistecredito', 1),
(3, '2026-08-11 22:29:08', 50000.00, 0.00, 'Tarjeta', 1),
(4, '2026-08-11 22:39:23', 64800.00, 10.00, 'Efectivo', 1),
(5, '2026-08-11 22:51:00', 27500.00, 0.00, 'Nequi', 1),
(6, '2026-08-11 22:52:58', 32500.00, 0.00, 'Bancolombia', 1),
(7, '2026-08-11 23:16:26', 41200.00, 20.00, 'Transferencia', 1),
(8, '2026-09-05 11:31:57', 25523.10, 10.00, 'Efectivo', 1),
(9, '2026-10-29 19:49:02', 28000.00, 0.00, 'Efectivo', 1),
(10, '2026-12-10 19:31:52', 120000.00, 0.00, 'Bancolombia', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id_alerta`);

--
-- Indices de la tabla `banos`
--
ALTER TABLE `banos`
  ADD PRIMARY KEY (`id_bano`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `cirugias`
--
ALTER TABLE `cirugias`
  ADD PRIMARY KEY (`id_cirugia`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `documento` (`documento`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id_consulta`),
  ADD KEY `fk_consulta_mascota` (`id_mascota`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_venta` (`id_venta`),
  ADD KEY `fk_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `historia_clinica`
--
ALTER TABLE `historia_clinica`
  ADD PRIMARY KEY (`id_historia`),
  ADD KEY `id_mascota` (`id_mascota`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `laboratorios`
--
ALTER TABLE `laboratorios`
  ADD PRIMARY KEY (`id_laboratorio`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id_mascota`),
  ADD KEY `fk_cliente_mascota` (`id_cliente`);

--
-- Indices de la tabla `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD PRIMARY KEY (`id_medicamento`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `radiografias`
--
ALTER TABLE `radiografias`
  ADD PRIMARY KEY (`id_radiografia`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `vacunas`
--
ALTER TABLE `vacunas`
  ADD PRIMARY KEY (`id_vacuna`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_venta_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alertas`
--
ALTER TABLE `alertas`
  MODIFY `id_alerta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `banos`
--
ALTER TABLE `banos`
  MODIFY `id_bano` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `cirugias`
--
ALTER TABLE `cirugias`
  MODIFY `id_cirugia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id_consulta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `historia_clinica`
--
ALTER TABLE `historia_clinica`
  MODIFY `id_historia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `laboratorios`
--
ALTER TABLE `laboratorios`
  MODIFY `id_laboratorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id_mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `medicamentos`
--
ALTER TABLE `medicamentos`
  MODIFY `id_medicamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `radiografias`
--
ALTER TABLE `radiografias`
  MODIFY `id_radiografia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `vacunas`
--
ALTER TABLE `vacunas`
  MODIFY `id_vacuna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `banos`
--
ALTER TABLE `banos`
  ADD CONSTRAINT `banos_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

--
-- Filtros para la tabla `cirugias`
--
ALTER TABLE `cirugias`
  ADD CONSTRAINT `cirugias_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `fk_consulta_mascota` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `inventario` (`id_producto`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `historia_clinica`
--
ALTER TABLE `historia_clinica`
  ADD CONSTRAINT `historia_clinica_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`),
  ADD CONSTRAINT `historia_clinica_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `laboratorios`
--
ALTER TABLE `laboratorios`
  ADD CONSTRAINT `laboratorios_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `fk_cliente_mascota` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD CONSTRAINT `medicamentos_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `radiografias`
--
ALTER TABLE `radiografias`
  ADD CONSTRAINT `radiografias_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `vacunas`
--
ALTER TABLE `vacunas`
  ADD CONSTRAINT `vacunas_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_venta_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
