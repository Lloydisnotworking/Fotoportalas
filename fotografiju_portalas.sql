-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 01:34 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fotografiju_portalas`
--

-- --------------------------------------------------------

--
-- Table structure for table `komentarai`
--

CREATE TABLE `komentarai` (
  `id` int(11) NOT NULL,
  `nuotraukos_id` int(11) NOT NULL,
  `vartotojo_id` int(11) NOT NULL,
  `tekstas` text DEFAULT NULL,
  `data` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `komentarai`
--

INSERT INTO `komentarai` (`id`, `nuotraukos_id`, `vartotojo_id`, `tekstas`, `data`) VALUES
(11, 25, 8, 'Puiku, taip ir toliau compadre', '2026-12-02'),
(12, 25, 7, 'Labai dėkui bročačo', '2026-12-02'),
(13, 36, 7, 'Nežinau ar čia kačiukas', '2026-12-02'),
(14, 36, 7, 'Nors atrodo ramus', '2026-12-02'),
(15, 36, 7, 'Kinda chill fr', '2026-12-02'),
(16, 33, 7, 'Kodėl jis žiūri į mane kaip pietus? ;;;;;;;;', '2026-12-02'),
(17, 33, 7, 'Atrodo minkštas', '2026-12-02'),
(18, 35, 7, 'Meškius chill', '2026-12-02'),
(19, 30, 7, 'Puiki vieta kebabą valgyti', '2026-12-02'),
(20, 30, 7, 'Su česnakiniu padažu', '2026-12-02'),
(21, 29, 7, 'Eina kažką pagauti?', '2026-12-02'),
(22, 27, 7, 'Atrodo fake ngl, jeigu real, tai labai gražu', '2026-12-02'),
(23, 26, 7, 'Namuką pastatyčiau čia, būtų įdomu pagyventi', '2026-12-02'),
(24, 26, 7, 'Nors biški tingiu', '2026-12-02'),
(25, 34, 7, 'Raudonas :P', '2026-12-02'),
(26, 35, 7, 'Kur radai?', '2026-12-02'),
(27, 37, 9, 'Aura farmer realus', '2026-12-02'),
(28, 37, 9, '1000 yard stare O_O', '2026-12-02'),
(29, 33, 9, 'Kitty', '2026-12-02'),
(30, 37, 9, 'HEHEHEHEH', '2026-12-02'),
(31, 37, 9, 'Ooops, ne ten, pls admin ištrink', '2026-12-02'),
(32, 30, 9, 'Mmmmm kebabas', '2026-12-02'),
(33, 33, 10, 'Neatrodo minkštas', '2026-12-02'),
(34, 39, 12, 'HEHEHEHE', '2026-12-02'),
(35, 39, 12, 'HEHEHEHEHE', '2026-12-02'),
(36, 39, 12, 'EHHEHEHHEHEHE', '2026-12-02'),
(37, 39, 12, 'Maladiec', '2026-12-02'),
(38, 39, 12, 'Supa dupa EHEHEHEHEHEHEHE', '2026-12-02'),
(39, 46, 9, 'Supa', '2026-12-02');

-- --------------------------------------------------------

--
-- Table structure for table `nuotraukos`
--

CREATE TABLE `nuotraukos` (
  `id` int(11) NOT NULL,
  `vartotojo_id` int(11) NOT NULL,
  `pavadinimas` varchar(50) NOT NULL,
  `failas` varchar(100) NOT NULL,
  `data` date DEFAULT NULL,
  `kampai` varchar(10) NOT NULL DEFAULT 'sharp',
  `fono_spalva` varchar(7) NOT NULL DEFAULT '#ffffff',
  `remelis` tinyint(1) NOT NULL DEFAULT 0,
  `remelio_spalva` varchar(7) NOT NULL DEFAULT '#ccc',
  `kategorija` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_lithuanian_ci NOT NULL DEFAULT 'Kita'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nuotraukos`
--

