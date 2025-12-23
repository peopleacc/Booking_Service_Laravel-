-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 03:13 PM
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
-- Database: `booking_service`
--

-- --------------------------------------------------------

--
-- Table structure for table `antrian_service`
--

CREATE TABLE `antrian_service` (
  `id_urut` int(100) NOT NULL,
  `nomor_urut` int(11) NOT NULL,
  `no_invoice` varchar(12) NOT NULL,
  `id_mekanik` varchar(100) DEFAULT NULL,
  `no_police` varchar(100) DEFAULT NULL,
  `waktu_service` timestamp NULL DEFAULT current_timestamp(),
  `deskripsi_masalah` text DEFAULT NULL,
  `status_service` varchar(100) NOT NULL,
  `jenis_pembayaran` varchar(10) NOT NULL,
  `tanggal_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `antrian_service`
--

INSERT INTO `antrian_service` (`id_urut`, `nomor_urut`, `no_invoice`, `id_mekanik`, `no_police`, `waktu_service`, `deskripsi_masalah`, `status_service`, `jenis_pembayaran`, `tanggal_selesai`) VALUES
(1, 0, '', NULL, 'B 123 c', '2025-06-19 06:43:28', '312', 'finish', '', '2025-06-19');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id_customer` int(11) NOT NULL,
  `nama_customer` varchar(100) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password_customer` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id_customer`, `nama_customer`, `email`, `password_customer`, `no_telepon`) VALUES
(1, 'eca', 'accpeopleacc@gmail.com', 'Faridi1122', NULL),
(2, 'pegawai', 'pegawai', '2133123', '0');

-- --------------------------------------------------------

--
-- Table structure for table `detail`
--

CREATE TABLE `detail` (
  `id_service` varchar(100) NOT NULL,
  `id_urut` int(100) DEFAULT NULL,
  `banyaknya` varchar(30) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `no_police` varchar(11) NOT NULL,
  `nama_kendaraan` varchar(20) DEFAULT NULL,
  `jenis_kendaraan` varchar(20) DEFAULT NULL,
  `id_customer` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`no_police`, `nama_kendaraan`, `jenis_kendaraan`, `id_customer`) VALUES
('B 123 c', '321', 'MIO 312', 2);

-- --------------------------------------------------------

--
-- Table structure for table `mekanik`
--

CREATE TABLE `mekanik` (
  `id_mekanik` varchar(100) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `status_hadir` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mekanik`
--

INSERT INTO `mekanik` (`id_mekanik`, `nama`, `status_hadir`, `no_telepon`) VALUES
('2B', 'Ragil', 'aktif', '813808222'),
('M01', 'Rizky', 'aktif', '081234567890'),
('M02', 'Andi', 'tidak hadir', '085678912345'),
('M03', 'Siska', 'aktif', '087812345678'),
('M04', 'Bagus', 'aktif', '082134567890'),
('M05', 'Wahyu', 'aktif', '081390876543');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` varchar(100) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password_pegawai` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama`, `email`, `password_pegawai`, `no_telepon`) VALUES
('21', 'eca', 'raisaakamal@gmail.com', '321', '81380849649');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id_service` varchar(100) NOT NULL,
  `jenis_service` varchar(100) DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id_service`, `jenis_service`, `harga`) VALUES
('SRV001', 'Ganti Oli', 64387.00),
('SRV002', 'Service Rem', 94127.00),
('SRV003', 'Tune Up', 148110.00),
('SRV004', 'Ganti Ban', 225790.00),
('SRV005', 'Cuci Motor', 26924.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `antrian_service`
--
ALTER TABLE `antrian_service`
  ADD PRIMARY KEY (`id_urut`) USING BTREE,
  ADD KEY `id_mekanik` (`id_mekanik`),
  ADD KEY `no_police` (`no_police`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `detail`
--
ALTER TABLE `detail`
  ADD KEY `id_service` (`id_service`),
  ADD KEY `id_urut` (`id_urut`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`no_police`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `mekanik`
--
ALTER TABLE `mekanik`
  ADD PRIMARY KEY (`id_mekanik`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id_service`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `antrian_service`
--
ALTER TABLE `antrian_service`
  ADD CONSTRAINT `antrian_service_ibfk_2` FOREIGN KEY (`id_mekanik`) REFERENCES `mekanik` (`id_mekanik`),
  ADD CONSTRAINT `antrian_service_ibfk_3` FOREIGN KEY (`no_police`) REFERENCES `kendaraan` (`no_police`);

--
-- Constraints for table `detail`
--
ALTER TABLE `detail`
  ADD CONSTRAINT `detail_ibfk_1` FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`),
  ADD CONSTRAINT `detail_ibfk_2` FOREIGN KEY (`id_urut`) REFERENCES `antrian_service` (`id_urut`);

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customers` (`id_customer`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
