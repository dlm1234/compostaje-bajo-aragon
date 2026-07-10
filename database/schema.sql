-- Clean schema extracted from the academic ABR composting project.
-- Demo data and old users/password hashes were intentionally omitted.

-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Tiempo de generación: 21-03-2024 a las 11:02:47
-- Versión de PHP: 8.1.2-1ubuntu2.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `composteras`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accion`
--

CREATE TABLE `accion` (
  `nombre_accion` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `accion`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accion_lote`
--

CREATE TABLE `accion_lote` (
  `id_lote` int NOT NULL,
  `nombre_accion` varchar(25) NOT NULL,
  `id_estado` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `accion_lote`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `area`
--

CREATE TABLE `area` (
  `codigo_area` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nombre_area` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `codigo_localidad` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `latitud` float NOT NULL,
  `longitud` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `area`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `composicion_modulo`
--

CREATE TABLE `composicion_modulo` (
  `id_modulo` int NOT NULL,
  `nombre_modulo` int NOT NULL,
  `nombre_fila` varchar(1) NOT NULL,
  `codigo_area` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `codigo_localidad` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_lote` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `composicion_modulo`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id_estado` int NOT NULL,
  `fecha_estado` date DEFAULT NULL,
  `temperatura_izquierda` int DEFAULT NULL,
  `temperatura_centro` int DEFAULT NULL,
  `temperatura_derecha` int DEFAULT NULL,
  `temperatura_externa` int DEFAULT NULL,
  `humedad` int DEFAULT NULL,
  `observaciones` longtext,
  `llenado` int DEFAULT NULL,
  `automatico_manual` tinyint(1) DEFAULT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `id_lote` int NOT NULL,
  `id_modulo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `estado`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fila`
--

CREATE TABLE `fila` (
  `nombre_fila` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `fila`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `incidencia`
--

CREATE TABLE `incidencia` (
  `nombre_incidencia` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `incidencia`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `incidencia_lote`
--

CREATE TABLE `incidencia_lote` (
  `id_lote` int NOT NULL,
  `nombre_incidencia` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_estado` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `incidencia_lote`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `localidad`
--

CREATE TABLE `localidad` (
  `codigo_localidad` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nombre_localidad` varchar(25) NOT NULL,
  `habitantes` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `localidad`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lote`
--

CREATE TABLE `lote` (
  `id_lote` int NOT NULL,
  `fecha_apertura` date DEFAULT NULL,
  `fecha_cierre` date DEFAULT NULL,
  `compost` int DEFAULT NULL,
  `residuo` int DEFAULT NULL,
  `malla` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `lote`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulo`
--

CREATE TABLE `modulo` (
  `nombre_modulo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `modulo`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `tipo_rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `rol`
--


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `nombre_usuario` varchar(50) NOT NULL,
  `correo_electronico` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `clave` varchar(255) DEFAULT NULL,
  `rol_tipo_rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuario`
--


--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accion`
--
ALTER TABLE `accion`
  ADD PRIMARY KEY (`nombre_accion`);

--
-- Indices de la tabla `accion_lote`
--
ALTER TABLE `accion_lote`
  ADD PRIMARY KEY (`id_lote`,`id_estado`,`nombre_accion`) USING BTREE,
  ADD KEY `fk_lote_has_accion_accion1_idx` (`nombre_accion`),
  ADD KEY `fk_lote_has_accion_lote1_idx` (`id_lote`),
  ADD KEY `fk_accion_estado` (`id_estado`);

--
-- Indices de la tabla `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`codigo_area`,`codigo_localidad`),
  ADD KEY `fk_area_localidad1_idx` (`codigo_localidad`);

--
-- Indices de la tabla `composicion_modulo`
--
ALTER TABLE `composicion_modulo`
  ADD PRIMARY KEY (`id_modulo`,`nombre_fila`,`codigo_area`,`codigo_localidad`),
  ADD KEY `fk_modulo_has_fila_has_area_fila_has_area1_idx` (`nombre_fila`,`codigo_area`,`codigo_localidad`),
  ADD KEY `fk_modulo_has_fila_has_area_modulo1_idx` (`id_modulo`),
  ADD KEY `nombre_modulo` (`nombre_modulo`),
  ADD KEY `fk_composicion_area` (`codigo_area`),
  ADD KEY `fk_composicion_localidad` (`codigo_localidad`),
  ADD KEY `id_lote` (`id_lote`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estado`,`nombre_usuario`,`id_lote`),
  ADD KEY `fk_estado_usuario1_idx` (`nombre_usuario`),
  ADD KEY `fk_estado_modulo` (`id_modulo`),
  ADD KEY `id_lote` (`id_lote`);

--
-- Indices de la tabla `fila`
--
ALTER TABLE `fila`
  ADD PRIMARY KEY (`nombre_fila`);

--
-- Indices de la tabla `incidencia`
--
ALTER TABLE `incidencia`
  ADD PRIMARY KEY (`nombre_incidencia`);

--
-- Indices de la tabla `incidencia_lote`
--
ALTER TABLE `incidencia_lote`
  ADD PRIMARY KEY (`id_lote`,`nombre_incidencia`,`id_estado`) USING BTREE,
  ADD KEY `fk_lote_has_incidencia_incidencia1_idx` (`nombre_incidencia`),
  ADD KEY `fk_lote_has_incidencia_lote1_idx` (`id_lote`),
  ADD KEY `fk_incidencia_estado` (`id_estado`);

--
-- Indices de la tabla `localidad`
--
ALTER TABLE `localidad`
  ADD PRIMARY KEY (`codigo_localidad`);

--
-- Indices de la tabla `lote`
--
ALTER TABLE `lote`
  ADD PRIMARY KEY (`id_lote`);

--
-- Indices de la tabla `modulo`
--
ALTER TABLE `modulo`
  ADD PRIMARY KEY (`nombre_modulo`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`tipo_rol`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`nombre_usuario`,`rol_tipo_rol`),
  ADD KEY `fk_usuario_rol1_idx` (`rol_tipo_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `composicion_modulo`
--
ALTER TABLE `composicion_modulo`
  MODIFY `id_modulo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT de la tabla `lote`
--
ALTER TABLE `lote`
  MODIFY `id_lote` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accion_lote`
--
ALTER TABLE `accion_lote`
  ADD CONSTRAINT `accion_lote_ibfk_1` FOREIGN KEY (`id_lote`) REFERENCES `lote` (`id_lote`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_accion_estado` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_lote_has_accion_accion1` FOREIGN KEY (`nombre_accion`) REFERENCES `accion` (`nombre_accion`);

--
-- Filtros para la tabla `composicion_modulo`
--
ALTER TABLE `composicion_modulo`
  ADD CONSTRAINT `composicion_modulo_ibfk_1` FOREIGN KEY (`nombre_modulo`) REFERENCES `modulo` (`nombre_modulo`),
  ADD CONSTRAINT `composicion_modulo_ibfk_2` FOREIGN KEY (`id_lote`) REFERENCES `lote` (`id_lote`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_composicion_area` FOREIGN KEY (`codigo_area`) REFERENCES `area` (`codigo_area`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_composicion_fila` FOREIGN KEY (`nombre_fila`) REFERENCES `fila` (`nombre_fila`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_composicion_localidad` FOREIGN KEY (`codigo_localidad`) REFERENCES `localidad` (`codigo_localidad`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Filtros para la tabla `estado`
--
ALTER TABLE `estado`
  ADD CONSTRAINT `estado_ibfk_1` FOREIGN KEY (`id_lote`) REFERENCES `lote` (`id_lote`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_estado_modulo` FOREIGN KEY (`id_modulo`) REFERENCES `composicion_modulo` (`id_modulo`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_estado_usuario` FOREIGN KEY (`nombre_usuario`) REFERENCES `usuario` (`nombre_usuario`),
  ADD CONSTRAINT `fk_estado_usuario1` FOREIGN KEY (`nombre_usuario`) REFERENCES `usuario` (`nombre_usuario`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Filtros para la tabla `incidencia_lote`
--
ALTER TABLE `incidencia_lote`
  ADD CONSTRAINT `fk_incidencia_estado` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_lote_has_incidencia_incidencia1` FOREIGN KEY (`nombre_incidencia`) REFERENCES `incidencia` (`nombre_incidencia`),
  ADD CONSTRAINT `incidencia_lote_ibfk_1` FOREIGN KEY (`id_lote`) REFERENCES `lote` (`id_lote`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol1` FOREIGN KEY (`rol_tipo_rol`) REFERENCES `rol` (`tipo_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;