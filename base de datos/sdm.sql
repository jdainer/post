-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-02-2026 a las 04:25:48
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
-- Base de datos: `sdm`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `celular` varchar(15) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`cedula`, `nombre`, `apellidos`, `celular`, `direccion`, `fecha_registro`, `estado`) VALUES
('102030', 'Consumidor', 'Final', '000000', 'Ventas Mostrador', '2026-02-25 23:55:24', 1),
('1110461506', 'jhon', 'arias', '3138094678', 'ibague 2000 mz a casa 3', '2026-02-25 03:38:20', 1),
('1234567', 'cliente', 'ficticio', '3101234567', 'Barrio Centro, Ibagué', '2026-02-25 23:55:24', 1),
('12345678', 'Santiago', 'Mendoza', '3209876543', 'Calle 10 #5-20', '2026-02-25 23:55:24', 1),
('809010', 'Maria', 'Casas', '3154445566', 'Av. Principal 45', '2026-02-25 23:55:24', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `version_prueba` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `fecha_vencimiento`, `version_prueba`) VALUES
(1, '2026-03-31', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contabilidad`
--

CREATE TABLE `contabilidad` (
  `id_registro` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `tipo_movimiento` enum('Ingreso','Egreso') NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `contabilidad`
--

INSERT INTO `contabilidad` (`id_registro`, `id_venta`, `tipo_movimiento`, `monto`, `descripcion`, `fecha_movimiento`) VALUES
(24, NULL, '', 23333.00, 'error', '2026-02-24 20:52:00'),
(25, NULL, '', 1.00, 'error', '2026-02-24 20:57:00'),
(26, NULL, '', 1.00, 'error333', '2026-02-24 21:02:00'),
(27, NULL, '', 2.00, 'error002', '2026-02-24 21:02:00'),
(28, NULL, '', -2.00, 'error', '2026-02-24 21:03:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(17, 16, NULL, 1, 5600.00, 5600.00),
(18, 17, 1, 1, 50000.00, 50000.00),
(19, 18, 2, 1, 45000.00, 45000.00),
(20, 19, 3, 1, 25000.00, 25000.00),
(21, 20, 8, 1, 85000.00, 85000.00),
(22, 21, NULL, 1, 12500.00, 12500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id_producto` int(11) NOT NULL,
  `codigo_barras` varchar(50) DEFAULT NULL,
  `nombre_producto` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio_compra` decimal(15,2) NOT NULL,
  `precio_venta` decimal(15,2) NOT NULL,
  `stock_actual` int(11) NOT NULL,
  `stock_critico` int(11) DEFAULT 5,
  `fecha_ingreso` datetime DEFAULT current_timestamp(),
  `estado` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id_producto`, `codigo_barras`, `nombre_producto`, `descripcion`, `precio_compra`, `precio_venta`, `stock_actual`, `stock_critico`, `fecha_ingreso`, `estado`) VALUES
