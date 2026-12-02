-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jun 2024 pada 15.02
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_reservasi_restoran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama_menu` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id_menu`, `gambar`, `nama_menu`) VALUES
(1, 'menu1.jpeg', 'Menu 1'),
(2, 'menu2.jpeg', 'Menu 2'),
(3, 'menu3.jpeg', 'Menu 3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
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
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `nama_reservasi`, `tanggal`, `id_menu`, `ruangan`, `no_hp`, `jam`, `jumlah_tamu`, `status`) VALUES
(3, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(4, 'Reservasi 2', '2024-06-02', 1, '012', '31231212', '20:55:00', 3, 'Finished'),
(5, 'Reservasi1', '2024-06-02', 3, '012', '31231212', '20:55:00', 3, 'Cancelled'),
(6, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(7, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(8, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(9, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing'),
(10, 'Reservasi1', '2024-06-02', 2, '012', '31231212', '20:55:00', 3, 'Ongoing');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `fullname`, `username`, `password`, `foto`) VALUES
(1, 'admins', 'admin', '$2y$10$IVURDCQZyCZnK0nPxpC2CeExTd1uY/BWKJwAo6E0kRxdRNMeoAovy', '1709286962_tps-block diagram 1.drawio (2).png'),
(6, 'joko', 'joko', '$2y$10$iY5expZGy6fcvwQ9J0FZqeMiXvVTrBfcIxavuQPhfXZ0j.PtRujxW', '-'),
(13, 'kiki', 'kiki', '$2y$10$bM5sgxRKkOjWOsVbuYwEe.NpPcwfiZgPV/USB.w8h3EyZvh4oPHUS', '-');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
