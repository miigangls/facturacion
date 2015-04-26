-- phpMyAdmin SQL Dump
-- version 4.3.13
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 26-04-2015 a las 16:22:41
-- Versión del servidor: 5.6.23
-- Versión de PHP: 5.6.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `facturaciondb`
--
CREATE DATABASE IF NOT EXISTS `facturaciondb` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `facturaciondb`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Miguel Angel', 'admin@factura.dev', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', '2015-04-04 10:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `document` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `clients`
--

INSERT INTO `clients` (`id`, `name`, `document`, `email`, `phone`, `created_at`) VALUES
(1, 'Comercial Andina SAS', '900123456-1', 'compras@comercialandina.co', '601 745 2310', '2015-04-04 10:20:00'),
(2, 'Papeleria El Estudiante', '800456789-2', 'pedidos@elestudiante.com', '602 332 8845', '2015-04-05 09:12:00'),
(3, 'Cyber Cafe Punto Net', '1023456789', 'puntanet@gmail.com', '310 456 7823', '2015-04-05 11:40:00'),
(4, 'Inversiones Garcia', '901234567-8', 'admin@inversionesgarcia.co', '604 512 3390', '2015-04-11 15:05:00'),
(5, 'Distribuidora La 30', '890765432-1', 'ventas@la30.com.co', '605 668 1122', '2015-04-18 08:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `price`, `stock`, `created_at`) VALUES
(1, 'PRO-001', 'Mouse inalambrico', 45000.00, 40, '2015-04-04 10:30:00'),
(2, 'PRO-002', 'Teclado USB', 60000.00, 25, '2015-04-04 10:31:00'),
(3, 'PRO-003', 'Monitor LED 21 pulgadas', 420000.00, 10, '2015-04-04 10:32:00'),
(4, 'PRO-004', 'Cable HDMI 2 metros', 18000.00, 60, '2015-04-04 10:33:00'),
(5, 'PRO-005', 'Disco duro externo 1TB', 210000.00, 8, '2015-04-05 09:00:00'),
(6, 'PRO-006', 'Memoria USB 32GB', 28000.00, 4, '2015-04-05 09:01:00'),
(7, 'PRO-007', 'Parlantes 2.1', 95000.00, 15, '2015-04-05 09:02:00'),
(8, 'PRO-008', 'Webcam HD', 85000.00, 12, '2015-04-05 09:03:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` varchar(20) NOT NULL,
  `client_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `number` (`number`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `invoices`
--

INSERT INTO `invoices` (`id`, `number`, `client_id`, `date`, `total`, `created_at`) VALUES
(1, 'FAC-00001', 1, '2015-04-05', 150000.00, '2015-04-05 14:10:00'),
(2, 'FAC-00002', 2, '2015-04-11', 456000.00, '2015-04-11 10:35:00'),
(3, 'FAC-00003', 3, '2015-04-18', 380000.00, '2015-04-18 16:48:00'),
(4, 'FAC-00004', 1, '2015-04-25', 295000.00, '2015-04-25 11:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_id` (`invoice_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 1, 2, 45000.00, 90000.00),
(2, 1, 2, 1, 60000.00, 60000.00),
(3, 2, 3, 1, 420000.00, 420000.00),
(4, 2, 4, 2, 18000.00, 36000.00),
(5, 3, 7, 4, 95000.00, 380000.00),
(6, 4, 5, 1, 210000.00, 210000.00),
(7, 4, 8, 1, 85000.00, 85000.00);

--
-- Restricciones para las tablas volcadas
--

--
-- Filtros para la tabla `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

--
-- Filtros para la tabla `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  ADD CONSTRAINT `invoice_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
