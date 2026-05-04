-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 04 Bulan Mei 2026 pada 17.56
-- Versi server: 10.11.16-MariaDB-cll-lve
-- Versi PHP: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cibunarh_iot_checker`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `checklist_log`
--

CREATE TABLE `checklist_log` (
  `id` int(11) NOT NULL,
  `komponen_id` int(11) NOT NULL,
  `status` enum('OK','RUSAK','PERLU_PERIKSA') NOT NULL DEFAULT 'PERLU_PERIKSA',
  `catatan` text DEFAULT NULL,
  `dicek_oleh` varchar(100) DEFAULT 'Admin',
  `dicek_pada` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `checklist_log`
--

INSERT INTO `checklist_log` (`id`, `komponen_id`, `status`, `catatan`, `dicek_oleh`, `dicek_pada`) VALUES
(1, 1, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(2, 2, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(3, 3, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(4, 4, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(5, 5, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(6, 6, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:49:08'),
(7, 7, 'OK', 'Servo bergerak normal 0-180 derajat', 'Admin', '2026-05-04 01:49:08'),
(8, 8, 'OK', 'Servo bergerak normal 0-180 derajat', 'Admin', '2026-05-04 01:49:08'),
(9, 9, 'OK', 'LCD menyala dan menampilkan karakter', 'Admin', '2026-05-04 01:49:08'),
(10, 10, 'OK', 'LCD menyala dan menampilkan karakter', 'Admin', '2026-05-04 01:49:08'),
(11, 1, 'PERLU_PERIKSA', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(12, 2, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(13, 3, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(14, 4, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(15, 5, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(16, 6, 'OK', 'Sensor terpasang dan berfungsi normal', 'Admin', '2026-05-04 01:50:26'),
(17, 7, 'OK', 'Servo bergerak normal 0-180 derajat', 'Admin', '2026-05-04 01:50:26'),
(18, 8, 'OK', 'Servo bergerak normal 0-180 derajat', 'Admin', '2026-05-04 01:50:26'),
(19, 9, 'OK', 'LCD menyala dan menampilkan karakter', 'Admin', '2026-05-04 01:50:26'),
(20, 10, 'OK', 'LCD menyala dan menampilkan karakter', 'Admin', '2026-05-04 01:50:26'),
(21, 1, 'OK', '', 'Admin', '2026-05-04 02:01:29'),
(22, 1, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(23, 2, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(24, 3, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(25, 4, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(26, 5, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(27, 6, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(28, 7, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(29, 8, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(30, 9, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(31, 10, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(32, 11, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(33, 12, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(34, 13, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(35, 14, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(36, 15, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:35:29'),
(37, 16, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(38, 17, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(39, 18, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(40, 19, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(41, 20, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(42, 21, 'OK', '', 'Admin', '2026-05-04 02:35:29'),
(43, 1, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(44, 2, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(45, 3, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(46, 4, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(47, 5, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(48, 6, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(49, 7, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(50, 8, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(51, 9, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(52, 10, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 02:54:41'),
(53, 11, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(54, 12, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(55, 13, 'RUSAK', '', 'Admin', '2026-05-04 02:54:41'),
(56, 14, 'RUSAK', '', 'Admin', '2026-05-04 02:54:41'),
(57, 15, 'RUSAK', '', 'Admin', '2026-05-04 02:54:41'),
(58, 16, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(59, 17, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(60, 18, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(61, 19, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(62, 20, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(63, 21, 'OK', '', 'Admin', '2026-05-04 02:54:41'),
(64, 1, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(65, 2, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(66, 3, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(67, 4, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(68, 5, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(69, 6, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(70, 7, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(71, 8, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(72, 9, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(73, 10, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 03:13:55'),
(74, 11, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(75, 12, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(76, 13, 'RUSAK', '', 'Admin', '2026-05-04 03:13:55'),
(77, 14, 'RUSAK', '', 'Admin', '2026-05-04 03:13:55'),
(78, 15, 'RUSAK', '', 'Admin', '2026-05-04 03:13:55'),
(79, 16, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(80, 17, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(81, 18, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(82, 19, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(83, 20, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(84, 21, 'OK', '', 'Admin', '2026-05-04 03:13:55'),
(85, 1, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(86, 2, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(87, 3, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(88, 4, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(89, 5, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(90, 6, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(91, 7, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(92, 8, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(93, 9, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(94, 10, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(95, 11, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(96, 12, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(97, 13, 'RUSAK', '', 'Admin', '2026-05-04 03:41:08'),
(98, 14, 'RUSAK', '', 'Admin', '2026-05-04 03:41:08'),
(99, 15, 'RUSAK', '', 'Admin', '2026-05-04 03:41:08'),
(100, 16, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(101, 17, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(102, 18, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(103, 19, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(104, 20, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(105, 21, 'OK', '', 'Admin', '2026-05-04 03:41:08'),
(106, 10, 'RUSAK', 'nyala i2c nya tp tidak nyala lcdnya', 'Admin', '2026-05-04 05:22:47'),
(107, 10, 'RUSAK', 'nyala i2c nya tp tidak nyala lcdnya', 'Admin', '2026-05-04 05:22:47'),
(108, 10, 'RUSAK', 'i2c nyala, lcd nya nyala tp redup sekali', 'Admin', '2026-05-04 05:24:06'),
(109, 10, 'RUSAK', 'i2c nyala, lcd nya nyala tp redup sekali', 'Admin', '2026-05-04 05:24:06'),
(110, 10, 'OK', '', 'Admin', '2026-05-04 05:36:11'),
(111, 24, 'OK', '', 'Admin', '2026-05-04 05:40:33'),
(112, 23, 'OK', '', 'Admin', '2026-05-04 05:40:37'),
(113, 1, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(114, 2, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(115, 3, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(116, 4, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(117, 5, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(118, 6, 'RUSAK', '', 'Admin', '2026-05-04 05:50:54'),
(119, 7, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(120, 8, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(121, 9, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(122, 10, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(123, 11, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(124, 12, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(125, 13, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:50:54'),
(126, 14, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:50:54'),
(127, 15, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:50:54'),
(128, 16, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(129, 17, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(130, 18, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(131, 19, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(132, 20, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(133, 21, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(134, 22, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:50:54'),
(135, 23, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(136, 24, 'OK', '', 'Admin', '2026-05-04 05:50:54'),
(137, 25, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:50:54'),
(138, 26, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:50:54'),
(139, 27, 'PERLU_PERIKSA', 'Perlu buat extend pin 6 led dan 5 buzzer karena pin esp32 sudah full dipakai untuk 6 sensor 2 lcd dan   2 servo', 'Admin', '2026-05-04 05:50:54'),
(140, 28, 'PERLU_PERIKSA', 'FTDI Sudah sampai (pesan dishopee) tapi kabel datanya blm karena pakai usb 2.0', 'Admin', '2026-05-04 05:50:54'),
(141, 1, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(142, 2, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(143, 3, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(144, 4, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(145, 5, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(146, 6, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(147, 7, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(148, 8, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(149, 9, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(150, 10, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(151, 11, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(152, 12, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(153, 13, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:54:46'),
(154, 14, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:54:46'),
(155, 15, 'RUSAK', 'tidak nyala', 'Admin', '2026-05-04 05:54:46'),
(156, 16, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(157, 17, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(158, 18, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(159, 19, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(160, 20, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(161, 21, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(162, 22, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:54:46'),
(163, 23, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(164, 24, 'OK', '', 'Admin', '2026-05-04 05:54:46'),
(165, 25, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:54:46'),
(166, 26, 'PERLU_PERIKSA', '', 'Admin', '2026-05-04 05:54:46'),
(167, 27, 'PERLU_PERIKSA', 'Perlu buat extend pin 6 led dan 5 buzzer karena pin esp32 sudah full dipakai untuk 6 sensor 2 lcd dan   2 servo', 'Admin', '2026-05-04 05:54:46'),
(168, 28, 'PERLU_PERIKSA', 'FTDI Sudah sampai (pesan dishopee) tapi kabel datanya blm karena pakai usb 2.0', 'Admin', '2026-05-04 05:54:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komponen`
--

