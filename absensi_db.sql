-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 05:57 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kelas` enum('X RPL 1','X RPL 2','X TG','XI RPL 1','XI RPL 2') NOT NULL,
  `absen` varchar(20) DEFAULT NULL,
  `lokasi` varchar(150) NOT NULL,
  `waktu` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `nama`, `kelas`, `absen`, `lokasi`, `waktu`) VALUES
(7, 'abas', 'X RPL 1', '1', 'SMK PALAPA', '2025-11-18 14:43:00'),
(9, 'VIcko', 'XI RPL 1', '19', 'SMK PALAPA', '2025-11-18 14:44:13'),
(11, 'DEDE', 'XI RPL 2', '9', 'SMK PALAPA', '2025-11-18 14:44:49'),
(16, 'yatim', 'X TG', '16', 'SMK PALAPA', '2025-11-18 15:22:00'),
(17, 'bima', 'XI RPL 2', '34', 'SMK PALAPA', '2025-11-18 15:24:46'),
(18, 'MARFIN', 'X TG', '12', 'smk palapa', '2025-11-18 15:35:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
