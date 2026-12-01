-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 03:52 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perizinan_video`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_11_28_095746_add_role_to_users_table', 2),
(6, '2026_11_28_101258_create_videos_table', 3),
(7, '2026_11_28_101411_create_video_requests_table', 3),
(8, '2026_11_28_101420_create_video_accesses_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Administrator', 'admin@perizinanvideo.com', NULL, '$2y$12$UHklEjyre5VfbdgIBgyyvuZO4tLtXwYnne91qmPhJJNcLIMMgbBZi', 'ufKyzDPnYsVY4KoaZRLkRJqNwjNAZ965bd8PDXu9HIuc0UN3GqsEKbb1a5XY', '2026-11-28 05:01:19', '2026-11-28 09:19:26', 'admin'),
(2, 'Customer Testing', 'customer@test.com', NULL, '$2y$12$JJeSpMJ4wWnv3VZfMKfhSeIVuWqdllxxUdz1vq9OXmXNoBmtt6ZaS', NULL, '2026-11-29 03:32:10', '2026-11-29 03:32:10', 'customer'),
(3, '	Customer Baru Update', 'customerbaru@test.com', NULL, '$2y$12$/GexGuQ/qUZt6bh96hl6iOs2h8yLwVK3MVMAKgcrYSjCB/h15N/ei', NULL, '2026-11-29 05:12:02', '2026-11-29 05:14:14', 'customer'),
(5, 'customer tes request', 'Customerbarurequest@test.com', NULL, '$2y$12$Ezf1j2ySs92ChjkA0AzJlunInwod1Ic0zsA5SNRTZw2s/3O7eMMfS', NULL, '2026-11-29 18:16:56', '2026-11-29 18:16:56', 'customer'),
(6, 'Farrah Pearson', 'zohitalyd@mailinator.com', NULL, '$2y$12$pGOSgrSg0ulF/6v/tSTrg.B9KmUga4.glGWwKL8y2F3mSMF4Ga6hq', NULL, '2026-11-30 06:39:36', '2026-11-30 06:39:36', 'customer'),
(7, 'Customer Testing', 'customer@perizinanvideo.com', NULL, '$2y$12$8dsKB0JpzcxW99RfsOY.p.jYGKWxGAH5ljXBGa38bHpTmnx06nzeC', NULL, '2026-11-30 19:12:52', '2026-11-30 19:12:52', 'customer'),
(8, 'Chandler Donovan', 'ruviza@mailinator.com', NULL, '$2y$12$ABiYSdt1XmsUe.mbFPx2Aey9dIzXMwLVXNtJnCpZr4FA5oe5cYXhe', NULL, '2026-11-30 19:16:02', '2026-11-30 19:16:23', 'customer');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `file_path`, `original_filename`, `file_size`, `mime_type`, `is_active`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(2, 'In placeat aut fugi', 'Repudiandae molestia', 'videos/rOVN2XZrRG0N0KDMc52fV12Td1K5mTv0weWMXCWa.mkv', '2022-12-09 07-54-55.mkv', 37789908, 'video/x-matroska', 1, 1, '2026-11-29 11:57:15', '2026-11-29 11:57:15'),
(3, 'In omnis voluptatum ', 'Eius rerum iusto min', 'videos/QH96P5FtruUDutVIIMVj7hK1yHcxHptQvsDBeO86.mkv', '05-V3421087-Septian.mkv', 52289599, 'video/x-matroska', 1, 1, '2026-11-29 12:06:06', '2026-11-29 12:06:06'),
(5, 'Pengetesan Video Player', 'Aspernatur natus aut', 'videos/GJfW1CyUqlcHbLWojawc88F7J3XYfeZCfON9imKQ.mp4', 'TesVideoPlayer.mp4', 35977089, 'video/mp4', 1, 1, '2026-11-29 20:36:53', '2026-11-29 20:36:53'),
(6, 'Tes Player Videoooo', 'Eos dolor occaecat ', 'videos/kc9uRs3oIQXjZKXUqg7L2dfJWGfci8JnaHGfCrGG.mp4', 'PlayerTerbaru.mp4', 9478275, 'video/mp4', 1, 1, '2026-11-30 02:27:02', '2026-11-30 02:27:02'),
(7, 'NewVideoTes', 'Aut officiis tempori', 'videos/Njd7ovx4ANaE9A8E8IfADH3koJES1jL3O2OyDsLE.mp4', 'PlayerTerbaru.mp4', 9478275, 'video/mp4', 1, 1, '2026-11-30 02:35:17', '2026-11-30 02:35:17'),
(8, 'Ullamco qui omnis de', 'Incidunt est ea eli', 'videos/M4nS6JpKbk9A7Bx6EwIEJ0bD8kshRnUqbkZn5OAo.mp4', 'PlayerTerbaru.mp4', 9478275, 'video/mp4', 0, 1, '2026-11-30 19:17:56', '2026-11-30 19:18:34');

-- --------------------------------------------------------

--
-- Table structure for table `video_accesses`
--

CREATE TABLE `video_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `request_id` bigint(20) UNSIGNED NOT NULL,
  `granted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_accesses`
