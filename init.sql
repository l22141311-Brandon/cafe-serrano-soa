-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-11-2026 a las 01:32:07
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
-- Base de datos: `cafe_serrano`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `cliente` varchar(100) DEFAULT NULL,
  `cliente_nombre` varchar(100) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `detalles` text DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'Pendiente',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente`, `cliente_nombre`, `total`, `detalles`, `estado`, `fecha`) VALUES
(1, NULL, 'Cliente Web', 45.00, NULL, 'Pagado', '2026-11-12 18:01:25'),
(2, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Listo', '2026-11-12 18:06:56'),
(3, NULL, 'Brandon Mireles García', 35.00, 'Croissant (x1), ', 'Pagado', '2026-11-12 18:07:59'),
(4, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Listo', '2026-11-12 18:16:39'),
(5, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Listo', '2026-11-12 18:21:33'),
(6, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Listo', '2026-11-12 18:26:25'),
(7, NULL, 'Maria Velazquez', 90.00, 'Capuchino (x1), Capuchino (x1), ', 'Pagado', '2026-11-12 18:26:46'),
(8, NULL, 'Maria Velazquez', 90.00, 'Capuchino (x1), Capuchino (x1), ', 'Pagado', '2026-11-16 20:13:37'),
(9, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Pagado', '2026-11-16 22:14:26'),
(10, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Pagado', '2026-11-16 22:40:14'),
(11, NULL, 'Maria Velazquez', 45.00, 'Capuchino (x1), ', 'Listo', '2026-11-16 22:40:37'),
(12, NULL, 'Maria Velazquez', 135.00, 'Capuchino (x1), Capuchino (x1), Capuchino (x1), ', 'Listo', '2026-11-16 23:19:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 50,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `categoria`, `imagen`, `stock`, `activo`) VALUES
(1, 'Capuchino', 'Café espresso con leche vaporizada y espuma', 45.00, 'Bebidas Calientes', 'img/productos/prod_6afb9511ac421.jpg', 47, 1),
(2, 'Americano', 'Café espresso con agua caliente', 35.00, 'Bebidas Calientes', 'img/productos/prod_6afb95085736a.jpg', 50, 1),
(3, 'Croissant', 'Panadería artesanal de mantequilla', 35.00, 'Panadería', 'img/productos/prod_6afb94fd590be.jpg', 50, 1),
(4, 'Frappé de Moka', 'Bebida helada de café', 55.00, 'Bebidas Frías', 'img/productos/prod_6afb94f62ae30.jpg', 50, 1),
(5, 'Frappé Moka Blanco', 'Bebida helada de café con chocolate blanco, crema batida y chispas', 65.00, 'Bebidas Frías', 'img/productos/prod_6afb932ac4502.jpg', 40, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) DEFAULT 'cliente_miembro',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `saldo` decimal(10,2) DEFAULT 150.00,
  `estrellas` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `correo`, `password`, `rol`, `fecha_registro`, `saldo`, `estrellas`) VALUES
(1, 'Maria Velazquez', 'maria_cafe', 'maria@test.com', '12345', 'cliente_miembro', '2026-11-05 17:36:06', 550.00, 30),
(2, 'Brandon Mireles García', '@Brandon', 'brandon@gmail.com', '12345', 'cliente_miembro', '2026-11-05 18:04:13', 150.00, 0),
(3, 'Dueño Café', 'admin_serrano', 'admin@cafeserrano.com', 'admin123', 'admin', '2026-11-12 18:37:10', 150.00, 0),
(4, 'Juan Barista', 'juan_barista', 'juan@cafeserrano.com', 'barista123', 'barista', '2026-11-12 18:37:10', 150.00, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