(1, '00001', 'santiago', 'prueva de inventario', 45000.00, 50000.00, -99, 5, '2026-02-23 22:50:38', 0),
(2, '77000001', 'Cargador Carga Rápida 25W Tipo C', 'Adaptador de pared compatible con Samsung/Xiaomi', 25000.00, 45000.00, 19, 5, '2026-02-24 16:15:52', 1),
(3, '77000002', 'Cable USB a Lightning 1mt', 'Cable para iPhone certificado calidad premium', 12000.00, 25000.00, 29, 8, '2026-02-24 16:15:52', 1),
(4, '77000003', 'Cable USB a Tipo C Reforzado', 'Cable de datos y carga rápida 3A', 8000.00, 18000.00, 50, 10, '2026-02-24 16:15:52', 1),
(5, '77000004', 'Vidrio Cerámico Privacidad', 'Protector de pantalla anti-espía para varios modelos', 7000.00, 15000.00, 40, 10, '2026-02-24 16:15:52', 1),
(6, '77000005', 'Vidrio Templado 9D G9', 'Protector de alta resistencia para series Motorola', 4000.00, 10000.00, 60, 15, '2026-02-24 16:15:52', 1),
(7, '77000006', 'Mouse Inalámbrico Ergonómico', 'Mouse 2.4GHz con receptor USB, DPI ajustable', 18000.00, 35000.00, 15, 3, '2026-02-24 16:15:52', 1),
(8, '77000007', 'Teclado Gamer Semimecánico RGB', 'Teclado con retroiluminación para juegos', 45000.00, 85000.00, 9, 2, '2026-02-24 16:15:52', 1),
(9, '77000008', 'Control Compatible PS4 Bluetooth', 'Mando inalámbrico con vibración y panel táctil', 85000.00, 145000.00, 8, 2, '2026-02-24 16:15:52', 1),
(10, '77000009', 'Control Genérico para PC USB', 'Diseño clásico tipo consola para emuladores', 22000.00, 45000.00, 12, 3, '2026-02-24 16:15:52', 1),
(11, '77000010', 'Audífonos In-Ear con Micrófono', 'Manos libres básicos conexión 3.5mm', 5500.00, 12000.00, 100, 20, '2026-02-24 16:15:52', 1),
(12, '77000011', 'Audífonos Bluetooth F9-5', 'TWS con estuche de carga y powerbank', 35000.00, 65000.00, 25, 5, '2026-02-24 16:15:52', 1),
(13, '77000012', 'Parlante Bluetooth Mini RGB', 'Parlante portátil con radio FM y micro SD', 28000.00, 55000.00, 18, 4, '2026-02-24 16:15:52', 1),
(14, '77000013', 'Celular Xiaomi Redmi A3', '64GB ROM, 3GB RAM, pantalla 6.71\"', 380000.00, 450000.00, 5, 2, '2026-02-24 16:15:52', 1),
(15, '77000014', 'Celular Tecno Spark Go 2024', '128GB ROM, 4GB RAM, procesador Octa-core', 340000.00, 420000.00, 6, 2, '2026-02-24 16:15:52', 1),
(16, '0007894565', 'prueva', 'prueva', 0.00, 0.00, 1, 5, '2026-02-24 16:30:49', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_contable`
--

CREATE TABLE `libro_contable` (
  `id_libro` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `detalle` varchar(255) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `id_referencia` int(11) DEFAULT NULL,
  `origen` varchar(50) DEFAULT 'manual'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libro_contable`
--

INSERT INTO `libro_contable` (`id_libro`, `fecha`, `detalle`, `tipo`, `monto`, `id_referencia`, `origen`) VALUES
(5, '2026-02-24 15:51:33', 'Venta Ticket #15 - Cliente:  (Efectivo)', 'entrada', 200.00, 15, 'venta_automatica'),
(6, '2026-02-24 16:07:00', 'errorrrrrrr', 'entrada', 2.00, NULL, 'manual'),
(7, '2026-02-24 16:08:00', 'errorrrrr ', 'salida', -9.00, NULL, 'manual'),
(8, '2026-02-24 16:09:22', 'Venta Ticket #16 - Cliente:  (Efectivo)', 'entrada', 5600.00, 16, 'venta_automatica'),
(9, '2026-02-24 16:09:32', 'Venta Ticket #17 - Cliente:  (Efectivo)', 'entrada', 50000.00, 17, 'venta_automatica'),
(10, '2026-02-24 17:26:54', 'Venta Ticket #18 - Cliente:  (Efectivo)', 'entrada', 45000.00, 18, 'venta_automatica'),
(11, '2026-02-25 18:34:47', 'Venta Ticket #19 - Cliente: Cliente General (Efectivo)', 'entrada', 25000.00, 19, 'venta_automatica'),
(12, '2026-02-25 18:56:02', 'Venta Ticket #20 - Cliente: Cliente General (Efectivo)', 'entrada', 85000.00, 20, 'venta_automatica'),
(13, '2026-02-25 18:57:47', 'Venta Ticket #21 - Cliente: Cliente General (Efectivo)', 'entrada', 12500.00, 21, 'venta_automatica');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id_reporte` int(11) NOT NULL,
  `tipo_reporte` varchar(100) DEFAULT NULL,
  `fecha_generacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `datos_resumen` text DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','vendedor','invitado') DEFAULT 'vendedor',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Santiago', 'admin', '12345', '', '2026-02-24 04:32:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_usuario` int(11) DEFAULT NULL,
  `total_venta` decimal(15,2) NOT NULL,
  `utilidad` decimal(10,2) DEFAULT 0.00,
  `metodo_pago` enum('Efectivo','Transferencia','Tarjeta') DEFAULT 'Efectivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `fecha_venta`, `id_usuario`, `total_venta`, `utilidad`, `metodo_pago`) VALUES
(1, '2026-02-24 04:25:11', NULL, 0.00, 0.00, 'Efectivo'),
(2, '2026-02-24 04:27:57', NULL, 0.00, 0.00, 'Efectivo'),
(3, '2026-02-24 04:28:47', NULL, 162300.00, 0.00, 'Efectivo'),
(4, '2026-02-24 04:30:48', NULL, 162300.00, 0.00, 'Efectivo'),
(5, '2026-02-24 04:30:52', NULL, 162300.00, 0.00, 'Efectivo'),
(8, '2026-02-24 04:34:55', 1, 84600.00, 0.00, 'Efectivo'),
(9, '2026-02-24 04:36:55', 1, 100000.00, 0.00, 'Efectivo'),
(10, '2026-02-24 04:40:51', 1, 50000.00, 0.00, 'Efectivo'),
(11, '2026-02-24 20:13:53', 1, 5000000.00, 0.00, 'Efectivo'),
(12, '2026-02-24 20:32:57', 1, 1000.00, 0.00, 'Efectivo'),
(13, '2026-02-24 20:36:40', 1, 50000.00, 0.00, 'Efectivo'),
(14, '2026-02-24 20:50:40', 1, 50000.00, 0.00, 'Efectivo'),
(15, '2026-02-24 20:51:33', 1, 200.00, 0.00, 'Efectivo'),
(16, '2026-02-24 21:09:22', 1, 5600.00, 0.00, 'Efectivo'),
(17, '2026-02-24 21:09:32', 1, 50000.00, 0.00, 'Efectivo'),
(18, '2026-02-24 22:26:54', 1, 45000.00, 0.00, 'Efectivo'),
(19, '2026-02-25 23:34:47', 1, 25000.00, 0.00, 'Efectivo'),
(20, '2026-02-25 23:56:02', 1, 85000.00, 0.00, 'Efectivo'),
(21, '2026-02-25 23:57:47', 1, 12500.00, 0.00, 'Efectivo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`cedula`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `contabilidad`
--
ALTER TABLE `contabilidad`
  ADD PRIMARY KEY (`id_registro`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `codigo_barras` (`codigo_barras`);

--
-- Indices de la tabla `libro_contable`
--
ALTER TABLE `libro_contable`
  ADD PRIMARY KEY (`id_libro`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id_reporte`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contabilidad`
--
ALTER TABLE `contabilidad`
  MODIFY `id_registro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `libro_contable`
--
ALTER TABLE `libro_contable`
  MODIFY `id_libro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `contabilidad`
--
ALTER TABLE `contabilidad`
  ADD CONSTRAINT `contabilidad_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `inventario` (`id_producto`);

--
-- Filtros para la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD CONSTRAINT `reportes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