--

INSERT INTO `video_accesses` (`id`, `user_id`, `video_id`, `request_id`, `granted_by`, `starts_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, 1, '2026-11-30 02:09:19', '2026-12-03 02:09:19', NULL, '2026-11-29 19:09:19', '2026-11-29 19:09:19'),
(2, 1, 5, 4, 1, '2026-11-30 03:39:45', '2026-12-01 03:39:45', NULL, '2026-11-29 20:39:45', '2026-11-29 20:39:45'),
(3, 2, 5, 5, 1, '2026-11-30 03:49:00', '2026-12-01 03:49:00', NULL, '2026-11-29 20:49:00', '2026-11-29 20:49:00'),
(4, 2, 7, 6, 1, '2026-11-30 10:41:13', '2026-12-01 10:41:13', '2026-12-01 02:40:31', '2026-11-30 03:41:13', '2026-11-30 19:40:31'),
(5, 2, 6, 7, 1, '2026-12-01 02:41:23', '2026-12-04 02:41:23', '2026-12-01 02:41:51', '2026-11-30 19:41:23', '2026-11-30 19:41:51');

-- --------------------------------------------------------

--
-- Table structure for table `video_requests`
--

CREATE TABLE `video_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_requests`
--

INSERT INTO `video_requests` (`id`, `user_id`, `video_id`, `status`, `requested_at`, `reviewed_by`, `reviewed_at`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'rejected', '2026-11-29 17:48:34', 1, '2026-11-29 19:09:56', 'Quia impedit id dol', '2026-11-29 17:48:34', '2026-11-29 19:09:56'),
(2, 2, 2, 'approved', '2026-11-29 18:04:16', 1, '2026-11-29 19:09:19', 'Repellendus Incidid', '2026-11-29 18:04:16', '2026-11-29 19:09:19'),
(3, 5, 2, 'pending', '2026-11-29 19:51:19', NULL, NULL, NULL, '2026-11-29 19:51:19', '2026-11-29 19:51:19'),
(4, 1, 5, 'approved', '2026-11-29 20:38:52', 1, '2026-11-29 20:39:45', 'Dolor animi enim un', '2026-11-29 20:38:52', '2026-11-29 20:39:45'),
(5, 2, 5, 'approved', '2026-11-29 20:41:12', 1, '2026-11-29 20:49:00', 'Sed culpa aliquid ex tesvideoplayer', '2026-11-29 20:41:12', '2026-11-29 20:49:00'),
(6, 2, 7, 'approved', '2026-11-30 03:36:47', 1, '2026-11-30 03:41:13', '', '2026-11-30 03:36:47', '2026-11-30 03:41:13'),
(7, 2, 6, 'approved', '2026-11-30 03:37:05', 1, '2026-11-30 19:41:23', 'Cek Tes', '2026-11-30 03:37:05', '2026-11-30 19:41:23'),
(8, 2, 7, 'pending', '2026-11-30 19:43:47', NULL, NULL, NULL, '2026-11-30 19:43:47', '2026-11-30 19:43:47'),
(9, 2, 6, 'pending', '2026-11-30 19:44:34', NULL, NULL, NULL, '2026-11-30 19:44:34', '2026-11-30 19:44:34');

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `videos_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `video_accesses`
--
ALTER TABLE `video_accesses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `video_accesses_request_id_unique` (`request_id`),
  ADD KEY `video_accesses_user_id_foreign` (`user_id`),
  ADD KEY `video_accesses_video_id_foreign` (`video_id`),
  ADD KEY `video_accesses_granted_by_foreign` (`granted_by`);

--
-- Indexes for table `video_requests`
--
ALTER TABLE `video_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_requests_user_id_foreign` (`user_id`),
  ADD KEY `video_requests_video_id_foreign` (`video_id`),
  ADD KEY `video_requests_reviewed_by_foreign` (`reviewed_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `video_accesses`
--
ALTER TABLE `video_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `video_requests`
--
ALTER TABLE `video_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `video_accesses`
--
ALTER TABLE `video_accesses`
  ADD CONSTRAINT `video_accesses_granted_by_foreign` FOREIGN KEY (`granted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `video_accesses_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `video_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_accesses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_accesses_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_requests`
--
ALTER TABLE `video_requests`
  ADD CONSTRAINT `video_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `video_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_requests_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
