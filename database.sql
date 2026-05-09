-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 08:36 PM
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
-- Database: `secure_vault`
--

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `encrypted_name` varchar(255) DEFAULT NULL,
  `file_hash` varchar(64) DEFAULT NULL,
  `iv` text DEFAULT NULL,
  `signature` text DEFAULT NULL,
  `encryption_iv` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `file_name`, `encrypted_name`, `file_hash`, `iv`, `signature`, `encryption_iv`, `uploaded_at`) VALUES
(3, 17, '5820293-jujutsu-kaisen-4k-wallpaper-ultra-4k-jujutsu-kaisen-background-download.jpg', '1778334953_cea0568e05af2b62.enc', 'b741d799719efbd3d533407c97bf2a410772a318c1dc74957bd71e3140f5cf32', 'Lz/bqrzPllzKXkOJlPnwSA==', '', NULL, '2026-05-09 13:55:53'),
(5, 13, '5820293-jujutsu-kaisen-4k-wallpaper-ultra-4k-jujutsu-kaisen-background-download.jpg', '1778351404_29c5b86dbb471dd7.enc', 'b741d799719efbd3d533407c97bf2a410772a318c1dc74957bd71e3140f5cf32', 'c43RHEBJtXcWTE54QkAcWA==', '', NULL, '2026-05-09 18:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` enum('Admin','Manager','User') DEFAULT 'User',
  `two_factor_secret` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `two_factor_enabled` tinyint(1) DEFAULT 0,
  `admin_pin` varchar(255) DEFAULT NULL,
  `status` enum('Active','Paused','Stopped') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `two_factor_secret`, `created_at`, `two_factor_enabled`, `admin_pin`, `status`) VALUES
(4, 'mo', 'MOHAMEDABNEID235@outlook.com', '$2y$10$QEs1huCQQm/1DnqZVfVYC.zZFn41Cr8UdTYBhsoPAu1Dg4xGIdAJ.', 'User', NULL, '2026-05-08 16:21:01', 0, NULL, 'Active'),
(5, 'Mohamed20510', 'Mohamed20510@github.com', 'OAUTH', 'User', NULL, '2026-05-08 20:27:37', 1, NULL, 'Active'),
(6, 'sasuke', 'sasuke@gmail.com', '$2y$10$op9QSJadfmJohueRMs.YeO2mrdbsQE/4xpA5uU3WLU7psebeHnifO', 'User', NULL, '2026-05-08 20:28:25', 0, NULL, 'Active'),
(9, 'admin5', 'admin@gmail.com', '$2y$10$KNMQOYN0nWggaydvO2Os4uEgGxTMJE6F7K1pDaKcXnjWJx/DoTyrm', 'Admin', NULL, '2026-05-08 20:42:42', 0, '$2y$10$YCh.v6.U8v6m5kX7.Yp6X.7z9K8jW5f6g7h8i9j0k1l2m3n4o5p6q', 'Active'),
(11, 'aaa', 'aaa@gmail.com', '$2y$10$Ppvi72EsZCjfeudwTUERbOF6SM.JMfA.LGKAUnV6PbMEC96ECDtjm', 'User', 'JILN5LG23LCEOKCP', '2026-05-08 21:01:02', 1, NULL, 'Active'),
(13, 'obito9', 'obito9@gmail.com', '$2y$10$2OqHqVUycH8nEMvcwONDuesmo3wpUOr2.BpgWaJxP147mSEXbevgi', 'User', NULL, '2026-05-08 21:10:54', 1, NULL, 'Active'),
(17, 'محمد عيد', 'my6269305@gmail.com', 'OAUTH_ACCOUNT', 'User', NULL, '2026-05-08 23:47:30', 1, NULL, 'Active'),
(18, 'System Administrator', 'admin@vault.com', '$2y$10$E3fd7EjQEzkk.kOT/hJ.Lu7oFxe00jLjs4B3FOBK7avNEvpMbYUJu', 'Admin', NULL, '2026-05-09 12:40:54', 0, '$2y$10$GZS754lZFuiKOzH5tASbke6egp5PKc4HlNLsiVzAS9MVbtiS1X3jy', 'Active'),
(19, 'Mohamed', 'mohamed@gmail.com', '$2y$10$RPZmNfWICiMbBKi8H1AtruB8F0QVgKZYXB1kGaYpwK9GAzulOx/nC', 'Admin', NULL, '2026-05-09 13:42:43', 1, NULL, 'Active'),
(20, 'aa', 'aa@gmail.com', '$2y$10$yFeIKoKFcBPCOvRGiaoN2OZE3Zxq6P2x.60n6i5VosKGpDmHq8HHK', 'Manager', 'AKM76TKQA4AF5DFJ', '2026-05-09 13:43:52', 1, NULL, 'Active'),
(21, 'm', 'm@gmail.com', '$2y$10$PpxNAYsAMLeXlJMbfJEv1O4QnC/nSn0tdLBMmIg/0P1UybbgwAbrG', 'User', 'YFYCU754D4M275VK', '2026-05-09 15:15:49', 1, NULL, 'Active'),
(22, 'aaaa', 'aaaa@gmail.com', '$2y$10$4rskoDJ9Z3zIoqCYkq7eKOgrOuw3tR0JNIisSWMGwe/CYdDupK5uG', 'User', 'YM4FTRCC4UG7L6GJ', '2026-05-09 15:41:54', 1, NULL, 'Active'),
(23, 'm1', 'm1@gmail.com', '$2y$10$Zy6YYzm.7j4yVYZoN9yYXOAFLV4kiFmpCAV.MCBLTLok.GzmgRMrS', 'Manager', 'W5SIGQZFEFW32BD2', '2026-05-09 15:45:08', 1, NULL, 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