INSERT INTO `nuotraukos` (`id`, `vartotojo_id`, `pavadinimas`, `failas`, `data`, `kampai`, `fono_spalva`, `remelis`, `remelio_spalva`, `kategorija`) VALUES
(25, 7, 'Graži gamta', 'uploads/6b0f42dae8aae_OIP-1113769188.jpg', '2026-12-01', 'rounded', '#62ed3f', 1, '#ace2ec', 'Gamta'),
(26, 8, 'Gamtos gėrybes', 'uploads/6b0f43688bdac_OIP-1054566036.jpg', '2026-12-02', 'sharp', '#00e6bf', 0, '#000000', 'Gamta'),
(27, 8, 'Hmmmm, gamta', 'uploads/6b0f439dc8a35_OIP-2364165060.jpg', '2026-12-02', 'rounded', '#95b691', 0, '#ff0000', 'Gamta'),
(28, 8, 'Gamta2', 'uploads/6b0f43ccb4904_OIP-585629878.jpg', '2026-12-02', 'sharp', '#ff0000', 1, '#fff700', 'Gamta'),
(29, 8, 'Kažkas gamta', 'uploads/6b0f43f1c57f1_OIP-4279635508.jpg', '2026-12-02', 'rounded', '#1900d6', 1, '#000000', 'Gamta'),
(30, 8, 'Daugiau gamtos', 'uploads/6b0f4413d1f83_OIP-3608140782.jpg', '2026-12-02', 'rounded', '#be5cff', 0, '#ff0000', 'Gamta'),
(32, 8, 'Žmogus', 'uploads/6b0f4597e747e_person.jpg', '2026-12-02', 'sharp', '#874a4a', 0, '#000000', 'Žmonės'),
(33, 8, 'Kačiukas didelis', 'uploads/6b0f46e9144f7_OIP-1377726773.jpg', '2026-12-02', 'sharp', '#fa0000', 1, '#000000', 'Gyvūnai'),
(34, 8, 'Dar kačiukų', 'uploads/6b0f4710705d7_OIP-2709942508.jpg', '2026-12-02', 'rounded', '#ff932e', 1, '#000000', 'Gyvūnai'),
(35, 8, 'Oi, ne kačiukas buvo', 'uploads/6b0f4730381eb_OIP-2892919481.jpg', '2026-12-02', 'rounded', '#000000', 1, '#7e47ff', 'Gyvūnai'),
(36, 8, 'Hmmm kačiukai', 'uploads/6b0f475a48682_OIP-85699267.jpg', '2026-12-02', 'sharp', '#0074f0', 0, '#00ff1e', 'Gyvūnai'),
(37, 7, 'Že ką radau', 'uploads/6b0f483691980_OIP-4047407372.jpg', '2026-12-02', 'rounded', '#000000', 1, '#fa7900', 'Gyvūnai'),
(38, 7, 'Burito', 'uploads/6b0f485be45b1_OIP-1706695070.jpg', '2026-12-02', 'sharp', '#b39898', 0, '#050505', 'Gyvūnai'),
(39, 7, 'MUEHEHEHE', 'uploads/6b0f48ac0d951_OIP-99519212.jpg', '2026-12-02', 'sharp', '#d09a9a', 1, '#625b5b', 'Gyvūnai'),
(40, 11, 'Šuniukas', 'uploads/6b0f4b691c22e_OIP-1858631434.jpg', '2026-12-02', 'rounded', '#80c1ff', 1, '#ad9494', 'Gyvūnai'),
(41, 11, 'More šuniukas', 'uploads/6b0f4b81cb99c_OIP-1425093556.jpg', '2026-12-02', 'sharp', '#7c5f5f', 1, '#c5a5a5', 'Gyvūnai'),
(42, 12, 'OMG šuo', 'uploads/6b0f4bce52518_OIP-2357479064.jpg', '2026-12-02', 'rounded', '#ffffff', 1, '#9e9e9e', 'Gyvūnai'),
(43, 12, 'Aplinka', 'uploads/6b0f4c5ae7fdc_IMG_5034VB-3375560322.jpg', '2026-12-02', 'sharp', '#1f0000', 1, '#decece', 'Aplinka'),
(44, 12, 'Not bad', 'uploads/6b0f4c6e14dfd_OIP-2570576240.jpg', '2026-12-02', 'sharp', '#ff0000', 0, '#0a0000', 'Aplinka'),
(46, 12, 'Magas', 'uploads/6b0f4cc7acffb_OIP-1182430346.jpg', '2026-12-02', 'rounded', '#027a00', 1, '#000000', 'Kita');

-- --------------------------------------------------------

--
-- Table structure for table `nuotraukos_reitingai`
--

