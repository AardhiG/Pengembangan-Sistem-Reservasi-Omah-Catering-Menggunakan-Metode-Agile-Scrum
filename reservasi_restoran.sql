-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 25, 2026 at 04:30 AM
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
-- Database: `reservasi_restoran`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `gambar`, `nama_menu`, `harga`, `deskripsi`) VALUES
(1, 'menu1.webp', 'Nasi Box A', 28000, '1. Nasi Putih \r\n2. Ayam Goreng/ Bakar\r\n3. Sambal Lalap\r\n4. Puding\r\n5. Kerupuk'),
(2, 'menu2.webp', 'Nasi Box B', 29000, '1. Nasi Putih Ayam\r\n2. Cap cay\r\n3. Salad\r\n4. Sambal Goreng\r\n5. Puding\r\n6.  Krupuk'),
(3, 'menu3.webp', 'Nasi Box C', 40000, '1. Nasi Putih\r\n2. Ayam Goreng/Bakar\r\n3. Sambal Lalap\r\n4. Cap cay\r\n5. Salad\r\n6. Sambal Goreng\r\n7. Buah \r\n8. Kerupuk'),
(4, 'menu4.webp', 'Nasi Box D', 45000, '1. Nasi Putih\r\n2. Ayam Goreng/Bakar\r\n3. Sambal Lalap\r\n4. Cap cay\r\n5. Oseng Daging\r\n6. Sambal Goreng\r\n7. Buah\r\n8. Kerupuk \r\n9. Telur'),
(5, 'menu5.webp', 'Paket Cendana', 50000, 'Snack 2 macam + Soft Drink\r\nBUFFET\r\n1. Nasi Putih\r\n2. Daging Sapi\r\n-Rendang Daging\r\n-Semur Daging\r\n-Empal Daging\r\n-Dendeng Kelem\r\n-Dendeng Sapi\r\n-Gepuk Sapi\r\n3. Gurameh Asam Manis\r\n-Gurameh Saos Cabe\r\n-Gurameh Saos Jamur\r\n4. Sambal Goreng\r\n-SG Kentang Ati\r\n-SG Krecek\r\n-SG Ampela Ati\r\n5. Oseng\r\n-Oseng Daging\r\n-Oseng Ayam Jamur\r\n-Oseng Ayam Nanas\r\n6. Sayur\r\n-CA Ayam Sayur\r\n-CA Ayam Brokoli\r\n-Cap Cay\r\n-Shabu Shabu\r\n7. Salad\r\n-Salad jakarta\r\n-Salad Mayonaise\r\n-Asinan\r\n8. Sop\r\n-Sop JagungCream\r\n-Sop Asparagus Cream\r\n-Sop Sosis Sayur\r\n9. Kerupuk\r\n10. Air Mineral\r\n11. Buah Potong\r\n12. Es Cream/ Puding\r\n'),
(6, 'menu6.webp', 'Paket Mahoni', 44000, 'Snack 2 macam + Soft Drink\r\nBUFFET\r\n1. Nasi Putih\r\n2. Daging Ayam\r\n-Bistik Ayam\r\n-Rolade Ayam\r\n-Semur Ayam\r\n-Ayam Kornet\r\n-Ayam Mentega\r\n-Ayam Kremes\r\n3. Gurameh Asam Manis\r\n-Gurameh Saos Cabe\r\n-Gurameh Saos Jamur\r\n4. Sambal Goreng\r\n-SG Kentang Ati\r\n-SG Krecek\r\n-SG Ampela Ati\r\n5. Oseng\r\n-Oseng Daging\r\n-Oseng Ayam Jamur\r\n-Oseng Ayam Nanas\r\n6. Sayur\r\n-CA Ayam Sayur\r\n-CA Ayam Brokoli\r\n-Cap Cay\r\n-Shabu Shabu\r\n7. Salad\r\n-Salad jakarta\r\n-Salad Mayonaise\r\n-Asinan\r\n8. Sop\r\n-Sop JagungCream\r\n-Sop Asparagus Cream\r\n-Sop Sosis Sayur\r\n9. Kerupuk\r\n10. Air Mineral\r\n11. Buah Potong\r\n12. Es Cream/ Puding\r\n'),
(7, 'menu7.webp', 'Paket Kenari', 41000, 'Snack 2 macam + Soft Drink\r\nBUFFET\r\n1. Nasi Putih\r\n2. Daging Ayam\r\n-Bistik Ayam\r\n-Rolade Ayam\r\n-Semur Ayam\r\n-Ayam Kornet\r\n-Ayam Mentega\r\n-Ayam Kremes\r\n3. Gurameh Asam Manis\r\n-Gurameh Saos Cabe\r\n-Gurameh Saos Jamur\r\n4. Sambal Goreng\r\n-SG Kentang Ati\r\n-SG Krecek\r\n-SG Ampela Ati\r\n5. Sayur\r\n-CA Ayam Sayur\r\n-CA Ayam Brokoli\r\n-Cap Cay\r\n-Shabu Shabu\r\n6. Salad\r\n-Salad jakarta\r\n-Salad Mayonaise\r\n-Asinan\r\n7. Sop\r\n-Sop JagungCream\r\n-Sop Asparagus Cream\r\n-Sop Sosis Sayur\r\n8. Kerupuk\r\n9. Air Mineral\r\n10. Buah Potong\r\n11. Es Cream/ Puding\r\n'),
(8, 'menu8.webp', 'Paket Flamboyan', 37000, 'Snack 2 macam + Soft Drink\r\nBUFFET\r\n1. Nasi Putih\r\n2. Daging Ayam\r\n-Bistik Ayam\r\n-Rolade Ayam\r\n-Semur Ayam\r\n-Ayam Kornet\r\n-Ayam Mentega\r\n-Ayam Kremes\r\n3. Sambal Goreng\r\n-SG Kentang Ati\r\n-SG Krecek\r\n-SG Ampela Ati\r\n4. Sayur\r\n-CA Ayam Sayur\r\n-CA Ayam Brokoli\r\n-Cap Cay\r\n-Shabu Shabu\r\n5. Salad\r\n-Salad jakarta\r\n-Salad Mayonaise\r\n-Asinan\r\n6. Sop\r\n-Sop JagungCream\r\n-Sop Asparagus Cream\r\n-Sop Sosis Sayur\r\n7. Kerupuk\r\n8. Air Mineral\r\n9. Buah Potong\r\n10. Es Cream/ Puding\r\n'),
(9, 'bakso.jpeg', 'Bakso', 9000, ''),
(10, 'mieongklok.jpg', 'Mie Ongklok', 6000, ''),
(11, 'sumsum.jpg', 'Jenang Sum Sum', 5000, ''),
(12, 'pempek.jpeg', 'Empek Empek', 9000, ''),
(13, 'siomay.jpg', 'Siomay', 9000, ''),
(14, 'soto.avif', 'Soto', 15000, ''),
(15, 'sate.jpg', 'Sate', 10000, ''),
(16, 'opor.jpg', 'Lontong Opor', 24000, ''),
(17, 'tempe.jpg', 'Tempe Kemul', 6500, ''),
(18, 'jus.jpg', 'Jus Jambu', 4000, ''),
(19, 'dawet.webp', 'Dawet', 4000, ''),
(20, 'es.jpg', 'Es Campur', 5000, ''),
(21, 'Diagram Tanpa Judul.drawio (1).png', 'ayam geprek', 25000, 'pedas');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email`, `no_hp`, `alamat`, `username`, `password`, `role`) VALUES
(1, 'ag', NULL, '0895405691199', NULL, 'ardi', '$2y$10$P12l1lk3PcERulwYOWmuFuFCsTX/OPlwK4Xf10hJijSk1tM7KHKGC', 'pelanggan'),
(2, 'wewe', NULL, '0895405691191', NULL, 'wewe', '$2y$10$3xAB8ZFK5RKubu82eTE6aOIoEu8uULc.zeAyQSVEIdArychMGq9rK', 'pelanggan'),
(3, 'aaaaaa', 'jr.ardhi19@yahoo.com', '0895405691122', 'wsb', 'aa', '$2y$10$lGMGEEBwFMLT7VmMgQ/AjOdEyxbzIFQK6DyEEE5V2byCYHADd/phq', 'pelanggan'),
(4, 'ardhig', 'jr.ardhi19@yahoo.com', '0895405691199', 'wsb', 'ag', '$2y$10$GMI/nkYsEH6q93tNRMB6qeKWNYYqsRdJvyFxas4nY//u6x/671oJa', 'pelanggan');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `nama_reservasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `id_menu` int(11) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `jumlah_makanan` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `datetime_pengiriman` datetime DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `ongkir` int(11) DEFAULT 0,
  `total_bayar` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `nama_reservasi`, `tanggal`, `id_menu`, `no_hp`, `jumlah_makanan`, `status`, `alamat_pengiriman`, `datetime_pengiriman`, `catatan`, `bukti_transfer`, `ongkir`, `total_bayar`) VALUES
