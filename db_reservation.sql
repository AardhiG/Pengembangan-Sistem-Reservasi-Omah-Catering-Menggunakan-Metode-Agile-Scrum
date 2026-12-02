-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2024 at 12:23 PM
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
-- Database: `db_reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_user` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_user`, `fullname`, `username`, `password`) VALUES
(1, 'admins', 'admin', '$2y$10$IVURDCQZyCZnK0nPxpC2CeExTd1uY/BWKJwAo6E0kRxdRNMeoAovy'),
(6, 'joko', 'joko', '$2y$10$iY5expZGy6fcvwQ9J0FZqeMiXvVTrBfcIxavuQPhfXZ0j.PtRujxW'),
(13, 'kiki', 'kiki', '$2y$10$bM5sgxRKkOjWOsVbuYwEe.NpPcwfiZgPV/USB.w8h3EyZvh4oPHUS');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama_menu` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `gambar`, `nama_menu`) VALUES
(1, 'menu1.jpeg', 'Menu 1'),
(2, 'menu2.jpeg', 'Menu 2'),
(3, 'menu3.jpeg', 'Menu 3');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `nama_reservasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `id_menu` int(11) NOT NULL,
  `ruangan` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `jam` time NOT NULL,
  `jumlah_tamu` int(11) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `nama_reservasi`, `tanggal`, `id_menu`, `ruangan`, `no_hp`, `jam`, `jumlah_tamu`, `status`) VALUES
(3, 'Reservasi1', '2024-06-02', 1, '012', '31231212', '20:55:00', 3, 'Finished'),
(4, 'Reservasi 2', '2024-06-02', 1, '012', '31231212', '20:55:00', 3, 'Finished'),
(5, 'Reservasi1', '2024-06-02', 3, '012', '31231212', '20:55:00', 3, 'Cancelled'),
(6, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(7, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(8, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(9, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(10, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
