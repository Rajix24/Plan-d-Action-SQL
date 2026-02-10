-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 06, 2026 at 10:07 PM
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
-- Database: `plan_action`
--

-- --------------------------------------------------------

--
-- Table structure for table `Auteurs`
--

CREATE TABLE `Auteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nationalite` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Auteurs`
--

INSERT INTO `Auteurs` (`id`, `nom`, `nationalite`) VALUES
(1, 'younes', 'maroc'),
(2, 'youssef', 'maroc'),
(3, 'ahmed', 'Francaise'),
(4, 'alaa', 'Française');

-- --------------------------------------------------------

--
-- Table structure for table `Livres`
--

CREATE TABLE `Livres` (
  `id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `date_publication` date NOT NULL,
  `auteur_id` int(11) NOT NULL,
  `stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Livres`
--

INSERT INTO `Livres` (`id`, `titre`, `prix`, `date_publication`, `auteur_id`, `stock`) VALUES
(2, 'HOW TO MAKE DEVLOPPEUR', 93.50, '2025-06-15', 2, 5),
(3, 'SECRET', 66.00, '2024-12-01', 3, 8),
(4, 'LIFE IS NOT IMAGINATION', 100.00, '2023-11-20', 1, 12),
(5, 'Art OF BEING', 770.00, '2026-01-15', 2, 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Auteurs`
--
ALTER TABLE `Auteurs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Livres`
--
ALTER TABLE `Livres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `livres_auteur_id_foreign` (`auteur_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Auteurs`
--
ALTER TABLE `Auteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Livres`
--
ALTER TABLE `Livres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Livres`
--
ALTER TABLE `Livres`
  ADD CONSTRAINT `livres_auteur_id_foreign` FOREIGN KEY (`auteur_id`) REFERENCES `Auteurs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