(6, 'Reservasi1', '2024-06-02', 2, '31231212', 3, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(7, 'Reservasi1', '2024-06-02', 2, '31231212', 3, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(8, 'Reservasi1', '2024-06-02', 2, '31231212', 3, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(9, 'Reservasi1', '2024-06-02', 2, '31231212', 3, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(14, 'Reservasi5', '2025-10-11', 1, '1111', 11, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(15, 'aaaaaa', '2025-10-30', 2, '123', 1122, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(17, 'ardhig', '2025-10-18', 1, '0999', 122, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(18, 'ardhig', '2025-10-18', 6, '0999', 12, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(19, 'ardhig', '2025-10-18', 5, '0999', 11, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(20, 'ardhig', '2025-10-18', 8, '0999', 7, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(21, 'yyy', '2025-10-12', 1, '000', 12, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(22, 'yyy', '2025-10-12', 15, '000', 13, 'Ongoing', NULL, NULL, NULL, NULL, 0, 0),
(23, 'yyy', '2025-10-12', 13, '000', 1, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(25, 'wewe', '2025-10-28', 1, '0895405691191', 1, 'Baru', NULL, NULL, NULL, NULL, 0, 0),
(26, 'wewe', '2025-10-29', 1, '0895405691191', 1, 'Baru', 'ngampel wonorejo rt1 rw 3', NULL, NULL, NULL, 0, 0),
(27, 'wewe', '2025-10-29', 1, '0895405691191', 1, 'Baru', 'merdeka', NULL, NULL, NULL, 0, 0),
(28, 'ardhi gun', '2025-10-29', 2, '0895405691191', 1, 'Baru', 'ayam', NULL, NULL, NULL, 0, 0),
(29, 'cek', '2025-10-29', 3, '0895405691191', 1, 'Baru', 'ayam', NULL, NULL, NULL, 0, 0),
(30, 'haha', '2025-10-29', 3, '0895405691191', 1, 'Baru', 'haha', NULL, NULL, NULL, 0, 0),
(31, 'ag', '2025-10-29', 2, '0895405691191', 1, 'Baru', 'hhhhh', NULL, NULL, NULL, 0, 0),
(32, 'ag', '2025-10-31', 2, '0895405691191', 1, 'Baru', 'pppppp', NULL, NULL, NULL, 0, 0),
(33, 'ag', '2025-10-31', 1, '0895405691191', 1, 'Baru', 'kokoko', NULL, NULL, NULL, 0, 0),
(34, 'ag', '2025-10-31', 2, '0895405691191', 1, 'Ongoing', 'kokoko', NULL, NULL, 'bukti_transfer/6904154dee958_galeri-homepage2fix.jpg', 0, 0),
(35, 'aaarrr', '2025-10-31', 6, '0895405691191', 1, 'Baru', 'pppppp', NULL, NULL, NULL, 0, 0),
(36, 'ag', '2025-10-31', 5, '0895405691191', 1, 'Baru', 'pppppppp', NULL, NULL, NULL, 0, 0),
(37, 'wewe', '2025-10-31', 7, '0895405691191', 1, 'Baru', 'RERERERE', NULL, NULL, 'bukti_transfer/69041a0be9f89_es.jpg', 0, 0),
(38, 'iuiuiu', '2025-10-31', 5, '0895405691191', 1, 'Baru', 'uuuuu', NULL, NULL, 'bukti_transfer/69041bf9c31fb_es.jpg', 0, 0),
(39, 'qqq', '2025-10-31', 6, '0895405691191', 1, 'Baru', 'wwww', NULL, NULL, 'bukti_transfer/69042459dc84c_event1.jpg', 0, 0),
(40, 'wewe', '2025-10-31', 5, '0895405691191', 1, 'Baru', 'okokok', NULL, NULL, 'bukti_transfer/6904280fe9152_food1.jpg', 0, 0),
(41, 'wewe', '2025-10-31', 4, '0895405691191', 1, 'Baru', 'okokok', NULL, NULL, 'bukti_transfer/6904280fe9152_food1.jpg', 0, 0),
(42, 'uuuu', '2025-10-31', 3, '0895405691191', 1, 'Baru', 'uuuuu', NULL, NULL, 'bukti_transfer/69042f357386b_event2.jpg', 0, 0),
(43, 'wewe', '2025-10-31', 1, '0895405691191', 12, 'Baru', 'we22', NULL, NULL, 'bukti_transfer/69043199dcf22_es.jpg', 0, 0),
(44, 'wewe', '2025-10-31', 3, '0895405691191', 1, 'Baru', '11111', NULL, NULL, 'bukti_transfer/690434b8b8d86_backres.jpeg', 0, 0),
(45, 'wewe', '2025-10-31', 1, '0895405691191', 11, 'Baru', '2222', NULL, NULL, 'bukti_transfer/bukti_6904361013e37_backres.jpeg', 0, 0),
(46, 'wewe', '2025-10-31', 1, '0895405691191', 1, 'Baru', '21121212', NULL, NULL, 'bukti_transfer/bukti_690459bfd085c_bakso.jpeg', 0, 0),
(47, 'wewe', '2025-11-06', 1, '0895405691191', 1, 'Baru', 'qq', NULL, NULL, 'bukti_transfer/bukti_690b91e12599a_Screenshot 2024-11-15 111343.png', 0, 0),
(48, 'wewe', '2025-11-06', 1, '0895405691191', 1, 'Finished', 'lll', NULL, NULL, 'bukti_transfer/bukti_690b93e51baf3_Screenshot 2024-11-27 163814.png', 0, 0),
(49, 'ww', '2025-11-06', 2, '0895405691191', 1, 'Baru', 'gg', NULL, NULL, 'bukti_transfer/bukti_690b94ed7b141_Screenshot 2024-11-15 111343.png', 0, 0),
(50, '', '0000-00-00', 1, '', 2, 'Baru', '', NULL, NULL, NULL, 0, 0),
(51, '', '0000-00-00', 2, '', 1, 'Baru', '', NULL, NULL, NULL, 0, 0),
(52, '', '0000-00-00', 3, '', 17, 'Baru', '', NULL, NULL, NULL, 0, 0),
(53, '', '0000-00-00', 1, '', 16, 'Baru', '', NULL, NULL, NULL, 0, 0),
(54, '', '0000-00-00', 1, '', 14, 'Baru', '', NULL, NULL, NULL, 0, 0),
(55, '', '0000-00-00', 2, '', 1, 'Baru', '', NULL, NULL, NULL, 0, 0),
(56, '', '0000-00-00', 1, '', 1, 'Baru', '', NULL, NULL, NULL, 0, 0),
(57, '', '0000-00-00', 1, '', 1, 'Baru', '', NULL, NULL, NULL, 0, 0),
(58, '', '0000-00-00', 2, '', 12, 'Baru', '', NULL, NULL, NULL, 0, 0),
(59, '', '0000-00-00', 1, '', 12, 'Baru', '', NULL, NULL, NULL, 0, 0),
(60, '', '0000-00-00', 1, '', 1, 'Baru', '', NULL, NULL, NULL, 0, 0),
(61, 'wewe', '2025-11-07', 1, '0895405691191', 12, 'Cancelled', '12121', NULL, NULL, 'bukti_transfer/bukti_690ce1594caaa_Screenshot 2024-11-28 123958.png', 0, 0),
(62, 'wewe', '2025-11-07', 1, '0895405691191', 13, 'Baru', '01.16', NULL, NULL, 'bukti_transfer/bukti_690ce61b0db2e_Screenshot 2024-11-27 165408.png', 0, 364000),
(63, 'wewe', '2025-11-07', 1, '0895405691191', 1, 'Baru', '01.17', NULL, NULL, 'bukti_transfer/bukti_690ce642a9fcd_Screenshot 2024-11-15 111343.png', 15000, 43000),
(64, 'wewe', '2025-11-07', 1, '0895405691191', 1, 'Baru', 'alamat', NULL, 'catatan', 'bukti_transfer/bukti_690d0b2e3e931_Screenshot 2024-11-15 111343.png', 15000, 72000),
(65, 'wewe', '2025-11-07', 2, '0895405691191', 1, 'Baru', 'alamat', NULL, 'catatan', 'bukti_transfer/bukti_690d0b2e3e931_Screenshot 2024-11-15 111343.png', 15000, 72000),
(66, 'wewe', '2025-11-07', 1, '0895405691191', 1, 'Baru', 'merdeka', NULL, 'pagi', 'bukti_transfer/bukti_690d15d680735_Screenshot 2024-11-15 111343.png', 15000, 87000),
(67, 'wewe', '2025-11-07', 6, '0895405691191', 1, 'Baru', 'merdeka', NULL, 'pagi', 'bukti_transfer/bukti_690d15d680735_Screenshot 2024-11-15 111343.png', 15000, 87000),
(69, 'ardhig', '2025-11-07', 10, '0895405691199', 1, 'Ongoing', 'alam', NULL, NULL, 'bukti_transfer/bukti_690d203ead4ea_Screenshot 2024-11-27 170223.png', NULL, NULL),
(70, 'ardhig', '2025-11-07', 1, '0895405691199', 18, 'Sedang Diantar', 'wsb', NULL, NULL, 'bukti_transfer/bukti_690da2ab652ec_Screenshot 2024-11-28 123958.png', NULL, NULL),
(71, 'ardhig', '2025-11-07', 2, '0895405691199', 1, 'Baru', 'wsb', NULL, 'malamm', 'bukti_transfer/bukti_690da2ab652ec_Screenshot 2024-11-28 123958.png', 0, 537000),
(72, 'ardhig', '2025-11-07', 18, '0895405691199', 1, 'Antar', 'wsb', NULL, NULL, 'bukti_transfer/bukti_690da2ab652ec_Screenshot 2024-11-28 123958.png', NULL, NULL),
(73, 'ardhig', '2026-02-13', 2, '0895405691199', 50, 'Pesanan Selesai', 'ss', NULL, NULL, 'bukti_transfer/bukti_698ed6aa3336a_WhatsApp Image 2025-11-27 at 12.33.04 (9).jpeg', NULL, NULL),
(74, 'ardhig', '2026-04-19', 1, '0895405691199', 50, 'Pesanan Selesai', 'wsb', NULL, NULL, 'bukti_transfer/bukti_69e4e49ecf867_WhatsApp Image 2025-09-10 at 16.23.22.jpeg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `fullname`, `username`, `password`, `foto`) VALUES
(1, 'admins', 'admin', '$2y$10$IVURDCQZyCZnK0nPxpC2CeExTd1uY/BWKJwAo6E0kRxdRNMeoAovy', '1709286962_tps-block diagram 1.drawio (2).png'),
(6, 'joko', 'joko', '$2y$10$iY5expZGy6fcvwQ9J0FZqeMiXvVTrBfcIxavuQPhfXZ0j.PtRujxW', '-'),
(13, 'kiki', 'kiki', '$2y$10$bM5sgxRKkOjWOsVbuYwEe.NpPcwfiZgPV/USB.w8h3EyZvh4oPHUS', '-');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