CREATE TABLE `nuotraukos_reitingai` (
  `id` int(11) NOT NULL,
  `nuotraukos_id` int(11) NOT NULL,
  `vartotojo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nuotraukos_reitingai`
--

INSERT INTO `nuotraukos_reitingai` (`id`, `nuotraukos_id`, `vartotojo_id`) VALUES
(29, 39, 9),
(30, 37, 9),
(31, 36, 9),
(32, 33, 9),
(33, 28, 9),
(34, 25, 9),
(35, 26, 9),
(36, 35, 9),
(37, 38, 9),
(38, 34, 9),
(39, 30, 9),
(40, 36, 10),
(41, 39, 10),
(42, 37, 10),
(43, 33, 10),
(44, 34, 10),
(45, 30, 10),
(46, 46, 13),
(47, 39, 13),
(48, 42, 13),
(49, 35, 13),
(50, 33, 13),
(51, 30, 13),
(52, 46, 14),
(53, 39, 14),
(54, 33, 14),
(55, 30, 14),
(56, 34, 14),
(57, 39, 15),
(58, 46, 15),
(59, 41, 15),
(60, 26, 15),
(62, 46, 9);

-- --------------------------------------------------------

--
-- Table structure for table `uzblokavimai`
--

CREATE TABLE `uzblokavimai` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `vardas` varchar(50) DEFAULT NULL,
  `vartotojo_id` int(11) NOT NULL,
  `data` date DEFAULT NULL,
  `admino_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vartotojai`
--

CREATE TABLE `vartotojai` (
  `id` int(11) NOT NULL,
  `vardas` varchar(50) NOT NULL,
  `el_pastas` varchar(20) NOT NULL,
  `slaptazodis` varchar(60) NOT NULL,
  `kategorija` enum('admin','fotografas','vertintojas') NOT NULL,
  `ip` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vartotojai`
--

INSERT INTO `vartotojai` (`id`, `vardas`, `el_pastas`, `slaptazodis`, `kategorija`, `ip`) VALUES
(1, 'Adminas', 'admin@test.lt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '::1'),
(7, 'Studentas', 'stud@ktu.lt', '$2y$10$m4qPjnjS6VLHnXPzSMjeAecncC2eeTTcJ.eA6DcnwbX4ykdrzaRNi', 'fotografas', '127.0.0.1'),
(8, 'Fotografas1', 'foto1@gmail.com', '$2y$10$R52DsuIy6dngmkwwz7Gape0k0nAgOEdRezK0Tdu1wpN7eawqQjdO2', 'fotografas', '::1'),
(9, 'Vertintojas', 'vert@gmail.com', '$2y$10$mTpZPm8AsR09dFMc0AlgqeOImgls172MffZxE/1xAKRccKpctYNWi', 'vertintojas', '::1'),
(10, 'vertintojas12', 'vert12@gmail.com', '$2y$10$HNqTQLQ1PbYPG22fPSXnQOjJKD0vu8CIYQWk25HQWAt7PD.u.1846', 'vertintojas', '::1'),
(11, 'PhotoMan', 'photo@gmail.com', '$2y$10$FXPlAxQYoAkkNOKKmTEEb.SDfAofsFDHUY6p7TCn4B6gJVZHBeksC', 'fotografas', '::1'),
(12, 'SuperDuper', 'super@gmail.com', '$2y$10$NkI0.8ooCYutyfKz1P2KMewXPo/8i7x66SDCZmgTj2NcLeEiWuzJe', 'fotografas', '127.0.0.1'),
(13, 'vert2', 'vert2@gmail.com', '$2y$10$YufeSx7ILRsGjuHrJpUYkeeSl5yNxa2EiWNXtasbXTav6epIFEqI2', 'vertintojas', '::1'),
(14, 'vert3', 'vert3@gmail.com', '$2y$10$9JnWrMBkqkqkziGwoS7uQ.kengy1YaL3qOVtBQgEOOcKebvhoTWsK', 'vertintojas', '::1'),
(15, 'vert4', 'vert4@gmail.com', '$2y$10$jILQNOvA4./cvfPKDOJlV.uEvTIIZ4VEiK3RlKA6.seGiVerwfJ8S', 'vertintojas', '::1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `komentarai`
--
ALTER TABLE `komentarai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nuotraukos_id` (`nuotraukos_id`),
  ADD KEY `vartotojo_id` (`vartotojo_id`);

--
-- Indexes for table `nuotraukos`
--
ALTER TABLE `nuotraukos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vartotojo_id` (`vartotojo_id`);

--
-- Indexes for table `nuotraukos_reitingai`
--
ALTER TABLE `nuotraukos_reitingai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nuotraukos_id` (`nuotraukos_id`),
  ADD KEY `vartotojo_id` (`vartotojo_id`);

--
-- Indexes for table `uzblokavimai`
--
ALTER TABLE `uzblokavimai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admino_id` (`admino_id`);

--
-- Indexes for table `vartotojai`
--
ALTER TABLE `vartotojai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `el_pastas` (`el_pastas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `komentarai`
--
ALTER TABLE `komentarai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `nuotraukos`
--
ALTER TABLE `nuotraukos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `nuotraukos_reitingai`
--
ALTER TABLE `nuotraukos_reitingai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `uzblokavimai`
--
ALTER TABLE `uzblokavimai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `vartotojai`
--
ALTER TABLE `vartotojai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `komentarai`
--
ALTER TABLE `komentarai`
  ADD CONSTRAINT `komentarai_ibfk_1` FOREIGN KEY (`nuotraukos_id`) REFERENCES `nuotraukos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `komentarai_ibfk_2` FOREIGN KEY (`vartotojo_id`) REFERENCES `vartotojai` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nuotraukos`
--
ALTER TABLE `nuotraukos`
  ADD CONSTRAINT `nuotraukos_ibfk_1` FOREIGN KEY (`vartotojo_id`) REFERENCES `vartotojai` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nuotraukos_reitingai`
--
ALTER TABLE `nuotraukos_reitingai`
  ADD CONSTRAINT `nuotraukos_reitingai_ibfk_1` FOREIGN KEY (`nuotraukos_id`) REFERENCES `nuotraukos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nuotraukos_reitingai_ibfk_2` FOREIGN KEY (`vartotojo_id`) REFERENCES `vartotojai` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `uzblokavimai`
--
ALTER TABLE `uzblokavimai`
  ADD CONSTRAINT `uzblokavimai_ibfk_1` FOREIGN KEY (`admino_id`) REFERENCES `vartotojai` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
