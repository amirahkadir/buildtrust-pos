-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 15, 2026 at 01:20 PM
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
-- Database: `db_buildtrust_pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `user` varchar(100) NOT NULL,
  `aksi` text NOT NULL,
  `tipe` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `waktu`, `user`, `aksi`, `tipe`) VALUES
(1, '2026-06-24 04:47:19', 'System Guard', 'Basis data berhasil diinisialisasi', 'info'),
(2, '2026-06-24 04:55:13', 'System Guard', 'Basis data berhasil diinisialisasi', 'info'),
(3, '2026-06-24 04:56:49', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(4, '2026-06-24 05:03:15', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(5, '2026-06-24 05:07:03', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(6, '2026-06-24 05:07:12', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(7, '2026-06-24 05:08:40', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(8, '2026-06-24 05:08:55', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(9, '2026-06-24 05:40:46', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(10, '2026-06-25 15:06:55', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(11, '2026-06-25 15:07:33', 'Kayla Aura (Admin)', 'Sukses Transaksi #TX-891462 senilai Rp 384.060 (Oleh: Pelanggan Umum)', 'sukses'),
(12, '2026-06-25 15:07:33', 'System Monitor', 'Peringatan: Stok Semen Tiga Roda 40kg dibawah limit minimum (10 Sak)', 'warning'),
(13, '2026-06-25 15:07:33', 'System Monitor', 'Peringatan: Stok Besi Beton 10mm SNI dibawah limit minimum (7 Batang)', 'warning'),
(14, '2026-06-30 11:55:32', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(15, '2026-06-30 11:57:39', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(16, '2026-06-30 11:57:52', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(17, '2026-06-30 11:57:55', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(18, '2026-06-30 11:58:04', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(19, '2026-06-30 12:05:18', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(20, '2026-06-30 12:19:09', 'Kayla Aura (Admin)', 'Sukses Transaksi #TX-613855 senilai Rp 214.230 (Oleh: Pelanggan Umum)', 'sukses'),
(21, '2026-06-30 12:19:09', 'System Monitor', 'Peringatan: Stok Semen Tiga Roda 40kg dibawah limit minimum (9 Sak)', 'warning'),
(22, '2026-06-30 12:33:43', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(23, '2026-07-02 10:09:02', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(24, '2026-07-02 12:42:18', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(25, '2026-07-02 12:44:29', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(26, '2026-07-02 13:08:00', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(27, '2026-07-02 13:08:17', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(28, '2026-07-09 05:49:29', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(29, '2026-07-12 15:48:05', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(30, '2026-07-12 15:54:46', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(31, '2026-07-12 15:56:36', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(32, '2026-07-12 16:27:46', 'Budi Santoso (Kasir)', 'Berhasil mendaftar akun baru dengan peran: kasir', 'info'),
(33, '2026-07-12 16:28:18', 'Budi Santoso (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(34, '2026-07-12 16:31:01', 'kayla mia', 'Berhasil mendaftar akun baru dengan peran: kasir', 'info'),
(35, '2026-07-12 16:31:14', 'kayla mia', 'Berhasil masuk ke sistem', 'info'),
(36, '2026-07-12 16:31:31', 'kayla mia', 'Keluar dari sistem', 'info'),
(37, '2026-07-12 16:34:01', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(38, '2026-07-12 16:44:29', 'Kayla Aura (Admin)', 'Sukses Transaksi #TX-804733 senilai Rp 793.650 (Oleh: Pelanggan Umum)', 'sukses'),
(39, '2026-07-12 17:18:05', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(40, '2026-07-12 18:01:07', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(41, '2026-07-15 05:06:24', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(42, '2026-07-15 05:55:32', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(43, '2026-07-15 05:55:41', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(44, '2026-07-15 05:57:50', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(45, '2026-07-15 05:57:59', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(46, '2026-07-15 06:08:12', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(47, '2026-07-16 12:12:38', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(48, '2026-07-16 12:14:27', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(49, '2026-07-17 05:43:25', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(50, '2026-07-17 06:43:01', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(51, '2026-07-17 06:43:06', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(52, '2026-07-17 07:01:14', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(53, '2026-07-17 07:01:23', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(54, '2026-07-17 07:05:00', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(55, '2026-07-17 07:05:07', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(56, '2026-07-17 09:11:19', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(57, '2026-07-17 09:11:25', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(58, '2026-07-17 09:15:23', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-360407 senilai Rp 566.100 (Oleh: Pelanggan Umum)', 'sukses'),
(59, '2026-07-17 09:26:43', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(60, '2026-07-17 09:26:59', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(61, '2026-07-17 09:27:04', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-132969 senilai Rp 815.850 (Oleh: mikaela)', 'sukses'),
(62, '2026-07-17 09:30:53', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(63, '2026-07-17 09:31:00', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(64, '2026-07-17 09:32:33', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(65, '2026-07-17 09:32:42', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(66, '2026-07-17 09:47:43', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(67, '2026-07-17 09:47:51', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(68, '2026-07-17 09:56:32', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(69, '2026-07-17 09:56:37', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(70, '2026-07-17 10:14:17', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(71, '2026-07-17 10:14:27', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(72, '2026-07-17 10:14:30', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(73, '2026-07-17 10:14:41', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(74, '2026-07-17 10:21:37', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(75, '2026-07-17 10:21:45', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(76, '2026-07-17 10:22:16', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(77, '2026-07-17 10:22:23', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(78, '2026-08-09 18:22:34', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(79, '2026-08-10 16:53:38', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(80, '2026-08-12 05:08:38', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(81, '2026-08-17 16:25:16', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(82, '2026-08-19 15:15:08', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(83, '2026-08-23 15:45:19', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(84, '2026-08-23 16:36:00', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(85, '2026-08-23 16:36:09', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(86, '2026-08-25 07:29:53', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(87, '2026-08-25 07:30:06', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(88, '2026-08-25 07:30:16', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(89, '2026-08-25 07:52:20', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(90, '2026-08-25 07:52:28', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(91, '2026-08-25 08:06:29', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(92, '2026-08-25 08:06:39', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(93, '2026-08-25 08:22:16', 'Kayla Aura (Admin)', 'Berhasil menambah material baru: Semen Test (Stok: 10)', 'sukses'),
(94, '2026-08-25 08:23:20', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(95, '2026-08-25 08:23:29', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(96, '2026-09-08 10:07:56', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(97, '2026-09-08 13:51:23', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(98, '2026-09-08 13:51:30', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(99, '2026-09-08 13:51:47', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(100, '2026-09-08 13:51:53', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(101, '2026-09-08 13:52:00', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(102, '2026-09-08 13:53:47', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(103, '2026-09-08 13:53:55', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(104, '2026-09-08 14:16:50', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(105, '2026-09-08 14:16:56', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(106, '2026-09-08 16:47:41', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(107, '2026-09-08 16:47:49', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(108, '2026-09-08 17:01:02', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(109, '2026-09-08 17:01:08', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(110, '2026-09-08 17:59:08', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(111, '2026-09-08 17:59:26', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(112, '2026-09-08 17:59:36', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(113, '2026-09-08 18:30:31', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(114, '2026-09-08 18:30:41', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(115, '2026-09-08 19:03:02', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(116, '2026-09-08 19:03:08', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(117, '2026-09-08 19:54:32', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-395093 senilai Rp 34.688 (Oleh: dila)', 'sukses'),
(118, '2026-09-08 20:23:59', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-686442 senilai Rp 34.688 (Oleh: dilla)', 'sukses'),
(119, '2026-09-08 20:40:23', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-870976 senilai Rp 278 (Oleh: gege)', 'sukses'),
(120, '2026-09-09 15:33:19', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-226364 senilai Rp 222 (Oleh: zeus)', 'sukses'),
(121, '2026-09-09 15:51:11', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-312705 senilai Rp 171.218 (Oleh: percy)', 'sukses'),
(122, '2026-09-09 15:55:42', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(123, '2026-09-09 15:55:50', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(124, '2026-09-09 15:55:59', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(125, '2026-09-09 15:56:09', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(126, '2026-09-09 16:29:26', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(127, '2026-09-09 16:29:32', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(128, '2026-09-09 16:29:39', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(129, '2026-09-09 16:29:46', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(130, '2026-09-09 16:29:49', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(131, '2026-09-09 16:29:59', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(132, '2026-09-09 16:32:19', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(133, '2026-09-09 16:32:27', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(134, '2026-09-09 16:36:03', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(135, '2026-09-09 16:36:09', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(136, '2026-09-09 16:54:21', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(137, '2026-09-09 16:54:26', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(138, '2026-09-09 17:13:44', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(139, '2026-09-09 18:00:53', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(140, '2026-09-09 18:01:06', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(141, '2026-09-09 18:01:07', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(142, '2026-09-09 18:01:35', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(143, '2026-09-09 18:01:55', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(144, '2026-09-09 18:02:01', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(145, '2026-09-09 18:02:17', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(146, '2026-09-09 18:02:43', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(147, '2026-09-09 18:04:41', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(148, '2026-09-09 18:04:48', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(149, '2026-09-09 18:06:45', 'Amirah Fauziyyah (Kasir)', 'Sukses Transaksi #TX-519785 senilai Rp 158.730 (Oleh: janur)', 'sukses'),
(150, '2026-09-10 20:37:09', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(151, '2026-09-10 20:37:16', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(152, '2026-09-10 20:37:28', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(153, '2026-09-10 20:55:08', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(154, '2026-09-10 21:16:53', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-744726 senilai Rp 234.210 (Oleh: ipul)', 'sukses'),
(155, '2026-09-10 21:21:45', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(156, '2026-09-10 21:21:59', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(157, '2026-09-11 14:23:47', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(158, '2026-09-11 14:23:55', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(159, '2026-09-11 14:24:12', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(160, '2026-09-11 14:24:20', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(161, '2026-09-11 14:24:28', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(162, '2026-09-11 14:24:39', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(163, '2026-10-20 15:01:33', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(164, '2026-10-20 15:16:36', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(165, '2026-10-20 15:16:42', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(166, '2026-11-03 15:03:50', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(167, '2026-11-24 14:32:46', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(168, '2026-11-24 14:36:39', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(169, '2026-11-24 14:36:49', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(170, '2026-11-24 14:37:00', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(171, '2026-11-24 14:37:22', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(172, '2026-12-01 17:03:14', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(173, '2026-12-01 17:14:27', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-179599 senilai Rp 0 (Oleh: rian)', 'sukses'),
(174, '2026-12-01 17:17:40', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-492694 senilai Rp 0 (Oleh: rian)', 'sukses'),
(175, '2026-12-01 17:18:55', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-366439 senilai Rp 0 (Oleh: rian)', 'sukses'),
(176, '2026-12-01 17:19:58', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-971650 senilai Rp 0 (Oleh: rian)', 'sukses'),
(177, '2026-12-01 17:20:01', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-375512 senilai Rp 0 (Oleh: rian)', 'sukses'),
(178, '2026-12-01 17:20:02', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-651327 senilai Rp 0 (Oleh: rian)', 'sukses'),
(179, '2026-12-01 17:20:11', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-912806 senilai Rp 0 (Oleh: rian)', 'sukses'),
(180, '2026-12-01 17:20:19', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-191341 senilai Rp 0 (Oleh: rian)', 'sukses'),
(181, '2026-12-01 17:25:50', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-284862 senilai Rp 288.600 (Oleh: ryen)', 'sukses'),
(182, '2026-12-03 09:50:14', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(183, '2026-12-08 15:51:47', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(184, '2026-12-11 17:46:13', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(185, '2026-12-11 18:00:16', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-156658 senilai Rp 6.938 (HPP: Rp 1.594, Pelanggan: hades)', 'sukses'),
(186, '2026-12-11 18:24:50', 'Kelompok 28 (Owner)', 'Membuka Shift Kasir #1 dengan modal kas awal Rp 500.000', 'sukses'),
(187, '2026-12-15 00:29:20', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(188, '2026-12-15 00:37:55', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-536073 senilai Rp 249.750 (HPP: Rp 168.750, Mode: Titip Material [SEBAGIAN], Pelanggan: yudis)', 'sukses'),
(189, '2026-12-15 07:46:44', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(190, '2026-12-15 07:56:43', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-954312 senilai Rp 603.840 (HPP: Rp 408.000, Pelanggan: vidia)', 'sukses'),
(191, '2026-12-15 07:59:18', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(192, '2026-12-15 08:03:18', 'Kayla Aura (Admin)', 'Keluar dari sistem', 'info'),
(193, '2026-12-15 08:03:27', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(194, '2026-12-15 08:49:45', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(195, '2026-12-15 08:49:57', 'Amirah Fauziyyah (Kasir)', 'Berhasil masuk ke sistem', 'info'),
(196, '2026-12-15 08:50:08', 'Amirah Fauziyyah (Kasir)', 'Membuka Shift Kasir #2 dengan modal kas awal Rp 1.000.000', 'sukses'),
(197, '2026-12-15 08:50:20', 'Amirah Fauziyyah (Kasir)', 'Keluar dari sistem', 'info'),
(198, '2026-12-15 08:50:28', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info');

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_logs`
--

