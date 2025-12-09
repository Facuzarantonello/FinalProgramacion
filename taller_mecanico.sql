-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-12-2025 a las 21:05:23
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
-- Base de datos: `taller_mecanico`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autos`
--

CREATE TABLE `autos` (
  `id` int(11) NOT NULL,
  `patente` varchar(10) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `ano` int(11) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `dueno_nombre` varchar(100) NOT NULL,
  `dueno_telefono` varchar(20) DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `estado` enum('ingresado','en_reparacion','reparado','entregado') DEFAULT 'ingresado',
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autos`
--

INSERT INTO `autos` (`id`, `patente`, `marca`, `modelo`, `ano`, `color`, `dueno_nombre`, `dueno_telefono`, `fecha_ingreso`, `estado`, `activo`) VALUES
(1, 'ABC123', 'Toyota', 'Corolla', 2020, 'Rojo', 'Juan Pérez', '123456789', '2024-01-15', 'ingresado', 1),
(2, 'DEF456', 'Honda', 'Civic', 2019, 'Azul', 'María García', '987654321', '2024-01-16', 'en_reparacion', 1),
(3, 'lk123', 'reno', '1990', 0, '', 'facu z', '', '2025-11-27', 'entregado', 0),
(4, 'kgs123', 'Fiat', 'palio', 1999, 'rojo', 'nico', '123123', '2025-12-09', 'reparado', 1),
(5, 'hjk987', 'Toyota', 'hailux', 2020, 'negro', 'pepe', '123123', '2025-12-09', 'entregado', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `contacto` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `contacto`, `telefono`, `email`, `direccion`, `activo`) VALUES
(1, 'Rocio', '', '123123', '', '', 1),
(2, 'Delfor', '', '123123', 'delfor@gmail.com', 'avenida', 1),
(3, '123123', '123123', '123', '12312@123', '', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reparaciones`
--

CREATE TABLE `reparaciones` (
  `id` int(11) NOT NULL,
  `auto_id` int(11) NOT NULL,
  `descripcion` text NOT NULL,
  `acciones_realizadas` text DEFAULT NULL,
  `costo` decimal(10,2) NOT NULL,
  `fecha_realizacion` date NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reparaciones`
--

INSERT INTO `reparaciones` (`id`, `auto_id`, `descripcion`, `acciones_realizadas`, `costo`, `fecha_realizacion`, `fecha_creacion`) VALUES
(1, 2, 'sdasd', 'asda', 10000.00, '2025-11-27', '2025-11-27 11:47:35'),
(2, 4, 'rueda rota', 'cambio de rueda', 150000.00, '2025-12-09', '2025-12-09 10:49:04'),
(3, 4, '123', '123', 123123.00, '2025-12-09', '2025-12-09 11:02:24'),
(5, 5, 'motor roto', 'nuevo motor', 200000.00, '2025-12-09', '2025-12-09 17:41:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transacciones_proveedores`
--

CREATE TABLE `transacciones_proveedores` (
  `id` int(11) NOT NULL,
  `proveedor_id` int(11) NOT NULL,
  `tipo` enum('factura','nota_credito','nota_debito') NOT NULL,
  `numero_factura` varchar(50) DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `transacciones_proveedores`
--

INSERT INTO `transacciones_proveedores` (`id`, `proveedor_id`, `tipo`, `numero_factura`, `monto`, `fecha`, `descripcion`, `fecha_creacion`) VALUES
(1, 1, 'factura', 'FAC-001', 15000.00, '2024-01-10', 'Compra de repuestos varios', '2025-12-09 11:25:18'),
(2, 1, 'factura', 'FAC-002', 8500.00, '2024-01-15', 'Compra de herramientas', '2025-12-09 11:25:18'),
(4, 1, 'nota_debito', 'ND-001', 2500.00, '2024-01-25', 'Ajuste por aumento de precios', '2025-12-09 11:25:18'),
(5, 2, 'nota_credito', 'NC-001', 3000.00, '2024-01-28', 'Devolución de productos defectuosos', '2025-12-09 11:25:18'),
(6, 1, 'factura', 'FAC-004', 18000.00, '2024-02-01', 'Compra de repuestos premium', '2025-12-09 11:25:18'),
(7, 2, 'factura', 'e123', 100000.00, '2025-12-09', 'compra de ruedas', '2025-12-09 17:41:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rol` enum('admin','empleado') DEFAULT 'empleado',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `nombre`, `email`, `rol`, `activo`, `fecha_creacion`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'admin@taller.com', 'admin', 1, '2025-11-27 10:49:07'),
(2, 'Facu', '$2y$10$NJs71qV2bZ5toHMWQUducukyRXk7yCLwUslxFgQLPcG2GyYUndKk6', 'Facundo Zarantonello', 'facu@hotmail.com', 'empleado', 1, '2025-12-09 10:46:38');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autos`
--
ALTER TABLE `autos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patente` (`patente`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reparaciones`
--
ALTER TABLE `reparaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auto_id` (`auto_id`);

--
-- Indices de la tabla `transacciones_proveedores`
--
ALTER TABLE `transacciones_proveedores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proveedor_id` (`proveedor_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autos`
--
ALTER TABLE `autos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reparaciones`
--
ALTER TABLE `reparaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `transacciones_proveedores`
--
ALTER TABLE `transacciones_proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reparaciones`
--
ALTER TABLE `reparaciones`
  ADD CONSTRAINT `reparaciones_ibfk_1` FOREIGN KEY (`auto_id`) REFERENCES `autos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `transacciones_proveedores`
--
ALTER TABLE `transacciones_proveedores`
  ADD CONSTRAINT `transacciones_proveedores_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
