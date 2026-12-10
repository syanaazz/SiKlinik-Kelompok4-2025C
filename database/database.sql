-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 03:11 PM
-- Server version: 10.4.32-MariaDB-log
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_siklinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` varchar(10) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`) VALUES
('D01', 'dr. Arif Hidayat', 'Umum'),
('D02', 'dr. Sinta Wulandari, Sp.A', 'Anak'),
('D03', 'dr. Teguh Prakoso, Sp.PD', 'Penyakit Dalam'),
('D04', 'dr. Laras Ayu, Sp.KK', 'Kulit');

-- --------------------------------------------------------

--
-- Table structure for table `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id_kunjungan` int(11) NOT NULL,
  `id_pasien` varchar(10) NOT NULL,
  `id_dokter` varchar(10) NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  `diagnosa` varchar(150) DEFAULT NULL,
  `biaya` decimal(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kunjungan`
--

INSERT INTO `kunjungan` (`id_kunjungan`, `id_pasien`, `id_dokter`, `tgl_kunjungan`, `diagnosa`, `biaya`) VALUES
(1, 'P001', 'D01', '2026-02-10', 'ISPA', 200000),
(2, 'P001', 'D03', '2026-05-18', 'Gastritis', 350000),
(3, 'P001', 'D03', '2026-08-22', 'Hipertensi', 300000),
(4, 'P001', 'D01', '2026-10-05', 'ISPA', 150000),
(5, 'P004', 'D03', '2026-08-05', 'Diabetes Melitus', 300000),
(6, 'P002', 'D03', '2026-09-14', 'Hipertensi', 300000),
(7, 'P006', 'D02', '2026-09-20', 'Demam', 150000),
(8, 'P002', 'D03', '2026-10-08', 'Hipertensi', 400000),
(9, 'P005', 'D01', '2026-10-12', 'ISPA', 150000),
(10, 'P003', 'D02', '2026-10-15', 'Demam', 200000),
(11, 'P004', 'D03', '2026-10-20', 'Diabetes Melitus', 350000);

-- --------------------------------------------------------

--
-- Table structure for table `log_kunjungan`
--

CREATE TABLE `log_kunjungan` (
  `id_log` int(11) NOT NULL,
  `id_kunjungan` int(11) NOT NULL,
  `diubah_pada` datetime DEFAULT current_timestamp(),
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` char(1) NOT NULL,
  `alamat` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama`, `tgl_lahir`, `jenis_kelamin`, `alamat`) VALUES
('P001', 'Budi Santoso', '1985-04-12', 'L', 'Jl. Pahlawan 10'),
('P002', 'Ani Suryani', '1958-03-20', 'P', 'Jl. Melati 5'),
('P003', 'Raka Aditya', '2019-06-15', 'L', 'Jl. Kenanga 22'),
('P004', 'Sri Wahyuni', '1962-09-05', 'P', 'Jl. Mawar 8'),
('P005', 'Kevin Halim', '1995-02-18', 'L', 'Jl. Diponegoro 31'),
('P006', 'Putri Ayu', '2021-08-10', 'P', 'Jl. Anggrek 3');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `peran` enum('petugas','kepala') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id_kunjungan`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indexes for table `log_kunjungan`
--
ALTER TABLE `log_kunjungan`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_kunjungan` (`id_kunjungan`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id_kunjungan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `log_kunjungan`
--
ALTER TABLE `log_kunjungan`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD CONSTRAINT `kunjungan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`),
  ADD CONSTRAINT `kunjungan_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`);

--
-- Constraints for table `log_kunjungan`
--
ALTER TABLE `log_kunjungan`
  ADD CONSTRAINT `log_kunjungan_ibfk_1` FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
