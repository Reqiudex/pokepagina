-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-05-2025 a las 07:35:55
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
-- Base de datos: `waldo1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cartas`
--

CREATE TABLE `cartas` (
  `id_carta` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `rareza` varchar(50) DEFAULT NULL,
  `expansion` varchar(100) DEFAULT NULL,
  `imagen_url` text DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cartas`
--

INSERT INTO `cartas` (`id_carta`, `nombre`, `tipo`, `rareza`, `expansion`, `imagen_url`, `precio_unitario`, `descripcion`, `stock`) VALUES
(1, 'Pikachu', 'Eléctrico', 'Común', 'Escarlata & Púrpura', 'https://example.com/pikachu.jpg', 25.50, '¡Pika Pika!', 1),
(2, 'Charizard', 'Fuego', 'Ultra Rara', 'Destino Brillante', 'https://example.com/charizard.jpg', 180.00, 'Versión shiny.', 7),
(3, 'Gardevoir', 'Psíquico', 'Rara Holo', 'Reinado Escalofriante', 'https://example.com/gardevoir.jpg', 45.00, 'Holo brillante.', 8),
(4, 'Bulbasaur', 'Planta', 'Común', 'Espada y Escudo', 'https://example.com/bulbasaur.jpg', 10.00, '¡Listo para la batalla!', 12),
(5, 'Squirtle', 'Agua', 'Común', 'Espada y Escudo', 'https://example.com/squirtle.jpg', 10.00, 'Siempre fresco.', 10),
(6, 'Eevee', 'Normal', 'Rara', 'Truenos Perdidos', 'https://example.com/eevee.jpg', 22.00, 'Adorable y versátil.', 15),
(7, 'Mewtwo', 'Psíquico', 'Ultra Rara', 'Horizontes Perdidos', 'https://example.com/mewtwo.jpg', 200.00, 'Legendario.', 5),
(8, 'Snorlax', 'Normal', 'Rara Holo', 'Camino de Campeones', 'https://example.com/snorlax.jpg', 35.00, '¡Hora de dormir!', 6),
(9, 'Lucario', 'Lucha', 'Rara', 'Destino Brillante', 'https://example.com/lucario.jpg', 40.00, 'Aura poderosa.', 7),
(10, 'Greninja', 'Agua', 'Ultra Rara', 'Escarlata & Púrpura', 'https://example.com/greninja.jpg', 60.00, 'Sigilo absoluto.', 9),
(11, 'Gengar', 'Fantasma', 'Rara Holo', 'Reinado Escalofriante', 'https://example.com/gengar.jpg', 55.00, 'Ríe en la oscuridad.', 4),
(12, 'Rayquaza', 'Dragón', 'Secreta', 'Cielos Evolutivos', 'https://example.com/rayquaza.jpg', 300.00, 'Cartón legendario.', 3),
(13, 'Sylveon', 'Hada', 'Rara Holo', 'Amanecer de los Héroes', 'https://example.com/sylveon.jpg', 48.00, 'Encanto total.', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(1, 'Carta Básica'),
(2, 'Carta Fase 1'),
(3, 'Carta EX'),
(4, 'Carta Básica'),
(5, 'Carta Fase 1'),
(6, 'Carta EX');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'admin'),
(2, 'cajero'),
(3, 'cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `contraseña`, `id_rol`, `fecha_registro`) VALUES
(1, 'Luciano Admin', 'luciano@tienda.com', '123', 1, '2025-05-13 20:29:37'),
(2, 'Cajero Pedro', 'pedro@tienda.com', '1234', 2, '2025-05-13 20:29:37'),
(3, 'Cliente Juan', 'juan@email.com', '12345', 3, '2025-05-13 20:29:37'),
(4, 'Cajera María', 'maria@tienda.com', 'abc123', 2, '2025-05-13 20:30:00'),
(5, 'Cajero Luis', 'luis@tienda.com', 'pass123', 2, '2025-05-13 20:31:00'),
(6, 'Cliente Ana', 'ana@correo.com', 'ana456', 3, '2025-05-13 20:32:00'),
(7, 'Cliente Mario', 'mario@correo.com', 'mario789', 3, '2025-05-13 20:33:00'),
(8, 'Cliente Carla', 'carla@correo.com', 'carla321', 3, '2025-05-13 20:34:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `id_comprador` int(11) DEFAULT NULL,
  `id_vendedor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_producto`, `cantidad`, `total`, `fecha`, `id_comprador`, `id_vendedor`) VALUES
(1, 1, 3, 76.50, '2025-05-14 09:00:00', 7, 5),
(2, 2, 2, 60.00, '2025-05-14 09:30:00', 7, 5),
(3, 3, 1, 20.00, '2025-05-14 10:00:00', 8, 2),
(4, 2, 1, 30.00, '2025-05-14 10:30:00', 7, 7),
(6, 3, 5, 100.00, '2025-05-14 11:30:00', 3, 4),
(7, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(8, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(9, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(10, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(11, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(12, 1, 1, 2.00, '2025-05-14 16:20:00', 3, 2),
(15, 2, 1, 28.00, '2025-05-15 00:52:59', 3, 3),
(16, 1, 2, 1900.00, '2025-05-15 00:52:59', 3, 3),
(17, 3, 1, 35.00, '2025-05-15 00:52:59', 3, 3),
(18, 4, 1, 1200.00, '2025-05-15 00:52:59', 3, 3),
(19, 8, 1, 50.00, '2025-05-15 00:52:59', 3, 3),
(20, 7, 1, 1500.00, '2025-05-15 00:54:24', 3, 3),
(21, 8, 1, 50.00, '2025-05-15 00:54:24', 3, 3),
(22, 11, 1, 300.00, '2025-05-15 00:54:24', 3, 3),
(23, 2, 4, 112.00, '2025-05-15 00:54:41', 3, 3),
(24, 2, 1, 28.00, '2025-05-15 01:07:31', 3, 3),
(25, 6, 1, 40.00, '2025-05-15 01:12:03', 3, 3),
(26, 3, 1, 35.00, '2025-05-15 01:13:46', 3, 3),
(27, 4, 1, 1200.00, '2025-05-15 01:25:13', 3, 3),
(28, 8, 1, 50.00, '2025-05-15 01:25:13', 3, 3),
(29, 1, 1, 25.50, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cartas`
--
ALTER TABLE `cartas`
  ADD PRIMARY KEY (`id_carta`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_comprador` (`id_comprador`),
  ADD KEY `fk_vendedor` (`id_vendedor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cartas`
--
ALTER TABLE `cartas`
  MODIFY `id_carta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_comprador` FOREIGN KEY (`id_comprador`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_vendedor` FOREIGN KEY (`id_vendedor`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