CREATE TABLE `komponen` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL DEFAULT 'Lainnya',
  `nama` varchar(50) NOT NULL,
  `pin_trig` int(11) DEFAULT NULL,
  `pin_echo` int(11) DEFAULT NULL,
  `pin_sda` int(11) DEFAULT NULL,
  `pin_scl` int(11) DEFAULT NULL,
  `pin_servo` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `komponen`
--

INSERT INTO `komponen` (`id`, `kategori`, `nama`, `pin_trig`, `pin_echo`, `pin_sda`, `pin_scl`, `pin_servo`, `created_at`) VALUES
(1, 'Ultrasonic Sensor', 'S1', 4, 34, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(2, 'Ultrasonic Sensor', 'S2', 5, 35, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(3, 'Ultrasonic Sensor', 'S3', 18, 32, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(4, 'Ultrasonic Sensor', 'S4', 19, 33, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(5, 'Ultrasonic Sensor', 'S5', 21, 25, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(6, 'Ultrasonic Sensor', 'S6', 22, 26, NULL, NULL, NULL, '2026-05-04 01:49:08'),
(7, 'Servo', 'S1', NULL, NULL, NULL, NULL, 13, '2026-05-04 01:49:08'),
(8, 'Servo', 'S2', NULL, NULL, NULL, NULL, 12, '2026-05-04 01:49:08'),
(9, 'LCD I2C', 'LCD 1', NULL, NULL, 23, 27, NULL, '2026-05-04 01:49:08'),
(10, 'LCD I2C', 'LCD 2', NULL, NULL, 16, 17, NULL, '2026-05-04 01:49:08'),
(11, 'LED', 'LED 1', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:30:43'),
(12, 'LED', 'LED 2', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:31:03'),
(13, 'LED', 'LED 3', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:31:15'),
(14, 'LED', 'LED 4', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:31:25'),
(15, 'LED', 'LED 5', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:31:34'),
(16, 'Buzzer', 'Buzzer 1', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:31:56'),
(17, 'Buzzer', 'Buzzer 2', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:32:05'),
(18, 'Buzzer', 'Buzzer 3', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:32:15'),
(19, 'Buzzer', 'Buzzer 4', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:32:23'),
(20, 'Buzzer', 'Buzzer 5', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:32:33'),
(21, 'Buzzer', 'Buzzer 6', NULL, NULL, NULL, NULL, NULL, '2026-05-04 02:32:42'),
(22, 'Lainnya', 'Stepdown 12v to 5v', NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:41:41'),
(23, 'Lainnya', 'Adapter 5v', NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:42:26'),
(24, 'Lainnya', 'ESP 32 CH340', NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:42:48'),
(25, 'Lainnya', 'ESP32 CAM 1', NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:43:10'),
(26, 'Lainnya', 'ESP32 CAM 2', NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:43:18'),
(27, 'Lainnya', 'I/O Expander', NULL, NULL, NULL, NULL, NULL, '2026-05-04 05:38:42'),
(28, 'Lainnya', 'FTDI ESP32', NULL, NULL, NULL, NULL, NULL, '2026-05-04 05:41:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `checklist_log`
--
ALTER TABLE `checklist_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `komponen_id` (`komponen_id`);

--
-- Indeks untuk tabel `komponen`
--
ALTER TABLE `komponen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `checklist_log`
--
ALTER TABLE `checklist_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT untuk tabel `komponen`
--
ALTER TABLE `komponen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
