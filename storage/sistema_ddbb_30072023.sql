-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 31-07-2023 a las 04:09:29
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
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id_area` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id_area`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(64, 'Autómata Centro', 'Centro de Automatización Industrial', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 06:17:56');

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
  `instructor` int(11) NOT NULL,
  `ambiente` varchar(150) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id_asistencia`, `id_ficha_academica`, `fecha`, `hinicio`, `hfin`, `instructor`, `ambiente`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(85, 38, '2023-06-20', '5:35', '8:55', 30318765, '5', 75084675, 'A', '2023-06-16 10:00:00', '2023-07-06 21:07:29'),
(86, 39, '2023-06-19', '5:30', '8:54', 30318768, '0', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 07:07:21'),
(87, 40, '2023-06-19', '5:30', '8:54', 30318768, '0', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 07:05:52'),
(88, 41, '2023-06-19', '5:30', '8:54', 30318768, '0', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 07:05:10'),
(89, 42, '2023-06-19', '5:30', '8:54', 30318768, '0', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 07:08:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_read`
--

CREATE TABLE `asistencias_read` (
  `id` int(11) NOT NULL,
  `id_asistencia` int(11) NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_usuario` int(11) NOT NULL,
  `id_ambiente` int(11) NOT NULL,
  `participo` char(1) NOT NULL,
  `retardo` char(1) NOT NULL,
  `excusa` char(1) NOT NULL,
  `falto` char(1) NOT NULL,
  `nota` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id_documento` int(11) NOT NULL,
  `id_novedad` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `documentos`
--

INSERT INTO `documentos` (`id_documento`, `id_novedad`, `nombre`, `url`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(121, 100, 'Excusa1', 'Excusa1', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-07 00:35:33'),
(122, 101, 'Observacion1', 'uploads/documentos/NmSfDQ512jpFc5Of4eVW94G3vIEahQkC1e9Nc2zL.jpg', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-28 03:52:41'),
(123, 102, 'Ausencia', 'Ausencia', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(124, 103, 'Ausencia2', 'Ausencia2', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00');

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
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `fichaacademicas`
--

INSERT INTO `fichaacademicas` (`id_ficha_academica`, `id_programa`, `finicio`, `ffin`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(38, 76, '2023-06-16', '2023-06-16', 'ADSI', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(39, 75, '2023-06-16', '2023-06-16', 'MOTORES', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(40, 76, '2023-06-16', '2023-06-16', 'ADSO', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(41, 77, '2023-06-16', '2023-06-16', 'COCINA', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 16:06:00'),
(42, 78, '2023-06-16', '2023-06-16', 'BORDADOS', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-26 07:58:18'),
(43, 74, '2023-06-16', '2023-06-16', 'COCINA B?SICA', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(44, 75, '2023-06-16', '2023-06-16', 'GIMNASIO', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(45, 76, '2023-06-16', '2023-06-16', 'RECOLECCI?N', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(46, 77, '2023-06-16', '2023-06-16', 'M?SICA', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 16:05:56'),
(47, 77, '2023-06-15', '2023-07-30', 'Mecanica', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 16:05:52'),
(48, 76, '2023-07-03', '2023-11-26', 'Prueba', 75084677, 'B', '2023-07-07 16:07:24', '2023-07-26 07:58:11'),
(49, 78, '2023-08-01', '2023-12-22', 'Analisis y desarrolo de software', 75084677, 'A', '2023-07-26 07:58:02', '2023-07-26 07:58:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `id_grupo` int(11) NOT NULL,
  `id_ficha_academica` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`id_grupo`, `id_ficha_academica`, `id_usuario`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(131, 38, 30318768, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(132, 38, 64650789, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(133, 38, 70345666, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(134, 38, 72875532, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(135, 38, 10566389, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00');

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
(6, '2023_06_16_110140_permisos', 1),
(7, '2023_06_16_110147_roles', 1),
(8, '2023_06_16_110158_rolPermisos', 1),
(9, '2023_06_16_110217_usuarios', 1),
(10, '2023_06_16_110251_areas', 1),
(11, '2023_06_16_110256_programas', 1),
(12, '2023_06_16_110312_fichaAcademicas', 1),
(13, '2023_06_16_110326_grupos', 1),
(14, '2023_06_16_110334_asistencias', 1),
(15, '2023_06_16_110346_tipoNovedades', 1),
(16, '2023_06_16_110354_novedades', 1),
(17, '2023_06_16_110404_documentos', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `novedades`
--

CREATE TABLE `novedades` (
  `id_novedad` int(11) NOT NULL,
  `id_tipo_novedad` int(11) NOT NULL,
  `categoria` char(1) NOT NULL,
  `id_asistencia` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `justificacion` varchar(500) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `novedades`
--

INSERT INTO `novedades` (`id_novedad`, `id_tipo_novedad`, `categoria`, `id_asistencia`, `id_usuario`, `justificacion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(100, 112, 'E', 85, 75104566, 'Excusa', 75084677, 'B', '2023-06-16 10:00:00', '2023-06-24 22:54:17'),
(101, 113, 'F', 86, 10256789, 'Observacion', 75084677, 'B', '2023-06-16 10:00:00', '2023-06-24 22:51:37'),
(102, 114, 'R', 87, 30318768, 'Excusa', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(103, 115, 'O', 88, 64650789, 'Observacion', 75084677, 'B', '2023-06-16 10:00:00', '2023-06-24 22:53:54'),
(104, 116, 'E', 89, 26781990, 'Excusa', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(777, 112, 'F', 86, 30318768, 'Cualquier cosa por Eward', 75084675, 'B', '2023-06-24 23:20:48', '2023-06-24 23:20:48');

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
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id_permiso`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(27, 'Acceso al sistema', 'Permiso para acceso al sistema en general', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-04 01:36:33'),
(28, 'Acceso módulo asistencia', 'Permiso para acceso al módulo asistencia', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-04 01:41:26'),
(29, 'Acceso módulo comité', 'Permiso acceso al módulo de Comité Organizador', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-04 01:41:09'),
(30, 'Acceso módulo prácticas', 'Permiso de acceso al módulo de seguimiento a prácticas de aprendices', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-04 01:36:49'),
(31, 'Acceso módulo nocturnas', 'Permiso de acceso módulo horas nocturnas', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(32, 'Acceso módulo ambientes', 'Permiso de acceso al módulo de ambientes (Espacios físicos)', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-04 01:41:34'),
(33, 'Lectura', 'Gestión de datos en modo lectura', 75084677, 'A', '2023-07-04 01:34:16', '2023-07-04 01:37:46'),
(34, 'Lecto-Escritura', 'Gestión de datos en modo de lectura y escritura', 75084677, 'A', '2023-07-04 01:41:45', '2023-07-04 01:42:28');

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
-- Estructura de tabla para la tabla `programas`
--

CREATE TABLE `programas` (
  `id_programa` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `coordinador` int(11) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `programas`
--

INSERT INTO `programas` (`id_programa`, `id_area`, `nombre`, `descripcion`, `coordinador`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(74, 64, 'Mecatrónica', 'Mecatrónica', 26781990, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 10:44:34'),
(75, 64, 'APS Tics', 'Redes y Comunicaciones', 26781990, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 10:48:56'),
(76, 64, 'Biométrica', 'Biométrica', 26781990, 75084677, 'B', '2023-06-16 10:00:00', '2023-07-26 08:53:21'),
(77, 64, 'Electrónica y Circuitos', 'Electrónica y Circuitos', 26781990, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 10:47:33'),
(78, 64, 'ADSI', 'Análisis y Programación de Software', 26781990, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 10:49:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'Administrador del sistema', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 02:17:11'),
(2, 'Coordinador', 'Coordinador para un programa académico', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:49'),
(3, 'Instructor', 'Instructor y orientador del curso', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:54'),
(4, 'Aprendiz', 'Usuario aprendiz para un programa', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:15:02'),
(5, 'Practicante', 'Usuario aprendiz en modalidad de practicante.', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-20 09:14:34'),
(6, 'Asesor Consultor', 'Usuario que accede al sistema en modo consulta', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rolpermisos`
--

CREATE TABLE `rolpermisos` (
  `id` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rolpermisos`
--

INSERT INTO `rolpermisos` (`id`, `id_rol`, `id_permiso`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(17, 1, 27, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:56:00'),
(18, 2, 28, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(19, 3, 29, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(20, 4, 30, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(21, 5, 31, 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(22, 6, 32, 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:55:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiponovedades`
--

CREATE TABLE `tiponovedades` (
  `id_tipo_novedad` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tiponovedades`
--

INSERT INTO `tiponovedades` (`id_tipo_novedad`, `nombre`, `descripcion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(112, 'Enfermedad', 'Enfermedad', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-07 00:29:54'),
(113, 'Calamidad Domestica', 'Calamidad Domestica', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00'),
(114, 'Desastre Natural 1', 'Desastre Natural', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-01 20:10:09'),
(115, 'Orden Pu', 'Orden', 75084670, 'B', '2023-06-16 10:00:00', '2023-06-20 10:16:59'),
(116, 'Movilidad', 'Movilidad', 75084677, 'A', '2023-06-16 10:00:00', '2023-06-16 10:00:00');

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
  `id_usuario` int(11) NOT NULL,
  `foto` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `id_usuario`, `foto`) VALUES
(1, 'Héctor Fabio Londoño Arbeláez', 'mgphector@gmail.com', NULL, '$2y$10$hDtcvX2O32saSgc3KcmK6OuCZOhgdM4Hf.P8AfzyZbEVjonwj6kLa', 'QsezHzXsP3WgyrQSXAsnSNg2HPpjpkjbg4iD7Rkd1CXS2Xny0wVekXHfFbsH', '2023-06-17 10:11:36', '2023-07-29 18:13:03', 75084677, 'uploads/imagenes/owt92z9EvZ1MRkzsVYuw2q3CqKehEjZra5ehKg9b.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `usermod_at` int(11) NOT NULL,
  `status_at` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `apellido`, `correo`, `telefono`, `direccion`, `usermod_at`, `status_at`, `created_at`, `updated_at`) VALUES
(10256789, 3, 'Carlos Andres', 'Duque Marin', 'duque03@gmail.com', '2147483647', 'CRA 18 54-41 Barrio Alamos', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-07 05:31:15'),
(10566389, 4, 'Andres Mauricio', 'Ruiz Bedoya', 'andru45@gmail.com', '2147483647', 'CALLE 17 9-48 Barrio San Jose', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-07 08:59:53'),
(15739076, 5, 'Sandra Milena', 'Giraldo Patiño', 'samisan@gmail.com', '2147483647', 'CRA 10 5-19 Barrio Villa Pilar', 75084677, 'B', '2023-06-16 10:00:00', '2023-07-07 08:59:40'),
(26781990, 2, 'Rodrigo', 'Ochoa Carmona', 'rodribur@gmail.com', '2147483647', 'CALLE 100 59-12 Barrio Carola', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 08:59:42'),
(30318768, 3, 'Hector Fabian', 'Mora Garcia', 'hector@gmail.com', '2147483647', 'CALLE 45C 34-56 Barrio la Enea', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 09:07:15'),
(64650789, 4, 'Deiner', 'Montaya Cubillos', 'deiner03@gmail.com', '2147483647', 'CALLE 100 54-12 Barrio San Jorge', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 08:59:45'),
(70345666, 4, 'Andres Felipe', 'Durango Martinez', 'durango10@gmail.com', '2147483647', 'CALLE 45C 38-60 Barrio La Isabel', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 08:59:57'),
(72875532, 4, 'Ana Marcela', 'Guzman Lopez', 'ana2098@gmail.com', '2147483647', 'CRA 25 24-16 Centro', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 08:59:56'),
(75084677, 6, 'Hector Fabio', 'Londoño Arbelaez', 'marco.antonio230@gmail.com', '310236581', 'Calle 48 nro 78B - 25 Buenavista', 75084677, 'A', '2023-07-07 09:04:02', '2023-07-22 00:42:35'),
(75104566, 1, 'Juan Camilo', 'Arias Cardona', 'juanca@gmail.com', '2147483647', 'CALLE 10 8-14 Barrio Chipre', 75084677, 'A', '2023-06-16 10:00:00', '2023-07-07 05:04:27'),
(76652428, 6, 'Maria del Pilar', 'Cardenas Hincapie', 'osadacardenas@gmail.com', '2147483640', 'CRA 33 28-14 Barrio Chipre', 75084674, 'A', '2023-06-16 10:00:00', '2023-06-20 09:08:34');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id_area`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD KEY `fk_asistencia_ficha_academica` (`id_ficha_academica`);

--
-- Indices de la tabla `asistencias_read`
--
ALTER TABLE `asistencias_read`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id_documento`),
  ADD KEY `fk_documento_novedad` (`id_novedad`);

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
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id_grupo`),
  ADD KEY `fk_grupo_usuario` (`id_usuario`),
  ADD KEY `fk_grupo_ficha_academica` (`id_ficha_academica`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `novedades`
--
ALTER TABLE `novedades`
  ADD PRIMARY KEY (`id_novedad`),
  ADD KEY `fk_novedad_asistencia` (`id_asistencia`),
  ADD KEY `fk_novedad_tipo_novedad` (`id_tipo_novedad`);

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
-- Indices de la tabla `rolpermisos`
--
ALTER TABLE `rolpermisos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rol_permiso_permiso` (`id_permiso`),
  ADD KEY `fk_rol_permiso_rol` (`id_rol`);

--
-- Indices de la tabla `tiponovedades`
--
ALTER TABLE `tiponovedades`
  ADD PRIMARY KEY (`id_tipo_novedad`);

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
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencias_read`
--
ALTER TABLE `asistencias_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `fk_asistencia_ficha_academica` FOREIGN KEY (`id_ficha_academica`) REFERENCES `fichaacademicas` (`id_ficha_academica`);

--
-- Filtros para la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `fk_documento_novedad` FOREIGN KEY (`id_novedad`) REFERENCES `novedades` (`id_novedad`);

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
-- Filtros para la tabla `novedades`
--
ALTER TABLE `novedades`
  ADD CONSTRAINT `fk_novedad_asistencia` FOREIGN KEY (`id_asistencia`) REFERENCES `asistencias` (`id_asistencia`),
  ADD CONSTRAINT `fk_novedad_tipo_novedad` FOREIGN KEY (`id_tipo_novedad`) REFERENCES `tiponovedades` (`id_tipo_novedad`);

--
-- Filtros para la tabla `programas`
--
ALTER TABLE `programas`
  ADD CONSTRAINT `fk_programa_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`);

--
-- Filtros para la tabla `rolpermisos`
--
ALTER TABLE `rolpermisos`
  ADD CONSTRAINT `fk_rol_permiso_permiso` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permiso`),
  ADD CONSTRAINT `fk_rol_permiso_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
