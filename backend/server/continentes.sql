-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-01-2026 a las 13:20:24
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
-- Base de datos: `wish2go`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `continentes`
--

CREATE TABLE `continentes` (
  `id` mediumint(8) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `translations` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `flag` tinyint(1) NOT NULL DEFAULT 1,
  `wikiDataId` varchar(255) DEFAULT NULL COMMENT 'Rapid API GeoDB Cities'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `continentes`
--

INSERT INTO `continentes` (`id`, `name`, `translations`, `created_at`, `updated_at`, `flag`, `wikiDataId`) VALUES
(1, 'Africa', '{\"br\": \"Afrika\", \"ko\": \"아프리카\", \"pt-BR\": \"África\", \"pt\": \"África\", \"nl\": \"Afrika\", \"hr\": \"Afrika\", \"fa\": \"آفریقا\", \"de\": \"Afrika\", \"es\": \"África\", \"fr\": \"Afrique\", \"ja\": \"アフリカ\", \"it\": \"Africa\", \"zh-CN\": \"非洲\", \"tr\": \"Afrika\", \"ru\": \"Африка\", \"uk\": \"Африка\", \"pl\": \"Afryka\"}', '2023-08-14 21:41:03', '2023-08-14 21:41:03', 1, 'Q15'),
(2, 'Americas', '{\"br\": \"Amerika\", \"ko\": \"아메리카\", \"pt-BR\": \"América\", \"pt\": \"América\", \"nl\": \"Amerika\", \"hr\": \"Amerika\", \"fa\": \"قاره آمریکا\", \"de\": \"Amerika\", \"es\": \"América\", \"fr\": \"Amérique\", \"ja\": \"アメリカ州\", \"it\": \"America\", \"zh-CN\": \"美洲\", \"tr\": \"Amerika\", \"ru\": \"Америка\", \"uk\": \"Америка\", \"pl\": \"Ameryka\"}', '2023-08-14 21:41:03', '2024-06-16 15:09:55', 1, 'Q828'),
(3, 'Asia', '{\"br\": \"Azia\", \"ko\": \"아시아\", \"pt-BR\": \"Ásia\", \"pt\": \"Ásia\", \"nl\": \"Azië\", \"hr\": \"Ázsia\", \"fa\": \"آسیا\", \"de\": \"Asien\", \"es\": \"Asia\", \"fr\": \"Asie\", \"ja\": \"アジア\", \"it\": \"Asia\", \"zh-CN\": \"亚洲\", \"tr\": \"Asya\", \"ru\": \"Азия\", \"uk\": \"Азія\", \"pl\": \"Azja\"}', '2023-08-14 21:41:03', '2023-08-14 21:41:03', 1, 'Q48'),
(4, 'Europe', '{\"br\": \"Europa\", \"ko\": \"유럽\", \"pt-BR\": \"Europa\", \"pt\": \"Europa\", \"nl\": \"Europa\", \"hr\": \"Európa\", \"fa\": \"اروپا\", \"de\": \"Europa\", \"es\": \"Europa\", \"fr\": \"Europe\", \"ja\": \"ヨーロッパ\", \"it\": \"Europa\", \"zh-CN\": \"欧洲\", \"tr\": \"Avrupa\", \"ru\": \"Европа\", \"uk\": \"Європа\", \"pl\": \"Europa\"}', '2023-08-14 21:41:03', '2023-08-14 21:41:03', 1, 'Q46'),
(5, 'Oceania', '{\"br\": \"Okeania\", \"ko\": \"오세아니아\", \"pt-BR\": \"Oceania\", \"pt\": \"Oceania\", \"nl\": \"Oceanië en Australië\", \"hr\": \"Óceánia és Ausztrália\", \"fa\": \"اقیانوسیه\", \"de\": \"Ozeanien und Australien\", \"es\": \"Oceanía\", \"fr\": \"Océanie\", \"ja\": \"オセアニア\", \"it\": \"Oceania\", \"zh-CN\": \"大洋洲\", \"tr\": \"Okyanusya\", \"ru\": \"Океания\", \"uk\": \"Океанія\", \"pl\": \"Oceania\"}', '2023-08-14 21:41:03', '2023-08-14 21:41:03', 1, 'Q55643'),
(6, 'Polar', '{\"br\": \"Antartika\", \"ko\": \"남극\", \"pt-BR\": \"Antártida\", \"pt\": \"Antártida\", \"nl\": \"Antarctica\", \"hr\": \"Antarktika\", \"fa\": \"جنوبگان\", \"de\": \"Antarktika\", \"es\": \"Antártida\", \"fr\": \"Antarctique\", \"ja\": \"南極大陸\", \"it\": \"Antartide\", \"zh-CN\": \"南極洲\", \"tr\": \"Antarktika\", \"ru\": \"Антарктика\", \"uk\": \"Антарктика\", \"pl\": \"Antarktyka\"}', '2023-08-14 21:41:03', '2024-06-16 15:20:26', 1, 'Q51');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `continentes`
--
ALTER TABLE `continentes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `continentes`
--
ALTER TABLE `continentes`
  MODIFY `id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
