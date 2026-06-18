-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2026 at 06:25 AM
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
-- Database: `db_inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--
USE db_inventaris;
CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aksi` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `aksi`, `deskripsi`, `ip_address`, `created_at`) VALUES
(1, 5, 'Login', 'Login berhasil', '::1', '2026-06-18 02:40:44'),
(2, 5, 'edit_barang', 'Mengedit barang \"Printer Epson L3210\" (BRG-0003)', '::1', '2026-06-18 02:45:46'),
(3, 1, 'Login', 'Login berhasil', '::1', '2026-06-18 02:46:26'),
(4, 2, 'Login', 'Login berhasil', '::1', '2026-06-18 02:54:25'),
(5, 1, 'Login', 'Login berhasil', '::1', '2026-06-18 03:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(50) NOT NULL DEFAULT 'pcs',
  `harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `lokasi` varchar(255) DEFAULT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `tanggal_masuk` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori_id`, `jumlah`, `satuan`, `harga`, `lokasi`, `kondisi`, `tanggal_masuk`, `keterangan`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'BRG-0001', 'Laptop ASUS VivoBook 15', 1, 10, 'unit', 8500000.00, 'Ruang IT Lt.2', 'Baik', '2024-01-15', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(2, 'BRG-0002', 'Monitor LG 24 inch', 1, 15, 'unit', 2800000.00, 'Gudang A', 'Baik', '2024-02-10', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(3, 'BRG-0003', 'Printer Epson L3210', 1, 8, 'unit', 3200000.00, 'Ruang Admin', 'Baik', '2024-03-05', '', 'assets/uploads/BRG-0003_1781750746.png', '2026-06-17 14:36:00', '2026-06-18 02:45:46'),
(4, 'BRG-0004', 'Meja Kerja 120x60cm', 2, 25, 'unit', 1500000.00, 'Gudang B', 'Baik', '2024-01-20', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(5, 'BRG-0005', 'Kursi Kantor Ergonomis', 2, 30, 'unit', 2200000.00, 'Gudang B', 'Baik', '2024-02-15', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(6, 'BRG-0006', 'Kertas HVS A4 80gsm', 3, 100, 'rim', 55000.00, 'Gudang ATK', 'Baik', '2024-04-01', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(7, 'BRG-0007', 'Proyektor Epson EB-X51', 1, 3, 'unit', 7500000.00, 'Ruang Meeting', 'Baik', '2024-03-20', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(8, 'BRG-0008', 'Router MikroTik RB750Gr3', 5, 4, 'unit', 1200000.00, 'Ruang Server', 'Baik', '2024-01-10', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(9, 'BRG-0009', 'UPS APC 1200VA', 1, 8, 'unit', 1800000.00, 'Ruang IT Lt.2', 'Rusak Ringan', '2024-02-28', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(10, 'BRG-0010', 'Lemari Arsip Besi', 2, 2, 'unit', 3500000.00, 'Ruang Arsip', 'Baik', '2024-05-10', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(11, 'BRG-0011', 'Switch TP-Link 24 Port', 5, 3, 'unit', 950000.00, 'Ruang Server', 'Baik', '2024-03-15', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00'),
(12, 'BRG-0012', 'Keyboard Logitech K120', 1, 20, 'unit', 150000.00, 'Gudang A', 'Baik', '2024-04-05', NULL, NULL, '2026-06-17 14:36:00', '2026-06-17 14:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Elektronik', 'Perangkat elektronik seperti komputer, printer, proyektor', '2026-06-17 14:36:00'),
(2, 'Furniture', 'Meja, kursi, lemari, dan perabotan kantor', '2026-06-17 14:36:00'),
(3, 'Alat Tulis Kantor', 'Perlengkapan tulis menulis dan alat kantor', '2026-06-17 14:36:00'),
(4, 'Kendaraan', 'Kendaraan dinas operasional', '2026-06-17 14:36:00'),
(5, 'Perlengkapan Jaringan', 'Router, switch, kabel, dan perangkat jaringan', '2026-06-17 14:36:00'),
(6, 'Elektronik', 'Perangkat elektronik seperti komputer, printer, proyektor', '2026-06-17 15:04:16'),
(7, 'Furniture', 'Meja, kursi, lemari, dan perabotan kantor', '2026-06-17 15:04:16'),
(8, 'Alat Tulis Kantor', 'Perlengkapan tulis menulis dan alat kantor', '2026-06-17 15:04:16'),
(9, 'Kendaraan', 'Kendaraan dinas operasional', '2026-06-17 15:04:16'),
(10, 'Perlengkapan Jaringan', 'Router, switch, kabel, dan perangkat jaringan', '2026-06-17 15:04:16'),
(11, 'Elektronik', 'Perangkat elektronik seperti komputer, printer, proyektor', '2026-06-17 15:31:19'),
(12, 'Furniture', 'Meja, kursi, lemari, dan perabotan kantor', '2026-06-17 15:31:19'),
(13, 'Alat Tulis Kantor', 'Perlengkapan tulis menulis dan alat kantor', '2026-06-17 15:31:19'),
(14, 'Kendaraan', 'Kendaraan dinas operasional', '2026-06-17 15:31:19'),
(15, 'Perlengkapan Jaringan', 'Router, switch, kabel, dan perangkat jaringan', '2026-06-17 15:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','operator') NOT NULL DEFAULT 'operator',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$OqeEeJc4Ln1LJ1VBgFdR3eTEzk0kY4F/HAWv/PK1DASisxLwG.VdC', 'Administrator', 'admin', '2026-06-17 14:36:00'),
(2, 'operator', '$2y$10$hInzP4HOY/Et7lG.U.l3VuqiWd6.h7bqLuVXA5F7z4CzwL0czKWP6', 'Operator', 'operator', '2026-06-17 14:44:46'),
(5, 'tes', '$2y$10$eWVjcw6SEDhYJFMaIyicbOKm6X9DMYs7gBcErDc1MY35lzXLy.Ura', 'tes', 'operator', '2026-06-17 15:37:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
