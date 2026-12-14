-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 04:04 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `booking_pmm`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `kode_booking` varchar(20) NOT NULL,
  `id_konsumen` int(11) NOT NULL,
  `id_unit` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_sales` varchar(100) NOT NULL,
  `nominal_booking` decimal(15,2) NOT NULL,
  `metode_bayar` enum('KPR subsidi','KPR komersi','CASH Keras','CASH bertahap') NOT NULL,
  `catatan` text NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `kode_booking`, `id_konsumen`, `id_unit`, `id_user`, `nama_sales`, `nominal_booking`, `metode_bayar`, `catatan`, `created_at`) VALUES
(1, 'BKG-20261214122935', 1, 25, NULL, 'Riski', 3000000.00, '', 'booking unit Montana', 1797247818),
(3, 'BKG-20261214123943', 2, 3, NULL, 'Riski', 1000000.00, '', 'booking unit subsidi', 1797248424),
(4, 'BKG-20261214152534', 5, 27, 3, 'SALES MARKETING', 10000000.00, '', 'Booking unit subsidi', 1797258365),
(5, 'BKG-20261214153338', 6, 26, 8, 'Maya', 2000000.00, 'KPR subsidi', 'Booking unit subidi', 1797258853);

-- --------------------------------------------------------

--
-- Table structure for table `data_konsumen`
--

CREATE TABLE `data_konsumen` (
  `id_konusmen` int(11) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `data_konsumen`
--

INSERT INTO `data_konsumen` (`id_konusmen`, `nik`, `nama_lengkap`, `no_hp`, `pekerjaan`, `alamat`, `created_at`) VALUES
(1, '31470512470014', 'Dea Utami', '081278304628', 'karyawan swasta', 'Tangerang', 1797247762),
(2, '31730412640001', 'Agus', '08214752012', 'Wiraswasta', 'Cisauk', 1797248370),
(5, '317321405170001', 'Maya', '085743910427', 'Karyawan Swasta', 'Kembangan, Jakarta Barat', 1797258324),
(6, '31470512500052', 'Maria', '0847152100214', 'Karyawan Swasta', 'Kebon Jeruk, Jakarta Barat', 1797258812);

-- --------------------------------------------------------

--
-- Table structure for table `unit_rumah`
--

CREATE TABLE `unit_rumah` (
  `id_unit` int(11) NOT NULL,
  `cluster` varchar(50) NOT NULL,
  `blok_unit` varchar(20) NOT NULL,
  `tipe_unit` varchar(30) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `status_unit` enum('Tersedia','booked','terjual') NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `unit_rumah`
--

INSERT INTO `unit_rumah` (`id_unit`, `cluster`, `blok_unit`, `tipe_unit`, `harga`, `status_unit`, `created_at`) VALUES
(1, 'Beryl', 'A1/01', '27/60 (Subsidi)', 166000000.00, 'Tersedia', 2147483647),
(2, 'Beryl', 'A1/02', '27/60 (Subsidi)', 166000000.00, 'Tersedia', 2147483647),
(3, 'Topaz', 'B2/10', '36/72 (Komersil)', 320000000.00, 'booked', 2147483647),
(22, 'Onyx', 'A1/03', '27/60 (Subsidi)', 166000000.00, 'Tersedia', 2147483647),
(23, 'Beryl', 'A2/05', '27/60 (Subsidi)', 166000000.00, 'Tersedia', 2147483647),
(24, 'Montana', 'B2/15', '36/72 (Komersil)', 320000000.00, 'booked', 2147483647),
(25, 'montana', 'D4/01', 'Komersil', 314700000.00, 'booked', 1797247709),
(26, 'Beryl', 'B5/03', 'Subsidi', 314700000.00, 'booked', 1797248206),
(27, 'Beryl', 'A7/01', 'Subsidi', 166000000.00, 'booked', 1797248287);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(225) NOT NULL,
  `role` enum('admin','sales','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES
(1, 'ADMIN PMM', 'ADMIN', 'ADMIN123', 'admin'),
(3, 'SALES MARKETING', 'SALES', 'SALES123', 'sales'),
(7, 'Riski', 'Riski', 'riski123', 'sales'),
(8, 'Maya', 'maya', 'maya123', 'sales');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `id_konsumen` (`id_konsumen`),
  ADD KEY `id_unit` (`id_unit`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `data_konsumen`
--
ALTER TABLE `data_konsumen`
  ADD PRIMARY KEY (`id_konusmen`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `unit_rumah`
--
ALTER TABLE `unit_rumah`
  ADD PRIMARY KEY (`id_unit`),
  ADD UNIQUE KEY `blok_unit` (`blok_unit`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `data_konsumen`
--
ALTER TABLE `data_konsumen`
  MODIFY `id_konusmen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `unit_rumah`
--
ALTER TABLE `unit_rumah`
  MODIFY `id_unit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_konsumen`) REFERENCES `data_konsumen` (`id_konusmen`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`id_unit`) REFERENCES `unit_rumah` (`id_unit`),
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `unit_rumah`
--
ALTER TABLE `unit_rumah`
  ADD CONSTRAINT `unit_rumah_ibfk_1` FOREIGN KEY (`id_unit`) REFERENCES `unit_rumah` (`id_unit`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
