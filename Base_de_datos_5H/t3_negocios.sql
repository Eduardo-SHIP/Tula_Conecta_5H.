-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-11-2026 a las 09:06:48
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_tulaconecta`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t3_negocios`
--

CREATE TABLE `t3_negocios` (
  `id` int(11) NOT NULL,
  `nombre_negocio` varchar(150) NOT NULL,
  `descripcion` varchar(300) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `calificacion` decimal(3,1) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `etiqueta` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t3_negocios`
--

INSERT INTO `t3_negocios` (`id`, `nombre_negocio`, `descripcion`, `direccion`, `calificacion`, `precio`, `estado`, `etiqueta`) VALUES
(1, 'Tortilleria Doña Lupita', 'Tortillas de maiz nixtamalizado hechas a mano', 'Av Juarez 210, Tula', 4.6, 32.00, 'Abierto', 'Comida'),
(2, 'Hotel Las Cavas', 'Hotel centrico con alberca', 'Calle 5 de Mayo 15', 4.8, 850.00, 'Abierto', 'Hoteles'),
(3, 'Tacos El Tula', 'Los mejores tacos de barbacoa', 'Centro de Tula', 4.5, 25.00, 'Abierto', 'Comida');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `t3_negocios`
--
ALTER TABLE `t3_negocios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `t3_negocios`
--
ALTER TABLE `t3_negocios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
