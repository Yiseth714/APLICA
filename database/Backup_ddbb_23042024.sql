-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-04-2024 a las 19:32:37
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agendas`
--

CREATE TABLE `agendas` (
  `id_agenda` int(11) NOT NULL,
  `id_comite` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` char(255) DEFAULT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambientes`
--

CREATE TABLE `ambientes` (
  `id_ambiente` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `localizacion` varchar(50) NOT NULL,
  `tipo_ambiente` char(1) NOT NULL,
  `estado_ambiente` char(1) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ambientes`
--

INSERT INTO `ambientes` (`id_ambiente`, `nombre`, `descripcion`, `localizacion`, `tipo_ambiente`, `estado_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Biomedica A', 'Bloque compartido con industria piso 2', 'Bloque 5', 'E', 'H', '1004353464', 'A', '2023-09-08 03:47:53', '2023-09-08 03:47:53'),
(2, 'Biomedica B', 'Bloque compartido con industria piso 2', 'Bloque 5', 'E', 'H', '1004353464', 'A', '2023-09-08 03:49:10', '2023-09-08 03:49:10'),
(3, 'Teleinformatica Automatizacion', 'Bloque compartido con industria piso 2', 'Bloque 5', 'E', 'H', '1004353464', 'A', '2023-09-08 03:50:32', '2023-09-08 03:50:32'),
(4, 'Hardware A', 'Bloque compartido con industria piso 2', 'Bloque 5', 'E', 'H', '1004353464', 'A', '2023-09-08 03:51:16', '2023-09-08 03:51:16'),
(5, 'Cad A Automatizacion Industrial', 'Ubicado en el bloque principal de automatizacion industrial piso 1 compartido con CAD B', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 03:53:18', '2023-09-08 03:53:18'),
(6, 'Cad B Automatizacion Industrial', 'Ubicado en el bloque principal de automatizacion industrial piso 1 compartido con CAD A', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 03:54:18', '2023-09-08 03:54:18'),
(7, 'Control Electrico', 'Bloque principal de automatización industrial piso 3', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 03:56:30', '2023-09-08 03:56:30'),
(8, 'Control Electronico', 'bloque principal de automatizacion industrial piso 3', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 03:58:45', '2023-09-08 03:58:45'),
(9, 'FMS automatización Industrial', 'Bloque principal de automatizacion industrial ambiente compartido con Servo sistemas', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:01:29', '2023-09-08 04:01:29'),
(10, 'Hardware B', 'bloque compartido con industria piso 1', 'Bloque 5', 'E', 'I', '1004353464', 'A', '2023-09-08 04:03:52', '2023-09-08 04:03:52'),
(11, 'Instrumentación y control', 'bloque principal de automatización industrial piso 3', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:06:36', '2023-09-08 04:06:36'),
(12, 'Mecatrónica automatización industrial', 'Bloque principal piso 1 de automatizacio0n industrial compartido con Neumática', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:08:39', '2023-09-08 04:08:39'),
(13, 'Neumática automatización industrial', 'Bloque principal de automatización industrial piso 1 compartido con Mecatrónica', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:10:24', '2023-09-08 04:10:24'),
(14, 'Nuevo Instrumentación', 'bloque principal de automatización piso 2', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:13:08', '2023-09-08 04:13:08'),
(15, 'Regulación Maquinas', 'bloque principal automatizacion piso 3', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:14:07', '2023-09-08 04:14:07'),
(16, 'ServoSistemas', 'bloque principal de automatización piso 1 compartido con FMS', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:16:04', '2023-09-08 04:16:04'),
(17, 'Tic automatización industrial', 'bloque principal automatización piso 3', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:17:56', '2023-09-08 04:17:56'),
(18, 'CNC automatización industrial', 'bloque principal automatización industrial piso 1', 'Bloque 1', 'I', 'H', '1004353464', 'A', '2023-09-08 04:20:10', '2023-09-08 04:20:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id_area` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion_ambientes`
--

CREATE TABLE `asignacion_ambientes` (
  `id_asignacion_ambiente` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `horaI` char(5) NOT NULL,
  `horaS` char(5) DEFAULT NULL,
  `solicitante` varchar(20) NOT NULL,
  `id_ambiente` int(11) NOT NULL,
  `aceptado` char(1) DEFAULT NULL,
  `observacion` varchar(255) NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id_asistencia` int(11) NOT NULL,
  `id_ficha_academica` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hinicio` char(5) NOT NULL,
  `hfin` char(5) NOT NULL,
  `instructor` varchar(20) NOT NULL,
  `id_ambiente` int(11) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_read`
--

CREATE TABLE `asistencias_read` (
  `id` int(11) NOT NULL,
  `id_asistencia` int(11) NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_usuario` varchar(20) NOT NULL,
  `id_ambiente` int(11) NOT NULL,
  `participo` char(1) NOT NULL,
  `retardo` char(1) NOT NULL,
  `excusa` char(1) NOT NULL,
  `fuga` char(1) NOT NULL,
  `falto` char(1) NOT NULL,
  `nota` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Elementos Mixtos', '1004353464', 'A', '2023-09-08 05:33:13', '2023-09-08 05:33:13'),
(2, 'Maquinas', '1004353464', 'A', '2023-09-08 05:33:33', '2023-09-08 05:33:33'),
(3, 'Mobiliario', '1004353464', 'A', '2023-09-08 05:33:45', '2023-09-08 05:33:45'),
(4, 'Materiales de formación', '1004353464', 'A', '2023-09-08 05:34:38', '2023-09-08 05:34:38'),
(5, 'Equipos', '1004353464', 'A', '2023-09-15 01:52:09', '2023-09-15 01:52:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comites`
--

CREATE TABLE `comites` (
  `id_comite` int(11) NOT NULL,
  `finicio` date NOT NULL,
  `hora` char(5) NOT NULL,
  `descargos` longtext DEFAULT NULL,
  `reglamento` longtext NOT NULL,
  `id_tipo_decision` int(11) NOT NULL,
  `decision` varchar(2000) DEFAULT NULL,
  `apelacion` varchar(2000) DEFAULT NULL,
  `id_estado_comite` int(11) NOT NULL,
  `id_motivo_citacion` int(11) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deserciones`
--

CREATE TABLE `deserciones` (
  `id_desercion` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `situacion_riesgo` longtext NOT NULL,
  `causa_situacion_riesgo` longtext NOT NULL,
  `escala_caso` char(1) NOT NULL,
  `persona_recibe_caso` varchar(100) NOT NULL,
  `acciones_adelantadas` longtext DEFAULT NULL,
  `estado_aprendiz_final_trimestre` longtext DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_asignaciones`
--

CREATE TABLE `detalle_asignaciones` (
  `id_detalle_asignacion` int(11) NOT NULL,
  `id_asignacion_ambiente` int(11) NOT NULL,
  `id_numero_placa` varchar(100) NOT NULL,
  `verificacion` varchar(1) NOT NULL,
  `id_tipo_novedad` int(11) NOT NULL,
  `novedad` varchar(300) NOT NULL,
  `solucion` varchar(300) DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_practicas`
--

CREATE TABLE `detalle_practicas` (
  `id_detalle_practica` int(11) NOT NULL,
  `id_practica` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `lider` varchar(20) DEFAULT NULL,
  `fecha_concertacion` date DEFAULT NULL,
  `fecha_primer_visita` date DEFAULT NULL,
  `fecha_visita_final` date DEFAULT NULL,
  `nit_empresa` varchar(15) DEFAULT NULL,
  `nom_empresa` varchar(100) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `id_tipo_practica` int(11) DEFAULT NULL,
  `finicio` date DEFAULT NULL,
  `ffin` date DEFAULT NULL,
  `bitacora` date DEFAULT NULL,
  `correo_electronico` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `observacion` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docplantillas`
--

CREATE TABLE `docplantillas` (
  `id_doc_plantilla` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `url` varchar(500) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id_documento` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `origen` char(3) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadocomites`
--

CREATE TABLE `estadocomites` (
  `id_estado_comite` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estadocomites`
--

INSERT INTO `estadocomites` (`id_estado_comite`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Agendado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(2, 'Notificado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(3, 'Ejecutado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(4, 'Revisado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(5, 'Aprobado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(6, 'Publicado', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(7, 'En Apelación', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fichaacademicas`
--

CREATE TABLE `fichaacademicas` (
  `id_ficha_academica` int(11) NOT NULL,
  `id_programa` int(11) NOT NULL,
  `finicio` date NOT NULL,
  `ffin` date NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ficha_import`
--

CREATE TABLE `ficha_import` (
  `CODIGO_SEDE` varchar(5) NOT NULL,
  `SEDE` varchar(150) NOT NULL,
  `CODIGO_REGIONAL` varchar(2) NOT NULL,
  `REGIONAL` varchar(50) NOT NULL,
  `FICHA` varchar(10) NOT NULL,
  `ESTADO_FICHA` varchar(50) NOT NULL,
  `CODIGO_PROGRAMA` varchar(10) NOT NULL,
  `VERSION_PROGRANA` varchar(3) NOT NULL,
  `PROGRAMA` varchar(150) NOT NULL,
  `NIVEL_DE_FORMACION` varchar(50) NOT NULL,
  `TIPO_DOCUMENTO` varchar(3) NOT NULL,
  `NUMERO_DOCUMENTO` varchar(15) NOT NULL,
  `NOMBRE` varchar(80) NOT NULL,
  `PRIMER_APELLIDO` varchar(80) NOT NULL,
  `SEGUNDO_APELLIDO` varchar(80) NOT NULL,
  `ESTADO_APRENDIZ` varchar(50) NOT NULL,
  `IDENTIFICADOR_CONVENIO` varchar(5) NOT NULL,
  `AMPLIACION_COVERTURA` varchar(2) NOT NULL,
  `CONVENIO` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formularios`
--

CREATE TABLE `formularios` (
  `id_formulario` int(11) NOT NULL,
  `id_modulo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `formularios`
--

INSERT INTO `formularios` (`id_formulario`, `id_modulo`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1100, 1000, 'Cuentas de Acceso', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(1200, 1000, 'Usuarios', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(1300, 1000, 'Perfiles y Roles', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(1400, 1000, 'Permisos', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2100, 2000, 'Areas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2200, 2000, 'Programas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2300, 2000, 'Fichas Académicas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2400, 2000, 'Grupos', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2500, 2000, 'Asistencias', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2600, 2000, 'Novedades', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2700, 2000, 'Tipo de Novedad', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2800, 2000, 'Documentos', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(3100, 3000, 'Solicitud', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(3200, 3000, 'Agenda', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(3300, 3000, 'Comité', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(3400, 3000, 'Plan de Mejoramiento', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(4100, 4000, 'Práctica y Gestores', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(4200, 4000, 'Visitas', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(4300, 4000, 'Documentos', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6100, 6000, 'Ambientes', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6200, 6000, 'Categorias', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6300, 6000, 'Inventarios', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6400, 6000, 'Asignaciones', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6500, 6000, 'Novedades', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(6600, 6000, 'Tipo Novedad', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02'),
(9100, 9000, 'Manuales técnicos y de Ayuda', '75084677', 'A', '2023-09-25 16:47:02', '2023-09-25 16:47:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `id_grupo` int(11) NOT NULL,
  `id_ficha_academica` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventarios`
--

CREATE TABLE `inventarios` (
  `id_numero_placa` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_ambiente` int(11) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inventarios`
--

INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('1001103039', 'TARJETA DE DATOS', 'MARCA:.,SERIAL:.,MODELO:NB3000,OBSERVACIONES:N/A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001103040', 'TARJETA DE DATOS', 'MARCA:.,SERIAL:.,MODELO:NB3000,OBSERVACIONES:N/A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001103041', 'TARJETA DE DATOS', 'MARCA:.,SERIAL:.,MODELO:NB3000,OBSERVACIONES:N/A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001103042', 'TARJETA DE DATOS', 'MARCA:.,SERIAL:.,MODELO:NB3000,OBSERVACIONES:N/A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001103043', 'TARJETA DE DATOS', 'MARCA:.,SERIAL:.,MODELO:NB3000,OBSERVACIONES:N/A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001112329', 'CONTROLADOR LOGICO PROGRAMABLE  ', 'MARCA:FESTO,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001112331', 'CONTROLADOR LOGICO PROGRAMABLE  ', 'MARCA:FESTO,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001112361', 'COMPONENTE ELECTRONICO   ', 'MARCA:FESTO,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001112478', 'SENSOR OPTICO', 'MARCA:FESTO,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1001112530', 'MONTACARGA  ', 'MARCA:FESTO,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('100192590', 'ROUTER O ENRUTADOR    ', 'MARCA:CISCO,SERIAL:SFTX155183F5,MODELO:2901/K9,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('100192593', 'ROUTER O ENRUTADOR    ', 'MARCA:CISCO,SERIAL:SFTX155183M2,MODELO:2901/K9,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('100192880', 'SWITCH   CARACTERISTICA 24 PUERTOS', 'MARCA:CATALYST,SERIAL:SFCQ1546X00G,MODELO:WS-C2690-24TTL,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('100192883', 'SWITCH   CARACTERISTICA 24 PUERTOS', 'MARCA:CATALYST,SERIAL:SFCQ1545X488,MODELO:WS-C2690-24TTL,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129908', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30VWJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129909', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129910', 'MOUSE', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129986', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30E4JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129987', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001129988', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130058', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C21WNJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130059', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130060', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130805', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30T8JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130806', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001130807', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131090', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30XMJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131091', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131092', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131240', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C310YJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131241', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131242', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131327', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30RBJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131328', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131329', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131396', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30QXJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131397', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131398', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131462', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30UZJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001131463', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132023', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C3106JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132024', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132025', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132173', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30RHJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132174', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132175', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132515', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30MHJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132516', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132517', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132590', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C21Y8JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132591', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132592', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132602', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30XDJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132603', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001132604', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133079', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30M4JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133080', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133081', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133397', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30XXJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133508', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30XCJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133509', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133510', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133547', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30W0JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133548', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133549', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133607', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30Z0JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133608', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133609', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133625', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30GUJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133626', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133627', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133712', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30UGJV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133713', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133714', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133748', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C30W9JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133749', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133750', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133757', 'CPU INTEGRADA CON MONITOR  ', 'MARCA:APPLE,SERIAL:C02C3102JV3Y,MODELO:Z0VR1E/A,OBSERVACIONES:iMac with Retina 5K display 27-inch PROCESADOR: 3.6GHz 8-core 9th-generation Intel Core i9 processor, Turbo Boost up to 5.0GHz, MEMORIA: 32GB 2666MHz DDR4 memory, DISCO DURO: 1TB Fusion Drive s', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133758', 'TECLADO   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1644,OBSERVACIONES:Teclado Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001133759', 'MOUSE   ', 'MARCA:APPLE,SERIAL:N/A,MODELO:A1657,OBSERVACIONES:Mouse Imac 27 pulgadas', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101001134441', 'TABLETA DIGITALIZADORA  ', 'MARCA:WACOM,SERIAL:0HW0171004548,MODELO:DTC133,OBSERVACIONES:TABLETA WACOM ONE DIGITALIZADORA 13\" PULGADAS, LAPIZ ACK24501Z N/P DTC133W0A, 3 PUNTAS CONSUMIBLES', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101711301', 'AIRE ACONDICIONADO  MINI SPLIT', 'MARCA:MITSUBISHE,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TIPO MINI SPLIT DE 24.000 BTU 220 VOLTIOS.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101711302', 'AIRE ACONDICIONADO  MINI SPLIT', 'MARCA:MITSUBISHE,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TIPO MINI SPLIT DE 24.000 BTU 220 VOLTIOS.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101711767', 'ANALIZADOR  DE SANGRE SEMIAUTAMATICO(ELECTROLITOS, ELECTRODOS )', 'MARCA:NOVA MEDICAL,SERIAL:N/A,MODELO:NOVA 10 CRT,OBSERVACIONES:ELECTROLITOS, ELECTRODOS SELECTIVOS PARA NA K+, CL TCA, ANALIZADOR DE SANGRE SEMIAUTAMATICO CON LOS  DOS CARRUSELES, UNA TAPA IMPRESORA S', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101711768', 'FOTOMETRO  ', 'MARCA:SHIMADSU,SERIAL:N/A,MODELO:C1770,OBSERVACIONES:ELECTROFOTOMETRO INTERFASE RS232C, RANGO DE CONCENTRACION DE 0 A 999 999, TRAMITANCIA 0 A 100% VISUALIZACION DIGITAL O MONITOREADA, ALIMENTACION ELECTRICA 1', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101711769', 'APARATOS DE ANESTESIA', 'MARCA:GENERRA MEDICAL,SERIAL:AV0297-10,N9704701,,MODELO:NARKOS II,OBSERVACIONES:DE ANESTESIA, CON BLOQUE DE FLUJOMETRO PARA OXIGENO NITROSO Y AIRE, CON COLUMNA INDEPENDIENTE CODIFICADA POR COLORES, SOPORTE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712532', 'BANCO, BUTACO O TABURETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TRABAJO DE 1.20X0.80X0.80', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712533', 'BANCO, BUTACO O TABURETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TRABAJO DE 1.20X0.80X0.80', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712545', 'GABINETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:METALICO GRANDE COMPUESTO DE 2 MODULOS 2.20X0.50X1.98 PUERTAS CORREDIZAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712546', 'GABINETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:METALICO GRANDE COMPUESTO DE 2 MODULOS 2.20X0.50X1.98 PUERTAS CORREDIZAS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712547', 'GABINETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:METALICO PEQUE?O SENCILLO DE 2.20X0.50X0.99 PUERTAS CORREDIZAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712548', 'GABINETE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:METALICO PEQUE?O SENCILLO DE 2.20X0.50X0.99 PUERTAS CORREDIZAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712574', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ACRILICO DE 1.23X2.45 MTS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712579', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712580', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712581', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712582', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712583', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712584', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712585', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712586', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712589', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DOBLE PARA COMPUTADOR DE 1.80X0.80MTS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712590', 'ESCRITORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INSTRUCTOR CON PORTA TECLADO DE 1.80X0.80X0.80', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101712618', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ACRILICO DE 1.23X2.45 MTS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101713542', 'PORTATIL PARA MECATRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PORTATIL PARA MECATRONICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715166', 'EMBLEMAS O SIMBOLOS SAGRADOS  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MAGNETICOS PARA MANDOS ELECTRICOS REF 162341', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715175', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:REF HD 2109', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715321', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SPC 200 REF 170521', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715322', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SPC 200 REF 170521', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715323', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SPC 200 REF 170521', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715324', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SPC 200 REF 170521', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715737', 'DESFIBRILADOR EXTERNO AUTOMAT. (AED) O CANALETES DUROSX ', 'MARCA:PHYSIO CONTROL,SERIAL:N/A,MODELO:LIFEPACK B9,OBSERVACIONES:DEFIBRILADOR MONITOR CARDIACO CON MONOTORIZACION DE 3 DERIVACIONES DEL ECG Y REGISTRADOR ANOTADOR,CABLE DE PACIENTE D3 3 DERIVACIONES, PANTALLA D', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715738', 'EQUIPO DE CRIOCIRUGIA   ', 'MARCA:ALSA,SERIAL:N/A,MODELO:MCD EXCELL,OBSERVACIONES:GENERADOR ELECTRONICO, MIE, 601-2-2 CON CIRCUITO DE SALIDA ELECTRONICO,110 V AC, 60 HZ, 500 KHZ, PARA CORTE Y COAGULACION', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715739', 'HERRAMIENTA VARIA  ', 'MARCA:FISHER BRAND CAT,SERIAL:96159264,MODELO:N/A,OBSERVACIONES:CON MALETIN EN PASTA, HOJAS DE INSTRUMENTACIONES EN INGLES', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715740', 'INCUBADORA CLINICA  ', 'MARCA:CHOONGWAE,SERIAL:060067,MODELO:CHS-930,OBSERVACIONES:CON CABLE DE POTENCIA,SENSOR DE TEMEPRATURA DEL PIE,FORRO PROTECTOR,GABINETE CON ENTREPA?O', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715741', 'CALIBRADOR  DE POTENCIA DE SALIDA DE R.F ELECTROB ISTURI', 'MARCA:DYNATECH NEVADA INC,SERIAL:N/A,MODELO:454 A 0453,OBSERVACIONES:DE POTENCIA DE SALIDA DE R.F ELECTROB ISTURI (ANALIZADOR ELECTROQUIRURGICO) ORIGEN U.S.A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715742', 'CALIBRADOR  DE POTENCIALES DE EMISION DE LOS DESFIBRILADORES', 'MARCA:N/A,SERIAL:0342,MODELO:IMPULSE 4000,OBSERVACIONES:DE POTENCIALES DE EMISION DE LOS DESFIBRILADORES (ANALIZADOR DE DESFIBRILADOR) ORIGEN U.S.A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101715743', 'MEDIDOR DE RADIACION', 'MARCA:VICTOREEN,SERIAL:1859,MODELO:450 P,OBSERVACIONES:MEDIDOR DE RADIACION', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716541', 'PLOTTER   ', 'MARCA:HEWLETT PACKARD,SERIAL:SG49L8200G,MODELO:DESINGJET 500,OBSERVACIONES:42\" DIMENSIONES 42\"107CM,1200X600DPI 16 MB RAM,AMPLIFICADORES A 160 MB(COMBINACION CON TARJETA HP GL/2)PUERTOS USB 1.1 Y PARALELO,CUCHILLA AUTOMATICA,PEDESTAL Y CARGA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716654', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716655', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716657', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716658', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716659', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716660', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716661', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716703', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716704', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716706', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716714', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716715', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716716', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716717', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716718', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716719', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716721', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716735', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716736', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716737', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716738', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716739', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716740', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716741', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716759', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716769', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716783', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716784', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716785', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716786', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716787', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716792', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716809', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716810', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716811', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716812', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716813', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716814', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716815', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716816', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716817', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716818', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716819', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716820', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716821', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716822', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716823', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716834', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716882', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716884', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101716886', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA NEGRA PLASTICA ', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717184', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717185', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717186', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717187', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717188', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717189', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AI01,2 CHANNEL ISOLATED ANALOG INPUT(42V, 10KHZ)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717190', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717191', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717192', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717193', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717194', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101717195', 'TARJETA INTELIGENTE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA SCC-AO10, 1- CHANNEL ISOLATED ANALOG OUTPUT (10V, 10 MA)', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017206000370000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO ANALOGO DE 40 MHZ, REF.V-422 MARCA HITACHI SERIE No. 4077959.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101720639', 'AUTOCLAVE DE VAPOR   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOCLAVE AUTOMATIC AUTO CAPACIDAD 9 LITROS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207001550001', 'GENERADOR DE AUDIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERADOR DE SE?AL DE AUDIO, MODELO LSG-17 .', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207001800000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE VOLTAJE DC, MODELO LPS-163A, VOLTAJE DE SALIDA: DE 0 A 32 VDC, CORRIENTE DE SALIDA DE 0 A 3A, MARCA LEADER, SERIE: 2090295.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207001810000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE VOLTAJE DC, MOD. LPS-163A, VOLTAJE DE SALIDA DE 0 A 32 VDC, CORRIENTE DE SALIDA DE 0 A 3A, MARCA LEADER, SERIE: 2090251.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207004300002', 'PUENTES MEDIDORES RLC, PHILIPS PM 6302', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PUENTES MEDIDORES RLC, PHILIPS PM 6302, CON LA SIGUIENTE SERIE , 16-4326,16-4323,16-4306 .', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207004500001', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE PODER AC/DC CON VARIAC HICKOK MODELO 5058 A. VOLTAJE DE ENTRADA 115V 60HZ SIN MANUALES, SALIDAS VARIABLES, UN METRO INDICADOR DE VOLTAJE, DIAL PARA VARIOS VOLTAJES, SERIES : 6', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207004500002', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE PODER AC/DC CON VARIAC HICKOK MODELO 5058 A. VOLTAJE DE ENTRADA 115V 60HZ SIN MANUALES, SALIDAS VARIABLES, UN METRO INDICADOR DE VOLTAJE, DIAL PARA VARIOS VOLTAJES, SERIES : 6', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207005110000', 'GENERADOR DE AUDIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERADOR DE FUNCIONES BARRIDO DE FRECUENCIA MOD. CFG280 MARCA TEKTRONIX SERIE CFG-280 TW50057.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207005160000', 'GENERADOR DE AUDIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERDAOR DE FUNCIONES BARRIDO DE FRECUENCIA MOD.280 MARCA TEKTRONIX SERIE CFG-280 TW12218.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008020000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DIGITAL PORTATIL DE 100 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008150000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS, VERDADERO VALOR EFICAZ CON ACOPLE EN AC, RESISTENCIA, CAPACITANCIA, INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MED', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008160000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS, VERDADERO VALOR EFICAZ CON ACOPLE EN AC, RESISTENCIA, CAPACITANCIA, INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MED', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008170000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS, DIGITALES Y GRAFICAS, VERDADERO VALOR EFICAZ CON ACOLPE EN AC, RESISTENCIA CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MEDIA', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008180000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS VERDADER VALOR EFICAZ CON ACOPLE EN AC, RESISTENCIA CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MEDIANT', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008190000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS CAPACITANCIA VALOR EFICAZ CON ACOLPE EN AC, RESISTENCIA, CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA MEDIANTE BATE', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008200000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y RESISTENCIA CAPACITANCIA VALOR EFICAZ CON ACOPLE EN AC, RESISTENCIA CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008210000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS VERDADERO VALOR EFICAZ CON ACOPLE EN AC, RESISTENCIA CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MEDIANT', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207008220000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL CON PANTALLA ANALOGICAS DIGITALES Y GRAFICAS VERDADERO VALOR EFICAZ CON ACOLPE EN AC, RESISTENCIA CAPACITANCIA INCLUYE ELIMINADOR DE BATERIA EXTERNA ALIMENTADO MEDIANT', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017207091680001', 'TRANSFORMADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRANSFORMADOR, REGULADOR POTENCIOMETRICO, PORTATIL, MODLEO 4A ARMADURA METALICA, CABLE DE ALIMENTACION DE 3 HILOS .', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000170000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE CONDUCCION REF 30303.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000380003', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA DE 24 V. .DC. REF 91052 SERIE# 1291.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000380004', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA DE 24 V. .DC. REF 91052 SERIE# 1291.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000380006', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA DE 24 V. .DC. REF 91052 SERIE# 1291.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000380007', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA DE 24 V. .DC. REF 91052 SERIE# 1291.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410001', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410002', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410003', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410004', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410005', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410006', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000410007', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE SUMINISTRO DE ENERGIA REF 91052.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208000660000', 'AIRE ACONDICIONADO    ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SISTEMA ININTERRUMPIDO DE POTENCIA UPS DE SEIS (6) KVA. MARCA EXIDE ELECTRONICS CON LOS SIGUIENTES ACCESORIOS PARA EL EQUIPO: RACK DE MONTAJE Y BORNES DE CONEXION.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208001530000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL MARCA UNIVOLT MOD. DT-870 3.5 DIGITOS SERIE. #644127.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208001550000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL MARCA UNIVOLT MOD. DT-870 3.5 DIGITOS SERIE #644435', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208001610000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL MARCA UNIVOLT MOD. DT-870 3.5 DIGITOS SERIE # 644407.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208001620000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE LCR DIGITAL PARA MEDIR INDUCTANCIAS, CAPACITANCIAS Y RESISTENCIAS MOD 745 MARCA LEADER SERIE # 0677075.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208001700000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DE DOBLE TRAZA Y DE 25 MHZ. DE ANCHO DE BANDA, MARCA ELENCO, MOD. S-135, CON LAS SIGUIENTES DIMENSIONES: ANCHO 12.8 PLG., ALTO 5.2 PLG., PROFUNDIDAD 15.6 PLG., PESO DE 22 LI', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208003640000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DE DOBLE CANAL Y 20 MHZ DE ANCHO DE BANDA, MARCA LEADER,MOD, 1021, CON UNA PUNTA DE PUNTO DIRECTA, UN MANUAL DE MANEJO. OPERACION DE SERVICIOS EN INGLES No 004-0860.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208003740000', 'AIRE ACONDICIONADO    ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SISTEMA DE AIRE ACONDICIONADO CONSTA DE: UNIDAD CONDENSADORA MARCA TRANE MODELO TTA 060. CON MANEJADORA MARCA TRANE MODELO TWG 060, LINEAS DE REFRIGERACION, CONDUCTOS DIFUSORES E INSTALA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208004980000', 'PUENTE MEDIDOR', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PUENTE DE IMPEDANCIA MARCA LEADER MOD. LCR-745 SERIE # 0397545.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('1017208005030000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO MARCA LEADER MOD.8021 SERIE N.1117851.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208005040000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO MARCA LEADER MOD.8021 SERIE N.1117807.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208005090000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO MARCA LEADER MOD.8021 SERIE N,1117823.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208008150000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE VOLTAJE VARIABLE TRIPLE MARCA LEADER REF. RPS 151 FUENTE DE POTENCIA D.C DE TRIPLE SALIDA SERIE N? 3440299.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208502330001', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DE 40 MHZ/5MV, DOS CANALES DOBLE BARRIDO, BARRIDO RETARDADO CON PUNTA Y MANUAL, SERIES # 11009-11016. LBO 524L.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208519220000', 'GENERADOR DIESEL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERADOR PARA TV A COLOR Y BLANCO Y NEGRO MARCA LEADER SER#31048', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208540760001', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD PADAGOGICA DE ELECTRICIDAD BASICA .COMPONENTES , 1.ELECTRICIDAD ELEMENTAL  A NUMERADOS 1-5 CON MANUAL . 2.ELECTRICIDAD ELEMENTAL  B NUMERADOS 1-5 CON MANUAL . 3.ELECTRONICA ELEME', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208540760002', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD PADAGOGICA DE ELECTRICIDAD BASICA .COMPONENTES , 1.ELECTRICIDAD ELEMENTAL  A NUMERADOS 1-5 CON MANUAL . 2.ELECTRICIDAD ELEMENTAL  B NUMERADOS 1-5 CON MANUAL . 3.ELECTRONICA ELEME', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208542350000', 'EDE  - SERVOMECANISMO A DIODOS CONTROLADOS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EQUIPO DIDACTICO SERVOMECANISMO A DIODOS CONTROLADOS, SERVOTRAI- NER PARA ACCIONAMIENTO DE MOTOR DE C.C, MODELO DC-3/EV.COMPUESTO POR, BLOQUE ALIMENTADOR ESTABILIZADO DE IMPULSOS GR9, DI', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208598880000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD PEDAGOGICA PARA INSTALACIONES ELECTRONICAS MARCA ELECTRA, MODELO I E-202 .', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208598880001', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD PEDAGOGICA PARA INSTALACIONES ELECTRONICAS MARCA ELECTRA, MODELO I E-202 .', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208905130000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE POTENCIA, MOD.CPS250, MARCA TEKTRONIX, SERIE No.50814, ACCESORIOS: 2 CABLE Y UN MANUAL DE USO', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208905140000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE POTENCIA , MOD.CPS250, MARCA TEKTRONIX, SERIE No.50815, ACCESORIOS: 2 CABLES Y UN MANUAL DE USO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208905150000', 'FUENTE DE PODER', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE POTENCIA, MOD.CPS250, MARCA TEKTRONIX SERIE No.50818,ACCESORIOS: 2 CABLES Y UN MANUAL DE USO.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017208905170000', 'GENERADOR DIESEL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERADOR DE FUNCIONES/BARRIDO DE FRECUENCIA, MOD.CFG280, SERIE No.TW51229', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000010002', 'MALETIN DE INSTRUMENTOS DE EQUIPO DE TECNOLOGIA DIGITAL REF. 81042', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MALETIN DE INSTRUMENTOS DE EQUIPO DE TECNOLOGIA DIGITAL REF. 81042.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000010003', 'MALETIN DE INSTRUMENTOS DE EQUIPO DE TECNOLOGIA DIGITAL REF. 81042', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MALETIN DE INSTRUMENTOS DE EQUIPO DE TECNOLOGIA DIGITAL REF. 81042.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000330000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO ELECTRONICO MEDIA BOARD-101, MARCA NEC. TAMA?O DE LA PANTALLA 49.60 PLG (L) X 35.43 PLG (A), AREA EFECTIVA DE LA ESCRITURA 48.82 X 34.65 PLG. , NUMERO DE PANTALLAS:CUATRO CONTI-', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000360000', 'EDE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APARATO DE MEDIDA DE ILUMINACION TIPO PORTATIL SIMPSON, MODELO , 408, LUXIMETRO PORTATIL RANGOS DE 0-15/50/150/500 CON FILTRO Y 100 INCLUIDO .DOS ESCALERAS DE MEDIA DIRECTA . SERIES , M', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000490000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO DE 2.15 X 1.20 METROS, TERMINADOS EN LAMINA METALICA C.R, PORCELANIZADA EN COLOR BLANCO, PARA ESCRIBIR CON MARCADOR DE TINTA SECA BORRABLE PROTEGIDO CON MARCO DE ALUMINIO ANODIZA', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210000690000', 'EDE  - SERVOMECANISMO A DIODOS CONTROLADOS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO PEDAGOGICO PARA LA EXPERIMENTACION DE MAQUINAS ROTATIVAS MARCA EDUTEC,COMPUESTO POR ,UN MOTOR CON EXCITACION SEPARADA, CON GENERATRIZ EQUIPADA CON DINAMO TACOMETRICA .', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210002030000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO BLANCO PORCELANIZADO DE 2.15 X 1.20 MTS., UTILIZABLE CON IMANES.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003030000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO PORCELANIZADO MAGNETICO PARA SER UTILIZADOS CON MARCADOR SECO, CON MARCO EN ALUMINIO ANODIZADO PARA SER INSTALADO EN PARED O MURO DE 2.40 X 1.20.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003040000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO PORCELANIZADO MAGNETICO PARA SER UTILIZADOS CON MARCADOR SECO, CON MARCO EN ALUMINIO ANODIZADO PARA SER INSTALADO EN PARED O MURO DE 2.40 X 1.20.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003100000', 'TABLERO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TABLERO PORCELANIZADO MAGNETICO PARA SER UTILIZADOS CON MARCADOR SECO, CON MARCO EN ALUMINIO ANODIZADO PARA SER INSTALADO EN PARED O MURO, DE 2.40 X 1.20.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370001', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370002', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370003', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370004', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370005', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370007', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370008', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003370009', 'FOTOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESTACION DE TRABAJO PU-2000 DL-20-MU, CON CABLE DE INTERCONEXION DE BNC 2 MM (DC 2MD, DL-20 Y PAQUETE DE SOFTWARE DE CONEXION EB 153PC, CON DISKETTES DE 5? Y CABLE PARA CADA UNA DE LAS T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380000', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380001', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380002', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380003', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380004', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380005', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380006', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380007', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380008', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003380009', 'EDE  - TARJETA DE MONTAJE EXPERIMENTAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE MONTAJE EXPERIMENTAL REF, EB-98.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390000', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 1 DISKETTE DE 3.5,1  MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390001', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390002', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390003', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390004', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390005', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390006', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390007', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390008', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003390009', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.I CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF EB-101.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400000', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 1 DISKETTE 3.5, 1 MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400001', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400002', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400003', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400004', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400005', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400006', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400007', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400008', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003400009', 'EDE  - CIRCUITOS DE C.C.I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE C.C.II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMETOS), REF.EB 102.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410000', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON 1 DISKETTE DE 3.5, 1 MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410001', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410002', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410003', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410004', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410005', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410006', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410007', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410008', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003410009', 'EDE  - CIRCUITOS DE CORRIENTE ALTERNA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DE CORRIENTE ALTERNA CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB 103.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420000', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON 1 DISKETTE DE 3.5 Y MANUAL 11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUALES DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420001', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420002', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420003', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420004', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420005', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420006', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420007', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420008', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003420009', 'PROBADOR DIGITAL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROMAGNETISMO CON TARJETA Y ESTUCHE DE CUERO CON INSTRUMENTOS DE MEDICION CON  11 ELEMENTOS Y UN SOPORTE EN C, CON 1 MANUAL DE EXPERIMENTOS REF, EB- 105.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430000', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON 1 DISKETTE, 1 MANUAL DEL SOFTWARE Y 1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430001', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430002', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430003', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430004', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430005', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430006', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430007', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430008', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003430009', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTORES Y GENERADORES CON  1 MANUAL DE EXPERIMENTOS REF. EB-109.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440000', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON 1 DISKETTE, 1 MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440001', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440002', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440003', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440004', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440005', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440006', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440007', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440008', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003440009', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES CON  2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF.EB-111.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450000', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 1 DISKETTE DE 3.5, 1 MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450001', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450002', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450003', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450004', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450005', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450006', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450007', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450008', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003450009', 'EDE  - FUNDAMENTOS DE SEMICONDUCTORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUNDAMENTOS DE SEMICONDUCTORES II CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-112.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460000', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 1 DISKETTE DE 3.5, 1 MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460001', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460002', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460003', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460004', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460005', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460006', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460007', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460008', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003460009', 'EDE  - ELECTRONICA INDUSTRIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTRONICA INDUSTRIAL CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS) REF, EB-113.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470000', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DEEXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470001', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470002', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470003', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470004', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470005', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470006', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470007', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470008', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003470009', 'EDE  - OPTOELECTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OPTOELECTRONICA I CON 1 MANUAL DE EXPERIMENTOS REF, EB-114.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480000', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480001', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480002', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480003', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480004', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480005', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480006', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480007', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480008', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003480009', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SENSORES CON 1 MANUAL DE EXPERIMENTOS REF, EB-116.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490000', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. 1 DISKETTE DE 3.5 Y 1 MANUAL DE SOFTWARE, CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490001', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490002', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490003', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490004', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490005', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490006', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490007', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490008', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003490009', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO I. CON DOS MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF, EB-121.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500000', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, CON DISKETTE DE 3.5 Y MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500001', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500002', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500003', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500004', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500005', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500006', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500007', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500008', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003500009', 'AMPLIFICADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AMPLIFICADORES OPERATIVOS TOMO II, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS), REF EB-122.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510000', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION CON 1 DISKETTE DE 3.5 Y MANUAL Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510001', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510002', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510003', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510004', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510005', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510006', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510007', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510008', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003510009', 'EDE  - FUENTES DE ALIMENTACION ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTES DE ALIMENTACION  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF, EB-141.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520000', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I. CON DISKETTE , MANUAL DEL SOFTWARE,  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520001', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520002', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520003', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520004', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520005', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520006', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520007', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520008', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003520009', 'EDE  - CIRCUITOS LOGICOS TOMO I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO I.  Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF. EB-131.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530000', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. CON 1 DISKETTE DE 3.5, MANUAL DEL SOFTWARE Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530001', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530002', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530003', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530004', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530005', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('1017210003530006', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530007', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530008', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003530009', 'EDE  - CIRCUITOS LOGICOS TOMO II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS LOGICOS TOMO II. Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-132.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540000', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 1 DISKETTE DE 3.5, MANUAL SOFTWARE Y 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540001', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540002', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540003', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540004', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540005', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540006', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540007', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540008', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003540009', 'EDE  - LOGICA SECUENCIAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LOGICA SECUENCIAL CON 2 MANUALES ( 1 DE TEORIA Y 1 DE EXPERIMENTOS). REF EB-133.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550000', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON 1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550001', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550002', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550003', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550004', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550005', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550006', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550007', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550008', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003550009', 'EDE  - CIRCUITOS DIGITALES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CIRCUITOS DIGITALES CON  1 MANUAL DE EXPERIMENTOS REF EB-134.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560000', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 1 DISKETTE DE 3.5, MANUAL, Y 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560001', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560002', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560003', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560004', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560005', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560006', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560007', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560008', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003560009', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES CON 2 MANUALES (1 DE TEORIA Y 1 DE EXPERIMENTOS).REF EB-151.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570000', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570001', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570002', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570003', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570004', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570005', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570006', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570007', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570008', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003570009', 'EDE  - INTRODUCCION A LOS MICROPROCESADORES II', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:INTRODUCCION A LOS MICROPROCESADORES II, CON 1 MANUAL DE EXPERIMENTOS REF, EB-152.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580000', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580001', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580002', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580003', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580004', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580005', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580006', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580007', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580008', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003580009', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROCESADOR 8051 FUNDAMENTOS, CON 1 MANUAL DE EXPERIMENTOS REF, EB-153.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590000', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 DISKETTE DE 3.5, 1 MANUAL Y 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590001', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590002', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590003', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590004', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590005', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590006', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590007', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590008', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003590009', 'MICROPROCESADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROPROPCESADOR 8051 APLICACIONES, CON 1 MANUAL DE EXPERIMENTOS REF EB-154.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600000', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600001', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600002', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600003', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600004', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600005', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600006', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600007', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600008', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003600009', 'EDE  - APLICACIONES DE POTENCIA Y RETROALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:APLICACIONES DE POTENCIA Y RETROALIMENTACION CON 1 MANUAL DE EXPERIMENTOS REF EB-215.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610000', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610001', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610002', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610003', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610004', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610005', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610006', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610007', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610008', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003610009', 'OSCILADOR A CRISTAL  CARACTERISTICA=SEMICONDUCTOR,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILADORES, FILTROS Y AMPLIFICADORES DE SINIOM CON 1 MANUAL DE EXPERIMENTOS REF, EB-216.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620000', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 DISKETTE, 1 MANUAL Y 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620001', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620002', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620003', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620004', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620005', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620006', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620007', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620008', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003620009', 'EDE  - FAMILIAS LOGICAS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FAMILIAS LOGICAS CON 1 MANUAL DE EXPERIMENTOS REF, EB-220.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630000', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630001', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630002', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630003', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630004', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630005', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630006', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630007', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630008', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003630009', 'LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAB. COMPUTARIZADO DE ESTUDIO DEL PC HASTA 32 BITS, COMP 4 MODULOS CON CABLE DE CONEXION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640000', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640001', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640002', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640003', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640004', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640005', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640006', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640007', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640008', 'EDE  - AUTOTRONICA I', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003640009', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA I, CON MANUAL DE EXPERIMENTOS REF, EB-190.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650000', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650001', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650002', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650003', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650004', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650005', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650006', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650007', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650008', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003650009', 'EDE  - AUTOTRONICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:AUTOTRONICA II, Y MOTOR CON MANUAL DE EXPERIMENTOS REF, EB-191.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680001', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680003', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680004', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680006', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680007', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680008', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003680009', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MEDICION PARA EB2000 REF, PU-2200.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003840000', 'MICROSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MICROSCOPIO INILUX 12, MARCA KYOWA OPTICAL, ILUMINACION 6-12V,20W, CONTRASTE DE FASE DE POLARIZACION DE 30 A 45 GRADOS, TUBO BINOCULAR CON INCLINACION DE 30 GRADOS, CONCENSADOR UNIVERSA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003890000', 'VATIMETRO  DIGITAL UMA, PARA ULTRASONIDO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:WATIMETRO DIGITAL UMA, PARA ULTRASONIDO, MODELO UMR3D, ACEPTA NIVEL DE POTENCIA DE 0.30W, FRECUENCIA DE 1-3Mhz, RESOLUCION 0.1 WATTIOS, PRESICION +-3%, RESPUESTA RAPIDA LCD, 110VAC, 60Hz', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003910000', 'CABINA DE FLUJO LAMINAR', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CABINA DE FLUJO LAMINAR MARCA HETO HOLLTEN CON OPERACION A 115VAC,60Hz, CONSTRUCCION EN ACERO INOXIDABLE, MUEBLE EN ACERO CON RECUBRIMIENTO EPOXICO ELECTROSTATICO, CON DOS FILTROS H.E.P', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003920000', 'TERMOMETRO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TERMOMETRO DIGITAL, MARCA JENCO ELECTRONICS, MODELO 7001HK PORTATIL, DIGITAL, PRESISO, RANGO DE TEMPERATURA -50 A 650 gr.C CON TERMOCUPLA. SERIE No. Jc10384. MANUAL ORIGINAL EN INGLES DE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003930000', 'MONITOR  MULTIPARAMETRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MONITOR MULTIPARAMETRICO, MARCA GENERRA MEDICAL, MODELO 710B, PRESICION SANGUINEA PROGRAMABLE, CICLOS AUTOMATICOS DESDE 10 seg A 99 mIN, DADOS EN mmhg O kpa, MONITOREO CONTINUO, ECG NIBP', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003950000', 'BOMBA DE PERFUSION VOLUMETRICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BOMBA DE PERFUSION VOLUMETRICA MARCA HAMILTON MEDICAL, MODELO ARAMIS, DE MANUFACTURA SUIZA, PRECISA, SIMPLE Y ROBUSTA, SISTEMA PERISFATICO DE SALIDA LINEAL FLUJO CONTINUO. EXACTITUD DE B', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003960000', 'BOMBA JERINGA ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BOMBA JERINGA MARCA TZAMAL/CARE, MODELO INFUSA ID2S, OPERADA POR BATERIAS Y ACEPTA LA MAYOR PARTE DE JERINGAS DE 2 A 20 mL CALIBRACION EN mm/H.PESO 170 gr INCLUIDA BATERIA VELOCIDAD Y C', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210003970000', 'BIOMETRO UNIVERSAL EXTECH', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BIOMETRO UNIVERSAL MARCA EXTECH, MEDIDOR DE PRESION Y VACIO DE TRABAJO PESADO, TRANSDUCTOR DE 500PSI E INTERFASE RS232 PARA PC MEDIDAS PRESENTADAS ASI:PSI DE 1 500, BAR DE 0.1 A 34, CM/H', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004010000', 'PROBADOR DIGITAL DE VENTILADOR', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PROBADOR DE VENTILADOR MARCA INGGMAR MEDICAL CON DOS FUELLES PARA SIMULACION ARTISTICA  DE PENDELFUFT, FACILITA EL ENTRENAMIENTO EN VENTILADORES, PARAMETRO DE DRENAJE Y RESISTENCIA AJUST', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004020000', 'FLUJOMETRO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FLUJOMETRO NEUMATICO PARA MONITOREO, ADAPTADORA DE FLUJO,EN LINEA HEADLAND HLIT208, MONOMETROS DE PRESION INTEGRALES ESCALAS DE FLUJOS PARA LECTURAS DIRECTAS A PRECIONES DE 40 A 130PSI,', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004340001', 'EDE  - FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION, MARCA PROMAX, FAC 662B CON CABLE, MANUAL DE INSTRUCCIONES Y GARANTIA 110/220V 50/60 HZ SERIE 13120459-0423 0463-0355.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004340002', 'EDE  - FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION, MARCA PROMAX, FAC 662B CON CABLE, MANUAL DE INSTRUCCIONES Y GARANTIA 110/220V 50/60 HZ SERIE 13120459-0423 0463-0355.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004340003', 'EDE  - FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION, MARCA PROMAX, FAC 662B CON CABLE, MANUAL DE INSTRUCCIONES Y GARANTIA 110/220V 50/60 HZ SERIE 13120459-0423 0463-0355.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004340004', 'EDE  - FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION, MARCA PROMAX, FAC 662B CON CABLE, MANUAL DE INSTRUCCIONES Y GARANTIA 110/220V 50/60 HZ SERIE 13120459-0423 0463-0355.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004370000', 'GENERADOR DE FUNCIONES 8110 TOPWARD', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:GENERADOR DE FUNCIONES 8110 TOPWARD, CON CATALOGO, PUNRTAS DE CONSEXION Y CABLE DE ALIMENTACION SERIE 860164.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004430000', 'COMPRESOR  SILENCIOSO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:COMPRESOR SILENCIOSO MOD JUN-AIR MODELO 6M, SERIE 411405 230V 50 HZ CON MANUAL.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004680000', 'MULTIMETRO DIGITAL PORTATIL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL PORTATIL PAN 2035 CON 2 PUNTAS, BATERIA Y MANUAL SERIES 72008669-98226-8033-8035-6146-8187-8657-8058', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004680001', 'MULTIMETRO DIGITAL PORTATIL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL PORTATIL PAN 2035 CON 2 PUNTAS, BATERIA Y MANUAL SERIES 72008669-98226-8033-8035-6146-8187-8657-8058', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210004680002', 'MULTIMETRO DIGITAL PORTATIL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL PORTATIL PAN 2035 CON 2 PUNTAS, BATERIA Y MANUAL SERIES 72008669-98226-8033-8035-6146-8187-8657-8058', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005030000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DE DOBLE CANAL CON MNAUAL MOD 112 D SERIE N? 95088125.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005070000', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO DE DOBLE CANAL CON MANUAL MOD 112 D SERIE N? 95088025.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100000', 'EDE  - TARJETA EB 145', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100001', 'EDE  - TARJETA EB 146', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100002', 'EDE  - TARJETA EB 147', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100003', 'EDE  - TARJETA EB 148', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100004', 'EDE  - TARJETA EB 149', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100005', 'EDE  - TARJETA EB 150', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100006', 'EDE  - TARJETA EB 151', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005100007', 'EDE  - TARJETA EB 152', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA EB 145 CON LOGO SENA DC AC DC CONVERSION DE CIRCUITO.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005190000', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTOR MAQUINA DIDACTICA DE CC EXCITACION SERIE SHUNT COMPOUND AL-1006 /05. CV.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005190001', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTOR MAQUINA DIDACTICA DE CC EXCITACION SERIE SHUNT COMPOUND AL-1006 /05. CV.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005190002', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTOR MAQUINA DIDACTICA DE CC EXCITACION SERIE SHUNT COMPOUND AL-1006 /05. CV.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210005190003', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTOR MAQUINA DIDACTICA DE CC EXCITACION SERIE SHUNT COMPOUND AL-1006 /05. CV.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210090560001', 'EDE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ANEMOMETRO RANGO 0-1000 METROS MINUTO, CUATRO DIGITOS TIPO LED MARCA AMETEK POWER INSTRUMENT 1717.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680003', 'EDE  - FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680004', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680005', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680006', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680007', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680008', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680009', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210680013', 'EDE  -  FUENTE DE ALIMENTACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FUENTE DE ALIMENTACION D.AS NETZG 24V/5A REF 16411.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210960000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE LABORATORIO OSLO REF 158313.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210970000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE LABORATORIO OSLO REF. 158313.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210980000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE LABORATORIO OSLO REF 158313.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210210990000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE LABORATORIO OSLO REF 158313.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211020000', 'EDE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ACUMULADOR/AIRE A PRESION REF.152912.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211040000', 'EDE  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ACUMULADOR/AIRE A PRESION REF.152912.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211560006', 'PANEL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PANEL DE MONTAJE 700X100MM, RETICULA 70X50, REF:102391.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211560007', 'PANEL  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PANEL DE MONTAJE 700X100MM, RETICULA 70X50, REF:102391.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211650000', 'VENTILADOR  DE PRESION Y VOLUMEN', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VENTILADOR DE PRESION Y VOLUMEN DE PRESION Y VOLUMEN, MARCA NEWPORT BREEZE, MODELO E-150 PARA PACIENTES PEDIATRICOS NEONATALES Y ADULTOS SERIE No.96112BE393 CON:TRAMPA DE AGUA,  MANGUER', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211670000', 'BALANZA ELECTRONICA DE PRESICION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BALANZA ELECTRONICA DE PRESICION MARCA STARTORIUS DE ALEMANIA, MODELO BP310S, SERIE 51111763 CON:1 PESA, 1 MANUAL, 1 CABLE FUENTE DE PODER, 1 CORTA AIRES, 1 PLATILLO Y SU SOPORTE.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211680000', 'MEDIDOR DE PH  ESPECIFICACION=METRO,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PH-METRO DIGITAL DE MESA MARCA SCHOTT-GERATE DE ALEMANIA MODELO CG-840B, SERIE 305402 CON:1 MANUAL EN ESPA?OL, 1 ADAPTADOR DE CORRIENTE MARCA SCOTCH, 1 ELECTRODO N20442A, 1 PINZA Z325 Y', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017210211690000', 'CENTRIFUGO DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CENTRIFUGA UNIVERSAL DE LABORATORIO MARCA HERMLE DE ALEMANIA MODELO Z323, SERIE 29960020 CON: 1 LLAVE PARA ROTULAR, 1 MANUAL, 1 CABLE DE ALIMENTACION.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000000000', 'LAMPARA DE CURACION DE LA ODONTOLOGIA COSMETICA  ESPECIFICACION=DE DIENTES,', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAMPARA DE FOTOCURADO A LUZ BLANCA AL FRIO MAX LITE USA CAULK DENTSPLY AMERICANA COMPLETA.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000310000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OLLA AUTOCLAVE AMERICANA X 25 LIBRAS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000320000', 'MONITOR  DE VENTILACION', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MONITOR DE VENTILACION MARCA BIOMED MOD. M-10 SERIE #2112930.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000330000', 'EQUIPO DE INSEMINACION VETERINARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EQUIPO MEDIDOR DE FOTOTERAPIA MARCA MINOLTA MOD. FLOURO-LITE 451 SERIE # 503628.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000350000', 'ANALIZADOR  DE GAS DE ANESTESIA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ANALIZADOR DE GAS DE ANESTESIA MARCA OHMEDA MOD. 5330 SERIE # FAUW00014.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000560000', 'MEDIDOR DE POTENCIA LASER ESPECTROFISICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MEDIDOR DE POTENCIA LASER ESPECTROFISICA, MARCA SPECTRA-PHYSICS, MOD.404 ORIGEN U.S.A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211000770000', 'EQUIPO DENTAL Y SUMINISTROS DE ODONTOLOGIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SIMULADOR DE BOC MARCA DYNATECH NEVADA, INC. REF.EC6 200, SIMULACION DE ARTIMIAS AFIB. 2DO BLX1, RBBB PAC, PVC, PVC TEMPRANO, PVC 5-ON-T MF PVC, BIGIMINY, RUN 5 PVC, V-TACH, V-FIB PACED', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211002260000', 'COMPRESOR  LIBRE DE ACEITE 60 LBS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:COMPRESOR LIBRE DE ACEITE 60 LBS. 1/2 HP 12 BLS. MARCA CONDUS- TRIAL 0605100 REF. CID-12GD-1/2.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211003510000', 'ESPIROMETROS  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RESPIROMETRO DE WRIGT FRASER HARLAKE.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211003520000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:REGULADOR DE OXIGENO CON FLUJOMETRO RELOJ  .', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('1017211003530000', 'REGULADOR O ESTABILIZADOR DE VOLTAJE', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:REGULADOR DE OXIGENO CON FLUJOMETRO ROTAMETRO SERIE 1029733.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211003540000', 'EQUIPO DE RESUCITACION O OXIGENO MANUAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RESUCITADOR MANUAL SHUDSON  .', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211090990000', 'EQUIPO DE INSEMINACION VETERINARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EQUIPO DE CAPACITACION E INTUBACION AMBU, CON CAJA DE TRANSPORTE Y JUEGO COMPLETO DE INTUBACION, REF.1860001000 .', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017211099940000', 'EQUIPO DE ELECTROCARDIOGRAFIA (EKG)   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELECTROCARDIOGRAFO MULTICANAL MARCA FUKUDA, MOD.FCP-4101 JAPON.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017214000790002', 'PRENSA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PRENSAS PARALELAS #4 MARCA WILSON.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017214007290000', 'HERRAMIENTA VARIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:JGO DE PINZAS DE SUJECION WSX16 EN CAJA DE MADERA REF.152700.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017214014790006', 'PRENSA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PRENSA DE BANCO MARCA URSUS. ', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101721587', 'BASE O SOPORTE PARA TELEVISOR CON SOPORTE AUXILIAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTES PARA TELEVISORES DE 42? O M?S, CON BANDEJA PORTA DVD ? VHS, CON 4 RODACHINAS DE FRENO. DIMENSIONES: ALTO 2.10 METROS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101721590', 'BASE O SOPORTE PARA TELEVISOR CON SOPORTE AUXILIAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTES PARA TELEVISORES DE 42? O M?S, CON BANDEJA PORTA DVD ? VHS, CON 4 RODACHINAS DE FRENO. DIMENSIONES: ALTO 2.10 METROS', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218000650002', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO METALICO, PUERTAS DE ABRIR (2 ALAS), CIERRE GRAL., COLOR GRIS CON 5 ENTREPA?OS GRADUABLES DE 1.80 X 0.92 X 0.45 MTS.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218000650003', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO METALICO, PUERTAS DE ABRIR (2 ALAS), CIERRE GRAL., COLOR GRIS CON 5 ENTREPA?OS GRADUABLES DE 1.80 X 0.92 X 0.45 MTS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218000650004', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO METALICO, PUERTAS DE ABRIR (2 ALAS), CIERRE GRAL., COLOR GRIS CON 5 ENTREPA?OS GRADUABLES DE 1.80 X 0.92 X 0.45 MTS.', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218007230000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE 1.60 X 0.80 MTS.', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218007240000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE 1.60 X 0.80 MTS.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218007460000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218007500000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA CARCAZA NEGRA.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218007520000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA CARCAZA NEGRA.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008350000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008390000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008410000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008420000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008460000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008520000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008540000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA NEGRA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008550000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA MANTIZ CARCAZA BLANCA.', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008610000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA QUAZAR DE 1.50 X 0.80 CMS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008620000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA QUAZAR DE 1.50 X 0.80 CMS.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008670000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA QUAZAR DE 1.20 X 0.80 CMS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008680000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA QUAZAR DE 1.20 X 0.80 CMS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008700000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO CON SUS PUERTAS Y CHAPAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008900000', 'ESCRITORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESCRITORIO SECRETARIAL MOD. G-725 DE 1.22 X 0.73 X 0.55 MTS., COMPUESTO DE GABINETE FIJO Y ARCHIVO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218008970000', 'ESCRITORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ESCRITORIO SECRETARIAL MOD. G-725 DE 1.22 X 0.73 X 0.55 MTS., COMPUESTO DE GABINETE FIJO Y ARCHIVO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009100000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.60 X 0.90 A 0.95 MTS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009120000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009160000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009170000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009180000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009230000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009240000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009250000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009260000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218009270000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA CON PUERTAS EN VIDRIO Y LLAVES. DIMENSIONES : 1.70 A 1.75 MTS X 0.90 A 0.95 MTS.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218011390000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA COMPUTADOR, CUBIERTA EN MADECOR O FORMICA DE 1.80 DE LARGO X 0.90 DE ANCHO, REPISA CON TOMACORRIENTE A CADA EXTREMO, BICEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1?.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218011420000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA COMPUTADOR, CUBIERTA EN MADECOR O FORMICA DE 1.80 DE LARGO X 0.90 DE ANCHO, REPISA CON TOMACORRIENTE A CADA EXTREMO, BICEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1?.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218011430000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA COMPUTADOR, CUBIERTA EN MADECOR O FORMICA DE 1.80 DE LARGO X 0.90 DE ANCHO, REPISA CON TOMACORRIENTE A CADA EXTREMO, BICEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1?.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218011440000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA COMPUTADOR, CUBIERTA EN MADECOR O FORMICA DE 1.80 DE LARGO X 0.90 DE ANCHO, REPISA CON TOMACORRIENTE A CADA EXTREMO, BICEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1?.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218011450000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA COMPUTADOR, CUBIERTA EN MADECOR O FORMICA DE 1.80 DE LARGO X 0.90 DE ANCHO, REPISA CON TOMACORRIENTE A CADA EXTREMO, BICEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1?.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012110000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA,0.90 DE FRENTE, 0.40 DE FONDO, CON DOS PUERTAS CON VIDRIO Y LLAVES, OCHO ENTREPA?OS MOVIBLES.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012140000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA,0.90 DE FRENTE, 0.40 DE FONDO, CON DOS PUERTAS CON VIDRIOS Y LLAVES, OCHO ENTREPA?OS MOVIBLES.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012170000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA,0.90 DE FRENTE, 0.40 DE FONDO,CON DOS PUERTAS CON VIDRIO Y LLAVES, OCHO ENTREPA?OS MOVIBLES.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012190000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE LATURA,0.90 DE FRENTE, 0.40 DE FONDO, CON DOS PUERTAS CON VIDRIO Y LLAVES, OCHO ENTREPA?OS MOVIBLES.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012420000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO PROFESOR.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012640009', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS CON CUBIERTA DE 1.20 X 0.70, EN MADECOR GRIS, HERRAJE EN TUBERIA DE 1 1/2, CUADRADA 0.79 MTS. DE ALTURA, PINTURA AL HORNO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012640012', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS CON CUBIERTA DE 1.20 X 0.70, EN MADECOR GRIS, HERRAJE EN TUBERIA DE 1 1/2, CUADRADA 0.79 MTS. DE ALTURA, PINTURA AL HORNO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012640013', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS CON CUBIERTA DE 1.20 X 0.70, EN MADECOR GRIS, HERRAJE EN TUBERIA DE 1 1/2, CUADRADA 0.79 MTS. DE ALTURA, PINTURA AL HORNO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218012640014', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS CON CUBIERTA DE 1.20 X 0.70, EN MADECOR GRIS, HERRAJE EN TUBERIA DE 1 1/2, CUADRADA 0.79 MTS. DE ALTURA, PINTURA AL HORNO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013470000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO EN LAMINA COLOR GRIS CALIBRE 20 Y 22 DE 1.90 X1.08 X47 CON 2 CUERPOS, 6 ENTREPA?OS GRADUABLES Y UNO FIJO, 2 LLAVES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013510000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCOS CON SOPORTE METALICO EN TUBO RECTANGULAR CON TAPA DE MADERA DE 190X75X80', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013620000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIO EN LAMINA COLOR GRIS CALIBRE 20 Y 22 CON 2 CUERPOS, 6 ENTREPA?OS GRADUABLES Y UNO FIJO Y DOS LLAVES, DEDIDAS DE 1.80 X 92.5 X 45', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013680000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA EXPERIMENTACION Y MONTAJE DE 89 X 180 X 73 EN ESTRUCTURA METALICA Y PATA ENCHAPADA EN FORMICA GRIS CENIZO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013690000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA EXPERIMENTACION Y MONTAJE DE 89 X 180 X 73 EN ESTRUCTURA METALICA Y PATA ENCHAPADA EN FORMICA GRIS CENIZO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013700000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA EXPERIMENTACION Y MONTAJE DE 89 X 180 X 73 EN ESTRUCTURA METALICA Y PATA ENCHAPADA EN FORMICA CENIZO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013710000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA EXPERIMENTACION Y MONTAJE DE 89 X 180 X73 EN ESTRUCTURA METALICA Y PATA ENCHAPADA EN FORMICA GRIS CENIZO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218013720000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA EXPERIMENTACION Y MONTAJE DE 89 X 180 X73 EN ESTRUCTURA METALICA Y PATA ENCHAPADA EN FORMICA GRIS CENIZO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218014680000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE TABAJO ALUMNOS.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218014910000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA O ESTANTERIA FABRICADA EN LAMINA GOLD-R', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218014920000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA O ESTANTERIA FABRICADA EN LAMINA GOLD-R', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015540000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015550000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015570000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNO.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015580000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNO.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015590000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015600000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNOS.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015610000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNOS.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015630000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNOS.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015640000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO ALUMNOS.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015650000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO PROFESOR.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015660000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO PROFESOR.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218015670000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA PARA IMPRESORA.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023440000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023480000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023490000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023500000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023520000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023530000', 'BANCO DE TRABAJO   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO 1.80 X 0.90 CMS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023550000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023560000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023570000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLASTCIO, HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023580000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023740000', 'ARCHIVADOR ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIOS METALICOS DOBLE PUERTA 2.00 X 1.80 X 0.45 CMS.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218023750000', 'ARCHIVADOR ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ARMARIOS METALICOS DOBLE PUERTA 2.00 X 1.80 X 0.45 CMS.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100100000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.40 DE FONDO, PUERTAS CON VIDRIO CON BISAGRAS. SISTEMA DE PORTACANDADO PARA MAYOR SEGURIDAD, CUATRO ENTREPA?OS MOVILES, CONSTRUIDA EN', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100130000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.40 DE FONDO, PUERTAS CON VIDRIO CON BISAGRAS, SISTEMA DE PORTACANDADO PARA MAYOR SEGURIDAD, CUATRO ENTREPA?OS MOVILES, CONSTRUIDA EN', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100140000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.40 DE FONDO, PUERTAS CON VIDRIO CON BISAGRAS, SISTEMA DE PORTACANDADO PARA MAYOR SEGURIDAD, CUATRO ENREPA?OS MOVILES, CONSTRUIDA EN', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100170000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE LATURA, 0.90 DE FRENTE, 0.40 DE FONDO, PUERTAS CON VIDRIO CON BISAGRAS, SISTEMA DE PORTACANDADO PARA MAYOR SEGURIDAD, CUATRO ENTREPA?OS MOVILES, CONSTRUIDA EN', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100200000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70, 0.90 DE FRENTE, 0.40 DE FONDO, PUERTAS CON VIDRIO CON BISAGRAS, SISTEMA DE PORTACANDADO PARA MAYOR SEGURIDAD, CUATRO ENTREPA?OS, CONSTRUIDA EN LAMINA DE L 20 Y', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100240000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLAS- TICO DE HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218100450000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA RECTANGULAR CUBIERTA EN MADECOR GRIS HUMO, CON BISEL PLASTICO, HERRAJE CONSTRUIDO EN TUBERIA DE 1 ? CUADRADA, PINTURA AL HORNO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605030000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO, PUERTAS CON VIDRIO Y SISTEMMA DE PORTACANDADO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605040000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO, PUERTAS CON VIDRIO Y SISTEMA DE PORTACANDADO.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605050000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO, PUERTAS CON VIDRIO Y SISTEMA DE PORTACANDADO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605060000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO, PUERTAS CON VIDRIO Y SISTEMA DE PORTACANDADO.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605070000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO, PUERTAS CON VIDRIO Y SISTEMA DE PORTACANDADO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218605080000', 'APARADOR O ARMARIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VITRINA METALICA DE 1.70 DE ALTURA, 0.90 DE FRENTE, 0.50 DE FONDO,PUERTAS CON VIDRIO Y SISTEMA DE PORTACANDADO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218608620000', 'SILLA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SILLA FIJA SIN BRAZOS FORRADA EN PA?O AZUL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('1017218609680000', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MESA DE 1.50X0.71X0.74, HERRAJE METALICO PINTURA NEGRA, SUPERFICIE LISA EN MADECOR, TECLADO.', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101721936', 'TELEVISOR', 'MARCA:SONY,SERIAL:02112011D304WCYLUR,MODELO:MICL-069392,OBSERVACIONES:TELEVISOR LCD DE 42? FULL HD CON LAS SIGUIENTES CARACTERISTICAS: TIPO DE PANTALLA LCD TV, TAMA?O DE LA PANTALLA 42\", RESOLUCI?N 1920X1080, RELACI?N DE CONTRASTE DIN?MICO 100,000:1', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101721939', 'TELEVISOR', 'MARCA:SONY,SERIAL:02112011D545WCYLUR,MODELO:MICL-069392,OBSERVACIONES:TELEVISOR LCD DE 42? FULL HD CON LAS SIGUIENTES CARACTERISTICAS: TIPO DE PANTALLA LCD TV, TAMA?O DE LA PANTALLA 42\", RESOLUCI?N 1920X1080, RELACI?N DE CONTRASTE DIN?MICO 100,000:1', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722428', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722429', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722430', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722431', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722432', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722433', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722434', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101722435', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA ERGON?MICA FIJA, CON ESTRUCTURA MET?LICA EN TUBER?A EL?PTICA CALIBRE 18, ACABADOS CON PINTURA ELECTROST?TICA HORNEABLE COLOR GRIS EN POLVO DE ALTA RESISTENCIA, ASIENTO Y ESPALDAR INDEPENDIENTES', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('101723965', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CILINDRO NEUMATICO DE POLIPROPILENO GIRATORIO CON RODACHINAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173156', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  Y SIN CARTILLA DE OPERACION', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173157', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173158', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173159', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173160', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173161', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146, SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173162', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173163', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONTROL DE VELOCIDAD CON UN  MOTOR TRIFASICO PARA TARJETA EB-146,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173164', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB-160,  Y SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173165', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB-160,  SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173166', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB-160, SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173167', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB-160,SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10173168', 'TARJETA MULTIPUERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB-160, SIN CARTILLA DE OPERACION.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175788', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175789', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175790', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175792', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175794', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175795', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175796', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10175797', 'OSCILOSCOPIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:OSCILOSCOPIO PORTATIL DE 60 MHZ CON CABLE DE INTERFASE RS 232 CON DISKETTE Y DOS PUERTOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10177996', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10177997', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10178000', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('10178001', 'MULTIMETRO DIGITAL', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MULTIMETRO DIGITAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('91126588', 'MONITOR    INDUSTRIAL', 'MARCA:SAMSUNG,SERIAL:Z7H0HCDDB00885,MODELO:MD-C SERIES 55\",OBSERVACIONES:INCLUYE SOPORTES MET?LICOS PARA PARED, CABLE DE PODER, CABLE D-SUB, CONTROL REMOTO, BATER?AS.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014387', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:TEXAS INSTRUMENTS,SERIAL:T000728,MODELO:REF. TRF7970AEVM,OBSERVACIONES:MODUO DE EVALUACION RFID 13.56 MHZ, INCLUYE: 6 TRANSPONDER Y GUIA DE INICIO RAPIDO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014408', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:TEXAS INSTRUMENTS,SERIAL:T000451,MODELO:REF. TRF7970AEVM,OBSERVACIONES:MODUO DE EVALUACION RFID 13.56 MHZ, INCLUYE: 6 TRANSPONDER Y GUIA DE INICIO RAPIDO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014417', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:TEXAS INSTRUMENTS,SERIAL:T000510,MODELO:REF. TRF7970AEVM,OBSERVACIONES:MODUO DE EVALUACION RFID 13.56 MHZ, INCLUYE: 6 TRANSPONDER Y GUIA DE INICIO RAPIDO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014427', 'APARATOS DE LABORATORIO  ', 'MARCA:ABI ELECTRONICS,SERIAL:APVSA6EO,MODELO:JTAG MASTER,OBSERVACIONES:INCLUYE: 1 LLAVE USB, 3 CABLES RIBBON DE CONEXI?N, 2 CABLES USB A MINI USB, UNA TARJETA ELECTR?NICA DE ENTRENAMIENTO, UN CD DE DOCUMENTACION Y MALETIN DE TRANSPORTE', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014434', 'APARATOS DE LABORATORIO  ', 'MARCA:ABI ELECTRONICS,SERIAL:APVSA72R,MODELO:JTAG MASTER,OBSERVACIONES:INCLUYE: 1 LLAVE USB, 3 CABLES RIBBON DE CONEXI?N, 2 CABLES USB A MINI USB, UNA TARJETA ELECTR?NICA DE ENTRENAMIENTO, UN CD DE DOCUMENTACION Y MALETIN DE TRANSPORTE', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014486', 'GENERADOR ', 'MARCA:RIGOL,SERIAL:DG1D135208799,MODELO:REF. DG1022,OBSERVACIONES:DE FUNCIONES ARBITRARIA, 2 CANALES DE SALIDA, INCLUYE: CABLE DE PODER, CABLE BNC-BNC (CAIMAN), CD, CERTIFICADO DE CALIBRACI?N, CARTA GARANTIA Y GUIA DE USUARIO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014821', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1ET144700849,MODELO:DS1102E,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014825', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1ET144700857,MODELO:DS1102E,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014830', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1ET144700881,MODELO:DS1102E,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014863', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1ET144700821,MODELO:DS1102E,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014888', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1ET144600547,MODELO:DS1102E,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014944', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EC144200614,MODELO:DS1052D,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE USB, CD-ROM, GUIA RAPIDA DE USUARIO, CERTIFICADO DE CALIBRACION, 2 SONDAS ATENUABLES CON ACCESORIOS.', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921014993', 'GENERADOR ', 'MARCA:RIGOL,SERIAL:DG1D144203899,MODELO:DG1022,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE BNC-BNC, CD-ROM, CERTIFICADO DE CALIBRACION, CARTA DE GARANTIA, GUIA RAPIDA DE USUARIO.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015052', 'GENERADOR ', 'MARCA:RIGOL,SERIAL:DG1D135208890,MODELO:DG1022,OBSERVACIONES:INCLUYE: CABLE DE PODER, CABLE BNC-BNC, CD-ROM, CERTIFICADO DE CALIBRACION, CARTA DE GARANTIA, GUIA RAPIDA DE USUARIO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015200', 'BOARD ', 'MARCA:N.A,SERIAL:EMCA1795,MODELO:SBC8530,OBSERVACIONES:PROC 1GHZ CON 512MBYTES DE MEM NAND FLASH 512 MBYTES DE MEM SDRAM. COMP. CON: TARG. CPU INTEG,TARG. SD 2GB,ADAP. CORR. 5V Y 2A,ANT. WIFI,PANT.TACTIL 7\",DVD,CABLE USB, HDMI, CRUZADO, S-VIDEO,DB9-DB9.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015201', 'BOARD ', 'MARCA:N.A,SERIAL:EMCA1834,MODELO:SBC8530,OBSERVACIONES:PROC 1GHZ CON 512MBYTES DE MEM NAND FLASH 512 MBYTES DE MEM SDRAM. COMP. CON: TARG. CPU INTEG,TARG. SD 2GB,ADAP. CORR. 5V Y 2A,ANT. WIFI,PANT.TACTIL 7\",DVD,CABLE USB, HDMI, CRUZADO, S-VIDEO,DB9-DB9.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015344', 'FUENTE DE PODER ', 'MARCA:TEKTRONIX,SERIAL:C010760,MODELO:PWS4323,OBSERVACIONES:INCLUYE: CABLE DE PODER, MANUAL DE USUARIO (IMPRESO Y CD) CERTIFICADO DE CALIBRACION ESTANDAR.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015403', 'CABLE -TIPO CONECTOR', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 500851,OBSERVACIONES:CABLES DE SEGURIDAD PARA EXPERIMENTACION, 32A, JGO DE 32.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015491', 'GENERADOR DE VOLTAJE', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 73402,OBSERVACIONES:GENERADOR DE VOLTAJE.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015507', 'GENERADOR  ', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 726961,OBSERVACIONES:GENERADOR DE FUNCIONES 200 KHZ, 230 V.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015521', 'AMPLIFICADOR DE ADAPTAMIENTO', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 73419,OBSERVACIONES:AMPLIFICADOR DE ADAPTAMIENTO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015538', 'REOSTATO  POTENCIA 100 OHMIOS', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 53734,OBSERVACIONES:REOSTATO DE CURSOR 100 OHMIOS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015551', 'REOSTATO  POTENCIA 330 OHMIOS', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 53735,OBSERVACIONES:REOSTATO DE CURSOR 330 OHMIOS.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015568', 'SENSOR  POTENCIA N.A.', 'MARCA:LD,SERIAL:N/A,MODELO:REF: 524013SNA,OBSERVACIONES:SENSOR CASSY2 - STARTER INCLUYE: SOFTWARE CASSY-LAB2, CABLE USB, ADAPTADOR 12V.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015848', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:1203002861,MODELO:N/A,OBSERVACIONES:AUDIO CAPACITIVE TOUCH DSP - INCLUYE: TARJETA CON DSP, TARJETA MICRO SD, CABLE MINI USB, AUDIFONO, MICROCONTROLADOR, GUIA RAPIDA DE INICIO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015849', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:1203002978,MODELO:N/A,OBSERVACIONES:AUDIO CAPACITIVE TOUCH DSP - INCLUYE: TARJETA CON DSP, TARJETA MICRO SD, CABLE MINI USB, AUDIFONO, MICROCONTROLADOR, GUIA RAPIDA DE INICIO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015850', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:1203003486,MODELO:N/A,OBSERVACIONES:AUDIO CAPACITIVE TOUCH DSP - INCLUYE: TARJETA CON DSP, TARJETA MICRO SD, CABLE MINI USB, AUDIFONO, MICROCONTROLADOR, GUIA RAPIDA DE INICIO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015851', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:1203000858,MODELO:N/A,OBSERVACIONES:AUDIO CAPACITIVE TOUCH DSP - INCLUYE: TARJETA CON DSP, TARJETA MICRO SD, CABLE MINI USB, AUDIFONO, MICROCONTROLADOR, GUIA RAPIDA DE INICIO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015858', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:1203003160,MODELO:N/A,OBSERVACIONES:AUDIO CAPACITIVE TOUCH DSP - INCLUYE: TARJETA CON DSP, TARJETA MICRO SD, CABLE MINI USB, AUDIFONO, MICROCONTROLADOR, GUIA RAPIDA DE INICIO.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921015971', 'BASTIDOR ELECTRICO DE 2 NIVELES', 'MARCA:LD,SERIAL:N.A,MODELO:T-130,OBSERVACIONES:BASTIDOR T-130, DOS NIVELES T 12.4.3', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016002', 'FUSIBLE - TRIPLE', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:FUSIBLES TRIPLES SUPER RAPIDOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016026', 'TRANSISTOR', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:IGBT 1000V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016028', 'TRANSISTOR', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:IGBT 1000V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016032', 'TRANSISTOR', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:IGBT 1000V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016049', 'TRANSISTOR', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:IGBT 1000V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016086', 'CONDENSADOR  POTENCIA 385 V', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:CONDENSADOR 2X1000 UF 385 V', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016098', 'RECTIFICADOR', 'MARCA:LD,SERIAL:N.A,MODELO:B6,OBSERVACIONES:RECTIFICADOR B6 3X400 V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016117', 'FILTRO ANTIPARASITARIO', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:FILTRO ANTIPARASITARIO , CONTROL DE FASE 3X4,5 A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016138', 'FUENTE DE PODER ', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:FUENTE DE ALIMENTACION DE C.C 15 V/3 A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016154', 'TRANSFORMADOR  ', 'MARCA:LD,SERIAL:N.A,MODELO:3 N,OBSERVACIONES:TRANSFORMADOR 45/90, 3N T 12.2.2.2 FUENTES DE ALIMENTACION CONMUTADAS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016170', 'DIODO', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:DIODO 1000V/10 A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016172', 'DIODO', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:DIODO 1000V/10 A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016195', 'DIODO', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:DIODO 1000V/10 A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016249', 'TRANSISTOR', 'MARCA:LD,SERIAL:N.A,MODELO:N.A,OBSERVACIONES:MOSFET 500V/10A', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016281', 'PLOTTER ', 'MARCA:LPKF,SERIAL:2522000292,MODELO:S103,OBSERVACIONES:PLOTTER FRESADOR, INCLUYE: CABLE DE PODER, CABLE CONEXI?N USB, MESA DE VAC?O, SET B?SICO DE HERRAMEINTAS, CD DE SOFTWARE DE CIRCUITPRO, CD DE INICIO DE LA MAQUINA Y MANUALES.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016308', 'ASPIRADORA    ', 'MARCA:LPKF,SERIAL:29988,MODELO:N/A,OBSERVACIONES:SISTEMA DE ASPIRACION DE RESIDUOS DEL PLOTTER FRESADOR, INCLUYE: CALBE SERIAL, CALBE DE PODER Y MAGUERA', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016309', 'COMPRESOR  DE AIRE DE PASO SECO DE DOS SALIDAS', 'MARCA:LPKF,SERIAL:CP2012-S,MODELO:N/A,OBSERVACIONES:DE AIRE DE PASO SECO DE DOS SALIDAD, TAMA?O DEL TANQUE 30 A 50 LITROS, PRESION MAX. 10 BAR, INCLUYE: DOS ACOPLES MACHO MACHO, DOS ACOPLES PRESTO LOCK, DOS FILTROS REGULADORES Y MANGUERA ', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016335', 'LAMPARA  PARA EL PROCESO DE LA MASCARA ANTISOLDER Y LA SERIGRAFIA', 'MARCA:LPKF,SERIAL:710175,MODELO:.,OBSERVACIONES:UNIDAD DE EXPOSICION UV PARA EL PROCESO DE LA MASCARA ANTISOLDER Y LA SERIGRAFIA, INCLUYE: CABLE DE PODER', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016403', 'EQUIPO PARA APLICACION DE SOLDADURA', 'MARCA:LPKF,SERIAL:OZ2200D464,MODELO:.,OBSERVACIONES:DE ALTA CALIDAD (RPOTOPRINT), INCLUYE: DOS LLAVES BRISTOL, MANUAL Y ESCOBILLA DE GOMA', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016414', 'SEMIAUTOMATICA ESTACION DE TRABAJO', 'MARCA:LPKF,SERIAL:OZ2200L673,MODELO:.,OBSERVACIONES:PPROTOPLACE, INCLUYE: MONITOR LED 19\", MESA GIRATORIA, C?MARA A COLOR CON CABLE DE VIDEO, PLATO ROTATORIO MOTORIZADO, TABLA DE VACIO PARA SOPORTE DE PCB, 2 ALIMENTADORES DE CINTA, 2 DE BARRA, PEDAL', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921016421', 'HORNO DE REFLUJO', 'MARCA:LPKF,SERIAL:OZ2200N746,MODELO:N/A,OBSERVACIONES:PROTOFLOW, INCLUYE: CABLE USB, MANUAL Y GUANTES DE PROTECCION', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017027', 'COMPONENTE ELECTRONICO ', 'MARCA:N/A,SERIAL:SF1201DRE0026,MODELO:V1KIT UHF,OBSERVACIONES:KIT DE ENTRENAMIENTO RFID UHF INCLUYE: MODULOM DE EVALUACION RFID, (2) ANTENAS, (2) CABLES LMR 240, BOLSA DE TAG CON 12 MUETRAS, ADAPTADOR, CABLE DE PODER, (4) CONECTORES MET, (2) CABLES DB9.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017057', 'MODULO DE CIRCUITOS ', 'MARCA:ABI ELECTRONICS,SERIAL:EXT10741,MODELO:900005,OBSERVACIONES:SISTEM 8 BOARDMASTER CHASIS EXTERNO USB INCLUYE: MALETIN NEGRO CON: (4)PAQ SET DE CABLES, CABLES USB Y ALIMENTACION, CLIP 24,40,16.8,24/3,20 PINES, GUIA, GARANTIA', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017071', 'MODULO DE CIRCUITOS ', 'MARCA:ABI ELECTRONICS,SERIAL:EXT10765,MODELO:900005,OBSERVACIONES:SISTEM 8 BOARDMASTER CHASIS EXTERNO USB INCLUYE: MALETIN NEGRO CON: (4)PAQ SET DE CABLES, CABLES USB Y ALIMENTACION, CLIP 24,40,16.8,24/3,20 PINES, GUIA, GARANTIA', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017090', 'COMPONENTE ELECTRONICO   ', 'MARCA:ABI ELECTRONICS,SERIAL:REV10027,MODELO:REVENG XP 256,OBSERVACIONES:INCLUYE: CABLE DE ALIM 110V, PUNTAS DE PRUEBA AMARILLO, AZUL, CONECTORES ROJO, NEGRO, PEDAL, CABLE USB, ADAPTADOR DE ALIMENTACION, DOCUMENTACION GARANTIA GUIA.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017096', 'COMPONENTE ELECTRONICO   ', 'MARCA:ABI ELECTRONICS,SERIAL:REV10052,MODELO:REVENG XP 256,OBSERVACIONES:INCLUYE: CABLE DE ALIM 110V, PUNTAS DE PRUEBA AMARILLO, AZUL, CONECTORES ROJO, NEGRO, PEDAL, CABLE USB, ADAPTADOR DE ALIMENTACION, DOCUMENTACION GARANTIA GUIA.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017116', 'ADAPTADOR PARA PRUEBAS DE INTEGRADOS', 'MARCA:ABI ELECTRONICS,SERIAL:AUTO2007,MODELO:690041,OBSERVACIONES:ADAPTADOR PARA PRUEBAS DE INTEGRADOS FUERA DEL CIRCUITO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('921017130', 'ADAPTADOR PARA PRUEBAS DE INTEGRADOS', 'MARCA:ABI ELECTRONICS,SERIAL:AUTO2017,MODELO:690041,OBSERVACIONES:ADAPTADOR PARA PRUEBAS DE INTEGRADOS FUERA DEL CIRCUITO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017218', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE CLIPS 0.6\" (64 PINES, 28 PINES, 40 PINES, 24 PINES, 22 PINES, 32 PINES)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017219', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE CLIPS 0.6\" (64 PINES, 28 PINES, 40 PINES, 24 PINES, 22 PINES, 32 PINES)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017248', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE CLIPS 0.3\" (24/3 PINES, 22/3 PINES, 8 PINES, 20 PINES, 14 PINES, 18 PINES, 16 PINES)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017249', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE CLIPS 0.3\" (24/3 PINES, 22/3 PINES, 8 PINES, 20 PINES, 14 PINES, 18 PINES, 16 PINES)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017278', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE 4 LAPICES DE PRUEBA (TIPO: 1.3 PIN,2.3 PIN, 3.3 PIN, 4.3 PIN)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017279', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CAJA DE 4 LAPICES DE PRUEBA (TIPO: 1.3 PIN,2.3 PIN, 3.3 PIN, 4.3 PIN)', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017308', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CLIP DE PRUEBAS PLCC DE 20 PINES Y CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017309', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CLIP DE PRUEBAS PLCC DE 20 PINES Y CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017338', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CLIP DE PRUEBAS PLCC DE 44 PINES Y CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017339', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CLIP DE PRUEBAS PLCC DE 44 PINES Y CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017368', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PROBADOR EZ DE 28 PINES DE 10MM CON CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017369', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PROBADOR EZ DE 28 PINES DE 10MM CON CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017398', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PROBADOR EZ DE 16 PINES DE 5.5MM CON CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017399', 'PROBADOR ELECTRICO ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PROBADOR EZ DE 16 PINES DE 5.5MM CON CABLE ASSEMBLY', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017488', 'TARJETA DE DATOS DE ENTRENAMIENTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE ENTRENAMIENTO KIT P/N: TRN-003, CABLE DE ALIMENTACION P/N: TRN-LEADS, DOCUMENTACION CD P/N: TRN-CD, ESQUEMATICOS P/N: TRN-SCH', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017489', 'TARJETA DE DATOS DE ENTRENAMIENTO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TARJETA DE ENTRENAMIENTO KIT P/N: TRN-003, CABLE DE ALIMENTACION P/N: TRN-LEADS, DOCUMENTACION CD P/N: TRN-CD, ESQUEMATICOS P/N: TRN-SCH', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017583', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:ATMEL,SERIAL:.,MODELO:.,OBSERVACIONES:SISTEMA DE DESARROLLO INALAMBRICO COMPUESTO POR: 2ADAPTADORES USB, 3 PARES RADIO TRANSCEIVER, 4 ANTENAS, 5 PARES DE CONECTORES MACHO/HEMBRA, 8 CABLES Y UN CD.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017584', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:ATMEL,SERIAL:.,MODELO:.,OBSERVACIONES:SISTEMA DE DESARROLLO INALAMBRICO COMPUESTO POR: 2ADAPTADORES USB, 3 PARES RADIO TRANSCEIVER, 4 ANTENAS, 5 PARES DE CONECTORES MACHO/HEMBRA, 8 CABLES Y UN CD.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017585', 'PLATAFORMA DE DESARROLLO  RFID POR RADIO FRECUENCIA', 'MARCA:ATMEL,SERIAL:.,MODELO:.,OBSERVACIONES:SISTEMA DE DESARROLLO INALAMBRICO COMPUESTO POR: 2ADAPTADORES USB, 3 PARES RADIO TRANSCEIVER, 4 ANTENAS, 5 PARES DE CONECTORES MACHO/HEMBRA, 8 CABLES Y UN CD.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017598', 'EMULADOR JTAG', 'MARCA:ATMEL,SERIAL:28012907,MODELO:AT91SAM-ICE,OBSERVACIONES:EMULADOR JTAG, INCLUYE: CABLE USB, CABLE RIBBON DE 20 PINES Y MANUAL PARA DESCARGAR SOFTWARE', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017601', 'EMULADOR JTAG', 'MARCA:ATMEL,SERIAL:28012964,MODELO:AT91SAM-ICE,OBSERVACIONES:EMULADOR JTAG, INCLUYE: CABLE USB, CABLE RIBBON DE 20 PINES Y MANUAL PARA DESCARGAR SOFTWARE', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017636', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:FREESCALE,SERIAL:XM00007333,MODELO:MCF51CN128,OBSERVACIONES:MODULO ELEVADOR, TARJETA DE DESARROLLO ELECTRONICO PARA EL MICROCONTROLADOR DE ETHERNET, INCLUYE: 2 ELEVADORES, 2 CABLES USB, UN CABLE ETHERNET, 2 TARJETAS (MODULO SERIAL Y MCF51CN) Y UN CD', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017638', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:FREESCALE,SERIAL:XM00007321,MODELO:MCF51CN128,OBSERVACIONES:MODULO ELEVADOR, TARJETA DE DESARROLLO ELECTRONICO PARA EL MICROCONTROLADOR DE ETHERNET, INCLUYE: 2 ELEVADORES, 2 CABLES USB, UN CABLE ETHERNET, 2 TARJETAS (MODULO SERIAL Y MCF51CN) Y UN CD', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017907', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:ATMEL,SERIAL:0200012322,MODELO:N/A,OBSERVACIONES:SOLUCION DE DESARROLLO EMBEBIDO CON LECTOR DE TARJETAS SD Y MMC, CONECTORES PARA USB Y JTAG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017910', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:ATMEL,SERIAL:0200012413,MODELO:N/A,OBSERVACIONES:SOLUCION DE DESARROLLO EMBEBIDO CON LECTOR DE TARJETAS SD Y MMC, CONECTORES PARA USB Y JTAG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017913', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:ATMEL,SERIAL:0200012227,MODELO:N/A,OBSERVACIONES:SOLUCION DE DESARROLLO EMBEBIDO CON LECTOR DE TARJETAS SD Y MMC, CONECTORES PARA USB Y JTAG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017914', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:ATMEL,SERIAL:0200012442,MODELO:N/A,OBSERVACIONES:SOLUCION DE DESARROLLO EMBEBIDO CON LECTOR DE TARJETAS SD Y MMC, CONECTORES PARA USB Y JTAG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017924', 'SOLUCION DE DESARROLLO - ETHERNET', 'MARCA:ATMEL,SERIAL:0200012311,MODELO:N/A,OBSERVACIONES:SOLUCION DE DESARROLLO EMBEBIDO CON LECTOR DE TARJETAS SD Y MMC, CONECTORES PARA USB Y JTAG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017958', 'SOLUCION ARDUINO', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS DE DESARROLLO PARA PROTOTIPADO RAPIDO BASADAS EN ARDUINO. COMPUESTO POR: ARDUINO ADK, UNO, 2560, WIFI, LCD SHIELD DYNADUINO 2X16, BLUETOOTH, PANTALLA TACTIL. INCLUYE: CABLES, LEDS MOTOR DC,', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921017975', 'SOLUCION ARDUINO', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS DE DESARROLLO PARA PROTOTIPADO RAPIDO BASADAS EN ARDUINO. COMPUESTO POR: ARDUINO ADK, UNO, 2560, WIFI, LCD SHIELD DYNADUINO 2X16, BLUETOOTH, PANTALLA TACTIL. INCLUYE: CABLES, LEDS MOTOR DC,', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018242', 'CAMARA - ROBOTICA DIGITAL', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:C?MARA PARA ROBOTICA DIGITAL CMUCAM 4, VGA RESOLUCION 640X480, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018257', 'LECTOR - RFID RADIO FREQUENCY IDENTIFICATION', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:RFID SHIELD, TARJETA DE APLICACION PARA BRINDAR COMUNICACION RFID A TARJETAS ARDUINO, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018258', 'LECTOR - RFID RADIO FREQUENCY IDENTIFICATION', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:RFID SHIELD, TARJETA DE APLICACION PARA BRINDAR COMUNICACION RFID A TARJETAS ARDUINO, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018259', 'LECTOR - RFID RADIO FREQUENCY IDENTIFICATION', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:RFID SHIELD, TARJETA DE APLICACION PARA BRINDAR COMUNICACION RFID A TARJETAS ARDUINO, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018260', 'LECTOR - RFID RADIO FREQUENCY IDENTIFICATION', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:RFID SHIELD, TARJETA DE APLICACION PARA BRINDAR COMUNICACION RFID A TARJETAS ARDUINO, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018261', 'LECTOR - RFID RADIO FREQUENCY IDENTIFICATION', 'MARCA:SEEED STUDIO,SERIAL:.,MODELO:N/A,OBSERVACIONES:RFID SHIELD, TARJETA DE APLICACION PARA BRINDAR COMUNICACION RFID A TARJETAS ARDUINO, INCLUYE MANUAL', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018408', 'SIMULADOR  - PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS', 'MARCA:.,SERIAL:17E279D,MODELO:NI ELVIS II +,OBSERVACIONES:PLATAFORMA PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS INCLUYE: BOARD DE PROTOTIPADO, (1) CABLE USB, (1) DESTORNILLADOR Y (2) CDS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018409', 'SIMULADOR  - PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS', 'MARCA:.,SERIAL:17EDC41,MODELO:NI ELVIS II +,OBSERVACIONES:PLATAFORMA PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS INCLUYE: BOARD DE PROTOTIPADO, (1) CABLE USB, (1) DESTORNILLADOR Y (2) CDS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018410', 'SIMULADOR  - PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS', 'MARCA:.,SERIAL:17E278B,MODELO:NI ELVIS II +,OBSERVACIONES:PLATAFORMA PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS INCLUYE: BOARD DE PROTOTIPADO, (1) CABLE USB, (1) DESTORNILLADOR Y (2) CDS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018411', 'SIMULADOR  - PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS', 'MARCA:.,SERIAL:17EDC93,MODELO:NI ELVIS II +,OBSERVACIONES:PLATAFORMA PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS INCLUYE: BOARD DE PROTOTIPADO, (1) CABLE USB, (1) DESTORNILLADOR Y (2) CDS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921018412', 'SIMULADOR  - PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS', 'MARCA:.,SERIAL:17E278A,MODELO:NI ELVIS II +,OBSERVACIONES:PLATAFORMA PARA INSTRUMENTACION, DISE?O Y GENERACION DE PROTOTIPOS INCLUYE: BOARD DE PROTOTIPADO, (1) CABLE USB, (1) DESTORNILLADOR Y (2) CDS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921019373', 'COMPONENTE ELECTRONICO  ', 'MARCA:LD,SERIAL:N.A,MODELO:735297,OBSERVACIONES:CONVERTIDOR UNIVERSAL 3 X 230 V', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921019442', 'COMPONENTE ELECTRONICO  ', 'MARCA:LD,SERIAL:N.A,MODELO:735122,OBSERVACIONES:UNIDAD DE CONTROL PARA CONVERTIDORES', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921019795', 'FUENTE DE PODER', 'MARCA:PEAKTECH,SERIAL:1211112669,MODELO:REF. P6145,OBSERVACIONES:FUENTE REGULADORA 2X0.30V/2X0-5A, INCLUYE MANUAL Y CABLE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020123', 'TARJETA DE DATOS', 'MARCA:BEAGLE BOARD,SERIAL:4612XM580,MODELO:N/A,OBSERVACIONES:TRAJETA MADRE 512 MB RAM LP DDR, SALIDA DE TV HDMI, SALIDA DE AUDIO STEREO, RANURA MICROSD DE 4 GB CON TARJETA MICRO SD CON ADAPTADOR PUERTOS DE ALTA VELOCIDAD USB 2.0 10/100 ETHERNET', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020183', 'MODULO DE CIRCUITOS - PROGRAMADOR', 'MARCA:FREESCALE,SERIAL:PE00116437,MODELO:REF. U-MULTILINK,OBSERVACIONES:DEPURADOR USB PE MICRO, INTERFACE DE COMUNICACION USB 2.0 ALIMENTACION POR USB INCLUYE 4 CABLES RIBBON, CABLE USB, CD APLICACIONES, 3 CD SOFTWARE DE PROGRAMACION, MANUAL Y GUIAS, GARA', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020184', 'MODULO DE CIRCUITOS - PROGRAMADOR', 'MARCA:FREESCALE,SERIAL:PE00116429,MODELO:REF. U-MULTILINK,OBSERVACIONES:DEPURADOR USB PE MICRO, INTERFACE DE COMUNICACION USB 2.0 ALIMENTACION POR USB INCLUYE 4 CABLES RIBBON, CABLE USB, CD APLICACIONES, 3 CD SOFTWARE DE PROGRAMACION, MANUAL Y GUIAS, GARA', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020683', 'TARJETA DE DATOS', 'MARCA:ATMEL,SERIAL:.,MODELO:EVK1100,OBSERVACIONES:AVR 32 BITS INCLUYE MANUFACTURA ATMEL 8-BIT Y 32 BIT AVR, NUCLEO AVR, AVR32, NUMERO DE NUCLEO AT32UC3A, CON PUERTOS ETHERNET, SENSORES, LECTRO TARJETAS SD, Y MMC CDS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020697', 'TARJETA DE DATOS', 'MARCA:ATMEL,SERIAL:.,MODELO:EVK1100,OBSERVACIONES:AVR 32 BITS INCLUYE MANUFACTURA ATMEL 8-BIT Y 32 BIT AVR, NUCLEO AVR, AVR32, NUMERO DE NUCLEO AT32UC3A, CON PUERTOS ETHERNET, SENSORES, LECTRO TARJETAS SD, Y MMC CDS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020708', 'TARJETA DE DATOS', 'MARCA:ATMEL,SERIAL:0200128955,MODELO:AVRISP-JTAGICE3,OBSERVACIONES:UN PROGRAMADOR PARA MICROS DE 8 BITS CON CD, CABLE USB. UN PROGRAMADOR PARA MICROS DE 32 BITS (S/N: 0200006213) CON 3 ADAPTADORES Y 2 CABLES PARA PROGRAMACION INCIRCUIT, CD', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020711', 'TARJETA DE DATOS', 'MARCA:ATMEL,SERIAL:0200135519,MODELO:AVRISP-JTAGICE3,OBSERVACIONES:UN PROGRAMADOR PARA MICROS DE 8 BITS CON CD, CABLE USB. UN PROGRAMADOR PARA MICROS DE 32 BITS (S/N: 0200022286) CON 3 ADAPTADORES Y 2 CABLES PARA PROGRAMACION INCIRCUIT, CD', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020779', 'TARJETA DE DATOS', 'MARCA:DIGILENT,SERIAL:D440692,MODELO:SPARTAN6,OBSERVACIONES:CON EL PROCESADOR XILINS LX45 FPGA, VMOD, PUERTOS DE ENTRADA, 2 PUEROS DE SALIDA, 2 PUERTOS USB, 20W Y CABLE USB', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020786', 'TARJETA DE DATOS', 'MARCA:DIGILENT,SERIAL:D440686,MODELO:SPARTAN6,OBSERVACIONES:CON EL PROCESADOR XILINS LX45 FPGA, VMOD, PUERTOS DE ENTRADA, 2 PUEROS DE SALIDA, 2 PUERTOS USB, 20W Y CABLE USB', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020826', 'TARJETA DE DATOS', 'MARCA:CYPRESS,SERIAL:.,MODELO:CY8CKIT-001,OBSERVACIONES:SOLUCION DE DESARROLLO PARA ARM 32 BITS, COMPUESTO POR: PSOC DEVELOPMENT BOARD, (3) MODULOS PSOC FAMILY PROCESSOR, (1) DEPURADOR, (1) CABLE USB, (1) CABLE RIBBON, (2) CDS Y ADAPTADOR.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020838', 'TARJETA DE DATOS', 'MARCA:CYPRESS,SERIAL:.,MODELO:CY8CKIT-001,OBSERVACIONES:SOLUCION DE DESARROLLO PARA ARM 32 BITS, COMPUESTO POR: PSOC DEVELOPMENT BOARD, (3) MODULOS PSOC FAMILY PROCESSOR, (1) DEPURADOR, (1) CABLE USB, (1) CABLE RIBBON, (2) CDS Y ADAPTADOR.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020890', 'MODULO DE CIRCUITOS ', 'MARCA:RABBIT,SERIAL:.,MODELO:1011147,OBSERVACIONES:PARA EL TRABAJO CON ENTRADAS Y SALIDAS CONFIGURABLES, 8 CANALES CADA UNO CON 4 PUERTOS TODOS CONFIGURABLES CON FUNCIONES DIFERENTES FRECUENCIA HASTA 40MHZ', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921020891', 'MODULO DE CIRCUITOS ', 'MARCA:RABBIT,SERIAL:.,MODELO:1011147,OBSERVACIONES:PARA EL TRABAJO CON ENTRADAS Y SALIDAS CONFIGURABLES, 8 CANALES CADA UNO CON 4 PUERTOS TODOS CONFIGURABLES CON FUNCIONES DIFERENTES FRECUENCIA HASTA 40MHZ', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021017', 'APLICACION DE DESARROLLO TOUCH SCREEN', 'MARCA:MICROCHIP,SERIAL:BUR124614019,MODELO:AC1641273,OBSERVACIONES:TARJETA DE PRUEBA PARA DISPLAY TOUCH DE 3.2\" CON TAREJTA GRAFICA DE 3.2 \" COMPATIBLE CON TARJETAS DE DESARROLLO EXPLORER 16 O CUAL?QUIER PLACA DE DESARROLLO DE PIC DE 32 BITS TARJETA GRAFI', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021024', 'APLICACION DE DESARROLLO TOUCH SCREEN', 'MARCA:MICROCHIP,SERIAL:BUR124614036,MODELO:AC1641273,OBSERVACIONES:TARJETA DE PRUEBA PARA DISPLAY TOUCH DE 3.2\" CON TAREJTA GRAFICA DE 3.2 \" COMPATIBLE CON TARJETAS DE DESARROLLO EXPLORER 16 O CUAL?QUIER PLACA DE DESARROLLO DE PIC DE 32 BITS TARJETA GRAFI', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021033', 'APLICACION DE DESARROLLO TOUCH SCREEN', 'MARCA:MICROCHIP,SERIAL:BUR124614011,MODELO:AC1641273,OBSERVACIONES:TARJETA DE PRUEBA PARA DISPLAY TOUCH DE 3.2\" CON TAREJTA GRAFICA DE 3.2 \" COMPATIBLE CON TARJETAS DE DESARROLLO EXPLORER 16 O CUAL?QUIER PLACA DE DESARROLLO DE PIC DE 32 BITS TARJETA GRAFI', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021052', 'TARJETA DE DATOS', 'MARCA:MICROCHIPS,SERIAL:BUR123922278,MODELO:DM240001,OBSERVACIONES:TARJETA DE DESARROLLO PARA PIC 24 DSPIC 33 TARJETA DE DESARROLLO PARA PIC DE 16 BITS PIC 24 Y DSPI33 TARJETA DE ALTA EFICIENCIA PARA EVALUAR LAS CARACTERISTICAS DE LAS FAMILIAS DE MICROCON', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021077', 'TARJETA DE DATOS', 'MARCA:MICROCHIPS,SERIAL:BUR123922274,MODELO:DM240001,OBSERVACIONES:TARJETA DE DESARROLLO PARA PIC 24 DSPIC 33 TARJETA DE DESARROLLO PARA PIC DE 16 BITS PIC 24 Y DSPI33 TARJETA DE ALTA EFICIENCIA PARA EVALUAR LAS CARACTERISTICAS DE LAS FAMILIAS DE MICROCON', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021445', 'SOLUCION DE DESARROLLO', 'MARCA:FREESCALE,SERIAL:RU000078UK,MODELO:DEMO JM,OBSERVACIONES:SISTEMA DE DESARROLLO PARA EVALUAR DISE?AR Y DEPURAR PROYECTOS CON LOS MICROS  MC9S08JM60 INCLUYE: 2 MICROS INTERCAMBIABLES, JUEGO DE CONECTORES USB, CABLE USB, SOFTWARE EN USB, CD Y MANUAL.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021446', 'SOLUCION DE DESARROLLO', 'MARCA:FREESCALE,SERIAL:RU000078UL,MODELO:DEMO JM,OBSERVACIONES:SISTEMA DE DESARROLLO PARA EVALUAR DISE?AR Y DEPURAR PROYECTOS CON LOS MICROS  MC9S08JM60 INCLUYE: 2 MICROS INTERCAMBIABLES, JUEGO DE CONECTORES USB, CABLE USB, SOFTWARE EN USB, CD Y MANUAL.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021510', 'SOLUCION DE DESARROLLO', 'MARCA:FREESCALE,SERIAL:XM00007327,MODELO:TOWER FREESCALE,OBSERVACIONES:TARJETA DE DESARROLLO PARA EVALUAR PROTOTIPADO BASADO EN FREESCALE, TORRE COMPUESTA POR: 2 TARJETAS, 2 PANELES ELEVADORES, INCLUYE 2 CABLES USB, 1 CABLE DE RED, 1 CD, ESTUCHES', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021511', 'SOLUCION DE DESARROLLO', 'MARCA:FREESCALE,SERIAL:XM00001014,MODELO:TOWER FREESCALE,OBSERVACIONES:TARJETA DE DESARROLLO PARA EVALUAR PROTOTIPADO BASADO EN FREESCALE, TORRE COMPUESTA POR: 2 TARJETAS, 2 PANELES ELEVADORES, INCLUYE 2 CABLES USB, 1 CABLE DE RED, 1 CD, ESTUCHES', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921021557', 'EQUIPO DE REFRIGERACION ', 'MARCA:N/A,SERIAL:BU62128088930232,MODELO:N/A,OBSERVACIONES:EQUIPO DE REFRIGERACION O MINIBAR PARA EL ALMACENAMIENTO DE LOS QUIMICOS Y LA PASTA DE SOLDADURA DE MARCA RECONOCIDA, ALIMENTACION DE 110/120 V 50/60 HZ', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921030179', 'MODULADOR  ', 'MARCA:N/A,SERIAL:130634480001,MODELO:N/A,OBSERVACIONES:MODULADOR DVB-T DVB-T2 DE CATEGORIA BROADCAST MFN/SFN INCLUYE CABLE DE PODER, TORNILLOS Y SUJETADORES, CONVERSOR VMC-A FUSIBLE DE RESPUESTO, GUIA DE CONFIGURACION DE DIRECCION IP', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921030185', 'MODULADOR ', 'MARCA:N/A,SERIAL:140747140011,MODELO:N/A,OBSERVACIONES:MODULADOR DT 511 ENCODER DVB H264 PROMAX ENTRADA HDMI Y TS ASI', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921030191', 'SOPORTE RACK', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTE PARA RACK INCLUYE 6 CARATULAS, CABLE COAXIAL, CABLE DHMI, CABLE DE PODER, CONJUNTO DE TORNILLOS Y ROTULOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('921030197', 'ADAPTADOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ADAPTADOR DE ALIMENTACION PARA MODULOS DT-511, DT- 610 Y DT-62', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214131186', 'MODULO DE CIRCUITOS ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MODULO DE TALADRADO, COMPRENDE UNA MAQUINA DE TALADRAR FIJADA A UN EJE LINEAL ACCIONADA POR UN MOTOR DC.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137020', 'CONTROLADOR LOGICO PROGRAMABLE', 'MARCA:BOSCH,SERIAL:.,MODELO:L20PLC TRAINER,OBSERVACIONES:PLC PARA CONTROL PROPORCIONAL REFERENCIA R911306455 CON LICENCIA SW L-IW ORKS-XLC-12VRS-D0-ENG*M25', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137021', 'CONTROLADOR LOGICO PROGRAMABLE  ', 'MARCA:BOSCH,SERIAL:.,MODELO:L20PLC TRAINER,OBSERVACIONES:PLC PARA CONTROL PROPORCIONAL REFERENCIA R911306455 CON LICENCIA SW L-IW ORKS-XLC-12VRS-D0-ENG*M25', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137431', 'ESTACION DE TRABAJO CON SISTEMA HIDRAULICO BILATERAL', 'MARCA:BOSCH,SERIAL:.,MODELO:REF:R961009456,OBSERVACIONES:ESTACION DE TRABAJO WS290 SISTEMA HIDRUALICO 230V/60HZ COMPUESTO: 1 GRUPO CON BOMBA DOBLE LS,  1 CARGA ROTATIVA, INCLUYE: 4 LLAVES DOBLES, 3 DESTORNILLADORS 4 LLAVES ALLEN, 1 MULTIMETRO Y 5 MANUALES', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137432', 'ESTACION DE TRABAJO CON SISTEMA HIDRAULICO BILATERAL', 'MARCA:BOSCH,SERIAL:.,MODELO:REF:R961009456,OBSERVACIONES:ESTACION DE TRABAJO WS290 SISTEMA HIDRUALICO 230V/60HZ COMPUESTO: 1 GRUPO CON BOMBA DOBLE LS,  1 CARGA ROTATIVA, INCLUYE: 4 LLAVES DOBLES, 3 DESTORNILLADORS 4 LLAVES ALLEN, 1 MULTIMETRO Y 5 MANUALES', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137443', 'CILINDRO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961009526,OBSERVACIONES:CILINDRO DIFERENCIAL CD70F25/16-200 CON CARTER PROTECTOR IT 2,1,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137444', 'CILINDRO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961009526,OBSERVACIONES:CILINDRO DIFERENCIAL CD70F25/16-200 CON CARTER PROTECTOR IT 2,1,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137455', 'MOTOR ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961008748,OBSERVACIONES:MOTOR PLANETARIO IT 2,1,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137456', 'MOTOR  ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961008748,OBSERVACIONES:MOTOR PLANETARIO IT 2,1,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137467', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002552,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WMM6C5X IT 2,1,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137468', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002552,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WMM6C5X IT 2,1,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137479', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002550,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6G5X IT 2,1,4.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137480', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002550,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6G5X IT 2,1,4.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137491', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002510,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6J5X IT 2,1,5.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137492', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002510,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6J5X IT 2,1,5.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137503', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002551,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6E5X/ IT 2,1,6.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137504', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002551,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WMM6E5X/ IT 2,1,6.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137523', 'VALVULA LIMITADORA DE PRESION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002520,OBSERVACIONES:VALVULA LIMITADORA DE PRESION DBDH6G1X/ IT 2,1,7.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137524', 'VALVULA LIMITADORA DE PRESION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002520,OBSERVACIONES:VALVULA LIMITADORA DE PRESION DBDH6G1X/ IT 2,1,7.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137525', 'VALVULA LIMITADORA DE PRESION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002520,OBSERVACIONES:VALVULA LIMITADORA DE PRESION DBDH6G1X/ IT 2,1,7.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137526', 'VALVULA LIMITADORA DE PRESION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002520,OBSERVACIONES:VALVULA LIMITADORA DE PRESION DBDH6G1X/ IT 2,1,7.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137539', 'VALVULA  REDUCTORA DE PRESION DE MANDO HIDRAULICO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002545,OBSERVACIONES:VALVULA REDUCTORA DE PRESION CON MANDO HIDRAULICO PREVIO DB6K1-4X/ IT 2,1,8.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137540', 'VALVULA  REDUCTORA DE PRESION DE MANDO HIDRAULICO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002545,OBSERVACIONES:VALVULA REDUCTORA DE PRESION CON MANDO HIDRAULICO PREVIO DB6K1-4X/ IT 2,1,8.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137551', 'VALVULA  REDUCTORA DE PRESION DE MANDO DIRECTO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002544,OBSERVACIONES:VALVULA REDUCTORA DE PRESION DE MANDO DIRECTO DR6DP1-5X/ IT 2,1,9.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137552', 'VALVULA REDUCTORA DE PRESION DE MANDO DIRECTO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002544,OBSERVACIONES:VALVULA REDUCTORA DE PRESION DE MANDO DIRECTO DR6DP1-5X/ IT 2,1,9.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137563', 'VALVULA REGULADORA  DEL CAUDAL', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002546,OBSERVACIONES:VALVULA REGULADORA  DEL CAUDAL DE 2 VIAS 2FRM6B36-3X/ IT 2,1,10.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137564', 'VALVULA REGULADORA  DEL CAUDAL', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002546,OBSERVACIONES:VALVULA REGULADORA  DEL CAUDAL DE 2 VIAS 2FRM6B36-3X/ IT 2,1,10.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137575', 'VALVULA ESTRANGULADORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002539,OBSERVACIONES:VALVULA DE ESTRANGULACION DV06-1-1X/V IT 2,1,11.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137576', 'VALVULA ESTRANGULADORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002539,OBSERVACIONES:VALVULA DE ESTRANGULACION DV06-1-1X/V IT 2,1,11.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137587', 'VALVULA ESTRANGULADORA DE RETENCION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002495,OBSERVACIONES:VALVULA DE ESTRANGULACION DE RETENCION DRV06-1-1X/V IT 2,1,12.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137588', 'VALVULA ESTRANGULADORA DE RETENCION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002495,OBSERVACIONES:VALVULA DE ESTRANGULACION DE RETENCION DRV06-1-1X/V IT 2,1,12.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137599', 'VALVULA  DE RETENCION ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002489,OBSERVACIONES:VALVULA DE RETENCION S6A1.X IT 2,1,13.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137600', 'VALVULA  DE RETENCION ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002489,OBSERVACIONES:VALVULA DE RETENCION S6A1.X IT 2,1,13.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137611', 'VALVULA  DE RETENCION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002513,OBSERVACIONES:VALVULA DE RETENCION SV6PB1-6X/ DESBLOQUEABLE HIDRAULICAMENTE IT 2,1,14.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137612', 'VALVULA DE RETENCION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002513,OBSERVACIONES:VALVULA DE RETENCION SV6PB1-6X/ DESBLOQUEABLE HIDRAULICAMENTE IT 2,1,14.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137623', 'ACUMULADOR GRUPO CONSTRUCTIVO DE ALMACENAMIENTO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002503,OBSERVACIONES:ACUMULADOR GRUPO CONSTRUCTIVO DE ALMACENAMIENTO IT 2,1,15.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137624', 'ACUMULADOR GRUPO CONSTRUCTIVO DE ALMACENAMIENTO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002503,OBSERVACIONES:ACUMULADOR GRUPO CONSTRUCTIVO DE ALMACENAMIENTO IT 2,1,15.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137651', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137652', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137653', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137654', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137655', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137656', 'DISTRIBUIDOR HIDRAULICO DE 4 PASOS ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002485,OBSERVACIONES:DISTRIBUIDOR HIDRAULICO DE 4 PASOS IT 2,1,16.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137671', 'VALVULA DE CIERRE ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002491,OBSERVACIONES:VALVULA DE CIERRE IT 2,1,17.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137672', 'VALVULA DE CIERRE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002491,OBSERVACIONES:VALVULA DE CIERRE IT 2,1,17.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137715', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137716', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137717', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137718', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137719', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137720', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137721', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137722', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,18.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137787', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137788', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137789', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137790', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137791', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137792', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137793', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137794', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137795', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137796', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137797', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137798', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137799', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137800', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137801', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137802', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002474,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 630MM IT 2,1,19.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137851', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137852', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137853', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137854', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137855', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137856', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137857', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137858', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961004330,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1000 MM CON VALVULERIA DE 90 GRADOS Y CONEXI?N MINIMESS IT 2,1,20.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137883', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002482,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1500 MM CON CONEXI?N MINIMESS IT 2,1,21.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137884', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002482,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1500 MM CON CONEXI?N MINIMESS IT 2,1,21.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137885', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002482,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1500 MM CON CONEXI?N MINIMESS IT 2,1,21.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214137886', 'MANGUERA CONDUCTO DE TUBO FLEXIBLE', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002482,OBSERVACIONES:MANGUERA CONDUCTO DE TUBO FLEXIBLE 1500 MM CON CONEXI?N MINIMESS IT 2,1,21.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138191', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,24.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138192', 'MANOMETRO CON TUBO FLEXIBLE DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002715,OBSERVACIONES:MANOMETRO 0 HASTA 100 BAR CON TUBO FLEXIBLE DE MEDICION IT 2,1,24.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138219', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002547,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WE6C6X/ IT 2,2,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138220', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002547,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WE6C6X/ IT 2,2,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138221', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002547,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WE6C6X/ IT 2,2,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138222', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002547,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/2 4WE6C6X/ IT 2,2,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138235', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002548,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6G6X/ IT 2,2,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138236', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002548,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6G6X/ IT 2,2,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138247', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002554,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6J6X/ IT 2,2,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138248', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002554,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6J6X/ IT 2,2,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138259', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002549,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6E6X/ IT 2,2,4.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138260', 'VALVULA DISTRIBUIDORA', 'MARCA:BOSCH,SERIAL:.,MODELO:R961002549,OBSERVACIONES:VALVULA DISTRIBUIDORA 4/3 4WE6E6X/ IT 2,2,4.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138271', 'MODULO ELECTRICO ', 'MARCA:BOSCH,SERIAL:.,MODELO:R901386160,OBSERVACIONES:CONJUNTO DE EQUIPOS SISTEMA ELECTRICO PARA WS290, COMPUESTO: 2 MODULOS 19\", 1PLACA ADAPTADORA, 2 INTERRUPTORES DE PRESION,  2 DE PROXIMIDAD, 3 CABLES LED, 1 MANGUITO EXPANSION Y 1 MAZO CABLES IT 2,3.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138272', 'MODULO ELECTRICO ', 'MARCA:BOSCH,SERIAL:.,MODELO:R901386160,OBSERVACIONES:CONJUNTO DE EQUIPOS SISTEMA ELECTRICO PARA WS290, COMPUESTO: 2 MODULOS 19\", 1PLACA ADAPTADORA, 2 INTERRUPTORES DE PRESION,  2 DE PROXIMIDAD, 3 CABLES LED, 1 MANGUITO EXPANSION Y 1 MAZO CABLES IT 2,3.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138283', 'CILINDRO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003495,OBSERVACIONES:CILINDRO DIFERENCIAL CD70F25/16-400 CON CARTER PROTECTOR IT 3,1,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138284', 'CILINDRO', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003495,OBSERVACIONES:CILINDRO DIFERENCIAL CD70F25/16-400 CON CARTER PROTECTOR IT 3,1,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138295', 'VALVULA DISTRIBUIDORA PROPORCIONAL', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003533,OBSERVACIONES:VALVULA DISTRIBUIDORA PROPORCIONAL 4/3 4WREE6E08-2X/ CON ELEC. INT. Y SIM. DE CARGA  IT 3,1,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138296', 'VALVULA DISTRIBUIDORA PROPORCIONAL', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003533,OBSERVACIONES:VALVULA DISTRIBUIDORA PROPORCIONAL 4/3 4WREE6E08-2X/ CON ELEC. INT. Y SIM. DE CARGA  IT 3,1,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138307', 'INTERRUPTOR  ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003924,OBSERVACIONES:INTERRUPTOR LIMITADOR DE LA PRESION PROP DBEE6-1X/50 IT 3,1,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138308', 'INTERRUPTOR  ', 'MARCA:BOSCH,SERIAL:.,MODELO:R961003924,OBSERVACIONES:INTERRUPTOR LIMITADOR DE LA PRESION PROP DBEE6-1X/50 IT 3,1,3.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138315', 'BASE CONJUNTO DE EQUIPOS DE MEDICION', 'MARCA:BOSCH,SERIAL:.,MODELO:R961009563,OBSERVACIONES:BASE CONJUNTO DE EQUIPOS DE MEDICION, COMPUESTO POR: 1 CONTADOR DE REVOLUCIONES OPTICO, 1 MANOMETRO, 1 CRONOMETRO DIGITAL, MALETIN  (LBOXX136) IT 4,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138318', 'BASE CONJUNTO DE EQUIPOS DE MEDICION', 'MARCA:BOSCH,SERIAL:1297,MODELO:R913002273,OBSERVACIONES:CONJUNTO DE EQUIPOS DE MEDICION 3020P/P-10-10, INCLUYE: CABLE FUENTE ALIMENTACION Y CONEXIONES DE MEDICION, SOFTWARE Y 1 MANGUITO EXPANSION R961002927 IT 4,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138323', 'CAUDALIMETRO  CON SENSOR DE FLUJO ', 'MARCA:BOSCH,SERIAL:29721,MODELO:R961002508,OBSERVACIONES:CAUDALIMETRO TS-HC-GFM 3843-03-S-3 SENSOR DE FLUJO VOLUMETRICO DE RUEDA DENTADA IT 4,3,1.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138333', 'CABLE', 'MARCA:BOSCH,SERIAL:.,MODELO:N/A,OBSERVACIONES:CABLE DE MEDICION PARA ISDS IT 4,3,2.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9214138339', 'DISPOSITIVO DE LLENADO', 'MARCA:BOSCH,SERIAL:.,MODELO:0138103006,OBSERVACIONES:DISPOSITIVO LLENADO/COMPROB FUER MEMBRANSPEICHER  FIL AND TESTTING DEVICE FOR HYDRAULIC ACCUMULATORS INCLUYE: MALETIN RIGIDO IT 4,4.CONVENIO DERIV 004/2015', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010001', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WS8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92191010002', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WRGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010004', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WS9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010005', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WP8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010006', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K3FZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010007', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXX7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010009', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WV9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010011', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JWCZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010012', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXYHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010013', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JYBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010014', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JP8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010015', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JWGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010017', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K38Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010020', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JXBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010021', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6JNGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010023', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K4FZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010029', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PLC de control siemens interfaz profibus, profinet IO RT/IRT, profinet IO RT, memoria trabajo 26MB, tiempo para procesamiento operaciones de bits 1ns, tecnologia de control integrada, diagnostico y we', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010030', 'SENSOR  POTENCIA N.A.', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Sensor visi?n universal SBSC-U-AF-R2B sensor universal monocrom?tico con rosca de montura C, 1.3 megapixeles de resoluci?n, interfaz ethernet RS232 y Profinet para amplias tareas planteadas, como cont', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010031', 'CAMARA DE SEGURIDAD  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Cabina de seguridad, esta dise?ada para estaciones MPS, con una base interior de 700*700mm los laterales poseen aperturas con cierre para conectar m?s estaciones MPS, la puerta de conexi?n est? equipa', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010032', 'BANDA TRANSPORTADORA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Estaci?n de embalaje, totalmente autom?tico de piezas, cinta transportadora lleva el objeto a la posici?n de recogida, modulo manipulaci?n 2 ejes, mediante un motor paso a pasoy un cilindro accionado', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010033', 'CHASIS  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Chasis rodante MPS 700*350, dimensiones: (AI= incl ruedas hasta el lado superior del chasis * An * Pr) (750*350*700mm), Orificios en las paredes laterales facilitan tendido ordenado de cables, placa d', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010034', 'MEDIDOR ELECTRICO  VOLTAJE N.A.', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Edutrainer universal versiones MPS, soporte modulos A4 con SIMATIC S7-1500, Mem trabajo 1MB programas, 5 MB datos, Tarjeta memoria incluida * interfaz 1, Profinet IRT con 2 Port Switch, interfaz2, eth', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010035', 'EQUIPO PARA LABORATORIO DE NETLAB    ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Kit netlab twing package, manual, configuraci?n de inicio, soluciones cables cargables, rastros paquetes capturados, almacen de claves criptograficas, certificados digitales, juego de cables ethernet', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010036', 'EQUIPO PARA LABORATORIO DE NETLAB    ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Kit netlab remote access package, manual, configuraci?n de inicio, soluciones cables cargables, rastros paquetes capturados, almacen de claves criptograficas, certificados digitales, juego de cables e', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010037', 'HERRAMIENTA DE MEDICION  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Sistema medici?n energ?a con software de evaluaci?n, soporte para modulos 4A universal edutrainer, medidor el?ctrico potencia PAC3200, medici?n 1 fase corriente, tensi?n potencia efectiva, reactiva y', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010102', 'CONJUNTO DE EQUIPOS HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS PARA WS200/290 HIDRAULICA DE COMMUTACION - ACCIONAMIENTO MANUAL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010103', 'CONJUNTO DE EQUIPOS ADICIONAL HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL PARA WS 200/290 DE HIDRAULICA DE COMMUTACION - ACCIONAMIENTO MANUAL CONFORME A HIDRAULICA DE COMMUTACION - ACCIONAMIENTO (CONFORME A BIBB - H)', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010104', 'CONJUNTO DE EQUIPOS ADICIONAL HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL PARA WS 200/290 DE HIDRAULICA DE COMMUTACION - ACCIONAMIENTO MANUAL CONFORME A HIDRAULICA DE COMMUTACION - ACCIONAMIENTO (CONFORME A BIBB - H)', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010105', 'CONJUNTO DE EQUIPOS SISTEMA ELECTROHIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS SISTEMA ELECTRICO PARA WS 290, HIDRAULICA DE COMMUTACION - ACCIONAMIENTO ELECTRICO (CONFORME A BIBB A - H), SIN MODULO DE E/S', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010106', 'CONJUNTO DE EQUIPOS SISTEMA ELECTROHIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS SISTEMA ELECTRICO PARA WS 290, HIDRAULICA DE COMMUTACION - ACCIONAMIENTO ELECTRICO (CONFORME A BIBB A - H), SIN MODULO DE E/S', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010107', 'CONJUNTO DE EQUIPOS SISTEMA HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS PARA WS200/290 HIDRAULICA DE CONMUTACION - BUSQUEDA DE FALLOS, ACCIONAMIENTO ELECTRICO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010108', 'CONJUNTO DE EQUIPOS SISTEMA HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS PARA WS200/290 HIDRAULICA DE CONMUTACION - BUSQUEDA DE FALLOS, ACCIONAMIENTO ELECTRICO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010109', 'CONJUNTO DE EQUIPOS ADICIONAL HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL PARA WS 290 DE HIDRAULICA DE COMMUTACION - ACCIONAMEINTO ELECTRICO (BIBB A-H) CONFORME TECNICA DE VALVULAS - HIDRAULICA PROPORCIONAL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010110', 'CONJUNTO DE EQUIPOS ADICIONAL HIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL PARA WS 290 DE HIDRAULICA DE COMMUTACION - ACCIONAMEINTO ELECTRICO (BIBB A-H) CONFORME TECNICA DE VALVULAS - HIDRAULICA PROPORCIONAL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010111', 'CONJUNTO DE EQUIPOS ADICIONAL ELECTROHIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL SISTEMA ELECTRICO PARA WS290 DE HIDRAULICA DE COMMUTACION - ACCIONAMIENTO ELECTRICO (BIBB A-H) CONFORME A TECNICA DE VALVULAS CONTINUAS - HIDRAULICA PROPORCIONAL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010112', 'CONJUNTO DE EQUIPOS ADICIONAL ELECTROHIDRAULICA', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CONJUNTO DE EQUIPOS ADICIONAL SISTEMA ELECTRICO PARA WS290 DE HIDRAULICA DE COMMUTACION - ACCIONAMIENTO ELECTRICO (BIBB A-H) CONFORME A TECNICA DE VALVULAS CONTINUAS - HIDRAULICA PROPORCIONAL', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010113', 'UNIDAD DE MANEJO DE 19IN', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MANEJO DE 19IN - VARIANTE - MODULO E/S. APARATO DE SERVICIO TS-EC-E-SVAI', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010114', 'UNIDAD DE MANEJO DE 19IN', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE MANEJO DE 19IN - VARIANTE - MODULO E/S. APARATO DE SERVICIO TS-EC-E-SVAI', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010115', 'UNIDAD DE ENTRADA Y SALIDA PARA AUTOMATION STUDIO', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE ENTRADA Y SALIDA PARA AUTOMATION STUDIO, COMPLETA CON CARCASA, SANP-IN, CABLE DE CONEXI?N USB', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010116', 'UNIDAD DE ENTRADA Y SALIDA PARA AUTOMATION STUDIO', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:UNIDAD DE ENTRADA Y SALIDA PARA AUTOMATION STUDIO, COMPLETA CON CARCASA, SANP-IN, CABLE DE CONEXI?N USB', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010117', 'MIRILLA TS-HC-120BAR-178X5', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MIRILLA TS-HC-120BAR-178X5', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010118', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELEMENTOS DE COMMUTACION, VARIANTE DE 19 IN  - 1 INTERRUPTOR + 2 PULSADORES, 3 CONTACTOS NORMALMENTE ABIERTOS, 3 CONTACTOS NORMALMENTE CERRADOS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010119', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ELEMENTOS DE COMMUTACION, VARIANTE DE 19 IN  - 1 INTERRUPTOR + 2 PULSADORES, 3 CONTACTOS NORMALMENTE ABIERTOS, 3 CONTACTOS NORMALMENTE CERRADOS', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010120', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE, VARIANTE DE 19 IN, 4 CONTACTOS DE COMMUTACION TS-EC-EREL-NN-W4-NN', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010121', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE, VARIANTE DE 19 IN, 4 CONTACTOS DE COMMUTACION TS-EC-EREL-NN-W4-NN', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010122', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE, VARIANTE DE 19 IN, 4 CONTACTOS DE COMMUTACION TS-EC-EREL-NN-W4-NN', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010123', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE, VARIANTE DE 19 IN, 4 CONTACTOS DE COMMUTACION TS-EC-EREL-NN-W4-NN', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010124', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE VARIANTE DE 19 IN, CON RETARDO DE CONEXI?N 1 CONTACTO NORMALMENTE ABIERTO, 1 CONTACTO NORMALMENTE CERRADO TSEC-E-RAN-NN-S1O1', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010125', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE VARIANTE DE 19 IN, CON RETARDO DE CONEXI?N 1 CONTACTO NORMALMENTE ABIERTO, 1 CONTACTO NORMALMENTE CERRADO TSEC-E-RAN-NN-S1O2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010126', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE VARIANTE DE 19 IN, CON RETARDO DE CONEXI?N 1 CONTACTO NORMALMENTE ABIERTO, 1 CONTACTO NORMALMENTE CERRADO TSEC-E-RAN-NN-S1O1', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010127', 'SISTEMA ELECTROHIDRAULICA ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RELE VARIANTE DE 19 IN, CON RETARDO DE CONEXI?N 1 CONTACTO NORMALMENTE ABIERTO, 1 CONTACTO NORMALMENTE CERRADO TSEC-E-RAN-NN-S1O2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010128', 'VALVULA DE ESTRANGULACION Y ANTIRETORNO ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VALVULA DE ESTRANGULACION Y ANTIRETORNO TS-HC-DRV06-1-1X/V', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010129', 'VALVULA DE ESTRANGULACION Y ANTIRETORNO ', 'MARCA:REXROTH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:VALVULA DE ESTRANGULACION Y ANTIRETORNO TS-HC-DRV06-1-1X/V', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010149', 'COMPUTADOR PORTATIL ', 'MARCA:DELL,SERIAL:4WGZH13,MODELO:N/A,OBSERVACIONES:Torre Mesa', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010158', 'MONITOR   ', 'MARCA:LG,SERIAL:105MXFV5J795,MODELO:65UHF5F,OBSERVACIONES:TELEVISOR CON WEBOS 4.0 QUAD CORE SOC PORTRAIT LANDSCAPE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010159', 'MONITOR   ', 'MARCA:LG,SERIAL:105MXXQ5J794,MODELO:65UHF5F,OBSERVACIONES:TELEVISOR CON WEBOS 4.0 QUAD CORE SOC PORTRAIT LANDSCAPE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010160', 'MONITOR   ', 'MARCA:LG,SERIAL:105MXVW5J727,MODELO:65UHF5F,OBSERVACIONES:TELEVISOR CON WEBOS 4.0 QUAD CORE SOC PORTRAIT LANDSCAPE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010161', 'MONITOR   ', 'MARCA:LG,SERIAL:105MXHB5J729,MODELO:65UHF5F,OBSERVACIONES:TELEVISOR CON WEBOS 4.0 QUAD CORE SOC PORTRAIT LANDSCAPE', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010162', 'MONITOR   ', 'MARCA:LG,SERIAL:105MXYG5J730,MODELO:65UHF5F,OBSERVACIONES:TELEVISOR CON WEBOS 4.0 QUAD CORE SOC PORTRAIT LANDSCAPE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010357', 'MESA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Mesa abatible de 120 cm de ancho, fondo 60 cm alto 70cm, con ruedas giratorias con freno, con regleta de conexi?n de 4 m?dulos.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191010372', 'MONITOR   ', 'MARCA:HUAWEI,SERIAL:2102313HLNRHMC000406,MODELO:IDEAHUB-PRO-65-01-02313HLN,OBSERVACIONES:Monitor de 65 pulgadas con pantalla t?ctil por infrarrojos, C?mara HD integrada, micr?fono y altavoz integrado, con 1 soporte rodante, con computador integrado OPS I5', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108180', 'INSUMOS ELECTRICOS  - ANALIZADOR DE FLUJO DE GASES', 'MARCA:VT650,SERIAL:4282011,MODELO:Analizador de Flujo de Gases Serie 4282011,OBSERVACIONES:N/A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108181', 'ANALIZADOR  DE SEGURIDAD ELECTRICA', 'MARCA:ESA612,SERIAL:4258004,MODELO:Analizador de seguridad el?ctrica Us 115V 20,OBSERVACIONES:N/A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108240', 'FRESA FRESA PLANA', 'MARCA:N/A,SERIAL:N/A,MODELO:SUPERF-UT-AL3 ACABADO BRILLANTE,OBSERVACIONES:FRESA PUNTA PLANA ? 12MM 3 CORTES EN METAL DURO CON RECUBRIMIENTO SUPERF-UT-AL3 ACABADO BRILLANTE, DUREZA=  8.000 Hv TAMA?O DE GRANO DE W= 0.7 UM CONTENIDO DE COBALTO= 8% LC=36MM LT', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108241', 'FRESA FRESA PLANA', 'MARCA:N/A,SERIAL:N/A,MODELO:SUPERF-UT-AL3 ACABADO BRILLANTE,OBSERVACIONES:FRESA PUNTA PLANA ? 12MM 3 CORTES EN METAL DURO CON RECUBRIMIENTO SUPERF-UT-AL3 ACABADO BRILLANTE, DUREZA=  8.000 Hv TAMA?O DE GRANO DE W= 0.7 UM CONTENIDO DE COBALTO= 8% LC=36MM LT', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108242', 'FRESA FRESA PLANA', 'MARCA:N/A,SERIAL:N/A,MODELO:SUPERF-UT-AL3 ACABADO BRILLANTE,OBSERVACIONES:FRESA PUNTA PLANA ? 12MM 3 CORTES EN METAL DURO CON RECUBRIMIENTO SUPERF-UT-AL3 ACABADO BRILLANTE, DUREZA=  8.000 Hv TAMA?O DE GRANO DE W= 0.7 UM CONTENIDO DE COBALTO= 8% LC=36MM LT', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108243', 'FRESA FRESA PLANA', 'MARCA:N/A,SERIAL:N/A,MODELO:SUPERF-UT-AL3 ACABADO BRILLANTE,OBSERVACIONES:FRESA PUNTA PLANA ? 12MM 3 CORTES EN METAL DURO CON RECUBRIMIENTO SUPERF-UT-AL3 ACABADO BRILLANTE, DUREZA=  8.000 Hv TAMA?O DE GRANO DE W= 0.7 UM CONTENIDO DE COBALTO= 8% LC=36MM LT', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108244', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160404 ROMPEVIRUTA M3,OBSERVACIONES:INSERTO VNMG160404 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108245', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160404 ROMPEVIRUTA M3,OBSERVACIONES:INSERTO VNMG160404 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108246', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160404 ROMPEVIRUTA M3,OBSERVACIONES:INSERTO VNMG160404 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108247', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160404 ROMPEVIRUTA M3,OBSERVACIONES:INSERTO VNMG160404 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108248', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160408 ROMPEVIRUTA M3,,OBSERVACIONES:INSERTO VNMG160408 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108249', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160408 ROMPEVIRUTA M3,,OBSERVACIONES:INSERTO VNMG160408 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108250', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160408 ROMPEVIRUTA M3,,OBSERVACIONES:INSERTO VNMG160408 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108251', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160408 ROMPEVIRUTA M3,,OBSERVACIONES:INSERTO VNMG160408 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108252', 'FRESA DE INSERTO', 'MARCA:N/A,SERIAL:N/A,MODELO:VNMG160408 ROMPEVIRUTA M3,,OBSERVACIONES:INSERTO VNMG160408 ROMPEVIRUTA M3, RECUBRIMIENTO AL CROMO= TP3501', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108264', 'AIRE ACONDICIONADO  MINI SPLIT', 'MARCA:Blueline,SERIAL:tipo Minisplit 2TR,MODELO:Minisplit2TR,OBSERVACIONES:sistema de aire acondicionado tipo minisplit', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108582', 'SIMULADOR DE SIGNOS VITALES CON DEDO ?PTICO - EQUIPO', 'MARCA:Fluke,SERIAL: 4509011,MODELO:Fluke BPPS608,OBSERVACIONES:SIMULADOR DE SIGNOS VITALES CON DEDO ?PTICO maleta negra con todo el equipo', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108597', 'AUTOCLAVE   ', 'MARCA:SISTEMA DE VALIDACION DE AUTOCLAVES,SERIAL:-Rangon de medici?n: -40? C  a  140?,MODELO:-Rangon de medici?n: -40? C  a  140?,OBSERVACIONES:El equipo debe contar un  (1) a?o garant?a despu?s de la fecha de instalado. Dos visitas de mantenimiento preve', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108605', 'AGITADOR ORBITAL', 'MARCA:Agitador Orbital,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108606', 'ECOGRAFO', 'MARCA:ecografo sonoescape,SERIAL:n,MODELO:n,OBSERVACIONES:n', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108607', 'BISTURI   ', 'MARCA:Electrobisturi LED,SERIAL:SPA Surtron 300,MODELO:N/A,OBSERVACIONES:Electrobisturi LED SPA Surtron 300', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108608', 'LAMPARA DE CALOR RADIANTE', 'MARCA:lampara radiante,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Lamapara de calor radiante', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108609', 'EQUIPO DE OXIGENOTERAPIA   ', 'MARCA:maquina de anestesia,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:maquina de anestesia walo', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108610', 'MONITOR MULTIPARAMETROS - ENFERMERIA   ', 'MARCA:Monitor multiparametros,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Monitor multiparametros', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108611', 'VENTILADOR   ', 'MARCA:Ventilador Event,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:ventilador Event', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108612', 'AUTOREFRACTOMETRO', 'MARCA:Autorefractometro,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Autorefractometro', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108613', 'FOROPTER MANUAL', 'MARCA:Foropter manual,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Foropter manual', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108614', 'LAMPARA  DE ENDIDURA', 'MARCA:Lampara de Hendidura,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Lampara de Hendidura', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108615', 'MICROSCOPIO   ', 'MARCA:Autolensometro,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Autolensometro', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108616', 'MICROSCOPIO   ', 'MARCA:Lensometro Manual,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Lensometro Manual', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108617', 'EQUIPO DE EXPLORACION DE ORGANOS DE LOS SENTIDOS   ', 'MARCA:Equipo de Organos,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:equipo de organos', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108618', 'COLECTOR DE DATOS   ', 'MARCA:Tonometro,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Tonometro', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108619', 'UNIDAD DE REFRACCION    ', 'MARCA:Unidad de refraccion,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Unidad de refraccion', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108620', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108621', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108622', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108623', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108624', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108625', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108626', 'OSCILOSCOPIO', 'MARCA:Unitec,SERIAL:0109,MODELO:osciloscopio digital ancho de banda 100MHZ tasa de muestreo minima 250MS/s,OBSERVACIONES:sensibilidad vertical 2mV/div - 10/div', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108661', 'ARCHIVADOR', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108663', 'ARCHIVADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108668', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108669', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108670', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108671', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108672', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108674', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108675', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108707', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108708', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108712', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108713', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108714', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108716', 'MODULO DE OFICINA METALICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108746', 'ARCHIVADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108753', 'ARCHIVADOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108807', 'PAPELOGRAFO CON RODACHINES EN ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108808', 'PAPELOGRAFO CON RODACHINES EN ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108809', 'PAPELOGRAFO CON RODACHINES EN ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108810', 'PAPELOGRAFO CON RODACHINES EN ACRILICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108811', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108813', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108814', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108815', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108816', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108817', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108818', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108819', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108820', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108821', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108822', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108823', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108824', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108825', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108826', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108827', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108828', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108829', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108830', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108831', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108832', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108833', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108834', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108835', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108836', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108837', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108838', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108839', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108840', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108841', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108842', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108843', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108844', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108845', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108846', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108847', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108848', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108849', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108850', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108851', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108852', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108853', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108854', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108855', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108856', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108857', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108858', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108859', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108860', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108861', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108862', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108863', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108864', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108865', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108866', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108867', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108868', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108869', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108870', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108871', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108873', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108874', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108875', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108876', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108877', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108878', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108879', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108880', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108881', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108882', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108883', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108884', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108885', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108886', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108887', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108888', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108889', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108890', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108891', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108892', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108893', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108894', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108895', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108896', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108897', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108898', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108899', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108900', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108901', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108902', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108903', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108904', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108905', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108906', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108907', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108908', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108909', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108910', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108911', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108912', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108913', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108914', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108915', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108916', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108917', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108918', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108919', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108920', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108921', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108922', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('9219108923', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108924', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108925', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108926', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108927', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108928', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108929', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108930', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108931', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108932', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108933', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108934', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108935', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108936', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108937', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108938', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108939', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108940', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108941', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108942', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108943', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108944', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108945', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108946', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108947', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108948', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108949', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108950', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108951', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108952', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108953', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108954', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108955', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108956', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108957', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108958', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108959', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108960', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108961', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108962', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108963', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108964', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108965', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108966', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108967', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108968', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108969', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108970', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108971', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108972', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108973', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108974', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108975', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108976', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108977', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108978', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108979', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108980', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108981', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108982', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108983', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108984', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108985', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108986', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108987', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108988', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108989', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108990', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108991', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108992', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108993', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108994', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108995', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108996', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108997', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108998', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219108999', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109000', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109001', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109002', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109003', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109004', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109005', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109006', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109007', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109008', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109009', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109010', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109011', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109012', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109013', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109014', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109015', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109016', 'SILLA - MONOCONCHA METALIZADA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109017', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109018', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109019', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109020', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109021', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109022', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109023', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109024', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109025', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109026', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109027', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109028', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109029', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109030', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109031', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109032', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109033', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109034', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109035', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109036', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109037', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109038', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109039', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109040', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109041', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109042', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109043', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109044', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109045', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109046', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109047', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109048', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109049', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109050', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109051', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109052', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109053', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109054', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109055', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109056', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109057', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109058', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109059', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109060', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109061', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109062', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109063', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109064', 'BANCO DE TRABAJO - SISTEMA ELECTRICO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:n', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109076', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021PDR,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109077', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM2CV,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109078', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0AHDCKPO8,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109079', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M12,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109080', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021PG2,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109081', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM2DS,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109082', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0CJPCWPYJ,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109083', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M1M,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109084', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021PGQ,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109085', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM2IK,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109087', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M1Q,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109088', 'MOUSE   ', '', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109089', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021PXY,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109090', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM7C2,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109091', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C6YCNOWU,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109092', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M1S,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109093', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021Q70,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109094', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM78U,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109095', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0AHDCKO8P,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109096', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M22,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109097', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021Q9Y,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109098', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM2EM,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109099', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C6YCMPIH,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109100', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M23,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109101', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021SBY,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109102', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM2EJ,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109103', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0CJPCWPXS,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109104', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M27,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109105', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021YZV,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109106', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0AWYC39CA,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109107', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C92CTA2J,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109108', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M28,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109109', 'CPU   ', 'MARCA:HP,SERIAL:MXL0021Z0M,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109110', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCM59D,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109111', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C9ZCVASD,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109112', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2B,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109113', 'CPU   ', 'MARCA:HP,SERIAL:MXL9493M9D,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109114', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BTJCKAW5,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109115', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0CQWCSR2W,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109116', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2D,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109117', 'CPU   ', 'MARCA:HP,SERIAL:MXL95047NX,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109118', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCI7QQ,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109119', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C9ZCVFD6,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109120', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2F,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109121', 'CPU   ', 'MARCA:HP,SERIAL:MXL95047NY,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109122', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0AWYC39CB,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109123', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHHOC9ZCTA2E,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109124', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2G,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109125', 'CPU   ', 'MARCA:HP,SERIAL:MXL9513D2X,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109126', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0AWYCKQAQ,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109127', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0CJPCTBNK,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109128', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2L,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109129', 'CPU   ', 'MARCA:HP,SERIAL:MXL9522GMD,MODELO:N/A,OBSERVACIONES:Workstation ETP 2.2', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109130', 'TECLADO   ', 'MARCA:HP,SERIAL:BEXJL0BVBCI7QR,MODELO:N/A,OBSERVACIONES:TECLADO', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109131', 'MOUSE   ', 'MARCA:HP,SERIAL:FCMHH0C9ZCVFCY,MODELO:N/A,OBSERVACIONES:MOUSE', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109132', 'MONITOR   ', 'MARCA:HP,SERIAL:1CR9330M2V,MODELO:N/A,OBSERVACIONES:MONITOR', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109185', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0090P8N,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109201', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092F5L,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109212', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081YR0,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109213', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0090PJS,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109215', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081YQR,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109217', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081YQB,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109242', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0090PY1,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109243', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0090PX8,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109254', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092HSP,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109255', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092GZ4,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109256', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092HSQ,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109257', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092HRS,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109258', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081YS1,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109259', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092HY7,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109352', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0090PXM,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109358', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J32,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109359', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092JBM,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109361', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092GNW,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109362', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081MP2,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109363', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0081MW4,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109426', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092FWD,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109427', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092FPF,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109428', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092DYD,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109470', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J3Y,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109471', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J94,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109474', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092JBS,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109479', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092GTL,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109480', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J3M,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109481', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J3B,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109482', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092J34,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109483', 'COMPUTADOR PORTATIL  ', 'MARCA:HP,SERIAL:5CD0092JBZ,MODELO:HP PROBOOK 445 R G6,OBSERVACIONES:PORTATIL AMD RYZEN 7-3700 PANT14,MEM RAM 16 GB DDR4,DISCO DURO SSD 512,GUAYA,MOUSE USB ALAMBRICO,TARJETA MICRO,MORRAL,PADMOUSE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109497', 'MONITOR  ', 'MARCA:SAMSUNG,SERIAL:N/A,MODELO:QM55R,OBSERVACIONES:MONITOR INDUSTRIAL 55\" CONTRASTE 4000: + SOPORTE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109512', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259CS7,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109513', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02599KR,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109514', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C1J,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109515', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C5V,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109516', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C31,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109518', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02597Y3,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109520', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD025980D,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109522', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C5S,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109526', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B01,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109529', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C35,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109530', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B20,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109534', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259BYS,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109537', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B1W,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109539', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B34,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109540', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259CR1,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109541', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B6Y,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109543', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B71,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109545', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259809,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109550', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C4F,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109551', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C47,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109552', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259BK5,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109553', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C4Y,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109554', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259BZV,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109556', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD025980T,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109557', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02597XK,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109560', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C29,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109562', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259BGJ,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109564', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02599QC,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109568', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C1K,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109569', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C2R,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109570', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B2Q,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109571', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02597YS,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('9219109572', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259CS5,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109574', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C9K,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109576', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B2F,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109579', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C32,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109582', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C3M,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109584', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B75,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109586', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259B6H,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109588', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD0259C54,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109590', 'COMPUTADOR PORTATIL   ', 'MARCA:HP,SERIAL:5CD02597ZZ,MODELO:N/A,OBSERVACIONES:PORTATIL HP PB445RG6 R7-3700U 14 16GB 9LC95LS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109814', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J794Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109815', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J80KZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109816', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J810Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109817', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J80GZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109819', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J796Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109824', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XJFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109827', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J80JZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109828', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J838Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109829', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J82FZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109830', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J62BZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109831', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7Q8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109832', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7PBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109833', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7RGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109834', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7S1Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109835', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7PYY23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109836', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYTBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109837', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XNCZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109838', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XMGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109842', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XRFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109844', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XRHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109845', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XSDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109847', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDJ8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109850', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7Q1Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109851', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7RZY23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109855', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYBCZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109857', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYTFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109858', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYTGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109861', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XQBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109869', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYV9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109870', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYTCZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109872', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XWBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109873', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J6Y9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109874', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9XWJZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109878', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXSHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109879', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY7JZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109886', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYC8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109888', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYV8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109889', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY9CZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109890', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY8FZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109891', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYR9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109892', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYSDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109893', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY9GZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109894', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9VKDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109895', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9VM7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109896', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9VLDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109897', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7PXY23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109898', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXSDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109902', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9VKGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109903', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYJBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109905', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXQFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109906', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXR8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109908', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXRFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109909', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXTBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109911', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYD9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109912', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYF7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109914', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYD8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109915', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXS7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109917', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9YL8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109920', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WZGZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109926', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY3HZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109929', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY79Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109931', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DY7FZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109932', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J809Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109933', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J823Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109935', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J7Z7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109936', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J82BZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109937', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9TYFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109938', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9TRDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109940', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WD7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109941', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYL9Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109942', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYL8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109943', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXS8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109944', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:DYJHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109946', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W8DZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109947', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:13XW233,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109948', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDY6Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109949', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WBJZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109951', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDNJZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109952', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDT2Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109953', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDKJZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109954', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W6BZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109955', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JFDHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109956', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JDMZY23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109957', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JF77Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109959', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J60GZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109963', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WT7Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109967', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J5W3Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109969', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J5T3Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109971', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J60DZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109972', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WJDZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109974', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W3GZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109975', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J50ZY23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109978', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W29Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109980', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J50KZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109983', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WF8Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109985', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J6FHZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109986', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W1JZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109987', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K4JZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109989', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9W19Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109990', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JF72Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109991', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:9WJBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109992', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:JF6GZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109993', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6KBBZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109995', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6H1JZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109996', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K58Z23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109997', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:J6VJZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109998', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:BXYFZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219109999', 'COMPUTADOR   ', 'MARCA:AIO,SERIAL:6K8HZ23,MODELO:N/A,OBSERVACIONES:ETP 1.6 OptiPlex 7470 All-in-One XCTO 32GB  DDR4 2666MHz Win 10 Home Advanced  Intel Core i7 M.2 1TB Onsite-In-Home Service After Remote Diagnosis 3 Years, teclado y mouse', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191255', 'REPRODUCTOR DE DVD  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:REPRODUCTOR EXTERNO DE DVD, CD, SUPER VCD Y MP3', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191256', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191257', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191258', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191259', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191260', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191261', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191262', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191263', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191264', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191265', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191266', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191271', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191272', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191273', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191275', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:BANCO DE TRABAJO FABRICADA EN TABLEX DE 25 MM CON SOBREMESA EN MADERA MDF DE 6 MM ENCHAPADOS EN FORMICA DOS COLORES, REBORDES EN PVC NEGRO,CIRCULOS DE LOS INTERIORES DE LAS BASES EN PINTURA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191315', 'TORRE GAVETERA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TORRE GAVETERA: ESTRUC INTERNA EN LAM.C.R.K 16 Y 18TAPAS EXTER. EN LAMINA C.R.K24,GAVETAS MONT.SOBRE COR.INDEPEND.CADA GAVETA SUPER.CON 4 NIVEL,3 SEPAR.MOVIL,7CAJONES INFER,MEDIDAS:ALT200CM*F65CM*84CM', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191375', 'REFRIGERADOR Y CONGELADOR COMBINADO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:NEVERA, CONTROLES: DIGITAL DE SUAVE TOQUE,5 SENSORES DIGITALES,', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191376', 'LAVADORA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:LAVADORAS/SECADORA, 3 PASOS DE LAVADO 8 PROGRAMAS DE LAVADO 7 NIVELES DE LLENADO LAVADO DIFERIDO 3- 48 HR', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191542', 'ELECTROBOMBA   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 0-7 HP, 110/220 VOLTIOS, 1/2\" * 1/2\" SUCCION DESCARGA CAUDAL DE 8 A 18 LPM', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191551', 'ELECTROBOMBA   ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:CENTRIFUGA EN ACERO INOXIDABLE, MODELO: AL-RED 135M, POTENCIA: 1HP, VOLTAGE: 110/220, SUCC X DES: 1.1/4\" X 1\"', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191580', 'ANALIZADOR  DE SEGURIDAD ELECTRICA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE SEGURIDAD ELECTRICA CON LA SELECCION DE 3 CARGAS DE PRUEBA,  2 PRUEBAS DE TIERRA Y 2 PRUEBAS DE  VOLTAJE DE ALISTAMIENTO, QUE PUEDA REALIZAR TODAS LAS PRUEBAS ELECTRICAS PRIMARIAS, INCLUYENDO VOLTA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191602', 'HERRAMIENTA VARIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:M5  JUEGO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191603', 'HERRAMIENTA VARIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:M5  JUEGO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191604', 'HERRAMIENTA VARIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:M8  JUEGO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191605', 'HERRAMIENTA VARIA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:M8  JUEGO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191606', 'ANALIZADOR  DE PRESION NO INVASIVA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE PRESION NO INVASIVA-120V-120V,CON SOFTWARE ANSUR Y COMPLEMENTARIO,INCLUYE SIMULACION NIBPM,ARTEFACTOS RESPIRATORIOS(RESPIRACION ESPONTANEA Y CONTROLADA),KIT DE TUBOSYACOPLES,CABLE DE ENCEN.+MALETIN', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191623', 'VERIFICADOR DEL AISLAMIENTO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MEGOHMETRO - MEDIDOR DE AISLAMIENTO - 5 KV', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191624', 'VERIFICADOR DEL AISLAMIENTO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MEGOHMETRO - MEDIDOR DE AISLAMIENTO - 5 KV', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191686', 'SENSOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE ULTRASONIDOS PROGRAMADO CON CURVA CARACTER?STICA DESCENDENTE, SE?AL DE SALIDA AN?LOGA DE 0 A 10 VOLTIOS, PROTECCION IP 67, INCLUYE CABLE Y ELEMENTOS DE FIJACION, MARGEN DE MEDICION DE 48 A 270 MM', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191780', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191781', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191782', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191783', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191784', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92191787', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE 1.30X1 X0.74 DE ALTO,BASE 0.85X0.60MTS EN TABLEX DE 30 MM,ENCHAPADO EN FORMICA COLOR PLANO,REBORDES EN PVC,CIRCULOS DE INTERIOR DE BASES POLIVINILO Y PINTURA SEGUN DISE?O (DISE?O EN ANEXO ADJUNTO).', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219235', 'MOTOR  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MOTOR TRIFASICOS DE 9 PUNTAS PARA VARIAR CONEXION DE 1 HP RPM 1800 MARCA WEG', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219236', 'PIPETA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:PIPETA AUTOMATICA TRANSFERIRPIPETA SET DE 3 PIPETAS REF 7041-90 MARCA BRAND VOLUMEN VARIABLE PUNTA DESECHABLE TRANSPARENTE SET COMPUESTO DE PIPETA AUTOMATICA TRANSFERPIPETA REF 7041-02 DE 0.5-10 UL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219237', 'REGULADOR  PARA OXIGENO MEDICINAL ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:REGULADOR PARA OXIGENO MEDICINAL REF RM -100-02 PRESET MARCA VICTOR MEDICAL IDEAL PARA CONEXIONES EN RED EN AMBULANCIAS CLINICAS HOSPITALES Y OTROS CENTROS CLINICOS HOSPITALARIOS COMPUESTO DE REGULADO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219238', 'FLUJOMETRO', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:FLUJOMETRO PARA OXIGENO CLASE METALICA  ESCALA DE 0 A 15 LMP, CON CONEXION DISS MACHO DE 1/8 NPT', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219241', 'MONITOR MULTIPARAMETROS', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:MONITOR MULTIPARAMETROS REMANUFACTURADO MARCA SPACELABS 2 IBP 2 NIBP SPO2 TEMPERATURA ECG Y FRECUENCIA CARDIACA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92192993', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VARIADOR DE VELOCIDAD ATV312 2 HP 240 V CON SOFTWARE DE PROGRAMACION Y CONTROL INCLUIDO, 1 ENTRADA DIFERENCIAL DE VOLTAJE PROGRAMABLE (0-4 - 20 MA), 6 ENTRADAS LOGICAS PROGRAMABLES, 1 SA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92192994', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VARIADOR DE VELOCIDAD ATV312 2 HP 240 V CON SOFTWARE DE PROGRAMACION Y CONTROL INCLUIDO, 1 ENTRADA DIFERENCIAL DE VOLTAJE PROGRAMABLE (0-4 - 20 MA), 6 ENTRADAS LOGICAS PROGRAMABLES, 1 SA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92192995', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VARIADOR DE VELOCIDAD ATV312 2 HP 240 V CON SOFTWARE DE PROGRAMACION Y CONTROL INCLUIDO, 1 ENTRADA DIFERENCIAL DE VOLTAJE PROGRAMABLE (0-4 - 20 MA), 6 ENTRADAS LOGICAS PROGRAMABLES, 1 SA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92192997', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT DE CONTROLADORES LOGICOS PROGRAMABLES OLC: CON ALIMENTACION A 24 VCD. 10 SALIDAS DISCRETAS A 24 VCD, 2 ENTRADAS ANALOGAS 0/10 VOLTIOS. 1 MODULO 1 SALIDA ANALOGA + /-10 (12BITS), 1', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92192998', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT DE CONTROLADORES LOGICOS PROGRAMABLES OLC: CON ALIMENTACION A 24 VCD. 10 SALIDAS DISCRETAS A 24 VCD, 2 ENTRADAS ANALOGAS 0/10 VOLTIOS. 1 MODULO 1 SALIDA ANALOGA + /-10 (12BITS), 1', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92192999', 'CONTROLADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT DE CONTROLADORES LOGICOS PROGRAMABLES OLC: CON ALIMENTACION A 24 VCD. 10 SALIDAS DISCRETAS A 24 VCD, 2 ENTRADAS ANALOGAS 0/10 VOLTIOS. 1 MODULO 1 SALIDA ANALOGA + /-10 (12BITS), 1', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193038', 'CILINDRO MEDICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CILINDRO OX?GENO MEDICINAL DE CONTENIDO 6.5 M3 (CON INDICACI?N DE LA M?XIMA PRESI?N DE LA PRUEBA HIDR?ULICA, IDENTIFICACI?N DEL CILINDRO SEG?N EL GAS MEDICINAL)', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193115', 'PLANTA DE PROCESOS', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ROT?METRO PARA AGUA DE 0 HASTA 20 LITROS POR MINUTO,  DE 1/2', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193117', 'TELEVISOR   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CON SOPORTE A LA PARED, RESOLUCI?N 1920 X 1080 P, ENTRADA PC, CON SU RESPECTIVO CABLE PARA CONEXI?N PUERTOS USB', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193118', 'PRENSA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PRENSA PARA THROUGH HOLE MECANICO INCLUYE: 1 JUEGO DE HERRAMIENTAS Y 4000 RIVETES', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193127', 'VOLTIMETRO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TRANSMISOR MEDIDOR DE FLUJO TIPO TURBINA, DISPLAY LOCAL, SALIDA 4-20 MA, PARA TUBER?A DE VI NPT, RANGO DE 0.5 A 5 GALONES X MINUTO                                                        UNIDAD', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193159', 'BANCO SIMULACION TORNO VOLTEO', 'MARCA:HSV,SERIAL:T201010300,MODELO:HSV 21 FT,OBSERVACIONES:BANCO SIMULACION TORNO VOLTEO MAXIMO 180 MM, LONGITUD MAXIMA DE LA PIEZA 230 MM,LONGITUD MAXIMA EN EL EJE Z 200MM, Y DEMAS ESPECIFICACIONES Y HERRAMIENTAS DEL CONVENIO 1 DE 2010 CEIC SENA', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193160', 'BANCO SIMULACION FRESADORA', 'MARCA:HSV,SERIAL:M2010103000-010,MODELO:HSV 21 FM,OBSERVACIONES:BANCO SIMULACION FRESADORA,BANCADA 240X145 MM, RANGO DE REVOLUCIONES DEL HUSILLO 100-2000,DESPLAZAMIENTO SOBRE EL EJE X 180, DEL EJE Y 90, Y DESMAS ESPECIFICACIONES Y HERRA, DEL CONVENIO 01 D', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193162', 'TALADRO   CARACTERISTICA PERCUTOR POTENCIA N.A.', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TALADRO PERCUTOR DE 1/2\" PROFESIONAL CON LLAVE DE MANDRIL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193314', 'SOPORTE PARA TELEVISOR DE TIJERA CON ECUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTE >>PORTA TELEVISORES DE 50? Y 55?, CON BANDEJA PORTA DVD ? VHS. CON 4 RODACHINES DE FRENO. DIMENSIONES: ALTO 2.10 MT X ANCHO 1.30 MT. EN PERFILER?A ESTRUCTURAL RECTANGULAR', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193315', 'SOPORTE PARA TELEVISOR DE TIJERA CON ECUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTE >>PORTA TELEVISORES DE 50? Y 55?, CON BANDEJA PORTA DVD ? VHS. CON 4 RODACHINES DE FRENO. DIMENSIONES: ALTO 2.10 MT X ANCHO 1.30 MT. EN PERFILER?A ESTRUCTURAL RECTANGULAR', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193316', 'SOPORTE PARA TELEVISOR DE TIJERA CON ECUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTE >>PORTA TELEVISORES DE 50? Y 55?, CON BANDEJA PORTA DVD ? VHS. CON 4 RODACHINES DE FRENO. DIMENSIONES: ALTO 2.10 MT X ANCHO 1.30 MT. EN PERFILER?A ESTRUCTURAL RECTANGULAR', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193317', 'SOPORTE PARA TELEVISOR DE TIJERA CON ECUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPORTE >>PORTA TELEVISORES DE 50? Y 55?, CON BANDEJA PORTA DVD ? VHS. CON 4 RODACHINES DE FRENO. DIMENSIONES: ALTO 2.10 MT X ANCHO 1.30 MT. EN PERFILER?A ESTRUCTURAL RECTANGULAR', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193318', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS (BANCOS DE TRABAJO), DE 60 CMS DE ANCHO X 150 CMS DE LARGO X 73 CMS DE ALTO, CON BASE MET?LICA TUBULAR DE 1.5?, DE COLOR GRIS, CON 4 TOMACORRIENTES DOBLES, FORMICA DE 25 MM', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193319', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS (BANCOS DE TRABAJO), DE 60 CMS DE ANCHO X 150 CMS DE LARGO X 73 CMS DE ALTO, CON BASE MET?LICA TUBULAR DE 1.5?, DE COLOR GRIS, CON 4 TOMACORRIENTES DOBLES, FORMICA DE 25 MM', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193320', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS (BANCOS DE TRABAJO), DE 60 CMS DE ANCHO X 150 CMS DE LARGO X 73 CMS DE ALTO, CON BASE MET?LICA TUBULAR DE 1.5?, DE COLOR GRIS, CON 4 TOMACORRIENTES DOBLES, FORMICA DE 25 MM', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193321', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS (BANCOS DE TRABAJO), DE 60 CMS DE ANCHO X 150 CMS DE LARGO X 73 CMS DE ALTO, CON BASE MET?LICA TUBULAR DE 1.5?, DE COLOR GRIS, CON 4 TOMACORRIENTES DOBLES, FORMICA DE 25 MM', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193322', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLAS EJECUTIVAS DE ESPALDAR MEDIO, DE CONTACTO PERMANENTE, SIN BRAZOS, BASE EN PL?STICO REFORZADO CON 5 RODCHINAS, ASIENTO Y ESPALDAR CON CARCAZAS EN POLIPROPIPELENO NEGRO TAPIZADOS EN ESPUMA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193324', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLAS EJECUTIVAS DE ESPALDAR MEDIO, DE CONTACTO PERMANENTE, SIN BRAZOS, BASE EN PL?STICO REFORZADO CON 5 RODCHINAS, ASIENTO Y ESPALDAR CON CARCAZAS EN POLIPROPIPELENO NEGRO TAPIZADOS EN ESPUMA', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193329', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLAS EJECUTIVAS DE ESPALDAR MEDIO, DE CONTACTO PERMANENTE, SIN BRAZOS, BASE EN PL?STICO REFORZADO CON 5 RODCHINAS, ASIENTO Y ESPALDAR CON CARCAZAS EN POLIPROPIPELENO NEGRO TAPIZADOS EN ESPUMA', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193364', 'PORTA HERRAMIENTA  MATERIAL ACERO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CAJ?N PARA HERRAMIENTAS CON SEGURO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193366', 'CIZALLA   PROFESIONAL ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CIZALLA DE 20\"', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193373', 'EQUIPOS PARA JOYERIA A GAS - SOPLETE', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SOPLETE MANUAL DE GAS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193405', 'GABINETE', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:GABINETE DE PARED: MET?LICO ELABORADO EN L?MINA COLD ROLLER CALIBRE 20, PINTURA ELECTROST?TICA, PUERTA ENCHAPADA EN F?RMICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193425', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACIONDE DISTRIBUCION CON UNIDAD DE CONTROL, PANEL DE CONTROL Y PLC CPX CODESYS 195780', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193426', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACION DE VERIFICACION CON UNIDAD DE CONTE CONTROL,PANEL DE CONTROL Y PLC CPS CODESYS 195781', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193427', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACION DE PROCESOS CON UNIDAD DE CONTROL Y PANEL DE CONTROL 195782', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193428', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACION DE CLASIFICACION CON UNIDAD DE CONTROL, PANEL DE CONTROL Y PLC CPX CODESYS 195786', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193429', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACION DE MANIPULACION CON ILUMINACION DE CONTROL, PANEL DE CONTROL Y PLC CPX CODESYS 195783', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193430', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:EDUKITA PA BASICO Y AVANZADO', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193431', 'BANCO DE TRABAJO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:EDUKITA PA BASICO Y AVANZADO', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193437', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-I-M12 (HOMOLOGA AL 19562) CON CABLE 541328, ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193438', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-I-M12 (HOMOLOGA AL 19562) CON CABLE 541328, ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193439', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-I-M12 (HOMOLOGA AL 19562) CON CABLE 541328, ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193440', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-I-M12 (HOMOLOGA AL 19562) CON CABLE 541328, ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193441', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-I-M12 (HOMOLOGA AL 19562) CON CABLE 541328, ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193442', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-U-M12 (HOMOLOGA AL 19563) CON CABLE 541328 ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193443', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-U-M12 (HOMOLOGA AL 19563) CON CABLE 541328 ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193444', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-U-M12 (HOMOLOGA AL 19563) CON CABLE 541328 ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193445', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-U-M12 (HOMOLOGA AL 19563) CON CABLE 541328 ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193446', 'SENSOR DE PRESION CON VISUALIZACION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR ANALOGICO DE PRESION-SDET-22T-D10-G14-U-M12 (HOMOLOGA AL 19563) CON CABLE 541328 ACOPLE RAPIDO QS-1/4-4 Y MANGUERA PUN 4. ALIMENTACION 24 V DC. SALIDA:0-10 V, DE 0-20MA		', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193447', 'VALVULA  PROPORCIONAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VALVULA PROPORCIONAL MPYE-5-1/8-LF-010-B CON CABLE 151909 ALIMENTACION 24 V DC PRESION 0-10 BAR		', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193448', 'VALVULA  PROPORCIONAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VALVULA PROPORCIONAL MPYE-5-1/8-LF-010-B CON CABLE 151909 ALIMENTACION 24 V DC PRESION 0-10 BAR		', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193449', 'VALVULA PROPORCIONAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VALVULA PROPORCIONAL MPYE-5-1/8-LF-010-B CON CABLE 151909 ALIMENTACION 24 V DC PRESION 0-10 BAR		', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193450', 'VALVULA PROPORCIONAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VALVULA PROPORCIONAL MPYE-5-1/8-LF-010-B CON CABLE 151909 ALIMENTACION 24 V DC PRESION 0-10 BAR		', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193451', 'VALVULA  PROPORCIONAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VALVULA PROPORCIONAL MPYE-5-1/8-LF-010-B CON CABLE 151909 ALIMENTACION 24 V DC PRESION 0-10 BAR		', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193588', 'TACOMETRO FOTOELECTRICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR FOTOELECTRICO TIPO BARRERA SOEG-6-Q50-PA-K-L		', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193602', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193607', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193608', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193609', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193610', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193611', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193612', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193613', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193614', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193615', 'MANOMETRO DE VACIO CON ADAPTADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MANOMETRO PARA MEDIR LA PRESION HIDRAULICA ACEITE, MARGEN DE MEDICION Y PRESION MAXIMA ADMISIBLE 10 MPA (100 BAR) CALIDAD 1,6% DEL MAXIMO DE LA ESCALA DE PRESION DE FUNCIONAMIENTO ESTATICA', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193616', 'MEDIDOR ELECTRICO BIFASICO (MEC?NICO)', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MEDIDOR DE CAPACITORIES  CAPACHECK MICTRON -COMPROBADOR DE CAPACITORES EN CIRCUITO Y BOBINADOS CHOPPER		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193617', 'MEDIDOR ELECTRICO BIFASICO (MEC?NICO)', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MEDIDOR DE CAPACITORIES  CAPACHECK MICTRON -COMPROBADOR DE CAPACITORES EN CIRCUITO Y BOBINADOS CHOPPER		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193618', 'MEDIDOR ELECTRICO BIFASICO (MEC?NICO)', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MEDIDOR DE CAPACITORIES  CAPACHECK MICTRON -COMPROBADOR DE CAPACITORES EN CIRCUITO Y BOBINADOS CHOPPER		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193619', 'MEDIDOR ELECTRICO BIFASICO (MEC?NICO)', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MEDIDOR DE CAPACITORIES  CAPACHECK MICTRON -COMPROBADOR DE CAPACITORES EN CIRCUITO Y BOBINADOS CHOPPER		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193620', 'MEDIDOR ELECTRICO BIFASICO (MEC?NICO)', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MEDIDOR DE CAPACITORIES  CAPACHECK MICTRON -COMPROBADOR DE CAPACITORES EN CIRCUITO Y BOBINADOS CHOPPER		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193627', 'ANALIZADOR DE CALIDAD ELECTRICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ANALIZADOR DE L?MPARAS CCFL E INVERSORES DE L?MPARAS PARA PORT?TILES Y  TELEVISORES LCD. CON MICROCONTROLADOR DE 8 BITS PARA REALIZAR AN?LISIS EN TIEMPO REAL		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193628', 'ANALIZADOR DE CALIDAD ELECTRICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ANALIZADOR DE L?MPARAS CCFL E INVERSORES DE L?MPARAS PARA PORT?TILES Y  TELEVISORES LCD. CON MICROCONTROLADOR DE 8 BITS PARA REALIZAR AN?LISIS EN TIEMPO REAL		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193629', 'ANALIZADOR DE CALIDAD ELECTRICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ANALIZADOR DE L?MPARAS CCFL E INVERSORES DE L?MPARAS PARA PORT?TILES Y  TELEVISORES LCD. CON MICROCONTROLADOR DE 8 BITS PARA REALIZAR AN?LISIS EN TIEMPO REAL		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193630', 'ANALIZADOR DE CALIDAD ELECTRICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ANALIZADOR DE L?MPARAS CCFL E INVERSORES DE L?MPARAS PARA PORT?TILES Y  TELEVISORES LCD. CON MICROCONTROLADOR DE 8 BITS PARA REALIZAR AN?LISIS EN TIEMPO REAL		', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193631', 'LECTOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS POST PARA CHEQUEO DE FALLAS EN EQUIPOS DE COMPUTO (LECTOR UNIVERSAL PARA PC\'S COMPLETOS) CON ADAPTADOR MCA, TESTEO PRE POST 13 LED. SOPORTE PCI', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193632', 'LECTOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS POST PARA CHEQUEO DE FALLAS EN EQUIPOS DE COMPUTO (LECTOR UNIVERSAL PARA PC\'S COMPLETOS) CON ADAPTADOR MCA, TESTEO PRE POST 13 LED. SOPORTE PCI', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193634', 'LECTOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS POST PARA CHEQUEO DE FALLAS EN EQUIPOS DE COMPUTO (LECTOR UNIVERSAL PARA PC\'S COMPLETOS) CON ADAPTADOR MCA, TESTEO PRE POST 13 LED. SOPORTE PCI', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193635', 'LECTOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TARJETAS POST PARA CHEQUEO DE FALLAS EN EQUIPOS DE COMPUTO (LECTOR UNIVERSAL PARA PC\'S COMPLETOS) CON ADAPTADOR MCA, TESTEO PRE POST 13 LED. SOPORTE PCI', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193738', 'SOLDADOR ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACI?N DE SOLDADURA. BOQUILLAS (A1124, A1130, A1196, A1197).PISTOLA DE AIRE CON TEMPERATURA AJUSTABLE 100-500?C (212-896?F).CAUT?N CON TEMPERATURA AJUSTABLE ESD SAFE.DE POTENCIA M?XIMO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193740', 'SOLDADOR ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESTACI?N DE SOLDADURA. BOQUILLAS (A1124, A1130, A1196, A1197).PISTOLA DE AIRE CON TEMPERATURA AJUSTABLE 100-500?C (212-896?F).CAUT?N CON TEMPERATURA AJUSTABLE ESD SAFE.DE POTENCIA M?XIMO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193778', 'GENERADOR DE SE?AL', 'MARCA:RIGOL,SERIAL:DG1D134607450,MODELO:DG1022,OBSERVACIONES:GENERADOR DE FUNCIONES INCLUYE: CABLE DE PODER,CABLE BNC-CAIMAN,CD ROM,GUIA DE USUARIO,CERTIFICADO DE CALIBRACION,CARTA DE GARANTIA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193779', 'GENERADOR DE SE?AL', 'MARCA:RIGOL,SERIAL:DG1D134707569,MODELO:DG1022,OBSERVACIONES:GENERADOR DE FUNCIONES INCLUYE: CABLE DE PODER,CABLE BNC-CAIMAN,CD ROM,GUIA DE USUARIO,CERTIFICADO DE CALIBRACION,CARTA DE GARANTIA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193780', 'GENERADOR DE SE?AL', 'MARCA:RIGOL,SERIAL:DG1D134707588,MODELO:DG1022,OBSERVACIONES:GENERADOR DE FUNCIONES INCLUYE: CABLE DE PODER,CABLE BNC-CAIMAN,CD ROM,GUIA DE USUARIO,CERTIFICADO DE CALIBRACION,CARTA DE GARANTIA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193781', 'GENERADOR DE SE?AL', 'MARCA:RIGOL,SERIAL:DG1D134607441,MODELO:DG1022,OBSERVACIONES:GENERADOR DE FUNCIONES INCLUYE: CABLE DE PODER,CABLE BNC-CAIMAN,CD ROM,GUIA DE USUARIO,CERTIFICADO DE CALIBRACION,CARTA DE GARANTIA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193782', 'GENERADOR DE SE?AL', 'MARCA:RIGOL,SERIAL:DG1D134607473,MODELO:DG1022,OBSERVACIONES:GENERADOR DE FUNCIONES INCLUYE: CABLE DE PODER,CABLE BNC-CAIMAN,CD ROM,GUIA DE USUARIO,CERTIFICADO DE CALIBRACION,CARTA DE GARANTIA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193793', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EB131601954,MODELO:D51102E,OBSERVACIONES:DIGITAL DE 100 MGZ INCLUYE:CABLE DE PODER,CABLE US,CD ROM,GUIA DE USUARIO,CERIFICADO DE CALIBRACION,SONDAS ATENUABLES CON ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193794', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EB131501913,MODELO:D51102E,OBSERVACIONES:DIGITAL DE 100 MGZ INCLUYE:CABLE DE PODER,CABLE US,CD ROM,GUIA DE USUARIO,CERIFICADO DE CALIBRACION,SONDAS ATENUABLES CON ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193795', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EB131601947,MODELO:D51102E,OBSERVACIONES:DIGITAL DE 100 MGZ INCLUYE:CABLE DE PODER,CABLE US,CD ROM,GUIA DE USUARIO,CERIFICADO DE CALIBRACION,SONDAS ATENUABLES CON ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193796', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EB131702005,MODELO:D51102E,OBSERVACIONES:DIGITAL DE 100 MGZ INCLUYE:CABLE DE PODER,CABLE US,CD ROM,GUIA DE USUARIO,CERIFICADO DE CALIBRACION,SONDAS ATENUABLES CON ACCESORIOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193797', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:DS1EB131201334,MODELO:D51102E,OBSERVACIONES:DIGITAL DE 100 MGZ INCLUYE:CABLE DE PODER,CABLE US,CD ROM,GUIA DE USUARIO,CERIFICADO DE CALIBRACION,SONDAS ATENUABLES CON ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193798', 'ANALIZADOR  DE ESPECTRO', 'MARCA:RIGOL,SERIAL:DSA1A134600132,MODELO:DSA1030A,OBSERVACIONES:DE ESPECTRO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193799', 'CORTADORA ', 'MARCA:N/A,SERIAL:33409,MODELO:S325A,OBSERVACIONES:DE ALTA PRECISION FURUKAWA,DEPOSITO GRANDE,RESIDUOS,FIBRAOPTICA-CORTADORS321-S323,S324,S325,DEPOSITO PEQUE?O RESIDUOSDE FIBRA OPTICA,CORTADORS321,S323,S324S325SDISCO DE LIMPIEZA PARA ELECTRODOS.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193800', 'MEDIDOR DE CAMPO ', 'MARCA:N/A,SERIAL:RY-3200-0508,MODELO:RY-3200,OBSERVACIONES:MEDIDOR DE CAMPO PARA HFC XC100+ ANALIZADOR PORTATIL DE SE?AL CARV,ADAPTADOR AC/DC 10-240V,5/60 HZ, 1.2AC 15 V, 4A CEX, AISLADOR GALVANIZADO H-H.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193803', 'EMPALMADORA ', 'MARCA:N/A,SERIAL:1107-0000400,MODELO:GFP961DA,OBSERVACIONES:ADAPTADOR AC/DC PARA EMPALMADORAS178A,BATERIA DE LITIHUMS178/ 153/123,BROCHA LIMPIADORA,CABLE ALIMENTACION CON POLO A TIERRA,CARGADOR DE BATERIAS-FITELS178/153/123,CORREA PARA MALETA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193805', 'VOLTIMETRO', 'MARCA:N/A,SERIAL:.,MODELO:300472867,OBSERVACIONES:SISTEMA ODF 1U F-LIU SC12 BLUE,ADAPTERC6SMSC Z, INTERCONNECTUNIT SHELF', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193806', 'VOLTIMETRO', 'MARCA:N/A,SERIAL:.,MODELO:300472867,OBSERVACIONES:SISTEMA ODF 1U F-LIU SC12 BLUE,ADAPTERC6SMSC Z, INTERCONNECTUNIT SHELF', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193838', 'TABLERO CON RODACHINES ACRILICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO PARA MARCADOR SECO: MEDIDAS DE 1.20 DE LARGO * 1.00 DE ALTO, COMPUESTO POR DOS (2) SOPORTES VERTICALES DE 0.04 X 0.04X 1.83 DE ALTO, FABRICADO EN SUPER T DE 15 MM', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193963', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNR 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193964', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNR 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193965', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNR 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193966', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNR 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193967', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNR 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193968', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNL 2525M 16 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193969', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNL 2525M 16 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193970', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNL 2525M 16 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193971', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNL 2525M 16 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193972', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNL 2525M 16 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193973', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNN 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193974', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNN 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193975', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNN 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193976', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNN 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193977', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA INSERTO DVJNN 2525M 16 (PORTA HERRAMIENTAS IZQUIERDO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193978', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS DVJNN (PORTA HERRAMIENTAS NEUTRO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193979', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS DVJNN (PORTA HERRAMIENTAS NEUTRO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193980', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS DVJNN (PORTA HERRAMIENTAS NEUTRO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193981', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS DVJNN (PORTA HERRAMIENTAS NEUTRO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193982', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS DVJNN (PORTA HERRAMIENTAS NEUTRO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193983', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNR 2525 M14 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193984', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNR 2525 M14 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193985', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNR 2525 M14 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193986', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNR 2525 M14 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193987', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNR 2525 M14 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193988', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNL 2525 M15 (PORTA HERRAMIENTAS DERECHO)		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193989', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HERRAMIENTAS MTJNN 2525 M16 (PORTA HERRAMIENTAS NEUTRO )		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193990', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTAINSERTO (TURNING TOOL-HOLDERS) SRGCR/L 2020-K10 COMPLETO		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193991', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTAINSERTO  (TURNING TOOL-HOLDERS) SRDCN 1616-H08 COMPLETO		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193992', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTAINSERTO (TURNING TOOL-HOLDERS) MJNR/L 2020-K16 COMPLETO		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193993', 'PORTA INSERTOS - DESBASTAR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTAINSERTO (TURNING TOOL-HOLDERS) MJNR/R 2020-K16 COMPLETO		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193994', 'ADAPTADOR AISLADO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ADAPTADOR FRESADORA SUJECCI?N R?PIDA BT40-MCLNL-4050A-19 CON BOQUILLAS		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92193995', 'ADAPTADOR AISLADO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ADAPTADOR FRESADORA SUJECCI?N R?PIDA BT40-MCLNL-4050A-19 CON BOQUILLAS		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194074', 'ROUTER O ENRUTADOR  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ROUTER 2901 CON MPLS E INTERFACES DE VOZ AN?LOGAS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194075', 'ROUTER O ENRUTADOR  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ROUTER 1921 CON MPLS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194077', 'ROUTER O ENRUTADOR  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ROUTER 2901 CON MPLS, UC Y POE', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194078', 'GABINETE  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:GABINETE', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194083', 'BANDEJA -  2RU VENTILADA METALICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:BANDEJAS GRANDES 2RU', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194084', 'BANDEJA -  2RU VENTILADA METALICA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:BANDEJAS GRANDES 2RU', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194172', 'RACK  ', 'MARCA:QUEST R45,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:SWITCH KVM, MONITOR LCD ESCUALIZABLE, CONFIGURACION PLUG AND PLAY', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194173', 'CAJA O CHASIS  ', 'MARCA:DELL POWEREDGE M 1000E,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:COMPATIBILIDAD TOTAL, ALTURA 9U 8 SLOTS CON MEZCLA DE FACTORES DE FORMA MEDIA Y COMPLETA, SOPORTE PARA 9 VENTILADORES UNIDAD OPTICA 8 X DVD ROM USB EXTERNA', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194174', 'SERVIDOR  ', 'MARCA:DELL POWEREDGE M710,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:BLADE', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194175', 'SERVIDOR   ', 'MARCA:DELL POWEREDGE R410,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:N/A', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194176', 'SWITCH   CARACTERISTICA 24 PUERTOS', 'MARCA:D-LINK DGS-3427,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:TIPO L3, 24 PUERTO DE ETHERNET A 1 GB, PUERTOS DE FIBRA 4 SFP PORTS FOR GIGABIT ETHERNET ACCESS, 2 MINIGBIG, CAPACIDAD L3 ENRUTAMINENTO DINAMICO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194177', 'UNIDAD DE ALMACENAMIENTO ', 'MARCA:DELL POWERVAULT 3220I,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:N/A', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194178', 'EQUIPO DE SEGURIDAD DE LA RED', 'MARCA:D-LINK DFL- 1660,SERIAL:S/N,MODELO:N/A,OBSERVACIONES:HARDWARE UTM, FIREWALL THROUGHPUT 1.2 GBPS, PUERTO 6 GIGA ETHERNET PORTS, 600000 CONCURRET FIREWALL SESSIONS', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194185', 'ANTENA RECEPTORA DE SE?AL DGPS ', 'MARCA:N/A,SERIAL:19M028943,MODELO:N/A,OBSERVACIONES:GPS GARMIN', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194186', 'LLAVE USB  ', 'MARCA:N/A,SERIAL:1739654341,MODELO:N/A,OBSERVACIONES:DONGLE LLAVE HABILITADOR HASP DE LICENCIA NEMO OUTDOOR 6 X', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194187', 'LLAVE USB  ', 'MARCA:N/A,SERIAL:113070546,MODELO:N/A,OBSERVACIONES:DONGLE LLAVE HABILITADOR HASP DE LICENCIA NEMO ANALYZE 6.X 2G/3G 6.X', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194188', 'RECEPTOR   CARACTERISTICA OPTICO', 'MARCA:PROMAX,SERIAL:120118340002,MODELO:N/A,OBSERVACIONES:OPTICO DT 620', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194189', 'TRANSMISOR   CARACTERISTICA OPTICO', 'MARCA:PROMAX,SERIAL:120118330002,MODELO:N/A,OBSERVACIONES:OPTICODT-610', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194190', 'CONVERTIDOR  ', 'MARCA:PROMAX,SERIAL:120118320002,MODELO:N/A,OBSERVACIONES:CONVERTIDOR DT-421/CONVERSOR DE 4 ENTRADAS ASI (TRANSPORT STREAM) A IP LA SALIDA DEBE CONECTARSE A UNA RED IP QUE TRANSPORTE PAQUETES TRANSPORT STREAM MPEG-2. EMPAQUETAMIENTO: IP /UDP O IP/RTP /UDP', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194191', 'MODULADOR  ', 'MARCA:PROMAX,SERIAL:120118290002,MODELO:N/A,OBSERVACIONES:DUAL 102 B / 2 ENTRADAS ASI Y 1 DVB-T MODULADOR DE TELEVISION DIGITAL TERRESTRE.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194192', 'MODULADOR ', 'MARCA:PROMAX,SERIAL:120118300002,MODELO:N/A,OBSERVACIONES:DT-504 B/ MODULO CON 4 ENTRADAS RSA Y UNA SALIDA TIPO ASI  ENCODER PARA 4 ENTRADAS V/A Y MULTIPLEXOR CON SALIDA DVB-T UHF GENERACION DE UNA SALIDA EN FORMATO DVB-T A PARTIR DE 4 ENTRADAS DE VIDEO Y', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194193', 'FUENTE DE ALIMENTACION ', 'MARCA:PROMAX,SERIAL:110610000115,MODELO:N/A,OBSERVACIONES:FUENTE DT 800B / FUENTE DE ALIMENTACION Y MODULO DE CONTROL REMOTO INTEGRADA EN LA UNIDAD DE CONTROL TENSION DE RED 90- 132 AC /180-264V ACFRECUENCIA DE RED 50-60 HZ', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194194', 'RECEPTOR    ', 'MARCA:PROMAX,SERIAL:110203570041,MODELO:N/A,OBSERVACIONES:RECEPTORES DE SATELITE DIGITALES COMPATIBLES CON DVB/S/S2 PUEDE RECIBIR SE?AL DEL TRANSPONDER DE SATELITE Y EMITIR LA TRAMA DE TRANSPORTE EN FORMA DE TS- ASI.', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194196', 'MEDIDOR DE CAMPO ', 'MARCA:PROMAX,SERIAL:120118520005,MODELO:N/A,OBSERVACIONES:PARA MEDICION BANDAS DE FRECUENCIAS TERRESTRES Y BANDAS DE FRECUENCIAS SATELITALES Y MEDICIONES DIGITALES', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194199', 'RACK CON 2 VENTILADORES', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:CON UNA UNIDAD DE 60X140', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194200', 'ANTENA ', 'MARCA:TEYPRON,SERIAL:200120055505,MODELO:N/A,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194201', 'ANTENA - BANDA KU CON LNB UNIVERSAL', 'MARCA:WS INTERNACIONL,SERIAL:1ZY054A76744861818,MODELO:N/A,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194283', 'CIZALLA  TIPO TIJERA ', 'MARCA:RIDGID,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194284', 'CIZALLA  TIPO TIJERA ', 'MARCA:RIDGID,SERIAL:.,MODELO:N/A,OBSERVACIONES:N/A', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194323', 'MALETIN  TELA IMPERMEABLE', 'MARCA:LANTEK,SERIAL:.,MODELO:N/A,OBSERVACIONES:MALET?N LANTEK II 1000 MHZ + ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194324', 'CERTIFICADOR DE RED  ', 'MARCA:LANTEK,SERIAL:1208530,MODELO:N/A,OBSERVACIONES:M?DULO TX LANTEK II 1000 MHZ', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194325', 'CERTIFICADOR DE RED  ', 'MARCA:LANTEK,SERIAL:1208519,MODELO:N/A,OBSERVACIONES:M?DULO RX LANTEK II 1000 MHZ', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194326', 'ADAPTADOR DE RED    ', 'MARCA:LANTEK,SERIAL:1206523,MODELO:N/A,OBSERVACIONES:ADAPTADOR CATEGOR?A 6A PARA LANTEK II 1000 MHZ', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194327', 'ADAPTADOR DE RED    ', 'MARCA:LANTEK,SERIAL:1206533,MODELO:N/A,OBSERVACIONES:ADAPTADOR CATEGOR?A 6A PARA LANTEK II 1000 MHZ', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194340', 'COMPROBADOR ELECTRONICO', 'MARCA:FIBER MASTER,SERIAL:.,MODELO:N/A,OBSERVACIONES:FIBER MASTER TX & RX + ACCESORIOS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219467', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE BASE COMPUTARIZADA REF AS 91000-52 PARA MODULOS DIDACTICOS DE ENTRENAMIENTO', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219468', 'UNIDAD DE LABORATORIO  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE BASE COMPUTARIZADA REF AS 91000-52 PARA MODULOS DIDACTICOS DE ENTRENAMIENTO', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219470', 'APARATOS DE TELECOMUNICACIONES ANALOGICAS REF AS91018 ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TELECOMUNICACIONES DIGITALES II REF AS 91023', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219471', 'APARATOS DE TELECOMUNICACIONES ANALOGICAS REF AS91018', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TELECOMUNICACIONES ANALOGICAS REF AS91018', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194714', 'MONITOR', 'MARCA:ALLEN BRADLEY,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"PANTALLA MONOCROM?TICA HMI TOUCH SCREEN COMPATIBLE CON PLC ALLEN BRADLEY MICROLOGIC 1200, CON LAS SIGUIENTES ESPECIFICACIONES:', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194716', 'MONITOR', 'MARCA:ALLEN BRADLEY,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"PANTALLA MONOCROM?TICA HMI TOUCH SCREEN COMPATIBLE CON PLC ALLEN BRADLEY MICROLOGIC 1200, CON LAS SIGUIENTES ESPECIFICACIONES:', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194717', 'MONITOR', 'MARCA:ALLEN BRADLEY,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"PANTALLA MONOCROM?TICA HMI TOUCH SCREEN COMPATIBLE CON PLC ALLEN BRADLEY MICROLOGIC 1200, CON LAS SIGUIENTES ESPECIFICACIONES:', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219472', 'APARATOS DE TELECOMUNICACIONES ANALOGICAS REF AS91018 ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TELECOMUNICACIONES DIGITALES I REF AS 91022', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194720', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194721', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194722', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194724', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194725', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194726', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194727', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194728', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194729', 'MODULO DE FIBRA OPTICA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT - MALET?N CONECTORIZACI?N DE FIBRA ?PTICA MALET?N CON TODOS LOS ELEMENTOS NECESARIOS PARA REALIZAR EL MONTAJE Y CONECTORIZACI?N EN CAMPO DE CONECTORES MULTI-MODO', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194740', 'PULSIOXIMETRO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:UNIDAD ODONTOL?GICA CON LAS SIGUIENTES ESPECIFICACIONES:', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194741', 'TERMOHIGROMETRO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SIMULADOR DE PULXOSIMETRIA INCLUYE:? MANUAL,? CARGADOR,? CABLE SIMULACI?N NELLCOR Y OHMEDA,?  CABLE DE PRUEBA NELLCOR OHMEDA ?  CABLE SIMULACI?N,? CABLE DE PRUEBA.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194742', 'MONITOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"TERMO HIGR?METRO,? MANUALES,? SOFTWARE,? CABLE DE DATOS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92194743', 'ANALIZADOR DE GASES   ', 'MARCA:FLUKE,SERIAL:.,MODELO:VT MOBIL,OBSERVACIONES:ANALIZADOR DE FLUJO DE GAS MARCA FLUKE GU?A DE MANEJO MANUAL EN CD, SOFTWARE CON CABLE SERIAL, KIT DE ACCESORIOS, SENSOR DE FLUJO ALTO, SENSOR DE FLUJO BAJO ADAPTADOR ALTA PRESI?N, ADAPTADOR BAJA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219483', 'SILLA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TIPO SECRETARIAL NEUMATICA TAPIZADA EN PA?O CON CONTACTO PERMANENTE SIN BRAZOS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219486', 'SILLA', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TIPO SECRETARIAL NEUMATICA TAPIZADA EN PA?O CON CONTACTO PERMANENTE SIN BRAZOS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195048', 'BANDA TRANSPORTADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:- BASE EN ALUMINIO DE 4000 X 500 MM.- 24 SENSORES (18 INDUCTIVOS, 6 BARRERAS    - 6 MOTORES TRIFASICOS A 220V.        UNIDAD DE MANTENIMIENTO CON FILTRO Y REGULADOR DE PRESI?N.    6 V?LVULAS  5/2 VIAS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195049', 'C?MARA INTELIGENTE SBOC', 'MARCA:N/A,SERIAL:.,MODELO:1300000,OBSERVACIONES:C?MARA INTELIGENTE SBOC', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92195050', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:195780,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS.MESA RODANTE (350 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195051', 'M?DULO ELEVADOR CON UN CILINDRO SIN V?STAGO ', 'MARCA:195781,SERIAL:.,MODELO:N/A,OBSERVACIONES:M?DULO ELEVADOR CON UN CILINDRO SIN V?STAGO (CARRERA 225 MM), UN CILINDRO DE DOBLE EFECTO (CARRERA 70 MM) Y SENSORES MAGNETO-RESISTIVOS PARA DETECCI?N DE POSICI?N. M?DULO TERMINAL DE V?LVULAS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195052', 'CONSOLA DE CONTROL CON CUATRO PULSADORES ', 'MARCA:195782,SERIAL:.,MODELO:N/A,OBSERVACIONES: CONSOLA DE CONTROL CON CUATRO PULSADORES (START, STOP, RESET, CONMUTADOR CON LLAVE AUTO/MAN), Y CUATRO INDICADORES ?PTICOS (LED START, LED RESET, INDICADOR DE CONTROL Q1, INDICADOR DE CONTROL Q2).', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195053', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:195783,SERIAL:.,MODELO:N/A,OBSERVACIONES: PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS.  MESA RODANTE (350 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195054', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:572158,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS.MESA RODANTE (350 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195055', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:195789,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS.   - CONSOLA DE CONTROL CON CUATRO PULSADORES CUATRO INDICADORES ?PTICOS (LED', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195056', 'FRESADORA CON CONTROL POR MANDO Y RODAMIENTO DE RODILLOS', 'MARCA:N/A,SERIAL:.,MODELO:130000,OBSERVACIONES:CONTROL POR MANDO SIEMENS 810/840D. - RECORRIDOS X/Y/Z:   190 / 140 / 260 MM CARRERA REAL Z:   120 MM. TIPO DE RODAMIENTO:   RODAMIENTO DE RODILLOS.  POTENCIA DEL MOTOR AS?NCRONO:   0.75KW.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195057', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:ARS/20,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (700 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS. MESA RODANTE (700 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195058', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:567203,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS.  MESA RODANTE (350 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195059', 'PLACA PERFILADA DE ALUMINIO DE UNA PIEZA', 'MARCA:195786,SERIAL:.,MODELO:N/A,OBSERVACIONES:PLACA PERFILADA DE ALUMINIO DE UNA PIEZA (350 X 700 MM) CON ANCHO DE RANURA DE 50 MM, RANURAS EN AMBOS LADOS. MESA RODANTE (350 X 700 MM) CON ALTURA DE 750 MM Y CUATRO RUEDAS.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195060', 'KIT DE BATER?AS RECARGABLES ROBOT M?VIL - PLACA DE CONTROL - SISTEMA OMNIDIRECCIONAL', 'MARCA:567300,SERIAL:.,MODELO:N/A,OBSERVACIONES:KIT DE BATER?AS RECARGABLESROBOT M?VIL CON UN CHASIS DE ACERO INOXIDABLE CIRCULAR Y TRES UNIDADES DE ACCIONAMIENTO OMNIDIRECCIONALES.PLACA DE CONTROL EA09 CHASIS CON:REGLETA PROTECTORA DE GOMA', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195061', 'SENSOR ', 'MARCA:549833,SERIAL:.,MODELO:N/A,OBSERVACIONES:SENSOR INFRARROJO EN LA CARCASA CON CABLE USB. PROYECTOR NORTHSTAR QUE INCLUYE: PROYECTOR CON TR?PODE, INDICADOR DE INFRAROJOS, CABLE DE RED, UNIDAD DE ALIMENTACI?N CON FUENTE DE ALIMENTACI?N', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195062', 'SENSOR ', 'MARCA:567138,SERIAL:.,MODELO:N/A,OBSERVACIONES:CRUIZCORE XG1000. SOPORTE PARA MONTAJE.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195069', 'ARMARIO O CLOSET  ', 'MARCA:AFISHER,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA ALMACENAMIENTO DE MODELOS Y CAJAS GRANDES.		', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195070', 'TABLERO CON TRIPODE EN ACRILICO Y TABLEX', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO ACRILICOP 080X120 C/TRIPODE', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195102', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195103', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195104', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195105', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195106', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195107', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195108', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195109', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195110', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195111', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195112', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195113', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESAS DE TRABAJO DE 1.80*0.70 MT CON BASE EN MADECOR DE 15 MM ENCHAPADO POR ENCIMA Y CON BORDES EN CANTO R?GIDO Y ESTRUCTURA EN TUBO CUADRADO DE 1 1/2 PULGADAS EN LAMINA CALIBRE 18', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195139', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO DE 1,30X1 XO, 74 DE ALTO, BASE 0,85X0, 60MTS EN TABLEX DE 30 MM, ENCHAPADO EN F?RMICA COLOR PLANO, REBORDES EN PVC, C?RCULOS', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195140', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO DE 1,30X1 XO, 74 DE ALTO, BASE 0,85X0, 60MTS EN TABLEX DE 30 MM, ENCHAPADO EN F?RMICA COLOR PLANO, REBORDES EN PVC, C?RCULOS', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195145', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA DE TRABAJO DE 1,30X1 XO, 74 DE ALTO, BASE 0,85X0, 60MTS EN TABLEX DE 30 MM, ENCHAPADO EN F?RMICA COLOR PLANO, REBORDES EN PVC, C?RCULOS', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195146', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195147', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195148', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195150', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195151', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195152', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195153', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195154', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195155', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195156', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195157', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195158', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195159', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195160', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195162', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195163', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195176', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195180', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195181', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195196', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA INTERLOCUTORA PL?STICA AZUL DISE?O ERGON?MICO EN ESPALDAR, TOTALMENTE RESISTENTES ALTURA HASTA ASIENTO: 44 CM, PATAS EN ACERO. COLOR AZUL. ALTO 90 CM, ANCHO 45 CM, FONDO 40 CM, MATERIAL PATAS', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195200', 'MONITOR    INDUSTRIAL', 'MARCA:SAMSUNG,SERIAL:Z7H00HCDDB0C00730,MODELO:MD-C SERIES 55\",OBSERVACIONES:SOPORTES MET?LICOS PARA PARED. CABLE DE PODER, CABLE D-SUB, CONTROL REMOTO, BATER?AS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195246', 'MESA TRAPEZOIDAL CON CUBIERTA ENCHAPADA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA TRAPEZOIDAL EN TABLEX DE 15MM DE ESPESOR, RECUBIERTA EN FORMICA BLANCA, REBORDES EN PVC CON BORDES REDONDEADOS. ESTRUCTURA MET?LICA DE ACERO TUBULAR', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195247', 'MESA TRAPEZOIDAL CON CUBIERTA ENCHAPADA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA TRAPEZOIDAL EN TABLEX DE 15MM DE ESPESOR, RECUBIERTA EN FORMICA BLANCA, REBORDES EN PVC CON BORDES REDONDEADOS. ESTRUCTURA MET?LICA DE ACERO TUBULAR', 1, 10, '75084677', '', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195276', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195277', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195278', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195279', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195280', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195281', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195282', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195284', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195286', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195288', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195289', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195291', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195293', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195294', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195295', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195299', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195312', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195313', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195314', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195315', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA FIJA M?VIL CON ASIENTO Y ESPALDAR EN POLIPROPILENO, ANAT?MICOS, CONCHA DEL ESPALDAR CON INCLINACI?N DE 20? Y PERFORACIONES OVALES, CONCHA DE', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195317', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO PARA MARCADOR SECO MEDIDAS: 1,20 DE LAGO X 1 M DE ALTO COMPUESTO POR DOS SOPORTES VERTICALES DE  0,04 X 0,04 X1,83  M DE ALTO FABRICADO EN SUPER T DE 15MM ENCHAPADOS EN FORMICA CON', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195319', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO PARA MARCADOR SECO MEDIDAS: 1,20 DE LAGO X 1 M DE ALTO COMPUESTO POR DOS SOPORTES VERTICALES DE  0,04 X 0,04 X1,83  M DE ALTO FABRICADO EN SUPER T DE 15MM ENCHAPADOS EN FORMICA CON', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195321', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO PARA MARCADOR SECO MEDIDAS: 1,20 DE LAGO X 1 M DE ALTO COMPUESTO POR DOS SOPORTES VERTICALES DE  0,04 X 0,04 X1,83  M DE ALTO FABRICADO EN SUPER T DE 15MM ENCHAPADOS EN FORMICA CON', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195322', 'TABLERO BORRABLE DE ACRILICO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLERO PARA MARCADOR SECO MEDIDAS: 1,20 DE LAGO X 1 M DE ALTO COMPUESTO POR DOS SOPORTES VERTICALES DE  0,04 X 0,04 X1,83  M DE ALTO FABRICADO EN SUPER T DE 15MM ENCHAPADOS EN FORMICA CON', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195346', 'FRESADORA   CLASE PLANEADORA CARACTERISTICA N.A.', 'MARCA: WALTER,SERIAL:.,MODELO:N/A,OBSERVACIONES: FRESA DE PLANEAR DIAM=63, Z=6, K=45, D1=22,', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195349', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BTKV 40 PORTA FRESA CORTO  D1= 22MM  L=55 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195350', 'FRESA DE CONTORNO', 'MARCA: WALTER,SERIAL:.,MODELO:N/A,OBSERVACIONES:FRESA DE ESCUADRADO DIAM= 20, Z =3, K=90, D1=20, L4=30 WALTER', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195351', 'FRESA DE CONTORNO', 'MARCA: WALTER,SERIAL:.,MODELO:N/A,OBSERVACIONES:FRESA DE ESCUADRADO DIAM= 20, Z =3, K=90, D1=20, L4=30 WALTER', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195354', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BT40 CON SISTEMA DE SUJECCION DE ALTO TORQUE-HIGH POWER CHUCK, DIAM.INT 1 1/4\" ( 31,75 MM ), L1= 4,72\" ( 119,88 MM) , KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195355', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA HPMC 10 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195356', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA HPMC 12 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195357', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA HPMC 16 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195358', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA HPMC 20 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195359', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA HPMC 25 MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195360', 'LLAVE PARA CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:LLAVE PARA CONO BT40BHPMC25 KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195361', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BTKV40 ER40, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195362', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BTKV40 ER40, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195363', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BTKV40 ER40, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195364', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BTKV40 ER40, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195366', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BT40 MANDRIL DE 1-13 MM., KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195367', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BT40 DIDRAULICO DIIAM. 20 MM.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195368', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BT40 DIDRAULICO DIIAM. 20 MM.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195369', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA D=6 MM.,  D.E= 20 MM, CONO HIDRAUL. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195370', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA D=8 MM.,  D.E= 20 MM, CONO HIDRAUL. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195371', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA D=10 MM.,  D.E= 20 MM, CONO HIDRAUL. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195372', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZA D=12 MM.,  D.E= 20 MM, CONO HIDRAUL. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195373', 'PINZA - SUJECION', 'MARCA: JIMMORE,SERIAL:.,MODELO:N/A,OBSERVACIONES:JUEGO DE 23 PINZAS ER40, JIMMORE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195381', 'CABEZA DE ALESADO PARA ACABADO - PRECISION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CABEZA DE ALESADO PARA ACABADO  FBHS DIAM. 23,90MM - 31.10MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195382', 'MANGO ALESADOR  FBHS DIA.', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"MANGO ALESADOR  FBHS DIA. 23,90-37,10 MM KM32', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195383', 'CONO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CONO BT40 CAMBIO RAPIDO KM40  D= 32 LONG-=90MM KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195384', 'PALPADOR ELECTRONICO', 'MARCA: JIMMORE,SERIAL:.,MODELO:N/A,OBSERVACIONES:PALPADOR ELECTRONICO JIMMORE', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195388', 'PALPADOR DE ALTURA', 'MARCA: JIMMORE,SERIAL:.,MODELO:N/A,OBSERVACIONES:PALPADOR DE ALTURA DE HERRAMIENTA', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195389', 'REFRACTOMETRO PORTATIL', 'MARCA: AMG,SERIAL:.,MODELO:N/A,OBSERVACIONES:REFRACTOMETRO NA RHE B32ATC', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195390', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 IZQ. PARA INSERTO WN.. 0804,  KENNAMETAL, PARA REFRENTADO Y CILINDRADO EXTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195391', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 IZQ. PARA INSERTO WN.. 0804,  KENNAMETAL, PARA REFRENTADO Y CILINDRADO EXTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195392', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 IZQ. PARA INSERTO DN..1504,  KENNAMETAL, PARA COPIADO EXTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195393', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 IZQ. PARA INSERTO DN..1504,  KENNAMETAL, PARA COPIADO EXTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195394', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 DER. KENNAMETAL PARA INSERTO TOP NOTCH N.3R.,  KENNAMETAL, PARA RANURADO Y ROSCADO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195395', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 DER. KENNAMETAL PARA INSERTO TOP NOTCH N.3R.,  KENNAMETAL, PARA RANURADO Y ROSCADO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195396', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 DER. KENNAMETAL PARA INSERTO TOP NOTCH N.3R.,  KENNAMETAL, PARA RANURADO Y ROSCADO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195397', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA HTA. EXT. 20X20 DER. KENNAMETAL PARA INSERTO TOP NOTCH N.3R.,  KENNAMETAL, PARA RANURADO Y ROSCADO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195398', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT.IZQ. D=16MM, D.MIN.=20MM., L=200MM, KENNAMETAL, PARA INSERTO CC..09, PARA CILINDRADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195399', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT.IZQ. D=16MM, D.MIN.=20MM., L=200MM, KENNAMETAL, PARA INSERTO CC..09, PARA CILINDRADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195400', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT. IZQ. D=20MM, D.MIN.=25MM., L=250MM, KENNAMETAL, PARA INSERTO CC..09, PARA CILINDRADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195401', 'PORTA INSERTOS - ADAPTADOR PARALELO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT. IZQ. D=20MM, D.MIN.=25MM., L=250MM, KENNAMETAL, PARA INSERTO CC..09, PARA CILINDRADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195402', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT.IZQ. D=16MM, D.MIN.=22MM., L=150MM, KENNAMETAL, PARA INSERTO N..2L, PARA RANURADO Y ROSCADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195403', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT.IZQ. D=16MM, D.MIN.=22MM., L=150MM, KENNAMETAL, PARA INSERTO N..2L, PARA RANURADO Y ROSCADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195404', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT. IZQ. D=20MM, D.MIN.=26MM., L=180MM, KENNAMETAL, PARA INSERTO N..2L, PARA RANURADO Y ROSCADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195405', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:BARRA INT. IZQ. D=20MM, D.MIN.=26MM., L=180MM, KENNAMETAL, PARA INSERTO N..2L, PARA RANURADO Y ROSCADO INTERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195406', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA CABEZA RANURADO FRONTAL IZQUIERDO 25X20 IMO KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195407', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA CABEZA RANURADO FRONTAL IZQUIERDO 25X20 IMO KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195408', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CABEZA PARA RANURADO FRONTAL: W=3MM, D. MIN.= 50MM,   D. MAX.= 60MM.,  PROFUNDIDAD MAX= 16MM. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195409', 'PORTA INSERTOS PARA RANURADO', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:CABEZA PARA RANURADO FRONTAL: W=3MM, D. MIN.= 50MM,   D. MAX.= 60MM.,  PROFUNDIDAD MAX= 16MM. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195410', 'PINZA - SUJECION', 'MARCA: JIMMORE,SERIAL:.,MODELO:N/A,OBSERVACIONES:JUEGO DE 12 PINZAS ER20', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195411', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZAS ER25 DIAM. 6 MM. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195412', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZAS ER25 DIAM. 8 MM. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195413', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZAS ER25 DIAM. 10 MM. KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195417', 'PINZA - SUJECION', 'MARCA: KENNAMETAL,SERIAL:.,MODELO:N/A,OBSERVACIONES:PINZAS ER25 DIAM. 6MM. KENNAMETAL, PARA FRESA GRABADO', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195418', 'PORTA INSERTOS PARA TORNEADO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA MULTIDIRECCIONAL 20X 20 IZQ., A=3MM, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195419', 'PORTA INSERTOS PARA TORNEADO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:PORTA MULTIDIRECCIONAL 20X 20 IZQ., A=3MM, KENNAMETAL', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195422', 'REFRACTOMETRO PORTATIL', 'MARCA: AMG,SERIAL:.,MODELO:N/A,OBSERVACIONES:REFRACTOMETRO NA RHE B32ATC', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195440', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195441', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195442', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195443', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195444', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195445', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195446', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195447', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195448', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195449', 'FUENTE DE PODER ESTABILIZADORA', 'MARCA:N/A,SERIAL:6EP1333-4BA00,MODELO:N/A,OBSERVACIONES:SIMATIC PM 1507 24 V/8 A STABILIZED POWER SUPPLY FOR SIMATIC S7-1500 INPUT: 120/230 V AC OUTPUT: 24 V/8 A DC', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195450', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195451', 'CPU 1516 ', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195452', 'CPU 1516 ', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195453', 'CPU 1516 ', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195454', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195455', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195456', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195457', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195458', 'CPU 1516 ', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195459', 'CPU 1516', 'MARCA:N/A,SERIAL:6ES7516-3AN00-4AB3,MODELO:N/A,OBSERVACIONES:CPU 1516?3 PN/DP, M?DULO CENTRAL CON MEMORIA CENTRAL 1 MB PARA', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195460', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195461', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195462', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195463', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195464', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195465', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195466', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195467', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195468', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195469', 'MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7521-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL INPUT MODULE DI32 X DC24V, 32 CHANNELS IN GROUPS OF 16, INPUT DELAY 0.05... 20MS, INPUT TYPE 3 (IEC 61131), DIAGNOSIS, PROCESS ALARMS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195470', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195471', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195472', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195473', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195474', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195475', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195476', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195477', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195478', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195479', 'MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7522-1BL00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, DIGITAL OUTPUT MODULE DQ 32 X 24VDC/0.5A, 32 CHANNELS IN GROUPS OF 8, 4 A PER GROUP, DIAGNOSIS, SUBSTITUTE VALUE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195480', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195481', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195482', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92195483', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195484', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195485', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195486', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195487', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195488', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195489', 'ANALOGO MODULO DE ENTRADA', 'MARCA:N/A,SERIAL:6ES7531-7KF00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG INPUT MODULE AI 8 X U/I/RTD/TC, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 8 CHANNELS IN GROUPS OF 8, COMMON MODE VOLTAGE APPR. 10 V, DIAGNOSIS, PROCESSALARMS INCL. INFEED EL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195490', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195491', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195492', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195493', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195494', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195495', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195496', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195497', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195498', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195499', 'ANALOGO MODULO DE SALIDA', 'MARCA:N/A,SERIAL:6ES7532-5HD00-0AB0,MODELO:N/A,OBSERVACIONES:SIMATIC S7-1500, ANALOG OUTPUT MODULE AQ 4 X U/I ST, 16 BITS OF RESOLUTION, ACCURACY 0.3 %, 4 CHANNELS IN GROUPS OF 4, DIAGNOSIS,', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195500', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195501', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195502', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195503', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195504', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195505', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195506', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195507', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195508', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195509', 'MEMORIA', 'MARCA:N/A,SERIAL:6ES7954-8LF02-0AA0,MODELO:N/A,OBSERVACIONES:SIMATIC S7, MEMORY CARD FOR S7-1X00 CPU/SINAMICS, 3,3 V FLASH, 24 MBYTE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195520', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195521', 'SIMATIC HMI KP900 COMFORT  ', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195522', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195523', 'SIMATIC HMI KP900 COMFORT ', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195524', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195525', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195526', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195527', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195528', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195529', 'SIMATIC HMI KP900 COMFORT', 'MARCA:N/A,SERIAL:6AV2124-1JC01-0AX0,MODELO:N/A,OBSERVACIONES:SIMATIC HMI KP900 COMFORT, COMFORT PANEL, KEY OPERATION, 9\" WIDESCREEN-TFT-DISPLAY, 16 MIL. COLORS, PROFINET INTERFACE, MPI/PROFIBUS DP INTERFACE, 12 MB USER MEMORY', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195540', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195541', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195542', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195543', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195544', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195545', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195546', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195547', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195548', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195549', 'CONVERSOR DE ENERGIA', 'MARCA:N/A,SERIAL:6SL3210-1SB12-3UA0,MODELO:N/A,OBSERVACIONES:SINAMICS S120 CONVERTER POWER MODULE PM340 INPUT: 1AC 200-240V, 50/60HZ OUTPUT: 3AC  2,3A (0,37KW) FRAME SIZE: BLOCKSIZE SIZE', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195550', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195551', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195552', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195553', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195554', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195555', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195556', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195557', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195558', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195559', 'UNIDAD DE CONTROL', 'MARCA:N/A,SERIAL:6SL3244-0BB12-1FA0,MODELO:N/A,OBSERVACIONES:SINAMICS G120 CONTROL UNIT CU240E-2 PN E-TYPE SAFETY INTEGRATED STO PROFINET 6DI, 3DO, 2AI, 2AO, MAX 1F-DI PTC/KTY INTERFACE USB- AND SD/MMC-INTERFACE PROTECTION IP20 AMBIENT TEMP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195570', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195571', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195572', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195573', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195574', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195575', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195576', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195577', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195578', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195579', 'MOTOR', 'MARCA:N/A,SERIAL:1LA7070-4YA60,MODELO:N/A,OBSERVACIONES:MO3 STD B3 0.5HP', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195580', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195581', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195582', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195583', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195584', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195585', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195586', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195587', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195588', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195589', 'TRANSMISOR  ', 'MARCA:N/A,SERIAL:7ME6520-1VJ13-2CA1,MODELO:N/A,OBSERVACIONES:SITRANS F M  MAG 5100 W NEW . DN15, 1/2 INCH ANSI B 16.5, CLASS 150 CARBON STEEL FLANGES ASTM A 105 150MICRON COATING LINER MATERIAL: HARD NBR RUBBER HASTELLOY C-276 MAG 6000', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195590', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195591', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195592', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195593', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195594', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195595', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195596', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195597', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195598', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195599', 'TRANSMISOR   ', 'MARCA:N/A,SERIAL:7ML1201-1EE00,MODELO:N/A,OBSERVACIONES:THE PROBE, ULTRASONIC LEVEL SHORT-RANGE INTEGRATED ULTRASONIC LEVEL TRANSMITTER, IDEAL FOR LIQUIDS AND SLURRIES IN OPEN OR CLOSED VESSELS MEASURING RANGE: 5 METER (16.40 FT) TRANSDUCER', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195600', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195601', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195602', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195603', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195604', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195605', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195606', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195607', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195608', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195609', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195610', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195611', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195612', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195613', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195614', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195615', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195616', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195617', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195618', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195619', 'CONVERSOR INVERSOR DE FRECUENCIA', 'MARCA:N/A,SERIAL:7ML5501-0EA10,MODELO:N/A,OBSERVACIONES:POINTEK CLS100, STAINLESS STEEL PROCESS CONNECTION COMPACT 2-WIRE INVERSE FREQUENCY SHIFT CAPACITANCE SWITCH FOR LEVEL DETECTION IN CONSTRICTED SPACES, INTER- FACES', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195620', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195621', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195622', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195623', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195624', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195625', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195626', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195627', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195628', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195629', 'TRANSMISOR DE PRESION', 'MARCA:N/A,SERIAL:7MF1567-3BD00-1GA1,MODELO:N/A,OBSERVACIONES:SITRANS P220 TRANSMITTERS FOR PRESSURE AND ABSOLUTE PRESSURE FULLY WELDED VERSION FOR HIGH-PRESSURE AND REFRIGERANT APPLICATIONS NON-LINEARITY: 0,25 PERCENT (TYPICALLY) WETTED PARTS MATERIAL', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195630', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195631', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195632', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195633', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195634', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195635', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195636', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195637', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195638', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195639', 'SENSOR DE TEMPERATURA', 'MARCA:N/A,SERIAL:7MC7511-1JA01-1AA1-Z,MODELO:N/A,OBSERVACIONES:EMPERATURE SENSOR SITRANS TS500 WITH WELDED THERMOWELL 316TI PROCESS CONNECTION: NPT 1/2\" THERMOWELL DESIGN: FORM 2/2G/2F ACC. DIN 43772, D=9 INSERTION LENGTH \" MM \" :  80...100 INITIAL:', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195640', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195641', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195642', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195643', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195644', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195645', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195646', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195647', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195648', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195649', 'TABLERO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TABLEROS ACONDIC PARA INSTN DE ELEMENT DE BANCOS DE PRUEBAS DE AUTOMAT Y SOPORTES PARA MOTOR(10 UND), TANQS (2 X C/ BANCO) PARA SIMUL DE PROC Y MEDI DE VARIAB (TEMP, PRESI?N, NIVEL Y FULJO)', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195701', 'GABINETE    ', 'MARCA:N/A,SERIAL:210067299355,MODELO:N/A,OBSERVACIONES:GABINETE DISTRIBUCI?N ?PTICA INTERNA ?840?|INCLUYE HERRAMIENTAS DE INSTALACI?N Y PAQUETES,1 | GPX378-ODF-S22C2-D2', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195723', 'CALIBRADOR DE PROCESOS MULTIFUNCI?N', 'MARCA:FLUKE,SERIAL:9329880,MODELO:FLUKE 435,OBSERVACIONES:CALIBRADOR DE PROCESOS MULTIFUNCI?N', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195775', 'EMPALMADORA ', 'MARCA:FURUKAWA,SERIAL:41438,MODELO:N/A,OBSERVACIONES:FUSIONADORA DE FIBRA OPTICA', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195777', 'IMPRESORA   CARACTERISTICA PARA ETIQUETAS TECNOLOGIA TERMICA', 'MARCA:DYMO,SERIAL:DC435005775M,MODELO:RHINO 6000,OBSERVACIONES:IMPRESORA T?RMICA PORTATIL PARA MARCAS TERMO CONTRA?BLES Y ADHESIVAS. F?CIL DE USAR Y CON TECLAS DE ACCESO R?PIDO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195779', 'TACOMETRO PORTATIL DE LECTURA DIGITAL', 'MARCA:UNI-T,SERIAL:1121163162,MODELO:UT372,OBSERVACIONES: TAC?METRO DIGITAL PARA MEDIR LA VELOCIDAD DE GIRO EN EL DIAPAS?N 10-99999.    FUNCIONES DEL TAC?METRO DIGITAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195816', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA  DE 120X60 RECTANGULAR EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS  HUMO CON CANTON RIGIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195817', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA  DE 120X60 RECTANGULAR EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS  HUMO CON CANTON RIGIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195818', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA  DE 120X60 RECTANGULAR EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS  HUMO CON CANTON RIGIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195819', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA  DE 120X60 RECTANGULAR EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS  HUMO CON CANTON RIGIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195825', 'LOCKER', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:LOCKER METALICOS DE 6 PUESTOS CON PORTACANDADOS, COLOR GRIS HUMO .170 CM DE ALTO, FRENTE 90 CM, FONDO 30 CM, ELABORADO EN L?MINA  COLD ROLLED CALIBRE 22 Y CERRADURA PORTACANDADO', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195830', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA MEGA TAPIZADO ASIENTO EN TELA NEGRA, ESPALDAR EN MALLA EL?STICA NEGRA, GRADUACI?N DE ALTURA  NEUM?TICA, BASE EN NYLON DE 5 ASPAS, RODACHINAS DE DOBLE RUEDA. BRAZOS  FIJOS EN POLIPROPILENO.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195834', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA MEGA TAPIZADO ASIENTO EN TELA NEGRA, ESPALDAR EN MALLA EL?STICA NEGRA, GRADUACI?N DE ALTURA  NEUM?TICA, BASE EN NYLON DE 5 ASPAS, RODACHINAS DE DOBLE RUEDA. BRAZOS  FIJOS EN POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195835', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA MEGA TAPIZADO ASIENTO EN TELA NEGRA, ESPALDAR EN MALLA EL?STICA NEGRA, GRADUACI?N DE ALTURA  NEUM?TICA, BASE EN NYLON DE 5 ASPAS, RODACHINAS DE DOBLE RUEDA. BRAZOS  FIJOS EN POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195839', 'SILLA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA MEGA TAPIZADO ASIENTO EN TELA NEGRA, ESPALDAR EN MALLA EL?STICA NEGRA, GRADUACI?N DE ALTURA  NEUM?TICA, BASE EN NYLON DE 5 ASPAS, RODACHINAS DE DOBLE RUEDA. BRAZOS  FIJOS EN POLIPROPILENO.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195840', 'ARMARIO O CLOSET  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO ELABORADO EN LAMINA COLD ROLLED CALIBRE 20 CON SOPORTES PORTA MANGERAS DE HIDR?ULICA Y CON BANDEJA PARA RECOGER EL ACEITE', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195848', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ANCO DE TRABAJO INDUSTRIAL, MET?LICO CON CAJONERAS. SOPORTES EN LAMINA COLD ROLLED CALIBRE 18 ENTAMBORADOS, SUPERFICIE EN MADERA PINO DE 1,50 MTS  *0,60 MTS', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195851', 'PORTA HERRAMIENTA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:BANCO PORTAHERRAMIENTAS  Y ARMAZONES DE PORTAHERRAMIENTAS CNC: IDEAL PARA TODO TIPO DE MANIPULACION DE HERRAMIENTAS PRE-FIJADA CAJ?N Y BANDEJAS SOBRE RIELES', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195852', 'PORTA HERRAMIENTA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:BANCO PORTAHERRAMIENTAS  Y ARMAZONES DE PORTAHERRAMIENTAS CNC: IDEAL PARA TODO TIPO DE MANIPULACION DE HERRAMIENTAS PRE-FIJADA CAJ?N Y BANDEJAS SOBRE RIELES', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195853', 'PORTA HERRAMIENTA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:BANCO PORTAHERRAMIENTAS  Y ARMAZONES DE PORTAHERRAMIENTAS CNC: IDEAL PARA TODO TIPO DE MANIPULACION DE HERRAMIENTAS PRE-FIJADA CAJ?N Y BANDEJAS SOBRE RIELES', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195854', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 5, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92195855', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195856', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195857', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195858', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195859', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195860', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195861', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195862', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 17, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195863', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195864', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195865', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195866', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195867', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195868', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195869', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195870', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195871', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195872', 'ARMARIO O CLOSET EN METAL', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ARMARIO MET?LICO PARA GUARDAR ELEMENTOS DE LIMPIEZA ELABORADA EN L?MINA COLD ROLLED CALIBRE 22 DE 1,80 MTS DE ALTURA *0,60 MTS DE ANCHO *0,50 MTS DE PROFUNDIDAD CONACABADOS EN PINTURA ELECTROEST?T', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195874', 'ARMARIO O CLOSET  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SISTEMA DE ALAMACENAMIENTO STORAGE WALL ELABORADO EN LAMINA COLD ROLLED CALIBRE 20 DIVIDIDO EN 2 SECCIONES DE 1,00 MTS DE ANCHO *2,00 MTS DE ALTURA  *0,50 MTS DE', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195888', 'ESCRITORIO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:ESCRITORIO EN MADECOR DE 25 MM DIMENSIONES 77X60X75 CM ESTRUCTURA MET?LICA. COMPUESTA POR DOS PEDESTALES EN A CON ACABADOS EN PINTURA ELECTROEST?TICA  EN TUBO OVAL.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195895', 'ARMARIO O CLOSET EN MADERA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MUEBLES EN MADECOR DE 15 MM CON PERCHERO Y 4 ENTREPA?OS CON PUERTA Y PATAS MET?LICAS ACERO INOXIDABLE CON CHAPA DIMENSIONES 40X140X40 CM. DEBE', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195904', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195906', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195909', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195910', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195915', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195917', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195919', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195922', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195923', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195925', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195928', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195930', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195933', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195934', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195935', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195936', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195938', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195939', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195940', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195941', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195943', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195945', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195946', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195947', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195950', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195952', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195954', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195956', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195957', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195959', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195961', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195964', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195965', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195966', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195970', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195971', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195972', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195976', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195980', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195985', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195987', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195989', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195990', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195993', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195994', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195995', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195996', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195997', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195998', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92195999', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196000', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196002', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196005', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196006', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196008', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196011', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196013', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196015', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196026', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196033', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196034', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196035', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196036', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196037', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196038', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196039', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196041', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196042', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196043', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196044', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196045', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196046', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196047', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196048', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196049', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196050', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196051', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196052', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196054', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196064', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196065', 'SILLA ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA COLOR AZUL CYAN CON LAS SIGUIENTES ESPECIFICACIONES: ASIENTO Y ESPALDAR DE UNA SOLA PIEZA, MONO CONCHA, EN CUBIERTA  PL?STICA DECORATIVA TELESC?PICA DE POLIPROPILENO.', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196070', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA DE 120X70 CM  RECTANGULAR  EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS HUMO CON CANTO R?GIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR, ESTRUCTURA PERIMETRAL POR TODO EL PER?M', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196071', 'MESA', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MESA DE 120X70 CM  RECTANGULAR  EN MADERA AGLOMERADA DE 25MM RECUBIERTA EN FORMICA GRIS HUMO CON CANTO R?GIDO TERMO FUNDIDO, CON PINTURA EN LA PARTE INFERIOR, ESTRUCTURA PERIMETRAL POR TODO EL PER?M', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196078', 'GABINETE', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:GABINETE A?REO, MET?LICO, ELABORADO EN LAMINA COLD ROLLED CALIBRE 22 CON ACABADOS EN PINTURA ELECTROST?TICA, FRANJA EN FORMICA EN SU PUERTA, CHAPA DE SEGURIDAD SISTEMA DE APERTURA OVERRAIL. MED', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196079', 'GABINETE', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:GABINETE A?REO, MET?LICO, ELABORADO EN LAMINA COLD ROLLED CALIBRE 22 CON ACABADOS EN PINTURA ELECTROST?TICA, FRANJA EN FORMICA EN SU PUERTA, CHAPA DE SEGURIDAD SISTEMA DE APERTURA OVERRAIL. MED', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92196081', 'GABINETE', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:GABINETE A?REO, MET?LICO, ELABORADO EN LAMINA COLD ROLLED CALIBRE 22 CON ACABADOS EN PINTURA ELECTROST?TICA, FRANJA EN FORMICA EN SU PUERTA, CHAPA DE SEGURIDAD SISTEMA DE APERTURA OVERRAIL. MED', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219617', 'ESTACION  DE TRABAJO MB 1', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE TRABAJO MB 1', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219618', 'EDE  - EB 141', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:EB 141', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219639', 'OSCILOSCOPIO  ', 'MARCA:DEGEM,SERIAL:EH150554,MODELO:N/A,OBSERVACIONES:100 MHZ', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219641', 'OSCILOSCOPIO  ', 'MARCA:DEGEM,SERIAL:EH140699,MODELO:N/A,OBSERVACIONES:100 MHZ', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219644', 'EDE  - INTERFASE Y COMUNICACION EB 123', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219645', 'EDE  - INTERFASE Y COMUNICACION EB 124', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219646', 'EDE  - INTERFASE Y COMUNICACION EB 125', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219647', 'EDE  - INTERFASE Y COMUNICACION EB 126', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219648', 'EDE  - INTERFASE Y COMUNICACION EB 123', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219649', 'EDE  - INTERFASE Y COMUNICACION EB 124', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219650', 'EDE  - INTERFASE Y COMUNICACION EB 125', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219651', 'EDE  - INTERFASE Y COMUNICACION EB 126', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219652', 'EDE  - INTERFASE Y COMUNICACION EB 127', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219653', 'EDE  - INTERFASE Y COMUNICACION EB 128', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE INTERFASE Y COMUNICACION EB 123', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219654', 'DETECTOR  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RADAR DIGITAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219655', 'DETECTOR  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RADAR DIGITAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219656', 'DETECTOR  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:RADAR DIGITAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219657', 'LIBRO  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE FIBRA OPTICA EB 180 QUE CONSTA DE: PATCH CORD 1000 M Y MALETIN CON TAJETA 205 Y ACCESORIOS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219658', 'LIBRO  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE FIBRA OPTICA EB 180 QUE CONSTA DE: PATCH CORD 1000 M Y MALETIN CON TAJETA 205 Y ACCESORIOS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219659', 'LIBRO  ', 'MARCA:DEGEM,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE FIBRA OPTICA EB 180 QUE CONSTA DE: PATCH CORD 1000 M Y MALETIN CON TAJETA 205 Y ACCESORIOS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219660', 'LIBRO  ', 'MARCA:DTR 5,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE REPARACION CELULARES GSM DRT 5', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219661', 'LIBRO  ', 'MARCA:DTR 5,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE REPARACION CELULARES GSM DRT 5', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219662', 'LIBRO  ', 'MARCA:DTR 5,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:DE REPARACION CELULARES GSM DRT 5', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219663', 'EDE  ', 'MARCA:DRT 6,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Y CURSO GPS DRT 6', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219664', 'EDE  ', 'MARCA:DRT 6,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Y CURSO GPS DRT 6', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219665', 'EDE  ', 'MARCA:DRT 6,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:Y CURSO GPS DRT 6', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219668', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 16, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219671', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219679', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219680', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219681', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219690', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:TRAPEZOIDAL, EN TUBO CUADRADO DE 1\"CALIBRE 20, SOLDADURA MIG, PINTURA HORNEABLE,SUPERFICIE ENTABLEX ENCHAPADO EN FORMICA CON BORDES EN PVC NEGRO SIN ENTREPA?O. MEDIDAS: DE 1.20 X 60 X 74 ALTURA.', 1, 13, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197059', 'COMPUTADOR PORTATIL  ', 'MARCA:PC SMART,SERIAL:Z266115060355,MODELO:PCSGOBNT14,OBSERVACIONES:CON ADAPTADOR CON CABLE DE PODER', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219710', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SEGUN DISE?O ELABORADO POR EL SENA ESTRUCTURA EN TUBERIA CUADRADA DE 1\" CALIBRE 20, SOLDADURA MIG,PINTURA HORNEABLE, TAPONES PLASTICOS PARA LAS PATAS, DOS SUPERFICIES EN TABLEX ENCHAPADOS EN FORMICA .', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197112', 'IMAN', 'MARCA:SNAP-ON,SERIAL:.,MODELO:N/A,OBSERVACIONES:HERRAMIENTA DE ENGANCHE MAGN?TICA		', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197117', 'CENTRIFUGA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"CENTR?FUGA CL?NICA DE MESA.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197118', 'AGITADOR   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"AGITADOR MAGNETICO. ESTRUCTURA: PL?STICA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197119', 'BALANZA DE PRESICION', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"BALANZA DE PRECISI?N.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219712', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SEGUN DISE?O ELABORADO POR EL SENA ESTRUCTURA EN TUBERIA CUADRADA DE 1\" CALIBRE 20, SOLDADURA MIG,PINTURA HORNEABLE, TAPONES PLASTICOS PARA LAS PATAS, DOS SUPERFICIES EN TABLEX ENCHAPADOS EN FORMICA .', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197120', 'DESFIBRILADOR  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"DESFIBRILADOR', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197121', 'HORNO DE CULTIVOS.INCUBADORA PARA BACTERIOLOG?A', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:HORNO DE CULTIVOS.INCUBADORA PARA BACTERIOLOG?A, CONSTRUIDA EN    ACERO INOXIDABLE Y EL INTERIOR CON ALUMINIO', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197122', 'INCUBADORA   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:INCUBADORA. CONTROLES: CONTROLADO POR MICROPROCESADOR O MICROCONTROLADOR.', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197123', 'TERMOHIGROMETRO   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TERMOHIGROMETRO. INTERVALO OPERATIVO: DE 0 A 50 ?C (DE 32 A 122 ?F), DE 0% RH A 100%   RH', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197124', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4090,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197125', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4060,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197126', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4976,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197127', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4981,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197128', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:3146,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197129', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4972,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219713', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SEGUN DISE?O ELABORADO POR EL SENA ESTRUCTURA EN TUBERIA CUADRADA DE 1\" CALIBRE 20, SOLDADURA MIG,PINTURA HORNEABLE, TAPONES PLASTICOS PARA LAS PATAS, DOS SUPERFICIES EN TABLEX ENCHAPADOS EN FORMICA .', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197130', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:3236,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197131', 'OSCILOSCOPIO   ', 'MARCA:RIGOL,SERIAL:4956,MODELO:DS1102E,OBSERVACIONES:OSCILOSOPIO DIGITAL 2 CANALES  CON LAS SIGUIENTES CARACTERISTICAS:  DISPARO EXTERNO ANCHO DE BANDA DE 100MHZ MUESTREO DE 1GS/S EN TIEMPO REAL', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197132', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4303,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197133', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4308,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197134', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4237,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197135', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4249,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197136', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4267,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197137', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:2522,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197138', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4304,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197139', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4301,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197140', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:4271,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197141', 'GENERADOR DE SE?AL   ', 'MARCA:RIGOL,SERIAL:1602,MODELO:DG1022V,OBSERVACIONES:GENERADOR DE FUNCIONES DOLE CANAL DIGITAL CON LAS SIGUIENTES CARACTERISTICAS TECNOLOG?A DDS Y 14 BITS', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197143', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197144', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');
INSERT INTO `inventarios` (`id_numero_placa`, `nombre`, `descripcion`, `id_categoria`, `id_ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('92197146', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197149', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197150', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197156', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197160', 'FUENTES TRIPLE CON DOS SALIDAS VARIABLES - SOLDADURA', 'MARCA:STARK,SERIAL:46039,MODELO:N/A,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES Y UN 5V FIJO CON 3 A. LAS VARIABLES DE SALIDA SE PUEDEN ASOCIAR AUTOM?TICAMENTE EN LA SERIE DE MANERAS , PARALELA Y SIM?TRICA DESDE EL PANEL FRONTAL (TRACKING', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197165', 'SUMINISTROS PARA LABORATORIO -  AUTOTRANSFORMADOR VARIABLE ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VARIAC: AUTOTRANSFORMADOR VARIABLE DE SELECIONANDO 2 VOLTAJES 110 VAC Y 220VAC CON UNA SALIDA DE CORRIENTE DE 10 A AC, EL EQUIPO INCLUYE BORNERA DE SALIDA PARA ENTREGAR', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197166', 'SUMINISTROS PARA LABORATORIO -  AUTOTRANSFORMADOR VARIABLE ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:VARIAC: AUTOTRANSFORMADOR VARIABLE DE SELECIONANDO 2 VOLTAJES 110 VAC Y 220VAC CON UNA SALIDA DE CORRIENTE DE 10 A AC, EL EQUIPO INCLUYE BORNERA DE SALIDA PARA ENTREGAR', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219717', 'MESA  ', 'MARCA:N/A,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:SEGUN DISE?O ELABORADO POR EL SENA ESTRUCTURA EN TUBERIA CUADRADA DE 1\" CALIBRE 20, SOLDADURA MIG,PINTURA HORNEABLE, TAPONES PLASTICOS PARA LAS PATAS, DOS SUPERFICIES EN TABLEX ENCHAPADOS EN FORMICA .', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197173', 'PRESETEADOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"ZETEADOR DE ALTURAS MAGNETICO CON COMPARADOR DE CARATULA FRONTAL PARA FRESADORA', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197174', 'PRESETEADOR', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:\"ZETEADOR DE ALTURAS MAGNETICO CON COMPARADOR DE CARATULA FRONTAL PARA FRESADORA', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197181', 'CALIBRADOR - MICROMETRO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MICR?METRO EXTERNO, DIGITAL 0-25MM', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197182', 'CALIBRADOR - MICROMETRO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MICR?METRO EXTERNO, DIGITAL 0-25MM', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197183', 'CALIBRADOR - MICROMETRO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MICR?METRO EXTERNO, DIGITAL 0-25MM', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197184', 'CALIBRADOR - MICROMETRO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:MICR?METRO EXTERNO, DIGITAL 0-25MM', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197276', 'MONITOR   ', 'MARCA:SAMSUNG,SERIAL:00787Y,MODELO:DME55,OBSERVACIONES:N/A', 1, 8, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197277', 'MONITOR   ', 'MARCA:SAMSUNG,SERIAL:00841J,MODELO:DME55,OBSERVACIONES:N/A', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197282', 'TELEVISOR', 'MARCA:LG,SERIAL:601RMFP22195,MODELO:43LX540S,OBSERVACIONES:TELEVISOR DE 43 PULGADAS', 1, 18, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197283', 'TELEVISOR', 'MARCA:LG,SERIAL:601RMRH3B206,MODELO:43LX540S,OBSERVACIONES:TELEVISOR 43 PULGADAS', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197284', 'TELEVISOR   ', 'MARCA:SAMSUNG,SERIAL:500431K,MODELO:UN55J6300AK,OBSERVACIONES:SMART TV', 1, 6, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197645', 'TERMOMETRO ', 'MARCA:FLUKE,SERIAL:14090355,MODELO:UT-04,OBSERVACIONES:TERM?METRO VISUAL INFRARROJO VT04 C?MARA TERMOGR?FICA?', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197744', 'FUENTE DE PODER ', 'MARCA:BK PRECISION,SERIAL:G16177,MODELO:1672,OBSERVACIONES:FUENTES TRIPLE CON DOS SALIDAS  VARIABLES DE 0 A 32 VDC Y CON CORRIENTE DE 0 A 6 A Y UN 5V FIJO CON 3 A.', 1, 11, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197745', 'OSCILOSCOPIO   ', 'MARCA:UNI-T,SERIAL:15476,MODELO:UTD-1102,OBSERVACIONES:OSCILOSCOPIO DIGITAL DE DOS CANALES. REF. UTD1102C CON EL ANCHO DE BANDA 100 MHZ, FRECUENCIA DE MUESTREO 500 MSA/S Y MEMORIA DE 2 ? 512 K.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197746', 'OSCILOSCOPIO   ', 'MARCA:UNI-T,SERIAL:02691,MODELO:UTD-1102,OBSERVACIONES:OSCILOSCOPIO DIGITAL DE DOS CANALES. REF. UTD1102C CON EL ANCHO DE BANDA 100 MHZ, FRECUENCIA DE MUESTREO 500 MSA/S Y MEMORIA DE 2 ? 512 K.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197747', 'OSCILOSCOPIO   ', 'MARCA:UNI-T,SERIAL:02692,MODELO:UTD-1102,OBSERVACIONES:OSCILOSCOPIO DIGITAL DE DOS CANALES. REF. UTD1102C CON EL ANCHO DE BANDA 100 MHZ, FRECUENCIA DE MUESTREO 500 MSA/S Y MEMORIA DE 2 ? 512 K.', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197748', 'ACCESORIOS PARA CAMARA', 'MARCA:ALHUA,SERIAL:58165,MODELO:MWW2EJ6,OBSERVACIONES:DVR TURBO HD DE 8 CANALES', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197763', 'CAMARA   ', 'MARCA:ALHUA,SERIAL:PAN00003,MODELO:DHSSD6C23,OBSERVACIONES:CIBERDOMO PTZ ZOOM 30X/36X IR', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197774', 'EQUIPO QUE DESPLIEGA EN PANTALLA - ENFERMERIA', 'MARCA:EDAN,SERIAL:12007,MODELO:IM70,OBSERVACIONES:EQUIPO QUE DESPLIEGA EN PANTALLA: ELECTROCARDIOGRAMA, FRECUENCIA CARDIACA, FRECUENCIA RESPIRATORIA, TEMPERATURA, PRESI?N NO INVASIVA', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197775', 'REGULADOR DIGITAL PARA MANIFOLD DE OXIGENO', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:UNIDAD DE REGULACI?N AUTOM?TICA DIGITAL PARA MANIFOLD DE OXIGENO DE 2X1.CARACTER?STICAS: ALIMENTACI?N: 120 VCA, 50 A 60 HZ - CONEXI?N DE PUNTO ?NICO, PRESI?N DE ENTRADA 2200 PSIG', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197853', 'SILLA  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SILLA PL?STICA SIN BRAZOS AZUL', 1, 10, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197873', 'TABLET', 'MARCA:SAMSUNG,SERIAL:  R52HA2ALFWV,MODELO:SM-P585M,OBSERVACIONES:TABLET GALAXY TAB A 10,1\" SM P585', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197887', 'UPS', 'MARCA:APC BY SCHNEIDER,SERIAL:4B16S1P34726,MODELO:BR1500G,OBSERVACIONES:UPS REGULADA 1500G: MAGNITUD: PANTALLA 27 PULGADAS DIAGONAL, ALTO: 20.3 PULGADAS (51.6 CM), ANCHO: 25.6 PULGADAS (65.0 CM)', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197981', 'CONJUNTO SOLAR - PANEL ENERGIA SOLAR FOTOVOLTAICA', 'MARCA:.,SERIAL:.,MODELO:.,OBSERVACIONES:PANEL SOLAR POTENCIA DEL PANEL SOLAR: 80 WP', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92197995', 'IMPRESORA  3D', 'MARCA:.,SERIAL:.,MODELO:.,OBSERVACIONES:IMPRESORA 3D DAVINCI', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198009', 'CAMARA DE VIDEO FULL HD MEMORIA 16 GB ', 'MARCA:.,SERIAL:.,MODELO:.,OBSERVACIONES:CAMARA HD FPV', 1, 1, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198131', 'TELEVISOR   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SMART TV 55\"', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198132', 'TELEVISOR   ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:SMART TV 55\"', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198146', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198147', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198148', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198149', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198150', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198152', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198154', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198155', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198156', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198157', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198158', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198160', 'MOUSE   ', 'MARCA:N/A,SERIAL:.,MODELO:DX-110USB,OBSERVACIONES:MOUSE DX-11USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198161', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198162', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198163', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198164', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198165', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198166', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198167', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198168', 'TECLADO   CARACTERISTICA OPTICO USB', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:TECLADO KB-125USB', 1, 3, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198169', 'ROUTER O ENRUTADOR ', 'MARCA:N/A,SERIAL:N/A,MODELO:.,OBSERVACIONES:Modulo Siemens', 1, 12, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('92198176', 'TALADRO  ', 'MARCA:FESTO,SERIAL:8885001105,MODELO:DGE-12-100-ZR,OBSERVACIONES:REPOSISICION DE TALADRO AULA MOVIL SINIESTRO 220116901701127', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219973', 'TARJETA DE INTERFAZ DE RED  ', 'MARCA:BOSCH,SERIAL:5935532,MODELO:N/A,OBSERVACIONES:HOMBRE MAQUINA VEP40.2', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219974', 'ESTRUCTURA  ', 'MARCA:BOSCH,SERIAL:N/A,MODELO:N/A,OBSERVACIONES:METALICA PARA ENSAMBLE DE ROBOT SCARA SR4', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219976', 'BRAZO ARTICULADO TX40', 'MARCA:BOSCH,SERIAL:F07/569FA1/A/03,MODELO:N/A,OBSERVACIONES:BRAZO ARTICULADO TX40', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('9219977', 'CONTROLADOR LOGICO PROGRAMABLE (PLC) ', 'MARCA:BOSCH,SERIAL:0816,MODELO:N/A,OBSERVACIONES:CON SOFTWARE Y ESTRUCTURA CS8C TX40 TEACHING BOX CP1 D 21142102', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('922618470', 'TALADRO  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:DC HERRRAMIENTA DE MECANIZADO DE LOS MODULOS MPS', 1, 9, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('922911586', 'ARRANCADOR  ', 'MARCA:SIEMENS,SERIAL:N/A,MODELO:3RW4422-1BC34,OBSERVACIONES:ARRANCADOR SUAVE SIRIUS, VALORES PARA 460V, 50GRADOS, ESTANDAR: 26A, 15HP, RAIZ DE-3: 45A, 30HP, AC 200-460V, AC 115V, BORNES DE TORNILLO', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('922911590', 'MOTOR - TRIFASICO', 'MARCA:SIEMENS,SERIAL:N/A,MODELO:1LA7093-2YB60,OBSERVACIONES:MOTOR TRIF?SICO, USO GENERAL, NORMA IEC, NACIONAL, CARCASA EN ALUMINIO, SERIE 1LA7, TAMA?O CONSTRUCTIVO IEC090, NIVEL DE EFICIENCIA IE1, FRECUENCIA 60, VELOCIDAD SINCR?NICA 3600 RPM', 1, 15, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('922916119', 'INSUMOS ELECTRICOS   CARACTERISTICA A COLOR NOMBRE PANTALLA TACTIL', 'MARCA:SIEMENS,SERIAL:C5F62910,MODELO:6AV6647-0AJ11-3AXO,OBSERVACIONES:INTERFAZ HOMBRE MAQUINA SIMATIC HMI KP400 COLOR BASICO PN, PANEL BASICO, OPERACION TECLA DISPLAY TFT ANCHO DE PANTALLA DE 4\", 256 COLORES, INTERFAZ PROFINET, CONFIGURABLE DESDE WINCC BA', 1, 14, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('93062199', 'CPU  ', 'MARCA:N/A,SERIAL:9VNNNL1,MODELO:N/A,OBSERVACIONES:SHP MTL, SYSM, MSMT, OPTIPL, EMRP VISTA HOME BASC  SP1  OPTIPLEX 380 MT  BASE STD.  CHASSIS INSTRUSION SWITCH. INTEGRADED  VIDEO, GMA  4500 OPTI 360 HEAT  SINK MT RESOURCE DVD  W/DIAGS , DRI  CYBERLIN', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('93062218', 'CPU  ', 'MARCA:N/A,SERIAL:9VRLNL1,MODELO:N/A,OBSERVACIONES:SHP MTL, SYSM, MSMT, OPTIPL, EMRP VISTA HOME BASC  SP1  OPTIPLEX 380 MT  BASE STD.  CHASSIS INSTRUSION SWITCH. INTEGRADED  VIDEO, GMA  4500 OPTI 360 HEAT  SINK MT RESOURCE DVD  W/DIAGS , DRI  CYBERLIN', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('93062230', 'CPU  ', 'MARCA:N/A,SERIAL:9VTDNL1,MODELO:N/A,OBSERVACIONES:SHP MTL, SYSM, MSMT, OPTIPL, EMRP VISTA HOME BASC  SP1  OPTIPLEX 380 MT  BASE STD.  CHASSIS INSTRUSION SWITCH. INTEGRADED  VIDEO, GMA  4500 OPTI 360 HEAT  SINK MT RESOURCE DVD  W/DIAGS , DRI  CYBERLIN', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('93062240', 'CPU  ', 'MARCA:N/A,SERIAL:9VVHNL1,MODELO:N/A,OBSERVACIONES:SHP MTL, SYSM, MSMT, OPTIPL, EMRP VISTA HOME BASC  SP1  OPTIPLEX 380 MT  BASE STD.  CHASSIS INSTRUSION SWITCH. INTEGRADED  VIDEO, GMA  4500 OPTI 360 HEAT  SINK MT RESOURCE DVD  W/DIAGS , DRI  CYBERLIN', 1, 4, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03'),
('95435529', 'IMPRESORA  ', 'MARCA:N/A,SERIAL:.,MODELO:N/A,OBSERVACIONES:EN FRECUENCIA HF 13.56MHZ', 1, 7, '75084677', 'A', '2023-09-14 15:13:03', '2023-09-14 15:13:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(26, '2023_08_01_203114_create_plan_mejoramientos_table', 2),
(27, '2023_08_01_215424_create_traza_comites_table', 2),
(28, '2023_08_01_163454_create_partes_table', 3),
(29, '2023_08_22_202723_categorias', 3),
(30, '2023_08_22_202757_ambientes', 3),
(31, '2023_08_22_202807_inventarios', 3),
(32, '2023_08_22_202816_tipo_nov_ambientes', 3),
(33, '2023_08_22_202841_asignacion_ambientes', 3),
(34, '2023_08_22_202904_detalle_asignaciones', 3),
(35, '2023_08_23_220949_tipo_practicas', 3),
(36, '2023_08_23_221001_etapas', 3),
(37, '2023_08_23_221022_departamentos', 3),
(38, '2023_08_23_221035_municipios', 3),
(39, '2023_08_23_221100_estado_practicantes', 3),
(40, '2023_08_23_221129_practicas', 3),
(41, '2023_08_23_221147_detalle_practicas', 3),
(42, '2023_08_23_221156_visitas', 3),
(43, '2023_09_01_153746_create_deserciones_table', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos`
--

CREATE TABLE `modulos` (
  `id_modulo` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modulos`
--

INSERT INTO `modulos` (`id_modulo`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1000, 'Gestión de Usuarios', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(2000, 'Asistencia', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(3000, 'Comité Organizador', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(4000, 'Seguimiento a Prácticas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(6000, 'Ambientes Físicos', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(7000, 'Horas Nocturnas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(8000, 'Analítica', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02'),
(9000, 'Ayudas', '75084677', 'A', '2023-10-16 16:47:02', '2023-10-16 16:47:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motivocitaciones`
--

CREATE TABLE `motivocitaciones` (
  `id_motivo_citacion` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `es_falta` char(1) NOT NULL,
  `solicitante` int(11) NOT NULL,
  `justificacion` varchar(2000) NOT NULL,
  `prioridad` char(1) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `novedades`
--

CREATE TABLE `novedades` (
  `id_novedad` int(11) NOT NULL,
  `id_tipo_novedad` int(11) NOT NULL,
  `categoria` char(1) NOT NULL,
  `id_asistencia` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `justificacion` varchar(500) NOT NULL,
  `id_documento` int(11) DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partes`
--

CREATE TABLE `partes` (
  `id_parte` int(11) NOT NULL,
  `id_comite` int(11) DEFAULT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `id_motivo_citacion` int(11) DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id_permiso` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `id_modulo` int(11) NOT NULL,
  `id_formulario` int(11) NOT NULL,
  `lectura` char(1) NOT NULL DEFAULT '0',
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id_permiso`, `id_rol`, `id_modulo`, `id_formulario`, `lectura`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1000, 1100, '0', '75084677', 'A', '2023-12-15 13:18:00', '2023-12-18 01:05:53'),
(2, 1, 1000, 1200, '0', '75084677', 'A', '2023-12-15 13:18:02', '2023-12-15 13:18:02'),
(3, 1, 1000, 1300, '0', '75084677', 'A', '2023-12-15 13:18:03', '2023-12-15 13:18:03'),
(4, 1, 1000, 1400, '0', '75084677', 'A', '2023-12-17 17:44:53', '2023-12-17 17:44:53'),
(7, 1, 2000, 2100, '0', '75084677', 'A', '2023-12-17 10:51:37', '2023-12-17 10:51:37'),
(8, 1, 2000, 2200, '0', '75084677', 'A', '2023-12-17 10:51:39', '2023-12-17 10:51:39'),
(9, 1, 2000, 2300, '0', '75084677', 'A', '2023-12-17 10:51:39', '2023-12-17 10:51:39'),
(10, 1, 2000, 2400, '0', '75084677', 'A', '2023-12-17 10:51:40', '2023-12-17 10:51:40'),
(11, 1, 2000, 2500, '0', '75084677', 'A', '2023-12-17 10:51:41', '2023-12-17 10:51:41'),
(12, 1, 2000, 2600, '0', '75084677', 'A', '2023-12-17 10:51:44', '2023-12-17 10:51:44'),
(13, 1, 2000, 2700, '0', '75084677', 'A', '2023-12-17 10:51:45', '2023-12-17 10:51:45'),
(14, 1, 2000, 2800, '0', '75084677', 'A', '2023-12-17 10:51:45', '2023-12-17 10:51:45'),
(15, 1, 3000, 3100, '0', '75084677', 'A', '2023-12-17 10:56:50', '2023-12-17 10:56:50'),
(16, 1, 3000, 3200, '0', '75084677', 'A', '2023-12-17 10:56:50', '2023-12-17 10:56:50'),
(17, 1, 3000, 3300, '0', '75084677', 'A', '2023-12-17 10:56:51', '2023-12-17 10:56:51'),
(18, 1, 3000, 3400, '0', '75084677', 'A', '2023-12-17 10:56:54', '2023-12-17 10:56:54'),
(19, 1, 4000, 4100, '0', '75084677', 'A', '2023-12-17 10:59:37', '2023-12-17 10:59:37'),
(20, 1, 4000, 4200, '0', '75084677', 'A', '2023-12-17 10:59:38', '2023-12-17 10:59:38'),
(21, 1, 4000, 4300, '0', '75084677', 'A', '2023-12-17 10:59:39', '2023-12-17 10:59:39'),
(22, 1, 6000, 6100, '0', '75084677', 'A', '2023-12-17 11:11:42', '2023-12-17 11:11:42'),
(23, 1, 6000, 6200, '0', '75084677', 'A', '2023-12-17 11:11:43', '2023-12-17 11:11:43'),
(24, 1, 6000, 6300, '0', '75084677', 'A', '2023-12-17 11:11:44', '2023-12-17 11:11:44'),
(25, 1, 6000, 6400, '0', '75084677', 'A', '2023-12-17 11:11:45', '2023-12-17 11:11:45'),
(26, 1, 6000, 6500, '0', '75084677', 'A', '2023-12-17 11:11:46', '2023-12-17 11:11:46'),
(27, 1, 6000, 6600, '0', '75084677', 'A', '2023-12-17 11:11:46', '2023-12-17 11:11:46'),
(28, 1, 9000, 9100, '0', '75084677', 'A', '2023-12-17 11:19:26', '2023-12-17 11:19:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planmejoramientos`
--

CREATE TABLE `planmejoramientos` (
  `id_plan_mejoramiento` int(11) NOT NULL,
  `id_comite` int(11) NOT NULL,
  `actividad` varchar(300) NOT NULL,
  `fecha_entrega` date NOT NULL,
  `responsable` int(11) NOT NULL,
  `evidencia` varchar(50) DEFAULT NULL,
  `aprobado` char(1) DEFAULT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `practicas`
--

CREATE TABLE `practicas` (
  `id_practica` int(11) NOT NULL,
  `id_ficha_academica` int(11) NOT NULL,
  `responsable` varchar(20) NOT NULL,
  `lider` varchar(20) NOT NULL,
  `observacion` varchar(300) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programas`
--

CREATE TABLE `programas` (
  `id_programa` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `coordinador` varchar(20) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'Administrador del sistema', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 02:17:11'),
(2, 'Coordinador', 'Coordinador para un programa académico', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:49'),
(3, 'Instructor', 'Instructor y orientador del curso', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:54'),
(4, 'Aprendiz', 'Usuario aprendiz para un programa', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 09:15:02'),
(5, 'Practicante', 'Usuario aprendiz en modalidad de practicante.', '75084677', 'A', '2023-06-16 10:00:00', '2023-06-20 09:14:34'),
(6, 'Asesor Consultor', 'Usuario que accede al sistema en modo consulta', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:51'),
(7, 'Analista de Desarrollo', 'Soporte técnico y de implementación del sistema', '75084677', 'A', '2023-08-02 23:13:25', '2023-08-02 23:13:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipodecisiones`
--

CREATE TABLE `tipodecisiones` (
  `id_tipo_decision` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipodecisiones`
--

INSERT INTO `tipodecisiones` (`id_tipo_decision`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'En proceso', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(2, 'Llamado de atención verbal', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(3, 'Llamado de atención escrito', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(4, 'Plan de Mejoramiento', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(5, 'Condicionamiento de matrícula', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55'),
(6, 'Cancelación Matrícula', 1053773821, 'A', '2023-09-25 19:22:55', '2023-09-25 19:22:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiponovedades`
--

CREATE TABLE `tiponovedades` (
  `id_tipo_novedad` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tiponovedades`
--

INSERT INTO `tiponovedades` (`id_tipo_novedad`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(112, 'Enfermedad', 'Enfermedad', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-07 00:29:54'),
(113, 'Calamidad Domestica', 'Calamidad Domestica', '75084677', 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(114, 'Permiso Laboral', 'Permiso Laboral', '75084677', 'A', '2023-06-16 10:00:00', '2023-07-01 20:10:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_nov_ambientes`
--

CREATE TABLE `tipo_nov_ambientes` (
  `id_tipo_novedad` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_nov_ambientes`
--

INSERT INTO `tipo_nov_ambientes` (`id_tipo_novedad`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Ambiente, aula o laboratorio', '1004353464', 'A', '2023-09-08 06:05:17', '2023-09-08 06:05:17'),
(2, 'Equipos, máquinas y mobiliario', '1004353464', 'A', '2023-09-08 06:05:40', '2023-09-08 06:05:40'),
(3, 'Materiales de formación', '1004353464', 'A', '2023-09-08 06:06:02', '2023-09-08 06:06:02'),
(4, 'Biblioteca y bibliografía', '1004353464', 'A', '2023-09-08 06:06:25', '2023-09-08 06:06:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_practicas`
--

CREATE TABLE `tipo_practicas` (
  `id_tipo_practica` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_practicas`
--

INSERT INTO `tipo_practicas` (`id_tipo_practica`, `nombre`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Pasantia', '1004684753', 'A', '2023-10-05 13:34:07', '2023-10-05 13:34:07'),
(2, 'Contrato de aprendizaje', '1004684753', 'A', '2023-10-05 13:34:07', '2023-10-05 13:34:07'),
(3, 'Vinculación laboral', '1004684753', 'A', '2023-10-05 13:34:07', '2023-10-05 13:34:07'),
(4, 'Proyecto productivo', '1004684753', 'A', '2023-10-05 13:34:07', '2023-10-05 13:34:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `foto` longtext DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `id_usuario`, `foto`, `usermod_at`, `status_at`) VALUES
(1, 'Admin', 'admin@sena.edu.co', NULL, '$2y$10$ZP7tDvVdq87oCjQiIlyLeuZF0TCdTSSR8tMC08cZ7hFfHIv3wYCO2', NULL, '2023-12-01 05:00:00', '2023-12-18 00:43:04', '1010101010', NULL, '1010101010', 'A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` varchar(20) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `apellido`, `correo`, `telefono`, `direccion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
('1010101010', 1, 'Administrador', 'General', 'admin@sena.edu.co', '3101010101', 'Kilómetro 10 vía al Magdalena, Manizales', '1010101010', 'A', '2023-12-18 00:19:29', '2023-12-18 00:19:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitas`
--

CREATE TABLE `visitas` (
  `id_visita` int(11) NOT NULL,
  `id_usuario` varchar(20) NOT NULL,
  `fecha` date NOT NULL,
  `atendido` varchar(150) NOT NULL,
  `observaciones` varchar(1000) NOT NULL,
  `usermod_at` varchar(20) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`id_agenda`),
  ADD KEY `FK_AGENDA_COMITE` (`id_comite`);

--
-- Indices de la tabla `ambientes`
--
ALTER TABLE `ambientes`
  ADD PRIMARY KEY (`id_ambiente`);

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id_area`);

--
-- Indices de la tabla `asignacion_ambientes`
--
ALTER TABLE `asignacion_ambientes`
  ADD PRIMARY KEY (`id_asignacion_ambiente`),
  ADD KEY `FK_ASIG_AMBI_AMBIENTE` (`id_ambiente`),
  ADD KEY `FK_ASIGNACION_AMBIENTE_USUARIO` (`solicitante`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD KEY `fk_asistencia_ficha_academica` (`id_ficha_academica`),
  ADD KEY `FK_ID_AMBIENTE` (`id_ambiente`);

--
-- Indices de la tabla `asistencias_read`
--
ALTER TABLE `asistencias_read`
  ADD PRIMARY KEY (`id_asistencia`,`id_usuario`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `comites`
--
ALTER TABLE `comites`
  ADD PRIMARY KEY (`id_comite`),
  ADD KEY `FK_COMITE_ESTADO_COMITE` (`id_estado_comite`),
  ADD KEY `FK_COMITE_MOTIVO_CITACION` (`id_motivo_citacion`),
  ADD KEY `FK_COMITE_TIPO_DECISION` (`id_tipo_decision`);

--
-- Indices de la tabla `deserciones`
--
ALTER TABLE `deserciones`
  ADD PRIMARY KEY (`id_desercion`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `detalle_asignaciones`
--
ALTER TABLE `detalle_asignaciones`
  ADD PRIMARY KEY (`id_detalle_asignacion`),
  ADD KEY `FK_DET_ASIG_AMBIENTE` (`id_asignacion_ambiente`),
  ADD KEY `FK_DET_ASIG_INVENTARIO` (`id_numero_placa`),
  ADD KEY `FK_DET_ASIG_TIPO_NOV_AMB` (`id_tipo_novedad`);

--
-- Indices de la tabla `detalle_practicas`
--
ALTER TABLE `detalle_practicas`
  ADD PRIMARY KEY (`id_detalle_practica`),
  ADD KEY `FK_DET_PRAC_TPRACTICA` (`id_tipo_practica`),
  ADD KEY `FK_DET_PRAC_PRACTICA` (`id_practica`);

--
-- Indices de la tabla `docplantillas`
--
ALTER TABLE `docplantillas`
  ADD PRIMARY KEY (`id_doc_plantilla`);

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id_documento`),
  ADD KEY `FK_DOCUMENTO_USUARIO` (`id_usuario`);

--
-- Indices de la tabla `estadocomites`
--
ALTER TABLE `estadocomites`
  ADD PRIMARY KEY (`id_estado_comite`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `fichaacademicas`
--
ALTER TABLE `fichaacademicas`
  ADD PRIMARY KEY (`id_ficha_academica`),
  ADD KEY `fk_ficha_academica_programa` (`id_programa`);

--
-- Indices de la tabla `formularios`
--
ALTER TABLE `formularios`
  ADD PRIMARY KEY (`id_formulario`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id_grupo`),
  ADD KEY `fk_grupo_ficha_academica` (`id_ficha_academica`),
  ADD KEY `fk_grupo_usuario` (`id_usuario`);

--
-- Indices de la tabla `inventarios`
--
ALTER TABLE `inventarios`
  ADD PRIMARY KEY (`id_numero_placa`),
  ADD KEY `FK_INVENTARIO_AMBIENTE` (`id_ambiente`),
  ADD KEY `FK_INVENTARIO_CATEGORIA` (`id_categoria`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `modulos`
--
ALTER TABLE `modulos`
  ADD PRIMARY KEY (`id_modulo`);

--
-- Indices de la tabla `motivocitaciones`
--
ALTER TABLE `motivocitaciones`
  ADD PRIMARY KEY (`id_motivo_citacion`),
  ADD KEY `FK_MOTIVOCITACIONES_USUARIO` (`id_usuario`);

--
-- Indices de la tabla `novedades`
--
ALTER TABLE `novedades`
  ADD PRIMARY KEY (`id_novedad`),
  ADD KEY `fk_novedad_asistencia` (`id_asistencia`),
  ADD KEY `fk_novedad_tipo_novedad` (`id_tipo_novedad`),
  ADD KEY `FK_novedad_documento` (`id_documento`);

--
-- Indices de la tabla `partes`
--
ALTER TABLE `partes`
  ADD PRIMARY KEY (`id_parte`),
  ADD KEY `FK_PARTE_COMITE` (`id_comite`),
  ADD KEY `FK_PARTE_USUARIO` (`id_usuario`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id_permiso`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `planmejoramientos`
--
ALTER TABLE `planmejoramientos`
  ADD PRIMARY KEY (`id_plan_mejoramiento`),
  ADD KEY `FK_PLANMEJORAMIENTOS` (`id_comite`);

--
-- Indices de la tabla `practicas`
--
ALTER TABLE `practicas`
  ADD PRIMARY KEY (`id_practica`),
  ADD KEY `FK_PRACTICA_USUARIO` (`responsable`),
  ADD KEY `FK_PRACTICA_FACADEMICA` (`id_ficha_academica`);

--
-- Indices de la tabla `programas`
--
ALTER TABLE `programas`
  ADD PRIMARY KEY (`id_programa`),
  ADD KEY `fk_programa_area` (`id_area`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `tipodecisiones`
--
ALTER TABLE `tipodecisiones`
  ADD PRIMARY KEY (`id_tipo_decision`);

--
-- Indices de la tabla `tiponovedades`
--
ALTER TABLE `tiponovedades`
  ADD PRIMARY KEY (`id_tipo_novedad`);

--
-- Indices de la tabla `tipo_nov_ambientes`
--
ALTER TABLE `tipo_nov_ambientes`
  ADD PRIMARY KEY (`id_tipo_novedad`);

--
-- Indices de la tabla `tipo_practicas`
--
ALTER TABLE `tipo_practicas`
  ADD PRIMARY KEY (`id_tipo_practica`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `fk_usuario_rol` (`id_rol`);

--
-- Indices de la tabla `visitas`
--
ALTER TABLE `visitas`
  ADD PRIMARY KEY (`id_visita`),
  ADD KEY `FK_VISITA_USUARIO` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencias_read`
--
ALTER TABLE `asistencias_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `id_grupo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9144;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1053773822;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `agendas`
--
ALTER TABLE `agendas`
  ADD CONSTRAINT `FK_AGENDA_COMITE` FOREIGN KEY (`id_comite`) REFERENCES `comites` (`id_comite`);

--
-- Filtros para la tabla `asignacion_ambientes`
--
ALTER TABLE `asignacion_ambientes`
  ADD CONSTRAINT `FK_ASIGNACION_AMBIENTE_USUARIO` FOREIGN KEY (`solicitante`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `FK_ASIG_AMBI_AMBIENTE` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`);

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `FK_ID_AMBIENTE` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`),
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`),
  ADD CONSTRAINT `fk_asistencia_ficha_academica` FOREIGN KEY (`id_ficha_academica`) REFERENCES `fichaacademicas` (`id_ficha_academica`);

--
-- Filtros para la tabla `comites`
--
ALTER TABLE `comites`
  ADD CONSTRAINT `FK_COMITE_ESTADO_COMITE` FOREIGN KEY (`id_estado_comite`) REFERENCES `estadocomites` (`id_estado_comite`),
  ADD CONSTRAINT `FK_COMITE_MOTIVO_CITACION` FOREIGN KEY (`id_motivo_citacion`) REFERENCES `motivocitaciones` (`id_motivo_citacion`),
  ADD CONSTRAINT `FK_COMITE_TIPO_DECISION` FOREIGN KEY (`id_tipo_decision`) REFERENCES `tipodecisiones` (`id_tipo_decision`);

--
-- Filtros para la tabla `detalle_asignaciones`
--
ALTER TABLE `detalle_asignaciones`
  ADD CONSTRAINT `FK_DET_ASIG_AMBIENTE` FOREIGN KEY (`id_asignacion_ambiente`) REFERENCES `asignacion_ambientes` (`id_asignacion_ambiente`),
  ADD CONSTRAINT `FK_DET_ASIG_INVENTARIO` FOREIGN KEY (`id_numero_placa`) REFERENCES `inventarios` (`id_numero_placa`),
  ADD CONSTRAINT `FK_DET_ASIG_TIPO_NOV_AMB` FOREIGN KEY (`id_tipo_novedad`) REFERENCES `tipo_nov_ambientes` (`id_tipo_novedad`);

--
-- Filtros para la tabla `detalle_practicas`
--
ALTER TABLE `detalle_practicas`
  ADD CONSTRAINT `FK_DET_PRAC_TPRACTICA` FOREIGN KEY (`id_tipo_practica`) REFERENCES `tipo_practicas` (`id_tipo_practica`);

--
-- Filtros para la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `FK_DOCUMENTO_USUARIO` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `fichaacademicas`
--
ALTER TABLE `fichaacademicas`
  ADD CONSTRAINT `fk_ficha_academica_programa` FOREIGN KEY (`id_programa`) REFERENCES `programas` (`id_programa`);

--
-- Filtros para la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD CONSTRAINT `fk_grupo_ficha_academica` FOREIGN KEY (`id_ficha_academica`) REFERENCES `fichaacademicas` (`id_ficha_academica`),
  ADD CONSTRAINT `fk_grupo_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `inventarios`
--
ALTER TABLE `inventarios`
  ADD CONSTRAINT `FK_INVENTARIO_AMBIENTE` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`),
  ADD CONSTRAINT `FK_INVENTARIO_CATEGORIA` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

--
-- Filtros para la tabla `motivocitaciones`
--
ALTER TABLE `motivocitaciones`
  ADD CONSTRAINT `FK_MOTIVOCITACIONES_USUARIO` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `novedades`
--
ALTER TABLE `novedades`
  ADD CONSTRAINT `fk_novedad_asistencia` FOREIGN KEY (`id_asistencia`) REFERENCES `asistencias` (`id_asistencia`),
  ADD CONSTRAINT `fk_novedad_tipo_novedad` FOREIGN KEY (`id_tipo_novedad`) REFERENCES `tiponovedades` (`id_tipo_novedad`);

--
-- Filtros para la tabla `partes`
--
ALTER TABLE `partes`
  ADD CONSTRAINT `FK_PARTE_COMITE` FOREIGN KEY (`id_comite`) REFERENCES `comites` (`id_comite`),
  ADD CONSTRAINT `FK_PARTE_USUARIO` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `planmejoramientos`
--
ALTER TABLE `planmejoramientos`
  ADD CONSTRAINT `FK_PLANMEJORAMIENTOS` FOREIGN KEY (`id_comite`) REFERENCES `comites` (`id_comite`),
  ADD CONSTRAINT `FK_PLANMEJ_COMITE` FOREIGN KEY (`id_comite`) REFERENCES `comites` (`id_comite`);

--
-- Filtros para la tabla `practicas`
--
ALTER TABLE `practicas`
  ADD CONSTRAINT `FK_PRACTICA_FACADEMICA` FOREIGN KEY (`id_ficha_academica`) REFERENCES `fichaacademicas` (`id_ficha_academica`),
  ADD CONSTRAINT `FK_PRACTICA_USUARIO` FOREIGN KEY (`responsable`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `programas`
--
ALTER TABLE `programas`
  ADD CONSTRAINT `fk_programa_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `visitas`
--
ALTER TABLE `visitas`
  ADD CONSTRAINT `FK_VISITA_USUARIO` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
