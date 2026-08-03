-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2026 at 02:41 PM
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
-- Database: `tj_market`
--

CREATE DATABASE IF NOT EXISTS `tj_market` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tj_market`;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `quartier` varchar(255) DEFAULT NULL,
  `rue` varchar(255) DEFAULT NULL,
  `porte` varchar(255) DEFAULT NULL,
  `adresse_vocale` text DEFAULT NULL,
  `telephone` varchar(50) NOT NULL,
  `methode_paiement` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `date_commande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'En attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `quartier`, `rue`, `porte`, `adresse_vocale`, `telephone`, `methode_paiement`, `total`, `date_commande`, `date_creation`, `status`) VALUES
(1, NULL, 'kati', '565', '362', NULL, '51234356', 'livraison', 22500.00, '2026-03-17 04:04:58', '2026-03-14 22:30:33', 'completed'),
(2, NULL, 'kati', '565', '362', NULL, '83221696', 'livraison', 32500.00, '2026-03-17 04:04:58', '2026-03-15 04:24:07', 'completed'),
(3, 1, 'bolibana', '565', '362', NULL, '83221696', 'livraison', 48500.00, '2026-03-17 04:04:58', '2026-03-15 05:03:53', 'completed'),
(4, 2, 'hamadalay', '567', '876', NULL, '50676767', 'livraison', 152000.00, '2026-03-17 04:04:58', '2026-03-15 17:27:14', 'completed'),
(5, 2, 'badialent', '676', '876', NULL, '51234356', 'livraison', 76500.00, '2026-03-17 04:04:58', '2026-03-15 18:26:56', 'cancelled'),
(6, 2, 'badialent', '676', '876', NULL, '51234356', 'livraison', 76500.00, '2026-03-17 04:04:58', '2026-03-15 19:04:06', 'completed'),
(7, 1, 'kati', '565', '362', NULL, '83221696', 'livraison', 48500.00, '2026-03-17 04:04:58', '2026-03-15 19:29:23', 'completed'),
(8, 2, 'bolibana', '567', '362', NULL, '51234356', 'livraison', 143500.00, '2026-03-17 04:04:58', '2026-03-15 19:33:38', 'cancelled'),
(9, 2, 'bolibana', '567', '362', NULL, '75456787', 'retrait', 2500.00, '2026-03-17 04:04:58', '2026-03-17 02:25:13', 'completed'),
(10, 2, NULL, NULL, NULL, 'uploads/audio/order_69b8d0a1e2cf1_1773719713.webm', '51234356', 'livraison', 69500.00, '2026-03-17 04:04:58', '2026-03-17 03:55:13', 'completed'),
(11, 2, 'kati', '565', '876', NULL, '51234356', 'livraison', 48500.00, '2026-03-19 09:11:17', '2026-03-19 09:11:17', 'completed'),
(12, 2, 'bolibana', '565', '362', NULL, '88453476', 'livraison', 17500.00, '2026-03-23 18:15:46', '2026-03-23 18:15:46', 'completed'),
(13, 2, NULL, NULL, NULL, 'uploads/audio/order_69c59f79c85df_1774559097.webm', '83221696', 'livraison', 21000.00, '2026-03-26 21:04:57', '2026-03-26 21:04:57', 'cancelled'),
(14, 2, NULL, NULL, NULL, 'uploads/audio/order_69c5a2afe2df4_1774559919.webm', '75456787', 'livraison', 61500.00, '2026-03-26 21:18:39', '2026-03-26 21:18:39', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_nom` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_nom`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 'Sac de Riz (50kg)', 1, 22500.00),
(2, 2, 'Jus pressea', 1, 17500.00),
(3, 2, 'Cereal', 1, 15000.00),
(4, 3, 'Sac de Sucre (50kg)', 1, 27500.00),
(5, 3, 'Bidon Huile (20L)', 1, 21000.00),
(6, 4, 'Bidon Huile (20L)', 1, 21000.00),
(7, 4, 'Sac Pomme de terre', 1, 15000.00),
(8, 4, 'Sac de Sucre (50kg)', 1, 27500.00),
(9, 4, 'Sac de Riz (50kg)', 1, 22500.00),
(10, 4, 'Sac NIDO en poudre (25kg)', 1, 55000.00),
(11, 4, 'Carton Tomate', 1, 11000.00),
(12, 5, 'Carton Pâtes (10kg)', 1, 6500.00),
(13, 5, 'Sac NIDO en poudre (25kg)', 1, 55000.00),
(14, 5, 'Sac Pomme de terre', 1, 15000.00),
(15, 6, 'Sac NIDO en poudre (25kg)', 1, 55000.00),
(16, 6, 'Carton Pâtes (10kg)', 1, 6500.00),
(17, 6, 'Sac Pomme de terre', 1, 15000.00),
(18, 7, 'Bidon Huile (20L)', 1, 21000.00),
(19, 7, 'Sac de Sucre (50kg)', 1, 27500.00),
(20, 8, 'Bidon Huile (20L)', 1, 21000.00),
(21, 8, 'Sac de Sucre (50kg)', 1, 27500.00),
(22, 8, 'Sac de Riz (50kg)', 1, 22500.00),
(23, 8, 'Sac Pomme de terre', 1, 15000.00),
(24, 8, 'Sac NIDO en poudre (25kg)', 1, 55000.00),
(25, 8, 'Lipton', 1, 2500.00),
(26, 9, 'Lipton', 1, 2500.00),
(27, 10, 'Bidon Huile (20L)', 2, 21000.00),
(28, 10, 'Sac de Sucre (50kg)', 1, 27500.00),
(29, 11, 'Bidon Huile (20L)', 1, 21000.00),
(30, 11, 'Sac de Sucre (50kg)', 1, 27500.00),
(31, 12, 'Lipton', 1, 2500.00),
(32, 12, 'Cereal', 1, 15000.00),
(33, 13, 'Bidon Huile (20L)', 1, 21000.00),
(34, 14, 'Carton Pâtes (10kg)', 1, 6500.00),
(35, 14, 'Sac NIDO en poudre (25kg)', 1, 55000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `poids` decimal(10,2) DEFAULT NULL,
  `unite_poids` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `marque` varchar(255) DEFAULT NULL,
  `promo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nom`, `prix`, `poids`, `unite_poids`, `image`, `image2`, `categorie`, `description`, `marque`, `promo`) VALUES