CREATE TABLE `chatbot_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `role` varchar(20) NOT NULL,
  `pertanyaan` text NOT NULL,
  `intent` varchar(50) NOT NULL,
  `jawaban` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `harga_grosir`
--

CREATE TABLE `harga_grosir` (
  `id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `min_qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `harga_satuan` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jurnal`
--

CREATE TABLE `jurnal` (
  `id` int(11) NOT NULL,
  `jurnal_no` varchar(50) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `ref` varchar(10) NOT NULL,
  `akun` varchar(100) NOT NULL,
  `d` int(11) NOT NULL DEFAULT 0,
  `k` int(11) NOT NULL DEFAULT 0,
  `desc` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurnal`
--

INSERT INTO `jurnal` (`id`, `jurnal_no`, `transaction_id`, `tanggal`, `ref`, `akun`, `d`, `k`, `desc`, `created_at`) VALUES
(1, 'JRN-001', NULL, '2026-05-18', '111', 'Kas Toko', 15000000, 0, 'Inisialisasi Modal Operasional Awal', '2026-06-24 04:47:19'),
(2, 'JRN-001', NULL, '2026-05-18', '411', 'Pendapatan Penjualan', 0, 15000000, 'Inisialisasi Modal Operasional Awal', '2026-06-24 04:47:19'),
(3, 'JRN-001', NULL, '2026-05-18', '111', 'Kas Toko', 15000000, 0, 'Inisialisasi Modal Operasional Awal', '2026-06-24 04:55:13'),
(4, 'JRN-001', NULL, '2026-05-18', '411', 'Pendapatan Penjualan', 0, 15000000, 'Inisialisasi Modal Operasional Awal', '2026-06-24 04:55:13'),
(5, 'JRN-2855', 1, '2026-06-25', '111', 'Kas Toko', 384060, 0, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-891462', '2026-06-25 15:07:33'),
(6, 'JRN-2855', 1, '2026-06-25', '411', 'Pendapatan Penjualan', 0, 384060, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-891462', '2026-06-25 15:07:33'),
(7, 'JRN-5530', 1, '2026-06-25', '511', 'HPP (Beban Pokok Penjualan)', 259500, 0, 'Pelepasan HPP Material - Nota #TX-891462', '2026-06-25 15:07:33'),
(8, 'JRN-5530', 1, '2026-06-25', '113', 'Persediaan Barang', 0, 259500, 'Pelepasan HPP Material - Nota #TX-891462', '2026-06-25 15:07:33'),
(9, 'JRN-1431', 2, '2026-06-30', '111', 'Kas Toko', 214230, 0, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-613855', '2026-06-30 12:19:09'),
(10, 'JRN-1431', 2, '2026-06-30', '411', 'Pendapatan Penjualan', 0, 214230, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-613855', '2026-06-30 12:19:09'),
(11, 'JRN-7314', 2, '2026-06-30', '511', 'HPP (Beban Pokok Penjualan)', 144750, 0, 'Pelepasan HPP Material - Nota #TX-613855', '2026-06-30 12:19:09'),
(12, 'JRN-7314', 2, '2026-06-30', '113', 'Persediaan Barang', 0, 144750, 'Pelepasan HPP Material - Nota #TX-613855', '2026-06-30 12:19:09'),
(13, 'JRN-9270', 3, '2026-07-12', '111', 'Kas Toko', 793650, 0, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-804733', '2026-07-12 16:44:29'),
(14, 'JRN-9270', 3, '2026-07-12', '411', 'Pendapatan Penjualan', 0, 793650, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-804733', '2026-07-12 16:44:29'),
(15, 'JRN-7754', 3, '2026-07-12', '511', 'HPP (Beban Pokok Penjualan)', 536250, 0, 'Pelepasan HPP Material - Nota #TX-804733', '2026-07-12 16:44:29'),
(16, 'JRN-7754', 3, '2026-07-12', '113', 'Persediaan Barang', 0, 536250, 'Pelepasan HPP Material - Nota #TX-804733', '2026-07-12 16:44:29'),
(17, 'JRN-3095', 4, '2026-07-17', '111', 'Kas Toko', 566100, 0, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-360407', '2026-07-17 09:15:23'),
(18, 'JRN-3095', 4, '2026-07-17', '411', 'Pendapatan Penjualan', 0, 566100, 'Penjualan Kasir [Pelanggan: Pelanggan Umum, Metode: Tunai] - Nota #TX-360407', '2026-07-17 09:15:23'),
(19, 'JRN-5433', 4, '2026-07-17', '511', 'HPP (Beban Pokok Penjualan)', 382500, 0, 'Pelepasan HPP Material - Nota #TX-360407', '2026-07-17 09:15:23'),
(20, 'JRN-5433', 4, '2026-07-17', '113', 'Persediaan Barang', 0, 382500, 'Pelepasan HPP Material - Nota #TX-360407', '2026-07-17 09:15:23'),
(21, 'JRN-9185', 5, '2026-07-17', '111', 'Kas Toko', 815850, 0, 'Penjualan Kasir [Pelanggan: mikaela, Metode: Transfer Bank] - Nota #TX-132969', '2026-07-17 09:27:04'),
(22, 'JRN-9185', 5, '2026-07-17', '411', 'Pendapatan Penjualan', 0, 815850, 'Penjualan Kasir [Pelanggan: mikaela, Metode: Transfer Bank] - Nota #TX-132969', '2026-07-17 09:27:04'),
(23, 'JRN-7359', 5, '2026-07-17', '511', 'HPP (Beban Pokok Penjualan)', 551250, 0, 'Pelepasan HPP Material - Nota #TX-132969', '2026-07-17 09:27:04'),
(24, 'JRN-7359', 5, '2026-07-17', '113', 'Persediaan Barang', 0, 551250, 'Pelepasan HPP Material - Nota #TX-132969', '2026-07-17 09:27:04'),
(25, 'JRN-3897', 6, '2026-09-08', '111', 'Kas Toko', 34688, 0, 'Penjualan Kasir [Pelanggan: dila, Metode: Tunai] - Nota #TX-395093', '2026-09-08 19:54:32'),
(26, 'JRN-3897', 6, '2026-09-08', '411', 'Pendapatan Penjualan', 0, 34688, 'Penjualan Kasir [Pelanggan: dila, Metode: Tunai] - Nota #TX-395093', '2026-09-08 19:54:32'),
(27, 'JRN-2115', 6, '2026-09-08', '511', 'HPP (Beban Pokok Penjualan)', 23438, 0, 'Pelepasan HPP Material - Nota #TX-395093', '2026-09-08 19:54:32'),
(28, 'JRN-2115', 6, '2026-09-08', '113', 'Persediaan Barang', 0, 23438, 'Pelepasan HPP Material - Nota #TX-395093', '2026-09-08 19:54:32'),
(29, 'JRN-9550', 7, '2026-09-08', '111', 'Kas Toko', 34688, 0, 'Penjualan Kasir [Pelanggan: dilla, Metode: Tunai] - Nota #TX-686442', '2026-09-08 20:23:59'),
(30, 'JRN-9550', 7, '2026-09-08', '411', 'Pendapatan Penjualan', 0, 34688, 'Penjualan Kasir [Pelanggan: dilla, Metode: Tunai] - Nota #TX-686442', '2026-09-08 20:23:59'),
(31, 'JRN-4759', 7, '2026-09-08', '511', 'HPP (Beban Pokok Penjualan)', 23438, 0, 'Pelepasan HPP Material - Nota #TX-686442', '2026-09-08 20:23:59'),
(32, 'JRN-4759', 7, '2026-09-08', '113', 'Persediaan Barang', 0, 23438, 'Pelepasan HPP Material - Nota #TX-686442', '2026-09-08 20:23:59'),
(33, 'JRN-2334', 8, '2026-09-08', '111', 'Kas Toko', 278, 0, 'Penjualan Kasir [Pelanggan: gege, Metode: Tunai] - Nota #TX-870976', '2026-09-08 20:40:23'),
(34, 'JRN-2334', 8, '2026-09-08', '411', 'Pendapatan Penjualan', 0, 278, 'Penjualan Kasir [Pelanggan: gege, Metode: Tunai] - Nota #TX-870976', '2026-09-08 20:40:23'),
(35, 'JRN-9803', 8, '2026-09-08', '511', 'HPP (Beban Pokok Penjualan)', 188, 0, 'Pelepasan HPP Material - Nota #TX-870976', '2026-09-08 20:40:23'),
(36, 'JRN-9803', 8, '2026-09-08', '113', 'Persediaan Barang', 0, 188, 'Pelepasan HPP Material - Nota #TX-870976', '2026-09-08 20:40:23'),
(37, 'JRN-6597', 9, '2026-09-09', '111', 'Kas Toko', 222, 0, 'Penjualan Kasir [Pelanggan: zeus, Metode: Tunai] - Nota #TX-226364', '2026-09-09 15:33:19'),
(38, 'JRN-6597', 9, '2026-09-09', '411', 'Pendapatan Penjualan', 0, 222, 'Penjualan Kasir [Pelanggan: zeus, Metode: Tunai] - Nota #TX-226364', '2026-09-09 15:33:19'),
(39, 'JRN-5046', 9, '2026-09-09', '511', 'HPP (Beban Pokok Penjualan)', 150, 0, 'Pelepasan HPP Material - Nota #TX-226364', '2026-09-09 15:33:19'),
(40, 'JRN-5046', 9, '2026-09-09', '113', 'Persediaan Barang', 0, 150, 'Pelepasan HPP Material - Nota #TX-226364', '2026-09-09 15:33:19'),
(41, 'JRN-6676', 10, '2026-09-09', '111', 'Kas Toko', 171218, 0, 'Penjualan Kasir [Pelanggan: percy, Metode: Tunai] - Nota #TX-312705', '2026-09-09 15:51:11'),
(42, 'JRN-6676', 10, '2026-09-09', '411', 'Pendapatan Penjualan', 0, 171218, 'Penjualan Kasir [Pelanggan: percy, Metode: Tunai] - Nota #TX-312705', '2026-09-09 15:51:11'),
(43, 'JRN-4463', 10, '2026-09-09', '511', 'HPP (Beban Pokok Penjualan)', 115688, 0, 'Pelepasan HPP Material - Nota #TX-312705', '2026-09-09 15:51:11'),
(44, 'JRN-4463', 10, '2026-09-09', '113', 'Persediaan Barang', 0, 115688, 'Pelepasan HPP Material - Nota #TX-312705', '2026-09-09 15:51:11'),
(45, 'JRN-3239', 11, '2026-09-09', '111', 'Kas Toko', 158730, 0, 'Penjualan Kasir [Pelanggan: janur, Metode: Tunai] - Nota #TX-519785', '2026-09-09 18:06:45'),
(46, 'JRN-3239', 11, '2026-09-09', '411', 'Pendapatan Penjualan', 0, 158730, 'Penjualan Kasir [Pelanggan: janur, Metode: Tunai] - Nota #TX-519785', '2026-09-09 18:06:45'),
(47, 'JRN-7106', 11, '2026-09-09', '511', 'HPP (Beban Pokok Penjualan)', 107250, 0, 'Pelepasan HPP Material - Nota #TX-519785', '2026-09-09 18:06:45'),
(48, 'JRN-7106', 11, '2026-09-09', '113', 'Persediaan Barang', 0, 107250, 'Pelepasan HPP Material - Nota #TX-519785', '2026-09-09 18:06:45'),
(49, 'JRN-2983', 12, '2026-09-10', '111', 'Kas Toko', 234210, 0, 'Penjualan Kasir [Pelanggan: ipul, Metode: Tunai] - Nota #TX-744726', '2026-09-10 21:16:53'),
(50, 'JRN-2983', 12, '2026-09-10', '411', 'Pendapatan Penjualan', 0, 234210, 'Penjualan Kasir [Pelanggan: ipul, Metode: Tunai] - Nota #TX-744726', '2026-09-10 21:16:53'),
(51, 'JRN-6685', 12, '2026-09-10', '511', 'HPP (Beban Pokok Penjualan)', 158250, 0, 'Pelepasan HPP Material - Nota #TX-744726', '2026-09-10 21:16:53'),
(52, 'JRN-6685', 12, '2026-09-10', '113', 'Persediaan Barang', 0, 158250, 'Pelepasan HPP Material - Nota #TX-744726', '2026-09-10 21:16:53'),
(85, 'JRN-7259', 21, '2026-12-01', '111', 'Kas Toko', 288600, 0, 'Penjualan Kasir [Pelanggan: ryen, Metode: Tunai] - Nota #TX-284862', '2026-12-01 17:25:50'),
(86, 'JRN-7259', 21, '2026-12-01', '411', 'Pendapatan Penjualan', 0, 288600, 'Penjualan Kasir [Pelanggan: ryen, Metode: Tunai] - Nota #TX-284862', '2026-12-01 17:25:50'),
(87, 'JRN-3984', 21, '2026-12-01', '511', 'HPP (Beban Pokok Penjualan)', 195000, 0, 'Pelepasan HPP Material - Nota #TX-284862', '2026-12-01 17:25:50'),
(88, 'JRN-3984', 21, '2026-12-01', '113', 'Persediaan Barang', 0, 195000, 'Pelepasan HPP Material - Nota #TX-284862', '2026-12-01 17:25:50'),
(89, 'JRN-2733', 22, '2026-12-11', '111', 'Kas Toko', 6938, 0, 'Penjualan Kasir [Pelanggan: hades, Metode: Tunai] - Nota #TX-156658', '2026-12-11 18:00:16'),
(90, 'JRN-2733', 22, '2026-12-11', '411', 'Pendapatan Penjualan', 0, 6938, 'Penjualan Kasir [Pelanggan: hades, Metode: Tunai] - Nota #TX-156658', '2026-12-11 18:00:16'),
(91, 'JRN-3427', 22, '2026-12-11', '511', 'HPP (Beban Pokok Penjualan)', 1594, 0, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-156658', '2026-12-11 18:00:16'),
(92, 'JRN-3427', 22, '2026-12-11', '113', 'Persediaan Barang', 0, 1594, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-156658', '2026-12-11 18:00:16'),
(93, 'JRN-7245', 23, '2026-12-15', '111', 'Kas Toko', 249750, 0, 'Penjualan Kasir [Pelanggan: yudis, Metode: Tunai] - Nota #TX-536073', '2026-12-15 00:37:55'),
(94, 'JRN-7245', 23, '2026-12-15', '411', 'Pendapatan Penjualan', 0, 249750, 'Penjualan Kasir [Pelanggan: yudis, Metode: Tunai] - Nota #TX-536073', '2026-12-15 00:37:55'),
(95, 'JRN-2935', 23, '2026-12-15', '511', 'HPP (Beban Pokok Penjualan)', 168750, 0, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-536073', '2026-12-15 00:37:55'),
(96, 'JRN-2935', 23, '2026-12-15', '113', 'Persediaan Barang', 0, 168750, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-536073', '2026-12-15 00:37:55'),
(97, 'JRN-2669', 24, '2026-12-15', '111', 'Kas Toko', 603840, 0, 'Penjualan Kasir [Pelanggan: vidia, Metode: Tunai] - Nota #TX-954312', '2026-12-15 07:56:43'),
(98, 'JRN-2669', 24, '2026-12-15', '411', 'Pendapatan Penjualan', 0, 603840, 'Penjualan Kasir [Pelanggan: vidia, Metode: Tunai] - Nota #TX-954312', '2026-12-15 07:56:43'),
(99, 'JRN-1029', 24, '2026-12-15', '511', 'HPP (Beban Pokok Penjualan)', 408000, 0, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-954312', '2026-12-15 07:56:43'),
(100, 'JRN-1029', 24, '2026-12-15', '113', 'Persediaan Barang', 0, 408000, 'Pelepasan HPP Material (Harga Modal Aktual) - Nota #TX-954312', '2026-12-15 07:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `kasir_shifts`
--

CREATE TABLE `kasir_shifts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `waktu_buka` timestamp NOT NULL DEFAULT current_timestamp(),
  `waktu_tutup` timestamp NULL DEFAULT NULL,
  `kas_awal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `kas_akhir_sistem` decimal(15,2) NOT NULL DEFAULT 0.00,
  `kas_akhir_fisik` decimal(15,2) DEFAULT NULL,
  `selisih` decimal(15,2) DEFAULT NULL,
  `status` enum('buka','tutup') NOT NULL DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kasir_shifts`
--

INSERT INTO `kasir_shifts` (`id`, `user_id`, `waktu_buka`, `waktu_tutup`, `kas_awal`, `kas_akhir_sistem`, `kas_akhir_fisik`, `selisih`, `status`) VALUES
(1, 3, '2026-12-11 18:24:50', NULL, 500000.00, 1353590.00, NULL, NULL, 'buka'),
(2, 2, '2026-12-15 08:50:08', NULL, 1000000.00, 1000000.00, NULL, NULL, 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman_titipan`
--

CREATE TABLE `pengiriman_titipan` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `no_surat_jalan` varchar(50) NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `penerima` varchar(100) NOT NULL,
  `supir_kendaraan` varchar(150) DEFAULT NULL,
  `alamat_tujuan` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengiriman_titipan`
--

INSERT INTO `pengiriman_titipan` (`id`, `transaction_id`, `no_surat_jalan`, `tanggal_kirim`, `penerima`, `supir_kendaraan`, `alamat_tujuan`, `catatan`, `user_id`, `created_at`) VALUES
(1, 23, 'SJ-261215-6376', '2026-12-15 00:37:55', 'yudis', NULL, 'sariasih blok 03', 'Pengambilan Tahap 1 (Saat Transaksi Kasir)', 3, '2026-12-15 00:37:55');

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman_titipan_items`
--

CREATE TABLE `pengiriman_titipan_items` (
  `id` int(11) NOT NULL,
  `pengiriman_id` int(11) NOT NULL,
  `transaction_item_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty_kirim` decimal(10,2) NOT NULL DEFAULT 0.00,
  `satuan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengiriman_titipan_items`
--

INSERT INTO `pengiriman_titipan_items` (`id`, `pengiriman_id`, `transaction_item_id`, `product_id`, `qty_kirim`, `satuan`) VALUES
(1, 1, 42, 5, 2.00, 'Lembar');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `merk` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `harga` int(11) NOT NULL,
  `harga_modal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `harga_eceran` decimal(15,2) DEFAULT NULL,
  `satuan` varchar(20) NOT NULL,
  `stok` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_stok` decimal(10,2) NOT NULL DEFAULT 0.00,
  `konversi` varchar(100) DEFAULT NULL,
  `pilihan_warna` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `barcode_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`, `barcode_number`, `created_at`, `updated_at`) VALUES
(1, 'Semen Tiga Roda 40kg', NULL, 'Tiga Roda', 'Semen', 0.00, 68000, 51000.00, 5000.00, 'Sak', 746.97, 40.00, '1 Sak = 40 Kg', NULL, NULL, '2026-06-24 04:47:19', '2026-12-15 07:56:43'),
(2, 'Pipa PVC Wavin AW 3\"', NULL, 'Wavin', 'Pipa', 0.00, 125000, 93750.00, NULL, 'Batang', 123.75, 10.00, '1 Batang = 4 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-11 17:50:05'),
(3, 'Besi Beton 10mm SNI', NULL, 'KS', 'Besi', 0.00, 85000, 63750.00, 10000.00, 'Batang', 799.75, 15.00, '1 Batang = 12 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-11 17:50:05'),
(4, 'Cat Tembok Dulux Weather Shield 2.5L', NULL, 'Dulux', 'Cat', 0.00, 245000, 183750.00, NULL, 'Pail', 86.60, 5.00, '1 Pail = 2.5 Liter', 'Putih Salju:#F8FAFC,Krem Gading:#FEF3C7,Abu Semen:#94A3B8,Biru Tropis:#0284C7,Hijau Sage:#84CC16', NULL, '2026-06-24 04:47:19', '2026-12-11 17:50:05'),
(5, 'Papan Kayu Meranti 2x20x400', NULL, 'Lokal', 'Kayu', 0.00, 45000, 33750.00, 13000.00, 'Lembar', 137.75, 30.00, '1 Lembar = 4 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-15 00:37:55'),
(6, 'Paku Beton 5 cm', '8991234567891', 'Krisbow', 'Besi ', 20000.00, 50000, 37500.00, 4500.00, 'Kg', 377.99, 32.00, '1 Kg = 1000 Gram', NULL, NULL, '2026-08-25 08:22:16', '2026-12-11 17:50:05'),
(7, 'Cat Kayu & Besi Avian 1L', '8991002001', 'Avian', 'Cat', 0.00, 72000, 54000.00, NULL, 'Kaleng', 18.00, 6.00, '1 Kaleng = 1 Liter', 'Hitam Kilap:#111827,Putih:#FFFFFF,Coklat Jati:#78350F,Merah Bata:#B91C1C,Kuning Emas:#EAB308', NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05'),
(8, 'Palu Kambing Gagang Fiber 16oz', '8991003001', 'Tekiro', 'Alat Bangunan', 0.00, 65000, 48750.00, NULL, 'Pcs', 20.00, 5.00, 'Ukuran 16 oz / Anti Slip', NULL, NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05'),
(9, 'Meteran Tukang Karet 5 Meter', '8991003002', 'ATS', 'Alat Bangunan', 0.00, 25000, 18750.00, NULL, 'Pcs', 30.00, 10.00, 'Panjang 5M x Lebar 19mm', NULL, NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05'),
(10, 'Cetok Semen Lancip Baja', '8991003003', 'Camel', 'Alat Bangunan', 0.00, 22000, 16500.00, NULL, 'Pcs', 25.00, 8.00, 'Plat Baja 1.2mm Gagang Kayu', NULL, NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05'),
(11, 'Kuas Cat Tembok 3 Inch', '8991003004', 'Eterna', 'Alat Bangunan', 0.00, 15000, 11250.00, NULL, 'Pcs', 31.00, 12.00, 'Lebar Bulu 3 Inch (7.5 cm)', NULL, NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05'),
(12, 'Sekop Pasir Gagang Besi', '8991003005', 'Cap Mata', 'Alat Bangunan', 0.00, 85000, 63750.00, NULL, 'Pcs', 14.00, 5.00, 'Ujung Persegi / Heavy Duty', NULL, NULL, '2026-12-01 16:22:36', '2026-12-11 17:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `po_number` varchar(30) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Pending','Received','Cancelled') DEFAULT 'Pending',
  `total` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `kode_supplier` varchar(20) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `kode_supplier`, `nama_supplier`, `telepon`, `email`, `alamat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SUP001', 'PT Semen Indonesia', '081234567890', 'semen@mail.com', 'Bandung', 'Aktif', '2026-08-09 19:38:51', '2026-08-09 19:38:51'),
(2, 'SUP002', 'CV Baja Jaya Baru', '082233445566', 'baja@mail.com', 'Jakarta', 'Aktif', '2026-08-09 19:38:51', '2026-08-23 15:45:46'),
(3, 'SUP003', 'UD Pipa Makmur', '083344556677', 'pipa@mail.com', 'Bekasi', 'Aktif', '2026-08-09 19:38:51', '2026-08-09 19:38:51'),
(4, 'SUPOO4', 'CV Baja Jaya', '083344556677', 'bangunjaya@mail.com', 'bandung', 'Aktif', '2026-08-17 16:30:24', '2026-08-17 16:30:24'),
(5, 'SUPOO5', 'CV Jaya Slamet', '084455667718', 'jaya_slamet@mail.com', 'mojokerto\n', 'Aktif', '2026-08-25 08:03:18', '2026-08-25 08:03:18'),
(6, 'SUPOO6', 'CV Slamet Sejahtera', '08456789234', 'slametsejahtera@mail.com', 'makassar\n', 'Aktif', '2026-08-25 08:07:50', '2026-08-25 08:07:50'),
(7, 'SUPOO7', 'CV Agung Jago', '08765412398', 'AgungJag0@mail.com', 'Palu, Sulawesi Tengah\n', 'Aktif', '2026-09-08 13:53:35', '2026-09-08 13:53:35'),
(8, 'SUPOO8', 'CV Nirwana', '082183974291', 'Nirw4n4@mail.com', 'Sidrap, Sulawesi Selatan\n', 'Aktif', '2026-09-08 18:33:09', '2026-09-08 18:33:09');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `shift_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `jenis_order` enum('offline_pos','online_customer') NOT NULL DEFAULT 'offline_pos',
  `nota_no` varchar(50) NOT NULL,
  `pelanggan` varchar(100) NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `no_hp_pembeli` varchar(30) DEFAULT NULL,
  `no_hp` varchar(25) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `alamat_kirim` text DEFAULT NULL,
  `metode_pengambilan` enum('ambil_toko','kirim_alamat') NOT NULL DEFAULT 'ambil_toko',
  `metode_pembayaran` varchar(50) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `diskon_nota` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `bayar` int(11) NOT NULL,
  `kembalian` int(11) NOT NULL,
  `status_transaksi` enum('selesai','void','retur') NOT NULL DEFAULT 'selesai',
  `status_pengiriman` enum('selesai','sebagian','titip') NOT NULL DEFAULT 'selesai',
  `status_pesanan` enum('menunggu_konfirmasi','diproses','siap_diambil','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'selesai',
  `payment_status` enum('unpaid','pending','paid','expired','failed') NOT NULL DEFAULT 'paid',
  `snap_token` varchar(255) DEFAULT NULL,
  `midtrans_transaction_id` varchar(100) DEFAULT NULL,
  `catatan_pembeli` text DEFAULT NULL,
  `catatan_void` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `shift_id`, `user_id`, `nota_no`, `pelanggan`, `alamat_pengiriman`, `metode_pembayaran`, `subtotal`, `diskon_nota`, `tax`, `total`, `bayar`, `kembalian`, `status_transaksi`, `status_pengiriman`, `catatan_void`, `created_at`) VALUES
(1, NULL, NULL, 'TX-891462', 'Pelanggan Umum', NULL, 'Tunai', 346000, 0.00, 38060, 384060, 384060, 0, 'selesai', 'selesai', NULL, '2026-06-25 15:07:33'),
(2, NULL, NULL, 'TX-613855', 'Pelanggan Umum', NULL, 'Tunai', 193000, 0.00, 21230, 214230, 250000, 35770, 'selesai', 'selesai', NULL, '2026-06-30 12:19:09'),
(3, NULL, NULL, 'TX-804733', 'Pelanggan Umum', NULL, 'Tunai', 715000, 0.00, 78650, 793650, 1000000, 206350, 'selesai', 'selesai', NULL, '2026-07-12 16:44:29'),
(4, NULL, NULL, 'TX-360407', 'Pelanggan Umum', NULL, 'Tunai', 510000, 0.00, 56100, 566100, 600000, 33900, 'selesai', 'selesai', NULL, '2026-07-17 09:15:23'),
(5, NULL, NULL, 'TX-132969', 'mikaela', NULL, 'Transfer Bank', 735000, 0.00, 80850, 815850, 1000000, 0, 'selesai', 'selesai', NULL, '2026-07-17 09:27:04'),
(6, NULL, NULL, 'TX-395093', 'dila', NULL, 'Tunai', 31250, 0.00, 3438, 34688, 50000, 15312, 'selesai', 'selesai', NULL, '2026-09-08 19:54:32'),
(7, NULL, NULL, 'TX-686442', 'dilla', NULL, 'Tunai', 31250, 0.00, 3438, 34688, 50000, 15312, 'selesai', 'selesai', NULL, '2026-09-08 20:23:59'),
(8, NULL, NULL, 'TX-870976', 'gege', NULL, 'Tunai', 250, 0.00, 28, 278, 5000, 4722, 'selesai', 'selesai', NULL, '2026-09-08 20:40:23'),
(9, NULL, NULL, 'TX-226364', 'zeus', NULL, 'Tunai', 200, 0.00, 22, 222, 1000, 778, 'selesai', 'selesai', NULL, '2026-09-09 15:33:19'),
(10, NULL, NULL, 'TX-312705', 'percy', NULL, 'Tunai', 154250, 0.00, 16968, 171218, 180000, 8782, 'selesai', 'selesai', NULL, '2026-09-09 15:51:11'),
(11, NULL, NULL, 'TX-519785', 'janur', NULL, 'Tunai', 143000, 0.00, 15730, 158730, 160000, 1270, 'selesai', 'selesai', NULL, '2026-09-09 18:06:45'),
(12, NULL, NULL, 'TX-744726', 'ipul', NULL, 'Tunai', 211000, 0.00, 23210, 234210, 250000, 15790, 'selesai', 'selesai', NULL, '2026-09-10 21:16:53'),
(21, NULL, NULL, 'TX-284862', 'ryen', NULL, 'Tunai', 260000, 0.00, 28600, 288600, 300000, 11400, 'selesai', 'selesai', NULL, '2026-12-01 17:25:50'),
(22, NULL, NULL, 'TX-156658', 'hades', NULL, 'Tunai', 6250, 0.00, 688, 6938, 7000, 62, 'selesai', 'selesai', NULL, '2026-12-11 18:00:16'),
(23, 1, 3, 'TX-536073', 'yudis', 'sariasih blok 03', 'Tunai', 225000, 0.00, 24750, 249750, 250000, 250, 'selesai', 'sebagian', NULL, '2026-12-15 00:37:55'),
(24, 1, 3, 'TX-954312', 'vidia', 'sarimanah 21', 'Tunai', 544000, 0.00, 59840, 603840, 610000, 6160, 'selesai', 'selesai', NULL, '2026-12-15 07:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 0.00,
  `qty_diambil` decimal(10,2) NOT NULL DEFAULT 0.00,
  `harga` int(11) NOT NULL,
  `diskon_item` decimal(15,2) NOT NULL DEFAULT 0.00,
  `satuan` varchar(20) NOT NULL,
  `catatan_varian` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `qty`, `qty_diambil`, `harga`, `diskon_item`, `satuan`, `catatan_varian`) VALUES
(1, 1, 1, 2.00, 2.00, 68000, 0.00, 'Sak', NULL),
(2, 1, 2, 1.00, 1.00, 125000, 0.00, 'Batang', NULL),
(3, 1, 3, 1.00, 1.00, 85000, 0.00, 'Batang', NULL),
(4, 2, 1, 1.00, 1.00, 68000, 0.00, 'Sak', NULL),
(5, 2, 2, 1.00, 1.00, 125000, 0.00, 'Batang', NULL),
(6, 3, 5, 2.00, 2.00, 45000, 0.00, 'Lembar', NULL),
(7, 3, 2, 5.00, 5.00, 125000, 0.00, 'Batang', NULL),
(8, 4, 5, 3.00, 3.00, 45000, 0.00, 'Lembar', NULL),
(9, 4, 2, 3.00, 3.00, 125000, 0.00, 'Batang', NULL),
(10, 5, 4, 3.00, 3.00, 245000, 0.00, 'Pail', NULL),
(11, 6, 2, 1.00, 1.00, 125000, 0.00, 'Batang', NULL),
(12, 7, 2, 1.00, 1.00, 125000, 0.00, 'Batang', NULL),
(13, 8, 6, 5.00, 5.00, 50000, 0.00, 'Kg', NULL),
(14, 9, 6, 4.00, 4.00, 50000, 0.00, 'Kg', NULL),
(15, 10, 6, 10.00, 10.00, 50000, 0.00, 'Kg', NULL),
(16, 10, 4, 1.00, 1.00, 245000, 0.00, 'Pail', NULL),
(17, 10, 5, 1.00, 1.00, 45000, 0.00, 'Lembar', NULL),
(18, 11, 4, 1.00, 1.00, 245000, 0.00, 'Pail', NULL),
(19, 11, 5, 1.00, 1.00, 45000, 0.00, 'Lembar', NULL),
(20, 12, 3, 3.00, 3.00, 85000, 0.00, 'Batang', NULL),
(21, 12, 1, 2.00, 2.00, 68000, 0.00, 'Sak', NULL),
(22, 12, 5, 1.00, 1.00, 45000, 0.00, 'Lembar', NULL),
(39, 21, 11, 1.00, 1.00, 15000, 0.00, 'Pcs', NULL),
(40, 21, 4, 1.00, 1.00, 245000, 0.00, 'Pail', 'Abu Semen'),
(41, 22, 1, 1.25, 1.25, 5000, 0.00, 'Kg', NULL),
(42, 23, 5, 5.00, 2.00, 45000, 0.00, 'Lembar', NULL),
(43, 24, 1, 8.00, 8.00, 68000, 0.00, 'Sak', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','kasir','owner') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$12$y5GwkY6LI2hMAHhecaJ8HuZBBdZoB9MgOhC7oFyw9WdIBLZKwYU5W', 'Kayla Aura (Admin)', 'admin', '2026-06-24 04:55:13'),
(2, 'kasir', '$2y$12$5vJ48XJIPjJ2ej03hDtXKe2qS5uoNkE0eIeU5meoMAISzFhFtNIEC', 'Amirah Fauziyyah (Kasir)', 'kasir', '2026-06-24 04:55:13'),
(3, 'owner', '$2y$12$8GYJsHz1c0KWCI0Gz6STvek2y.Z6hg1NXP9Y4g2EOp.5n.uo7vb8K', 'Kelompok 28 (Owner)', 'owner', '2026-06-24 04:55:13'),
(4, 'budi123', '$2y$12$O8j4VSoL0UHSia6FggGoseWFtuf1SZm5zoizCOaIe6OIU2/lZnW2.', 'Budi Santoso (Kasir)', 'kasir', '2026-07-12 16:27:46'),
(5, 'mika', '$2y$12$KPnpRbrUdzRDKri7s4OxXuuYDa3cuB3VgG7mio1UIy9rGKhRkP9MC', 'kayla mia', 'kasir', '2026-07-12 16:31:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `harga_grosir`
--
ALTER TABLE `harga_grosir`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `jurnal`
--
ALTER TABLE `jurnal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- Indexes for table `kasir_shifts`
--
ALTER TABLE `kasir_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengiriman_titipan`
--
ALTER TABLE `pengiriman_titipan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_surat_jalan` (`no_surat_jalan`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengiriman_titipan_items`
--
ALTER TABLE `pengiriman_titipan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengiriman_id` (`pengiriman_id`),
  ADD KEY `transaction_item_id` (`transaction_item_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`),
  ADD KEY `fk_po_supplier` (`supplier_id`),
  ADD KEY `fk_po_user` (`user_id`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_poi_purchase_order` (`purchase_order_id`),
  ADD KEY `fk_poi_product` (`product_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_supplier` (`kode_supplier`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nota_no` (`nota_no`),
  ADD KEY `shift_id` (`shift_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `jenis_order` (`jenis_order`),
  ADD KEY `status_pesanan` (`status_pesanan`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT for table `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `harga_grosir`
--
ALTER TABLE `harga_grosir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jurnal`
--
ALTER TABLE `jurnal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `kasir_shifts`
--
ALTER TABLE `kasir_shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengiriman_titipan`
--
ALTER TABLE `pengiriman_titipan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengiriman_titipan_items`
--
ALTER TABLE `pengiriman_titipan_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  ADD CONSTRAINT `chatbot_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `harga_grosir`
--
ALTER TABLE `harga_grosir`
  ADD CONSTRAINT `harga_grosir_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jurnal`
--
ALTER TABLE `jurnal`
  ADD CONSTRAINT `jurnal_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `kasir_shifts`
--
ALTER TABLE `kasir_shifts`
  ADD CONSTRAINT `kasir_shifts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengiriman_titipan`
--
ALTER TABLE `pengiriman_titipan`
  ADD CONSTRAINT `pengiriman_titipan_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengiriman_titipan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengiriman_titipan_items`
--
ALTER TABLE `pengiriman_titipan_items`
  ADD CONSTRAINT `pengiriman_titipan_items_ibfk_1` FOREIGN KEY (`pengiriman_id`) REFERENCES `pengiriman_titipan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengiriman_titipan_items_ibfk_2` FOREIGN KEY (`transaction_item_id`) REFERENCES `transaction_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `fk_po_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  ADD CONSTRAINT `fk_po_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `fk_poi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_poi_purchase_order` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`shift_id`) REFERENCES `kasir_shifts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
