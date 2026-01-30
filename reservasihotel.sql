-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 03, 2023 at 02:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reservasihotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_hotel`
--

CREATE TABLE `fasilitas_hotel` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_fasilitas_hotel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasilitas_hotel`
--

INSERT INTO `fasilitas_hotel` (`id`, `nama_fasilitas_hotel`, `foto`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 'Area Parkir Luas', '20230302113132.jpg', 'Berlaku Untuk Semua', '2023-02-26 23:33:05', '2023-03-02 04:31:32'),
(3, 'Restoran', '20230227063652.jpg', 'Berlaku Untuk Semua', '2023-02-26 23:36:52', '2023-02-26 23:36:52'),
(4, 'Bar', '20230227130913.jpg', 'Berlaku Untuk Semua', '2023-02-27 06:09:13', '2023-02-27 06:09:13'),
(5, 'Tempat Rekreasi', '20230227131033.jpg', 'Berlaku Untuk Semua', '2023-02-27 06:10:33', '2023-02-27 06:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_kamar`
--

CREATE TABLE `fasilitas_kamar` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_fasilitas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasilitas_kamar`
--

INSERT INTO `fasilitas_kamar` (`id`, `nama_fasilitas`, `created_at`, `updated_at`) VALUES
(1, 'Wifi Gratis', '2023-02-26 05:46:31', '2023-02-28 23:09:16'),
(2, '1 Kamar Mandi ', '2023-02-25 06:12:17', '2023-02-25 06:12:17'),
(3, '2 Kamar Mandi ', '2023-02-25 06:12:27', '2023-02-25 06:12:27'),
(4, 'Ukuran Kamar Mandi Lebar ', '2023-02-25 06:13:01', '2023-02-25 06:13:01'),
(5, 'Ruangan Bebas Rokok ', '2023-02-25 06:14:22', '2023-02-25 06:14:22'),
(6, 'Seprai Kualitas Premium', '2023-02-25 06:18:18', '2023-02-27 06:02:56'),
(7, 'AC ', '2023-02-25 06:19:45', '2023-02-25 06:19:45'),
(8, 'Sarapan Gratis ', '2023-02-25 06:19:57', '2023-02-25 06:19:57'),
(10, 'Dapur', '2023-02-27 06:00:11', '2023-02-27 06:00:11'),
(11, 'Balkon', '2023-02-27 06:00:23', '2023-02-27 06:00:23'),
(12, 'Ruang Tamu', '2023-02-27 06:00:29', '2023-02-27 06:00:29'),
(13, 'Kasur Empuk', '2023-02-27 06:00:45', '2023-02-27 06:00:45'),
(14, 'Sofa', '2023-02-27 06:02:46', '2023-02-27 06:02:46'),
(15, '3 Kamar Mandi', '2023-02-28 22:56:49', '2023-02-28 22:56:49'),
(16, 'Wifi Super Kencang', '2023-02-28 23:05:16', '2023-02-28 23:05:16');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_02_05_034729_create_reservasi_table', 1),
(6, '2023_02_13_064350_add_columns_to_users_table', 1),
(7, '2023_02_24_061322_create_tipekamar_table', 1),
(8, '2023_02_25_110020_create_fasilitas_kamar_table', 2),
(9, '2023_02_26_121518_create_fasilitas_hotel_table', 3),
(10, '2023_03_02_034729_create_reservasi_table', 4),
(11, '2023_03_02_104729_create_reservasi_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kamar_id` bigint UNSIGNED NOT NULL,
  `nama_tamu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pemesan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_checkin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_checkout` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jml_kamar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lama_menginap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `user_id`, `kamar_id`, `nama_tamu`, `nama_pemesan`, `tgl_checkin`, `tgl_checkout`, `email`, `nomor_hp`, `jml_kamar`, `lama_menginap`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Alexander Purwoto', 'Salman Alfarizi', '2023-03-02', '2023-03-10', 'phaselock271@gmail.com', '082243070603', '2', '8', '1600000', '2023-03-02 07:00:47', '2023-03-02 07:00:47'),
(2, 6, 5, 'Cristiano Ronaldo', 'Yoga Cahya Rickitama', '2023-03-03', '2023-03-10', 'yoga@gmail.com', '084456745567', '5', '7', '3500000', '2023-03-02 16:45:41', '2023-03-02 16:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `tipekamar`
--

CREATE TABLE `tipekamar` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_tipe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `fasilitas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jml_kamar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tipekamar`
--

INSERT INTO `tipekamar` (`id`, `nama_tipe`, `foto`, `harga`, `fasilitas`, `jml_kamar`, `created_at`, `updated_at`) VALUES
(1, 'Kamar Standar', '20230302113013.webp', 100000, 'Wifi Gratis, 1 Kamar Mandi, AC', '40', '2023-02-27 00:37:03', '2023-03-02 04:30:13'),
(2, 'Kamar Superior', '20230227073834.webp', 200000, 'Wifi Gratis, 1 Kamar Mandi, Seprai kualitas premium, AC, Sarapan Gratis', '40', '2023-02-27 00:38:34', '2023-02-27 00:38:34'),
(3, 'Deluxe Room', '20230227073932.webp', 300000, 'Wifi Gratis, 1 Kamar Mandi, Ukuran Kamar Mandi Lebar, Seprai kualitas premium, AC, Sarapan Gratis', '40', '2023-02-27 00:39:32', '2023-02-27 00:39:32'),
(4, 'Kamar Twin', '20230227074115.webp', 250000, 'Wifi Gratis, 1 Kamar Mandi, Ukuran Kamar Mandi Lebar, AC', '40', '2023-02-27 00:41:15', '2023-02-27 00:41:15'),
(5, 'Single Room', '20230227130418.webp', 100000, 'Wifi Gratis, 1 Kamar Mandi, AC', '40', '2023-02-27 06:04:18', '2023-02-27 06:04:18'),
(6, 'Double Room', '20230227130501.webp', 300000, 'Wifi Gratis, 1 Kamar Mandi, Seprai Kualitas Premium, AC, Kasur Empuk', '40', '2023-02-27 06:05:01', '2023-02-27 06:05:01'),
(7, 'Family Room', '20230227130539.webp', 800000, 'Wifi Gratis, 2 Kamar Mandi, Ukuran Kamar Mandi Lebar, Seprai Kualitas Premium, AC, Sarapan Gratis, Kasur Empuk', '40', '2023-02-27 06:05:39', '2023-02-27 06:05:39'),
(8, 'Junior Suite Room', '20230227130642.webp', 1000000, 'Wifi Gratis, 1 Kamar Mandi, Ukuran Kamar Mandi Lebar, Seprai Kualitas Premium, AC, Ruang Tamu, Kasur Empuk, Sofa', '40', '2023-02-27 06:06:42', '2023-02-27 06:06:42'),
(9, 'Presidential Suite Room', '20230227130714.webp', 2000000, 'Wifi Gratis, 2 Kamar Mandi, Ukuran Kamar Mandi Lebar, Ruangan Bebas Rokok, Seprai Kualitas Premium, AC, Sarapan Gratis, Dapur, Balkon, Ruang Tamu, Kasur Empuk, Sofa', '40', '2023-02-27 06:07:14', '2023-02-27 06:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('Administrator','Petugas','Guest') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Guest',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `level`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Salman Alfarizi', 'phaselock271@gmail.com', NULL, '$2y$10$hW5pZJ7xL1RBGjAE.T863enlu1gRRmBdvDZxdZr4pSpPXKrG9L.f6', 'Administrator', NULL, '2023-02-25 01:02:39', '2023-02-25 01:02:39'),
(6, 'Yoga Cahya Rickitama', 'yoga@gmail.com', NULL, '$2y$10$ahtuZ2XDlHHksauVIPolPuEf6HWoaOnNVVKrDZa0xCg7vppAVJFui', 'Guest', NULL, '2023-03-01 18:57:51', '2023-03-01 18:57:51'),
(7, 'Claria Privana Ratna Wati', 'clariapp@gmail.com', NULL, '$2y$10$ZO.kgQzi0/nvWVeJdA7dxujpQvTtw0tdvd.IFK3LshOpvlvTK1Loe', 'Petugas', NULL, '2023-03-02 16:33:54', '2023-03-02 16:33:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fasilitas_kamar`
--
ALTER TABLE `fasilitas_kamar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservasi_user_id_foreign` (`user_id`),
  ADD KEY `reservasi_kamar_id_foreign` (`kamar_id`);

--
-- Indexes for table `tipekamar`
--
ALTER TABLE `tipekamar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fasilitas_hotel`
--
ALTER TABLE `fasilitas_hotel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `fasilitas_kamar`
--
ALTER TABLE `fasilitas_kamar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tipekamar`
--
ALTER TABLE `tipekamar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `tipekamar` (`id`),
  ADD CONSTRAINT `reservasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