(1, 'Sac de Riz (50kg)', 22500.00, 50.00, 'kg', 'img/riz.jpg', 'img/riz2.jpg', 'alimentation', NULL, NULL, '-10%'),
(2, 'Sac de Sucre (50kg)', 27500.00, 50.00, 'kg', 'img/sucre.jpg', 'img/sucre2.jpg', 'alimentation', NULL, NULL, NULL),
(3, 'Bidon Huile (20L)', 21000.00, 20.00, 'L', 'img/huile.jpg', 'img/huile2.jpg', 'alimentation', NULL, NULL, 'Promo'),
(4, 'Sac Pomme de terre', 15000.00, 10.00, 'kg', 'img/pomedeteure.jpg', 'img/pomedeteure2.jpg', 'alimentation', NULL, NULL, NULL),
(5, 'Sac NIDO en poudre (25kg)', 55000.00, 25.00, 'kg', 'img/nido.jpg', 'img/nido2.jpg', 'alimentation', NULL, NULL, '-5000F'),
(6, 'Carton Pâtes (10kg)', 6500.00, 10.00, 'kg', 'img/pate.jpg', 'img/pate2.jpg', 'alimentation', NULL, NULL, NULL),
(7, 'Carton Tomate', 11000.00, 10.00, 'kg', 'img/tomate.jpg', 'img/tomate2.jpg', 'alimentation', NULL, NULL, NULL),
(8, 'Jus pressea', 17500.00, 1.00, 'L', 'img/pressea.jpg', 'img/pressea2.jpg', 'alimentation', NULL, NULL, NULL),
(9, 'Cereal', 15000.00, 0.50, 'kg', 'img/cereal.jpg', 'img/cereal2.jpg', 'alimentation', NULL, NULL, NULL),
(10, 'Lipton', 2500.00, 25.00, 'sachets', 'img/lipton.jpg', 'img/lipton2.jpg', 'alimentation', NULL, NULL, 'Nouveau');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nom`, `telephone`, `password`, `created_at`, `is_admin`) VALUES
(1, 'ibrahima keita', '83221696', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-14 22:04:23', 1),
(2, 'amadou', '50676767', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-15 06:13:07', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `telephone` (`telephone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
