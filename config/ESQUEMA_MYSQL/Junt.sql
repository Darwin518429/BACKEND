-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 17-12-2026 a las 02:32:49
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_docs`
--
CREATE DATABASE IF NOT EXISTS `bd_docs` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bd_docs`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `document`
--

DROP TABLE IF EXISTS `document`;
CREATE TABLE `document` (
  `id_document` int(11) NOT NULL,
  `titol` varchar(100) NOT NULL,
  `contingut` longtext DEFAULT NULL,
  `id_usuari` int(11) NOT NULL,
  `privat` tinyint(1) NOT NULL DEFAULT 1,
  `data_creacio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_modificacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `document`
--

INSERT INTO `document` (`id_document`, `titol`, `contingut`, `id_usuari`, `privat`, `data_creacio`, `fecha_modificacion`) VALUES
(1, 'Normes de la plataforma', '<p>Respecta els altres usuaris i no comparteixis dades personals.</p>', 1, 0, '2026-12-15 23:21:26', '2026-12-15 23:21:26'),
(3, 'Notes internes admin', '<p>Revisar usuaris inactius cada mes.</p>', 1, 1, '2026-12-15 23:21:26', '2026-12-15 23:21:26'),
(11, 'Guia de Git', '<p><b>git add</b>, <b>git commit</b>, <b>git push</b>.</p>', 3, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(12, 'Trucs de VS Code', '<p>Ctrl+D selecciona la següent coincidència.</p>', 3, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(13, 'Apunts de JavaScript', '<p><b>addEventListener</b> escolta esdeveniments.</p>', 3, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(14, 'Comandes de Linux', '<p><b>ls</b>, <b>cd</b>, <b>grep</b>.</p>', 3, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(15, 'Pressupost del mes', '<p>Lloguer, menjar i transport.</p>', 3, 1, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(16, 'Videojocs favorits', '<ol><li>Zelda</li><li>Hollow Knight</li></ol>', 3, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(17, 'Viatge al Japó', '<p>Visitar <b>Kioto</b> a la primavera.</p>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(18, 'Receptes veganes', '<p>Curri de cigrons en 20 minuts.</p>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(19, 'Apunts de disseny', '<p>Menys és més: fes servir <u>espai en blanc</u>.</p>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(20, 'Sèries recomanades', '<ul><li>Dark</li><li>Arcane</li></ul>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(21, 'Contrasenyes NO', '<p>Això no es guarda aquí.</p>', 4, 1, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(22, 'Rutina d\'estudi', '<ol><li>Pomodoro</li><li>Repassar</li></ol>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(23, 'Apunts de CSS', '<p><i>Flexbox</i> per a files, <i>Grid</i> per a quadrícules.</p>', 4, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(24, 'Entrenament de futbol', '<p>Escalfament de 15 minuts sempre.</p>', 5, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(25, 'Història de Catalunya', '<p>El 1714 i la Guerra de Successió.</p>', 5, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(26, 'Música per córrer', '<ul><li>Rock</li><li>Electrònica</li></ul>', 5, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(27, 'Apunts de xarxes', '<p>Una <b>IP</b> identifica un dispositiu.</p>', 5, 0, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(28, 'Idees de regals', '<ol><li>Llibre</li><li>Samarreta</li></ol>', 5, 1, '2026-12-15 23:21:27', '2026-12-15 23:21:27'),
(45, 'Prova_crear', 'ksfdlkjdfh', 1, 1, '2026-12-16 18:02:11', '2026-12-16 18:02:15'),
(46, 'h', '<div style=\"text-align:center\">vv</div>', 1, 1, '2026-12-16 18:44:14', '2026-12-16 22:02:19'),
(49, 'p', '', 1, 0, '2026-12-16 22:14:14', '2026-12-17 00:56:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remember_token`
--

DROP TABLE IF EXISTS `remember_token`;
CREATE TABLE `remember_token` (
  `id_token` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuari`
--

DROP TABLE IF EXISTS `usuari`;
CREATE TABLE `usuari` (
  `id_usuari` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `cognom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `social_provider` varchar(20) DEFAULT NULL,
  `data_registre` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuari`
--

INSERT INTO `usuari` (`id_usuari`, `nom`, `cognom`, `email`, `password`, `social_provider`, `data_registre`, `admin`) VALUES
(1, 'Adminnene', 'WinDocs', 'admin@windocs.test', '$2y$10$KLm1SYQBtrH071RgF9LfmOA8PeIVYeqONOhk84Xb9foDY4uFl.1a2', NULL, '2026-12-15 23:21:26', 1),
(3, 'Marc', 'Puig', 'marc@windocs.test', '$2y$10$hBHfKs3edxsFaJRU5G1nkuPgIIWiQ8VWH1z9bpNYCe33.a2rBR7Hu', NULL, '2026-12-15 23:21:26', 0),
(4, 'Sofia', 'García', 'sofia@windocs.test', '$2y$10$hBHfKs3edxsFaJRU5G1nkuPgIIWiQ8VWH1z9bpNYCe33.a2rBR7Hu', NULL, '2026-12-15 23:21:26', 0),
(5, 'Pau', 'Vidal', 'pau@windocs.test', '$2y$10$hBHfKs3edxsFaJRU5G1nkuPgIIWiQ8VWH1z9bpNYCe33.a2rBR7Hu', NULL, '2026-12-15 23:21:26', 0),
(6, 'Nora', 'Serra', 'nora@windocs.test', '$2y$10$hBHfKs3edxsFaJRU5G1nkuPgIIWiQ8VWH1z9bpNYCe33.a2rBR7Hu', NULL, '2026-12-15 23:21:26', 0),
(8, 'Darwin518429', '', 'd.biag@sapalomera.cat', NULL, 'github', '2026-12-16 19:22:58', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `document`
--
ALTER TABLE `document`
  ADD PRIMARY KEY (`id_document`),
  ADD UNIQUE KEY `uk_document_usuari_titol` (`id_usuari`,`titol`);

--
-- Indices de la tabla `remember_token`
--
ALTER TABLE `remember_token`
  ADD PRIMARY KEY (`id_token`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `fk_remember_usuari` (`user_id`);

--
-- Indices de la tabla `usuari`
--
ALTER TABLE `usuari`
  ADD PRIMARY KEY (`id_usuari`),
  ADD UNIQUE KEY `uk_usuaris_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `document`
--
ALTER TABLE `document`
  MODIFY `id_document` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT de la tabla `remember_token`
--
ALTER TABLE `remember_token`
  MODIFY `id_token` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuari`
--
ALTER TABLE `usuari`
  MODIFY `id_usuari` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `document`
--
ALTER TABLE `document`
  ADD CONSTRAINT `fk_document_usuari` FOREIGN KEY (`id_usuari`) REFERENCES `usuari` (`id_usuari`) ON DELETE CASCADE;

--
-- Filtros para la tabla `remember_token`
--
ALTER TABLE `remember_token`
  ADD CONSTRAINT `fk_remember_usuari` FOREIGN KEY (`user_id`) REFERENCES `usuari` (`id_usuari`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
