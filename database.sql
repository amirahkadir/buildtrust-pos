-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20251216.8148b4bc72
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 25, 2026 at 11:15 AM
-- Server version: 8.0.46
-- PHP Version: 8.4.22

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
  `id` int NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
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
(198, '2026-12-15 08:50:28', 'Kayla Aura (Admin)', 'Berhasil masuk ke sistem', 'info'),
(199, '2026-12-18 18:02:13', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(200, '2026-12-19 13:32:37', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(201, '2026-12-22 18:43:32', 'Online Store (pak yudis)', 'Pesanan Online baru #ORD-261222-3172 senilai Rp 244.200 (Ambil di Toko, QRIS Midtrans, HP: 08612345678)', 'info'),
(202, '2026-12-23 14:16:55', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(203, '2026-12-23 14:17:03', 'Midtrans Gateway', 'Pembayaran QRIS Midtrans untuk #ORD-261222-3172 berstatus expire — stok material otomatis dikembalikan', 'warning'),
(204, '2026-12-23 14:17:54', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-467674 senilai Rp 347.430 (HPP: Rp 234.750, Pelanggan: bima) [Menunggu Pembayaran QRIS Midtrans]', 'info'),
(205, '2026-12-23 14:21:42', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-504298 senilai Rp 24.420 (HPP: Rp 16.500, Pelanggan: mikaela) [Menunggu Pembayaran QRIS Midtrans]', 'info'),
(206, '2026-12-23 14:23:29', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-213063 senilai Rp 27.750 (HPP: Rp 18.750, Pelanggan: ahmad) [Menunggu Pembayaran QRIS Midtrans]', 'info'),
(207, '2026-12-23 14:31:19', 'Kelompok 28 (Owner)', 'Sukses Transaksi #TX-513752 senilai Rp 75.480 (HPP: Rp 51.000, Pelanggan: akmal) [Menunggu Pembayaran QRIS Midtrans]', 'info'),
(208, '2026-12-23 18:05:15', 'Kelompok 28 (Owner)', 'Berhasil masuk ke sistem', 'info'),
(209, '2026-12-23 19:13:04', 'Kelompok 28 (Owner)', 'Keluar dari sistem', 'info'),
(210, '2026-12-23 19:13:11', 'Owner', 'Berhasil masuk ke sistem', 'info'),
(211, '2026-12-25 07:14:06', 'Owner', 'Berhasil masuk ke sistem', 'info');

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_logs`
--

CREATE TABLE `chatbot_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertanyaan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `intent` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chatbot_logs`
--

INSERT INTO `chatbot_logs` (`id`, `user_id`, `role`, `pertanyaan`, `intent`, `jawaban`, `created_at`) VALUES
(1, 3, 'owner', 'Hitung kebutuhan cat tembok untuk luas 50 m2', 'estimasi_material', '🧮 **Simulasi & Rekomendasi Kebutuhan Material Proyek**\n\n🎨 **Cat Tembok (Luas 50 m², 2 lapis, daya sebar 10 m²/L):**\n• Kebutuhan cat: **10 Liter** (4 kemasan @ 2.5L)\n• Rekomendasi beli: **4 Pail**\n• Referensi katalog: **Cat Tembok Dulux Weather Shield 2.5L** — Estimasi **Rp 980.000** | Stok cukup (85.6 Pail)\n\n💡 *Tips: Anda juga dapat langsung klik tombol **Kalkulator Proyek** di halaman Kasir untuk memasukkan hasil ke keranjang.*', '2026-12-23 19:13:43'),
(2, 3, 'owner', 'Ringkasan penjualan hari ini dan status shift kasir', 'ringkasan_penjualan_shift', '📊 **Ringkasan Operasional Hari Ini (23/12/2026)**\n• Transaksi Selesai: **0 nota**\n• Total Omzet Hari Ini: **Rp 0**\n  ↳ Tunai: Rp 0 | Non-Tunai: Rp 0\n• Saldo Kas Toko (Buku Besar 111): **Rp 34.557.052**\n\n🕒 **Status Shift Kasir Aktif (2):**\n• **Shift #2** — Kasir (Buka 15:50) | Kas Awal: Rp 1.000.000 | Kas Sistem: **Rp 1.000.000**\n• **Shift #1** — Owner (Buka 01:24) | Kas Awal: Rp 500.000 | Kas Sistem: **Rp 1.353.590**', '2026-12-23 19:13:49'),
(3, 3, 'owner', 'Material apa saja yang stoknya menipis?', 'stok_menipis', '✅ **Status Stok Gudang Aman!**\nSeluruh material saat ini masih berada di atas batas stok minimum.', '2026-12-23 19:13:51'),
(4, 3, 'owner', 'Cek daftar transaksi titip material yang belum diambil', 'cek_titipan', '🚚 **Daftar Transaksi Titip Material Aktif (1 Nota):**\n\n**TX-536073** — yudis (Ambil Sebagian, 15/12/2026)\n  • Papan Kayu Meranti 2x20x400: sisa **3 Lembar** (dari 5)', '2026-12-23 19:13:55'),
(5, 3, 'owner', 'Material apa yang stoknya menipis?', 'stok_menipis', '✅ **Status Stok Gudang Aman!**\nSeluruh material saat ini masih berada di atas batas stok minimum.', '2026-12-23 19:13:57'),
(6, 3, 'owner', 'Cek daftar transaksi titip material yang belum diambil', 'cek_titipan', '🚚 **Daftar Transaksi Titip Material Aktif (1 Nota):**\n\n**TX-536073** — yudis (Ambil Sebagian, 15/12/2026)\n  • Papan Kayu Meranti 2x20x400: sisa **3 Lembar** (dari 5)', '2026-12-23 19:14:00'),
(7, 3, 'owner', 'Hitung kebutuhan cat tembok untuk luas 50 m2', 'estimasi_material', '🧮 **Simulasi & Rekomendasi Kebutuhan Material Proyek**\n\n🎨 **Cat Tembok (Luas 50 m², 2 lapis, daya sebar 10 m²/L):**\n• Kebutuhan cat: **10 Liter** (4 kemasan @ 2.5L)\n• Rekomendasi beli: **4 Pail**\n• Referensi katalog: **Cat Tembok Dulux Weather Shield 2.5L** — Estimasi **Rp 980.000** | Stok cukup (85.6 Pail)\n\n💡 *Tips: Anda juga dapat langsung klik tombol **Kalkulator Proyek** di halaman Kasir untuk memasukkan hasil ke keranjang.*', '2026-12-23 19:14:02'),
(8, 3, 'owner', 'Ringkasan penjualan hari ini dan status shift kasir', 'ringkasan_penjualan_shift', '📊 **Ringkasan Operasional Hari Ini (23/12/2026)**\n• Transaksi Selesai: **0 nota**\n• Total Omzet Hari Ini: **Rp 0**\n  ↳ Tunai: Rp 0 | Non-Tunai: Rp 0\n• Saldo Kas Toko (Buku Besar 111): **Rp 34.557.052**\n\n🕒 **Status Shift Kasir Aktif (2):**\n• **Shift #2** — Kasir (Buka 15:50) | Kas Awal: Rp 1.000.000 | Kas Sistem: **Rp 1.000.000**\n• **Shift #1** — Owner (Buka 01:24) | Kas Awal: Rp 500.000 | Kas Sistem: **Rp 1.353.590**', '2026-12-23 19:14:03'),
(9, 3, 'owner', 'Hitung semen plester 50 m2', 'estimasi_material', '🧮 **Simulasi & Rekomendasi Kebutuhan Material Proyek**\n\n🧱 **Semen — Plesteran 1.5cm (0.25 Sak/m²) (Area 50 m² + 5% waste):**\n• Estimasi eksak: **13.13 Sak** → Rekomendasi beli: **14 Sak**\n• Referensi katalog: **Semen Tiga Roda 40kg** — Estimasi **Rp 952.000** | Stok cukup (744.97 Sak)\n\n💡 *Tips: Anda juga dapat langsung klik tombol **Kalkulator Proyek** di halaman Kasir untuk memasukkan hasil ke keranjang.*', '2026-12-23 19:14:06'),
(10, 3, 'owner', 'omzet nya gimana', 'ringkasan_penjualan_shift', '📊 **Ringkasan Operasional Hari Ini (23/12/2026)**\n• Transaksi Selesai: **0 nota**\n• Total Omzet Hari Ini: **Rp 0**\n  ↳ Tunai: Rp 0 | Non-Tunai: Rp 0\n• Saldo Kas Toko (Buku Besar 111): **Rp 34.557.052**\n\n🕒 **Status Shift Kasir Aktif (2):**\n• **Shift #2** — Kasir (Buka 15:50) | Kas Awal: Rp 1.000.000 | Kas Sistem: **Rp 1.000.000**\n• **Shift #1** — Owner (Buka 01:24) | Kas Awal: Rp 500.000 | Kas Sistem: **Rp 1.353.590**', '2026-12-23 19:17:14');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int NOT NULL,
  `room_id` int NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `sender_role` enum('customer','admin','owner','kasir') DEFAULT 'customer',
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `room_id`, `sender_name`, `sender_role`, `message`, `created_at`) VALUES
(1, 2, 'Admin BuildTrust', 'admin', 'tes', '2026-12-23 18:27:29'),
(2, 1, 'Pelanggan', 'customer', 'tes', '2026-12-23 18:27:39'),
(3, 3, 'Admin BuildTrust', 'admin', 'tes', '2026-12-23 18:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `chat_rooms`
--

CREATE TABLE `chat_rooms` (
  `id` int NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `chat_rooms`
--

INSERT INTO `chat_rooms` (`id`, `slug`, `name`, `description`, `created_at`) VALUES
(1, 'forum', 'Forum Kontraktor & Pelanggan', 'Diskusi tips bangunan & rekomendasi material', '2026-12-23 17:39:30'),
(2, 'promo', 'Info Promo & Grosir', 'Update harga grosir dan promo dari BuildTrust POS', '2026-12-23 17:39:30'),
(3, 'cs', 'Chat CS Langsung', 'Nego harga proyek & konfirmasi pengiriman dengan kasir', '2026-12-23 17:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `harga_grosir`
--

CREATE TABLE `harga_grosir` (
  `id` int NOT NULL,
  `produk_id` int NOT NULL,
  `min_qty` decimal(10,2) NOT NULL DEFAULT '1.00',
  `harga_satuan` decimal(15,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `harga_grosir`
--

INSERT INTO `harga_grosir` (`id`, `produk_id`, `min_qty`, `harga_satuan`) VALUES
(1, 13, 20.00, 65000.00),
(2, 13, 50.00, 63000.00),
(3, 14, 20.00, 77500.00),
(4, 14, 50.00, 75000.00),
(5, 15, 10.00, 120000.00),
(6, 16, 15.00, 108000.00),
(7, 16, 40.00, 104000.00),
(8, 17, 10.00, 143000.00),
(9, 18, 25.00, 54000.00),
(10, 18, 100.00, 51500.00),
(11, 19, 20.00, 134000.00),
(12, 19, 50.00, 130000.00),
(13, 20, 15.00, 94000.00),
(14, 21, 20.00, 104000.00),
(15, 21, 50.00, 100000.00),
(16, 22, 20.00, 25500.00),
(17, 23, 5.00, 162000.00),
(18, 24, 5.00, 130000.00),
(19, 24, 12.00, 125000.00),
(20, 25, 4.00, 205000.00),
(21, 26, 5.00, 178000.00),
(22, 27, 12.00, 35000.00),
(23, 28, 20.00, 27000.00),
(24, 28, 50.00, 25500.00),
(25, 29, 20.00, 46000.00),
(26, 30, 10.00, 142000.00),
(27, 31, 50.00, 3800.00),
(28, 32, 12.00, 48000.00),
(29, 33, 25.00, 35000.00),
(30, 33, 100.00, 33000.00),
(31, 34, 10.00, 225000.00),
(32, 35, 10.00, 120000.00),
(33, 35, 30.00, 115000.00),
(34, 36, 10.00, 165000.00),
(35, 37, 50.00, 17000.00),
(36, 38, 6.00, 73000.00),
(37, 39, 6.00, 58000.00),
(38, 40, 12.00, 33000.00),
(39, 41, 3.00, 525000.00),
(40, 42, 12.00, 13000.00),
(41, 42, 36.00, 11500.00),
(42, 43, 20.00, 74000.00),
(43, 43, 50.00, 71000.00),
(44, 44, 15.00, 178000.00),
(45, 44, 40.00, 170000.00),
(46, 45, 20.00, 65000.00),
(47, 45, 50.00, 62000.00),
(48, 46, 10.00, 252000.00),
(49, 46, 25.00, 240000.00),
(50, 47, 12.00, 21000.00),
(51, 47, 30.00, 19500.00),
(52, 48, 5.00, 445000.00),
(53, 48, 15.00, 425000.00),
(54, 49, 5.00, 505000.00),
(55, 50, 12.00, 26500.00),
(56, 50, 36.00, 24500.00),
(57, 51, 12.00, 36000.00),
(58, 52, 12.00, 67000.00),
(59, 53, 20.00, 139000.00),
(60, 53, 50.00, 133000.00),
(61, 54, 50.00, 39500.00),
(62, 54, 150.00, 37500.00),
(63, 55, 20.00, 70000.00),
(64, 55, 50.00, 67000.00),
(65, 56, 20.00, 65500.00),
(66, 56, 50.00, 62500.00),
(67, 57, 15.00, 64000.00),
(68, 57, 45.00, 60000.00),
(69, 58, 3.00, 2280000.00),
(70, 59, 5.00, 175000.00),
(71, 60, 12.00, 45000.00),
(72, 61, 6.00, 139000.00),
(73, 62, 5.00, 295000.00),
(74, 63, 10.00, 120000.00),
(75, 63, 30.00, 112000.00),
(76, 64, 10.00, 139000.00),
(77, 65, 15.00, 154000.00),
(78, 65, 40.00, 146000.00),
(79, 66, 10.00, 530000.00),
(80, 67, 12.00, 47000.00),
(81, 67, 30.00, 44000.00),
(82, 68, 12.00, 30000.00),
(83, 68, 36.00, 27500.00),
(84, 69, 6.00, 146000.00),
(85, 70, 5.00, 325000.00),
(86, 71, 12.00, 31000.00),
(87, 71, 24.00, 28500.00),
(88, 72, 12.00, 69000.00),
(89, 73, 5.00, 260000.00),
(90, 73, 15.00, 248000.00),
(91, 74, 6.00, 83000.00);

-- --------------------------------------------------------

--
-- Table structure for table `jurnal`
--

CREATE TABLE `jurnal` (
  `id` int NOT NULL,
  `jurnal_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` int DEFAULT NULL,
  `tanggal` date NOT NULL,
  `ref` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `akun` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `d` int NOT NULL DEFAULT '0',
  `k` int NOT NULL DEFAULT '0',
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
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
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `waktu_buka` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_tutup` timestamp NULL DEFAULT NULL,
  `kas_awal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `kas_akhir_sistem` decimal(15,2) NOT NULL DEFAULT '0.00',
  `kas_akhir_fisik` decimal(15,2) DEFAULT NULL,
  `selisih` decimal(15,2) DEFAULT NULL,
  `status` enum('buka','tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buka'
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
  `id` int NOT NULL,
  `transaction_id` int NOT NULL,
  `no_surat_jalan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `penerima` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supir_kendaraan` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_tujuan` text COLLATE utf8mb4_unicode_ci,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `user_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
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
  `id` int NOT NULL,
  `pengiriman_id` int NOT NULL,
  `transaction_item_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty_kirim` decimal(10,2) NOT NULL DEFAULT '0.00',
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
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
  `id` int NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merk` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `harga` int NOT NULL,
  `harga_modal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `harga_eceran` decimal(15,2) DEFAULT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` decimal(10,2) NOT NULL DEFAULT '0.00',
  `min_stok` decimal(10,2) NOT NULL DEFAULT '0.00',
  `konversi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pilihan_warna` text COLLATE utf8mb4_unicode_ci,
  `barcode_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`, `barcode_number`, `created_at`, `updated_at`, `gambar`) VALUES
(1, 'Semen Tiga Roda 40kg', NULL, 'Tiga Roda', 'Semen', 0.00, 68000, 51000.00, 5000.00, 'Sak', 744.97, 40.00, '1 Sak = 40 Kg', NULL, NULL, '2026-06-24 04:47:19', '2026-12-23 21:24:46', 'uploads/products/prod_1.jpg'),
(2, 'Pipa PVC Wavin AW 3\"', NULL, 'Wavin', 'Pipa', 0.00, 125000, 93750.00, NULL, 'Batang', 123.75, 10.00, '1 Batang = 4 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-23 21:24:46', 'uploads/products/prod_2.jpg'),
(3, 'Besi Beton 10mm SNI', NULL, 'KS', 'Besi', 0.00, 85000, 63750.00, 10000.00, 'Batang', 799.75, 15.00, '1 Batang = 12 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-23 21:10:41', 'uploads/products/prod_3.jpg'),
(4, 'Cat Tembok Dulux Weather Shield 2.5L', NULL, 'Dulux', 'Cat', 0.00, 245000, 183750.00, NULL, 'Pail', 85.60, 5.00, '1 Pail = 2.5 Liter', 'Putih Salju:#F8FAFC,Krem Gading:#FEF3C7,Abu Semen:#94A3B8,Biru Tropis:#0284C7,Hijau Sage:#84CC16', NULL, '2026-06-24 04:47:19', '2026-12-23 21:24:46', 'uploads/products/prod_4.jpg'),
(5, 'Papan Kayu Meranti 2x20x400', NULL, 'Lokal', 'Kayu', 0.00, 45000, 33750.00, 13000.00, 'Lembar', 137.75, 30.00, '1 Lembar = 4 Meter', NULL, NULL, '2026-06-24 04:47:19', '2026-12-23 21:45:07', 'uploads/products/prod_5.jpg'),
(6, 'Paku Beton 5 cm', '8991234567891', 'Krisbow', 'Besi ', 20000.00, 50000, 37500.00, 4500.00, 'Kg', 377.99, 32.00, '1 Kg = 1000 Gram', NULL, NULL, '2026-08-25 08:22:16', '2026-12-23 21:10:41', 'uploads/products/8991234567891.jpg'),
(7, 'Cat Kayu & Besi Avian 1L', '8991002001', 'Avian', 'Cat', 0.00, 72000, 54000.00, NULL, 'Kaleng', 18.00, 6.00, '1 Kaleng = 1 Liter', 'Hitam Kilap:#111827,Putih:#FFFFFF,Coklat Jati:#78350F,Merah Bata:#B91C1C,Kuning Emas:#EAB308', NULL, '2026-12-01 16:22:36', '2026-12-23 21:24:46', 'uploads/products/8991002001.jpg'),
(8, 'Palu Kambing Gagang Fiber 16oz', '8991003001', 'Tekiro', 'Alat Bangunan', 0.00, 65000, 48750.00, NULL, 'Pcs', 20.00, 5.00, 'Ukuran 16 oz / Anti Slip', NULL, NULL, '2026-12-01 16:22:36', '2026-12-23 21:45:07', 'uploads/products/8991003001.jpg'),
(9, 'Meteran Tukang Karet 5 Meter', '8991003002', 'ATS', 'Alat Bangunan', 0.00, 25000, 18750.00, NULL, 'Pcs', 29.00, 10.00, 'Panjang 5M x Lebar 19mm', NULL, NULL, '2026-12-01 16:22:36', '2026-12-23 21:45:07', 'uploads/products/8991003002.jpg'),
(10, 'Cetok Semen Lancip Baja', '8991003003', 'Camel', 'Alat Bangunan', 0.00, 22000, 16500.00, NULL, 'Pcs', 24.00, 8.00, 'Plat Baja 1.2mm Gagang Kayu', NULL, NULL, '2026-12-01 16:22:36', '2026-12-23 21:45:07', 'uploads/products/8991003003.jpg'),
(11, 'Kuas Cat Tembok 3 Inch', '8991003004', 'Eterna', 'Alat Bangunan', 0.00, 15000, 11250.00, NULL, 'Pcs', 31.00, 12.00, 'Lebar Bulu 3 Inch (7.5 cm)', NULL, NULL, '2026-12-01 16:22:36', '2026-12-23 21:45:07', 'uploads/products/8991003004.jpg'),
(12, 'Sekop Pasir Gagang Besi', '8991003005', 'Cap Mata', 'Alat Bangunan', 0.00, 85000, 63750.00, NULL, 'Pcs', 14.00, 5.00, 'Ujung Persegi / Heavy Duty', NULL, NULL, '2026-12-01 16:22:36', '2026-12-23 21:45:07', 'uploads/products/8991003005.jpg'),
(13, 'Semen Gresik PCC 40kg', '8992001001', 'Semen Gresik', 'Semen', 52000.00, 67000, 52000.00, 2000.00, 'Sak', 120.00, 25.00, '1 Sak = 40 Kg', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992001001.jpg'),
(14, 'Semen Padang PCC 50kg', '8992001002', 'Semen Padang', 'Semen', 63000.00, 80000, 63000.00, 2000.00, 'Sak', 95.00, 20.00, '1 Sak = 50 Kg', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992001002.jpg'),
(15, 'Semen Putih Tiga Roda 40kg', '8992001003', 'Tiga Roda', 'Semen', 98000.00, 125000, 98000.00, 4000.00, 'Sak', 45.00, 10.00, '1 Sak = 40 Kg', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992001003.jpg'),
(16, 'Semen Mortar MU-380 Perekat Bata Ringan 40kg', '8992001004', 'Mortar Utama', 'Semen', 88000.00, 112000, 88000.00, NULL, 'Sak', 60.00, 15.00, '1 Sak = 40 Kg', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992001004.jpg'),
(17, 'Semen Mortar MU-200 Acian Plester 40kg', '8992001005', 'Mortar Utama', 'Semen', 118000.00, 148000, 118000.00, NULL, 'Sak', 40.00, 10.00, '1 Sak = 40 Kg', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992001005.jpg'),
(18, 'Besi Beton Polos 8mm SNI', '8992002001', 'Krakatau Steel', 'Besi', 44000.00, 56000, 44000.00, 5500.00, 'Batang', 160.00, 30.00, '1 Batang = 12 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:10:41', 'uploads/products/8992002001.jpg'),
(19, 'Besi Beton Ulir 13mm SNI', '8992002002', 'Krakatau Steel', 'Besi', 112000.00, 138000, 112000.00, 13000.00, 'Batang', 90.00, 20.00, '1 Batang = 12 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:10:41', 'uploads/products/8992002002.jpg'),
(20, 'Besi Hollow Galvanis 4x4 1.2mm', '8992002003', 'Spindo', 'Besi', 78000.00, 98000, 78000.00, 18000.00, 'Batang', 75.00, 15.00, '1 Batang = 6 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:10:41', 'uploads/products/8992002003.jpg'),
(21, 'Baja Ringan Kanal C75 0.75mm', '8992002004', 'Taso', 'Besi', 86000.00, 108000, 86000.00, NULL, 'Batang', 110.00, 25.00, '1 Batang = 6 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:10:41', 'uploads/products/8992002004.jpg'),
(22, 'Kawat Bendrat Ikat Besi Beton', '8992002005', 'Lokal SNI', 'Besi', 21000.00, 28000, 21000.00, NULL, 'Kg', 85.50, 15.00, '1 Kg = 1000 Gram', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:10:41', 'uploads/products/8992002005.jpg'),
(23, 'Cat Tembok Nippon Vinilex 5kg', '8992003001', 'Nippon Paint', 'Cat', 132000.00, 168000, 132000.00, NULL, 'Galon', 42.00, 10.00, '1 Galon = 5 Kg', 'Putih Bersih:#FFFFFF,Krem Mutiara:#FEF3C7,Abu Muda:#CBD5E1,Biru Langit:#38BDF8,Hijau Pastel:#86EFAC', NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992003001.jpg'),
(24, 'Cat Tembok Avitex Interior 5kg', '8992003002', 'Avian Brands', 'Cat', 105000.00, 135000, 105000.00, NULL, 'Galon', 55.00, 12.00, '1 Galon = 5 Kg', 'Super White:#FFFFFF,Ivory:#FFFBEB,Silver Grey:#94A3B8,Peach:#FDBA74,Mint:#6EE7B7', NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992003002.jpg'),
(25, 'Cat Pelapis Anti Bocor No Drop 4kg', '8992003003', 'Avian Brands', 'Cat', 168000.00, 215000, 168000.00, NULL, 'Galon', 36.00, 8.00, '1 Galon = 4 Kg', 'Abu-Abu:#64748B,Putih:#FFFFFF,Transparan:#E2E8F0,Biru Cerah:#0EA5E9,Terracotta:#C2410C', NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992003003.jpg'),
(26, 'Cat Dasar Alkali Sealer Dulux 2.5L', '8992003004', 'Dulux', 'Cat', 145000.00, 185000, 145000.00, NULL, 'Galon', 28.00, 6.00, '1 Galon = 2.5 Liter', 'Putih Dasar:#F8FAFC', NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992003004.jpg'),
(27, 'Thinner A Special Impala 1 Liter', '8992003005', 'Impala', 'Cat', 29000.00, 38000, 29000.00, NULL, 'Kaleng', 64.00, 12.00, '1 Kaleng = 1 Liter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992003005.jpg'),
(28, 'Pipa PVC Rucika AW 1/2 Inch', '8992004001', 'Rucika', 'Pipa', 22000.00, 29000, 22000.00, 8000.00, 'Batang', 140.00, 25.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:46', 'uploads/products/8992004001.jpg'),
(29, 'Pipa PVC Rucika AW 1 Inch', '8992004002', 'Rucika', 'Pipa', 38000.00, 49000, 38000.00, 13500.00, 'Batang', 115.00, 20.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:47', 'uploads/products/8992004002.jpg'),
(30, 'Pipa PVC Wavin D 4 Inch', '8992004003', 'Wavin', 'Pipa', 118000.00, 148000, 118000.00, 39000.00, 'Batang', 52.00, 10.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:47', 'uploads/products/8992004003.jpg'),
(31, 'Keni / Elbow PVC Rucika AW 1/2 Inch', '8992004004', 'Rucika', 'Pipa', 2800.00, 4500, 2800.00, NULL, 'Pcs', 250.00, 50.00, '1 Pcs = 1 Unit', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:47', 'uploads/products/8992004004.jpg'),
(32, 'Lem Pipa PVC Isarplas Kaleng 400gr', '8992004005', 'Isarplas', 'Pipa', 39000.00, 52000, 39000.00, NULL, 'Kaleng', 48.00, 10.00, '1 Kaleng = 400 Gram', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:24:47', 'uploads/products/8992004005.jpg'),
(33, 'Kayu Kaso Meranti 4x6x400 cm', '8992005001', 'Lokal Grade A', 'Kayu', 28000.00, 37000, 28000.00, 10000.00, 'Batang', 180.00, 35.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992005001.jpg'),
(34, 'Kayu Balok Kamper 6x12x400 cm', '8992005002', 'Kamper Samarinda', 'Kayu', 185000.00, 235000, 185000.00, 62000.00, 'Batang', 40.00, 8.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992005002.jpg'),
(35, 'Triplek Plywood Meranti 9mm (122x244)', '8992005003', 'Tunas', 'Kayu', 98000.00, 125000, 98000.00, NULL, 'Lembar', 68.00, 15.00, '1 Lembar = 2.97 m2', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992005003.jpg'),
(36, 'Triplek Plywood Phenolic 12mm (122x244)', '8992005004', 'Tunas', 'Kayu', 138000.00, 172000, 138000.00, NULL, 'Lembar', 50.00, 10.00, '1 Lembar = 2.97 m2', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992005004.jpg'),
(37, 'Kayu Reng Borneo 2x3x400 cm', '8992005005', 'Borneo', 'Kayu', 13500.00, 18500, 13500.00, 5000.00, 'Batang', 220.00, 40.00, '1 Batang = 4 Meter', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992005005.jpg'),
(38, 'Gergaji Kayu Tangan 18 Inch', '8992006001', 'Tekiro', 'Alat Bangunan', 58000.00, 78000, 58000.00, NULL, 'Pcs', 28.00, 6.00, 'Panjang Bilah 18 Inch', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992006001.jpg'),
(39, 'Waterpass Aluminium Magnet 60 cm', '8992006002', 'ATS', 'Alat Bangunan', 46000.00, 62000, 46000.00, NULL, 'Pcs', 24.00, 5.00, 'Panjang 60 cm / 3 Tabung', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992006002.jpg'),
(40, 'Kuas Roll Cat Tembok 9 Inch + Gagang', '8992006003', 'Ace Oldfields', 'Alat Bangunan', 26000.00, 36000, 26000.00, NULL, 'Set', 45.00, 10.00, '1 Set = Gagang + Bulu 9 Inch', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992006003.jpg'),
(41, 'Gerobak Sorong Pasir Artco Original', '8992006004', 'Artco', 'Alat Bangunan', 445000.00, 545000, 445000.00, NULL, 'Unit', 12.00, 3.00, 'Bak Baja + Roda Angin', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992006004.jpg'),
(42, 'Sarung Tangan Kerja Karet Proyek', '8992006005', 'Krisbow', 'Alat Bangunan', 9500.00, 15000, 9500.00, NULL, 'Pasang', 95.00, 20.00, '1 Pasang = 2 Pcs', NULL, NULL, '2026-12-23 19:47:05', '2026-12-23 21:45:07', 'uploads/products/8992006005.jpg'),
(43, 'Keramik Lantai Roman 40x40 Matte', '8992007001', 'Roman', 'Keramik & Lantai', 62000.00, 78000, 62000.00, 14000.00, 'Dus', 120.00, 25.00, '1 Dus = 6 Keping (0.96 m2)', 'Putih Tulang:#F8FAFC,Abu Beton:#94A3B8,Krem Pasir:#FDE68A', NULL, '2026-12-23 19:59:54', '2026-12-23 21:45:07', 'uploads/products/8992007001.jpg'),
(44, 'Granit Lantai Niro 60x60 Polished', '8992007002', 'Niro Granite', 'Keramik & Lantai', 148000.00, 185000, 148000.00, 49000.00, 'Dus', 85.00, 15.00, '1 Dus = 4 Keping (1.44 m2)', 'Carrara White:#FFFFFF,Ivory Marble:#FEF3C7,Dark Grey:#475569', NULL, '2026-12-23 19:59:54', '2026-12-23 21:45:07', 'uploads/products/8992007002.jpg'),
(45, 'Keramik Dinding Kamar Mandi Mulia 25x40', '8992007003', 'Mulia Ceramics', 'Keramik & Lantai', 54000.00, 68000, 54000.00, 7500.00, 'Dus', 110.00, 20.00, '1 Dus = 10 Keping (1.00 m2)', 'Putih Glossy:#FFFFFF,Biru Laut:#38BDF8,Abu Motif:#CBD5E1', NULL, '2026-12-23 19:59:54', '2026-12-23 21:45:07', 'uploads/products/8992007003.jpg'),
(46, 'Lantai Vinyl SPC Motif Kayu 4mm', '8992007004', 'Taco', 'Keramik & Lantai', 215000.00, 265000, 215000.00, NULL, 'Dus', 48.00, 10.00, '1 Dus = 10 Plank (2.23 m2)', 'Natural Oak:#D97706,Walnut Brown:#78350F,Ash Grey:#94A3B8', NULL, '2026-12-23 19:59:54', '2026-12-23 21:45:07', 'uploads/products/8992007004.jpg'),
(47, 'Nat Keramik Anti Jamur AM 50 1kg', '8992007005', 'AM Mortar', 'Keramik & Lantai', 16500.00, 23000, 16500.00, NULL, 'Pcs', 95.00, 20.00, '1 Bungkus = 1 Kg', 'Putih:#FFFFFF,Abu Muda:#94A3B8,Krem:#FDE68A,Hitam:#1E293B', NULL, '2026-12-23 19:59:54', '2026-12-23 21:45:07', 'uploads/products/8992007005.jpg'),
(48, 'Kabel Listrik NYM 2x1.5mm Eterna (50m)', '8992008001', 'Eterna', 'Kelistrikan', 385000.00, 465000, 385000.00, 10500.00, 'Roll', 32.00, 8.00, '1 Roll = 50 Meter', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992008001.jpg'),
(49, 'Kabel Listrik NYA 1x2.5mm Supreme (100m)', '8992008002', 'Supreme', 'Kelistrikan', 435000.00, 525000, 435000.00, 6000.00, 'Roll', 28.00, 6.00, '1 Roll = 100 Meter', 'Merah:#DC2626,Biru:#2563EB,Hitam:#111827,Kuning Hijau:#84CC16', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992008002.jpg'),
(50, 'Saklar Seri Ganda Inbow Broco Galleo', '8992008003', 'Broco', 'Kelistrikan', 21000.00, 29000, 21000.00, NULL, 'Pcs', 120.00, 25.00, '1 Pcs = 1 Unit Inbow', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992008003.jpg'),
(51, 'Stop Kontak Arde Inbow Schneider Vivace', '8992008004', 'Schneider', 'Kelistrikan', 29000.00, 39000, 29000.00, NULL, 'Pcs', 90.00, 20.00, '1 Pcs = 1 Unit 16A', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992008004.jpg'),
(52, 'MCB 1 Phase 10A Schneider Domae', '8992008005', 'Schneider', 'Kelistrikan', 56000.00, 72000, 56000.00, NULL, 'Pcs', 65.00, 15.00, '1 Pcs = 1 Kutub 10A', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992008005.jpg'),
(53, 'Atap Spandek Galvalum 0.30mm (3 Meter)', '8992009001', 'BlueScope', 'Atap & Plafon', 118000.00, 145000, 118000.00, NULL, 'Lembar', 140.00, 30.00, '1 Lembar = 3m x 0.75m (2.25 m2)', 'Silver Galvalum:#CBD5E1,Merah Marun:#991B1B,Hitam Doff:#1E293B,Hijau Tua:#166534', NULL, '2026-12-23 19:59:54', '2026-12-23 21:10:41', 'uploads/products/8992009001.jpg'),
(54, 'Genteng Metal Berpasir 2x4 Daun', '8992009002', 'Sakura Roof', 'Atap & Plafon', 32000.00, 42000, 32000.00, NULL, 'Lembar', 260.00, 50.00, '1 Lembar = 80cm x 77cm', 'Hitam Pasir:#1F2937,Merah Merapi:#B91C1C,Coklat Kopi:#78350F', NULL, '2026-12-23 19:59:54', '2026-12-23 21:10:41', 'uploads/products/8992009002.jpg'),
(55, 'Papan Gypsum Jayaboard 9mm (120x240)', '8992009003', 'Jayaboard', 'Atap & Plafon', 58000.00, 74000, 58000.00, NULL, 'Lembar', 115.00, 25.00, '1 Lembar = 2.88 m2', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:10:41', 'uploads/products/8992009003.jpg'),
(56, 'Papan GRC Board 4mm (120x240)', '8992009004', 'GRC Board', 'Atap & Plafon', 54000.00, 69000, 54000.00, NULL, 'Lembar', 95.00, 20.00, '1 Lembar = 2.88 m2', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:10:41', 'uploads/products/8992009004.jpg'),
(57, 'Plafon PVC Shunda Motif Kayu (4 Meter)', '8992009005', 'Shunda Plafon', 'Atap & Plafon', 52000.00, 68000, 52000.00, 18000.00, 'Lembar', 160.00, 30.00, '1 Lembar = 4m x 20cm (0.8 m2)', 'Putih Glossy:#FFFFFF,Jati Muda:#D97706,Walnut:#78350F', NULL, '2026-12-23 19:59:54', '2026-12-23 21:10:41', 'uploads/products/8992009005.jpg'),
(58, 'Kloset Duduk Monoblok Toto CW421J', '8992010001', 'Toto', 'Pintu & Sanitasi', 1950000.00, 2380000, 1950000.00, NULL, 'Unit', 10.00, 2.00, '1 Unit = Lengkap Tangki & Tutup', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992010001.jpg'),
(59, 'Kloset Jongkok Keramik Ina C-2', '8992010002', 'Ina', 'Pintu & Sanitasi', 142000.00, 185000, 142000.00, NULL, 'Unit', 24.00, 5.00, '1 Unit = Keramik Porselen', 'Putih:#FFFFFF,Ivory:#FEF3C7,Biru Muda:#BAE6FD', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992010002.jpg'),
(60, 'Kran Air Tembok Stainless 1/2 Inch', '8992010003', 'Onda', 'Pintu & Sanitasi', 36000.00, 49000, 36000.00, NULL, 'Pcs', 75.00, 15.00, '1 Pcs = Drat 1/2 Inch SUS304', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992010003.jpg'),
(61, 'Handle & Kunci Pintu Set Stainless', '8992010004', 'Bellucci', 'Pintu & Sanitasi', 112000.00, 148000, 112000.00, NULL, 'Set', 38.00, 8.00, '1 Set = Handle + Body + Silinder', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992010004.jpg'),
(62, 'Pintu Kamar Mandi PVC Tebal + Kusen', '8992010005', 'Platinum', 'Pintu & Sanitasi', 245000.00, 315000, 245000.00, NULL, 'Unit', 18.00, 4.00, '1 Unit = 70cm x 195cm Lengkap', 'Putih:#FFFFFF,Abu Muda:#CBD5E1,Coklat Urat Kayu:#92400E', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992010005.jpg'),
(63, 'Kaca Polos Bening Asahimas 5mm', '8992011001', 'Asahimas', 'Kaca & Aluminium', 95000.00, 128000, 95000.00, NULL, 'm2', 65.00, 15.00, '1 m2 = Potong Sesuai Ukuran', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992011001.jpg'),
(64, 'Kaca Riben Hitam (Dark Grey) 5mm', '8992011002', 'Mulia Glass', 'Kaca & Aluminium', 112000.00, 148000, 112000.00, NULL, 'm2', 45.00, 10.00, '1 m2 = Potong Sesuai Ukuran', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:15', 'uploads/products/8992011002.jpg'),
(65, 'Kusen Aluminium Profil 3 Inch (6 Meter)', '8992011003', 'Alexindo', 'Kaca & Aluminium', 125000.00, 162000, 125000.00, 30000.00, 'Batang', 70.00, 15.00, '1 Batang = 6 Meter', 'Silver Anodize:#CBD5E1,Coklat Tua:#451A03,Hitam Powder:#111827,Putih:#FFFFFF', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992011003.jpg'),
(66, 'Aluminium Composite Panel (ACP) 4mm', '8992011004', 'Seven', 'Kaca & Aluminium', 445000.00, 555000, 445000.00, NULL, 'Lembar', 26.00, 5.00, '1 Lembar = 122cm x 244cm (2.97 m2)', 'Silver Metallic:#94A3B8,Putih Gloss:#FFFFFF,Hitam Doff:#1E293B,Abu Charcoal:#334155', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992011004.jpg'),
(67, 'Helm Proyek Safety SNI + Inner Fastrack', '8992012001', 'MSA Lokal', 'Safety & K3', 36000.00, 52000, 36000.00, NULL, 'Pcs', 60.00, 12.00, '1 Pcs = Lengkap Tali Dagu', 'Kuning:#EAB308,Putih:#FFFFFF,Merah:#DC2626,Biru:#2563EB,Hijau:#16A34A', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992012001.jpg'),
(68, 'Rompi Proyek Safety Scotlight Jaring', '8992012002', 'Gosave', 'Safety & K3', 22000.00, 34000, 22000.00, NULL, 'Pcs', 80.00, 15.00, '1 Pcs = All Size Reflektif', 'Hijau Stabilo:#84CC16,Oranye Safety:#F97316', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992012002.jpg'),
(69, 'Sepatu Boot Proyek Karet Ujung Baja', '8992012003', 'AP Boots', 'Safety & K3', 118000.00, 155000, 118000.00, NULL, 'Pasang', 35.00, 8.00, '1 Pasang = Steel Toe Cap', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992012003.jpg'),
(70, 'Full Body Harness Double Hook Proyek', '8992012004', 'Krisbow', 'Safety & K3', 265000.00, 345000, 265000.00, NULL, 'Set', 16.00, 4.00, '1 Set = Harness + Double Lanyard', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992012004.jpg'),
(71, 'Silicone Sealant Kaca Netral 300ml', '8992013001', 'Dextone', 'Perekat & Chemical', 24000.00, 34000, 24000.00, NULL, 'Tube', 96.00, 20.00, '1 Tube = 300 ml Cartridge', 'Bening:#E2E8F0,Putih:#FFFFFF,Hitam:#111827,Abu-Abu:#64748B', NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992013001.jpg'),
(72, 'Lem Kuning Serbaguna Aica Aibon 1kg', '8992013002', 'Aica Aibon', 'Perekat & Chemical', 56000.00, 74000, 56000.00, NULL, 'Kaleng', 44.00, 10.00, '1 Kaleng = 1 Kg', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992013002.jpg'),
(73, 'Waterproofing Semen 2 Komponen SikaTop 107', '8992013003', 'Sika', 'Perekat & Chemical', 215000.00, 275000, 215000.00, NULL, 'Set', 30.00, 6.00, '1 Set = 20 Kg Bubuk + 5 Kg Cairan', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992013003.jpg'),
(74, 'Lem Epoxy Resin + Hardener 2 Komponen', '8992013004', 'Avian', 'Perekat & Chemical', 68000.00, 89000, 68000.00, NULL, 'Set', 40.00, 8.00, '1 Set = 800gr Resin + 800gr Hardener', NULL, NULL, '2026-12-23 19:59:54', '2026-12-23 21:59:16', 'uploads/products/8992013004.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int NOT NULL,
  `po_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Pending','Received','Cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  `total` decimal(15,2) DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` int NOT NULL,
  `purchase_order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty` int NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int NOT NULL,
  `kode_supplier` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_supplier` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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
  `id` int NOT NULL,
  `shift_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `nota_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_pengiriman` text COLLATE utf8mb4_unicode_ci,
  `metode_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` int NOT NULL,
  `diskon_nota` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax` int NOT NULL,
  `total` int NOT NULL,
  `bayar` int NOT NULL,
  `kembalian` int NOT NULL,
  `status_transaksi` enum('selesai','void','retur') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `status_pengiriman` enum('selesai','sebagian','titip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `catatan_void` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payment_status` enum('unpaid','pending','paid','expired','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `midtrans_transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_order` enum('offline_pos','online_customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline_pos',
  `status_pesanan` enum('menunggu_konfirmasi','diproses','siap_diambil','dikirim','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `nama_pembeli` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp_pembeli` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_kirim` text COLLATE utf8mb4_unicode_ci,
  `metode_pengambilan` enum('ambil_toko','kirim_alamat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ambil_toko',
  `catatan_pembeli` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `shift_id`, `user_id`, `nota_no`, `pelanggan`, `alamat_pengiriman`, `metode_pembayaran`, `subtotal`, `diskon_nota`, `tax`, `total`, `bayar`, `kembalian`, `status_transaksi`, `status_pengiriman`, `catatan_void`, `created_at`, `payment_status`, `snap_token`, `midtrans_transaction_id`, `jenis_order`, `status_pesanan`, `nama_pembeli`, `no_hp_pembeli`, `no_hp`, `alamat_kirim`, `metode_pengambilan`, `catatan_pembeli`) VALUES
(1, NULL, NULL, 'TX-891462', 'Pelanggan Umum', NULL, 'Tunai', 346000, 0.00, 38060, 384060, 384060, 0, 'selesai', 'selesai', NULL, '2026-06-25 15:07:33', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(2, NULL, NULL, 'TX-613855', 'Pelanggan Umum', NULL, 'Tunai', 193000, 0.00, 21230, 214230, 250000, 35770, 'selesai', 'selesai', NULL, '2026-06-30 12:19:09', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(3, NULL, NULL, 'TX-804733', 'Pelanggan Umum', NULL, 'Tunai', 715000, 0.00, 78650, 793650, 1000000, 206350, 'selesai', 'selesai', NULL, '2026-07-12 16:44:29', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(4, NULL, NULL, 'TX-360407', 'Pelanggan Umum', NULL, 'Tunai', 510000, 0.00, 56100, 566100, 600000, 33900, 'selesai', 'selesai', NULL, '2026-07-17 09:15:23', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(5, NULL, NULL, 'TX-132969', 'mikaela', NULL, 'Transfer Bank', 735000, 0.00, 80850, 815850, 1000000, 0, 'selesai', 'selesai', NULL, '2026-07-17 09:27:04', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(6, NULL, NULL, 'TX-395093', 'dila', NULL, 'Tunai', 31250, 0.00, 3438, 34688, 50000, 15312, 'selesai', 'selesai', NULL, '2026-09-08 19:54:32', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(7, NULL, NULL, 'TX-686442', 'dilla', NULL, 'Tunai', 31250, 0.00, 3438, 34688, 50000, 15312, 'selesai', 'selesai', NULL, '2026-09-08 20:23:59', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(8, NULL, NULL, 'TX-870976', 'gege', NULL, 'Tunai', 250, 0.00, 28, 278, 5000, 4722, 'selesai', 'selesai', NULL, '2026-09-08 20:40:23', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(9, NULL, NULL, 'TX-226364', 'zeus', NULL, 'Tunai', 200, 0.00, 22, 222, 1000, 778, 'selesai', 'selesai', NULL, '2026-09-09 15:33:19', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(10, NULL, NULL, 'TX-312705', 'percy', NULL, 'Tunai', 154250, 0.00, 16968, 171218, 180000, 8782, 'selesai', 'selesai', NULL, '2026-09-09 15:51:11', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(11, NULL, NULL, 'TX-519785', 'janur', NULL, 'Tunai', 143000, 0.00, 15730, 158730, 160000, 1270, 'selesai', 'selesai', NULL, '2026-09-09 18:06:45', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(12, NULL, NULL, 'TX-744726', 'ipul', NULL, 'Tunai', 211000, 0.00, 23210, 234210, 250000, 15790, 'selesai', 'selesai', NULL, '2026-09-10 21:16:53', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(21, NULL, NULL, 'TX-284862', 'ryen', NULL, 'Tunai', 260000, 0.00, 28600, 288600, 300000, 11400, 'selesai', 'selesai', NULL, '2026-12-01 17:25:50', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(22, NULL, NULL, 'TX-156658', 'hades', NULL, 'Tunai', 6250, 0.00, 688, 6938, 7000, 62, 'selesai', 'selesai', NULL, '2026-12-11 18:00:16', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(23, 1, 3, 'TX-536073', 'yudis', 'sariasih blok 03', 'Tunai', 225000, 0.00, 24750, 249750, 250000, 250, 'selesai', 'sebagian', NULL, '2026-12-15 00:37:55', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(24, 1, 3, 'TX-954312', 'vidia', 'sarimanah 21', 'Tunai', 544000, 0.00, 59840, 603840, 610000, 6160, 'selesai', 'selesai', NULL, '2026-12-15 07:56:43', 'paid', NULL, NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(25, NULL, NULL, 'ORD-261222-3172', 'pak yudis', NULL, 'QRIS Midtrans', 220000, 0.00, 24200, 244200, 0, 0, 'void', 'titip', 'Pembayaran QRIS Midtrans expire', '2026-12-22 18:43:32', 'expired', 'd51a42ff-6f7f-4bf1-a72b-9586cd4b0bde', 'e5728c15-af45-4d8e-b0dd-2b5aec82d716', 'online_customer', 'dibatalkan', 'pak yudis', '08612345678', '08612345678', NULL, 'ambil_toko', NULL),
(26, 1, 3, 'TX-467674', 'bima', NULL, 'QRIS Midtrans', 313000, 0.00, 34430, 347430, 0, 0, 'selesai', 'selesai', NULL, '2026-12-23 14:17:54', 'pending', '7ed97e83-2e13-43b5-8264-fe5d97bd383f', '85a923f8-8273-4d3e-a90a-fc80a4078176', 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(27, 1, 3, 'TX-504298', 'mikaela', NULL, 'QRIS Midtrans', 22000, 0.00, 2420, 24420, 0, 0, 'selesai', 'selesai', NULL, '2026-12-23 14:21:42', 'pending', '4c74b876-f1c7-4aba-84bb-9e03595f1f9d', NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(28, 1, 3, 'TX-213063', 'ahmad', NULL, 'QRIS Midtrans', 25000, 0.00, 2750, 27750, 0, 0, 'selesai', 'selesai', NULL, '2026-12-23 14:23:29', 'pending', '760f317f-1d73-4dc7-9958-b9cebd6e1d3f', NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL),
(29, 1, 3, 'TX-513752', 'akmal', NULL, 'QRIS Midtrans', 68000, 0.00, 7480, 75480, 0, 0, 'selesai', 'selesai', NULL, '2026-12-23 14:31:19', 'pending', '759c9c55-8a47-4c60-ac71-3453a849a749', NULL, 'offline_pos', 'selesai', NULL, NULL, NULL, NULL, 'ambil_toko', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int NOT NULL,
  `transaction_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qty_diambil` decimal(10,2) NOT NULL DEFAULT '0.00',
  `harga` int NOT NULL,
  `diskon_item` decimal(15,2) NOT NULL DEFAULT '0.00',
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan_varian` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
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
(43, 24, 1, 8.00, 8.00, 68000, 0.00, 'Sak', NULL),
(44, 25, 9, 1.00, 0.00, 25000, 0.00, 'Pcs', NULL),
(45, 25, 8, 1.00, 0.00, 65000, 0.00, 'Pcs', NULL),
(46, 25, 5, 1.00, 0.00, 45000, 0.00, 'Lembar', NULL),
(47, 25, 3, 1.00, 0.00, 85000, 0.00, 'Batang', NULL),
(48, 26, 1, 1.00, 1.00, 68000, 0.00, 'Sak', NULL),
(49, 26, 4, 1.00, 1.00, 245000, 0.00, 'Pail', 'Putih Salju'),
(50, 27, 10, 1.00, 1.00, 22000, 0.00, 'Pcs', NULL),
(51, 28, 9, 1.00, 1.00, 25000, 0.00, 'Pcs', NULL),
(52, 29, 1, 1.00, 1.00, 68000, 0.00, 'Sak', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir','owner') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$12$y5GwkY6LI2hMAHhecaJ8HuZBBdZoB9MgOhC7oFyw9WdIBLZKwYU5W', 'Admin', 'admin', '2026-06-24 04:55:13'),
(2, 'kasir', '$2y$12$5vJ48XJIPjJ2ej03hDtXKe2qS5uoNkE0eIeU5meoMAISzFhFtNIEC', 'Kasir', 'kasir', '2026-06-24 04:55:13'),
(3, 'owner', '$2y$12$8GYJsHz1c0KWCI0Gz6STvek2y.Z6hg1NXP9Y4g2EOp.5n.uo7vb8K', 'Owner', 'owner', '2026-06-24 04:55:13');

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
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `chat_rooms`
--
ALTER TABLE `chat_rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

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
  ADD KEY `user_id` (`user_id`);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT for table `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chat_rooms`
--
ALTER TABLE `chat_rooms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `harga_grosir`
--
ALTER TABLE `harga_grosir`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `jurnal`
--
ALTER TABLE `jurnal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `kasir_shifts`
--
ALTER TABLE `kasir_shifts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pengiriman_titipan`
--
ALTER TABLE `pengiriman_titipan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengiriman_titipan_items`
--
ALTER TABLE `pengiriman_titipan_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  ADD CONSTRAINT `chatbot_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `chat_rooms` (`id`) ON DELETE CASCADE;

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
