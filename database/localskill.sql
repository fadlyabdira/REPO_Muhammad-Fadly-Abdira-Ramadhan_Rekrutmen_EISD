-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Sep 2026 pada 16.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `localskill`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_category` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama_category`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Teknologi', 'Layanan yang berkaitan dengan komputer, laptop, dan jaringan.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(2, 'Elektronik', 'Layanan perbaikan dan instalasi perangkat elektronik.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 'Rumah Tangga', 'Layanan untuk kebutuhan rumah tangga.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 'Kreatif', 'Layanan kreatif dan dokumentasi secara langsung.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(5, 'Pendidikan', 'Layanan pendidikan dan bimbingan secara langsung.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(6, 'Otomotif', 'Layanan perawatan dan perbaikan kendaraan.', '2026-09-06 04:30:31', '2026-09-06 04:30:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `provider_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `conversations`
--

INSERT INTO `conversations` (`id`, `customer_id`, `provider_id`, `created_at`, `updated_at`) VALUES
(1, 2, 5, '2026-09-06 04:30:31', '2026-09-07 04:15:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `isi_pesan` text NOT NULL,
  `waktu_kirim` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'sent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `isi_pesan`, `waktu_kirim`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Halo Kak Rizky, saya mau bertanya mengenai layanan perbaikan laptop.', '2026-09-06 12:10:31', 'sent', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(2, 1, 5, 'Halo Budi, tentu. Silakan jelaskan masalah laptopnya.', '2026-09-06 12:12:31', 'sent', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 1, 2, 'Laptop saya sering mati sendiri ketika digunakan.', '2026-09-06 12:15:31', 'sent', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 1, 5, 'Baik, nanti bisa saya periksa terlebih dahulu. Silakan ajukan Service Request melalui layanan yang tersedia.', '2026-09-06 12:18:31', 'sent', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(5, 1, 2, 'tes', '2026-09-06 12:30:40', 'sent', '2026-09-06 04:30:40', '2026-09-06 04:30:40'),
(6, 1, 5, 'iya?', '2026-09-06 12:35:21', 'sent', '2026-09-06 04:35:21', '2026-09-06 04:35:21'),
(7, 1, 2, 'tes', '2026-09-07 08:00:24', 'sent', '2026-09-07 00:00:24', '2026-09-07 00:00:24'),
(8, 1, 5, 'tes', '2026-09-07 12:11:32', 'sent', '2026-09-07 04:11:32', '2026-09-07 04:11:32'),
(9, 1, 2, 'tes', '2026-09-07 12:15:28', 'sent', '2026-09-07 04:15:28', '2026-09-07 04:15:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_09_06_031613_create_provider_profiles_table', 1),
(3, '2026_09_06_032006_create_skills_table', 1),
(4, '2026_09_06_032035_create_categories_table', 1),
(5, '2026_09_06_032115_create_services_table', 1),
(6, '2026_09_06_032156_create_provider_skill_table', 1),
(7, '2026_09_06_032212_create_service_skill_table', 1),
(8, '2026_09_06_032323_create_service_requests_table', 1),
(9, '2026_09_06_032439_create_reviews_table', 1),
(10, '2026_09_06_032506_create_conversations_table', 1),
(11, '2026_09_06_032528_create_messages_table', 1),
(12, '2026_09_06_122314_add_sender_id_to_messages_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `provider_profiles`
--

CREATE TABLE `provider_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `provider_id` bigint(20) UNSIGNED NOT NULL,
  `bio` text DEFAULT NULL,
  `pengalaman` text DEFAULT NULL,
  `area_layanan` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `provider_profiles`
--

INSERT INTO `provider_profiles` (`id`, `provider_id`, `bio`, `pengalaman`, `area_layanan`, `bukti`, `status_verifikasi`, `created_at`, `updated_at`) VALUES
(1, 5, 'Teknisi komputer dan jaringan dengan pengalaman menangani berbagai masalah perangkat.', '5 tahun', 'Bandung', NULL, 'verified', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(2, 6, 'Melayani perbaikan dan instalasi perangkat elektronik rumah tangga.', '4 tahun', 'Cimahi', NULL, 'verified', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 7, 'Fotografer lokal untuk berbagai kebutuhan dokumentasi dan acara.', '3 tahun', 'Bandung', NULL, 'verified', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 8, 'Melayani perbaikan komputer dan laptop.', '2 tahun', 'Jakarta', NULL, 'verified', '2026-09-06 04:30:31', '2026-09-07 04:10:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `provider_skill`
--

CREATE TABLE `provider_skill` (
  `provider_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `provider_skill`
--

INSERT INTO `provider_skill` (`provider_id`, `skill_id`) VALUES
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(6, 5),
(6, 6),
(6, 11),
(7, 7),
(7, 8),
(8, 1),
(8, 3),
(8, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `service_request_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `provider_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `nama_service` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `provider_id`, `category_id`, `nama_service`, `deskripsi`, `harga`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 'Perbaikan Laptop dan Komputer', 'Melayani pemeriksaan dan perbaikan masalah laptop maupun komputer.', 75000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(2, 5, 1, 'Instalasi Windows', 'Instalasi dan konfigurasi sistem operasi Windows.', 100000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 5, 1, 'Instalasi Jaringan Rumah', 'Instalasi dan konfigurasi jaringan untuk rumah atau tempat usaha kecil.', 150000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 6, 2, 'Perbaikan Elektronik Rumah', 'Perbaikan berbagai perangkat elektronik rumah tangga.', 100000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(5, 6, 3, 'Instalasi Listrik Rumah', 'Instalasi dan perbaikan instalasi listrik rumah.', 150000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(6, 6, 3, 'Servis dan Cuci AC', 'Perawatan, pembersihan, dan pemeriksaan AC.', 75000.00, 'inactive', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(7, 7, 4, 'Fotografi Acara', 'Dokumentasi foto untuk acara dan kegiatan secara langsung.', 300000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(8, 8, 1, 'Servis Komputer', 'Pemeriksaan dan perbaikan komputer dan laptop.', 75000.00, 'active', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(9, 5, 5, 'sdasad', 'sda', 150000.00, 'active', '2026-09-06 06:58:56', '2026-09-06 06:59:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_requests`
--

CREATE TABLE `service_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi_kebutuhan` text NOT NULL,
  `metode_pelayanan` enum('on_site','at_provider') NOT NULL,
  `lokasi_pelayanan` text DEFAULT NULL,
  `tanggal_pelayanan` date NOT NULL,
  `waktu_pelayanan` time NOT NULL,
  `status` enum('pending','accepted','rejected','in_progress','completed','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_requests`
--

INSERT INTO `service_requests` (`id`, `customer_id`, `service_id`, `deskripsi_kebutuhan`, `metode_pelayanan`, `lokasi_pelayanan`, `tanggal_pelayanan`, `waktu_pelayanan`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Laptop saya sering mati sendiri ketika digunakan.', 'on_site', 'Jl. Asia Afrika, Bandung', '2026-09-09', '10:00:00', 'completed', '2026-09-06 04:30:31', '2026-09-06 04:31:43'),
(2, 3, 4, 'Mesin cuci di rumah tidak dapat menyala.', 'on_site', 'Jl. Cibaduyut, Bandung', '2026-09-08', '13:00:00', 'accepted', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 4, 6, 'AC kurang dingin dan perlu dibersihkan.', 'at_provider', NULL, '2026-09-05', '09:00:00', 'completed', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 2, 3, 'Saya membutuhkan bantuan untuk memasang jaringan Wi-Fi di rumah.', 'on_site', 'Jl. Braga, Bandung', '2026-09-03', '14:00:00', 'confirmed', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(5, 2, 9, 'asdadsa', 'on_site', 'adsads', '2026-09-06', '23:09:00', 'cancelled', '2026-09-06 07:03:07', '2026-09-06 07:03:14'),
(6, 2, 1, 'install ulang', 'at_provider', NULL, '2026-09-08', '17:00:00', 'pending', '2026-09-06 23:59:43', '2026-09-06 23:59:43'),
(7, 2, 2, 'install windows', 'on_site', 'jl sukabirus', '2026-09-08', '20:16:00', 'pending', '2026-09-07 04:14:50', '2026-09-07 04:14:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_skill`
--

CREATE TABLE `service_skill` (
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_skill`
--

INSERT INTO `service_skill` (`service_id`, `skill_id`) VALUES
(1, 1),
(1, 4),
(2, 1),
(2, 3),
(3, 2),
(4, 6),
(5, 5),
(6, 11),
(7, 8),
(8, 1),
(8, 4),
(9, 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_skill` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `skills`
--

INSERT INTO `skills` (`id`, `nama_skill`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Computer Repair', 'Kemampuan memperbaiki masalah komputer dan laptop.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(2, 'Networking', 'Kemampuan instalasi dan konfigurasi jaringan.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(3, 'Windows', 'Kemampuan instalasi dan konfigurasi sistem operasi Windows.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(4, 'Hardware', 'Kemampuan menangani dan mengganti komponen perangkat keras.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(5, 'Instalasi Listrik', 'Kemampuan instalasi dan perbaikan listrik rumah.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(6, 'Perbaikan Elektronik', 'Kemampuan memperbaiki perangkat elektronik.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(7, 'Desain Grafis', 'Kemampuan membuat dan mengolah desain grafis.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(8, 'Fotografi', 'Kemampuan fotografi dan dokumentasi acara.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(9, 'Mengajar Matematika', 'Kemampuan memberikan bimbingan matematika secara langsung.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(10, 'Servis Motor', 'Kemampuan melakukan perawatan dan perbaikan sepeda motor.', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(11, 'AC & Pendingin', 'Kemampuan melakukan perawatan dan perbaikan AC.', '2026-09-06 04:30:31', '2026-09-06 04:30:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('customer','provider','admin') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `no_telepon`, `alamat`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin LocalSkill', 'admin@localskill.test', '$2y$12$A.CQRI0F8wpn.Im9WvNIPuAjUEFUP3FuNHBHuSPGu2vsJTviqeBRK', NULL, NULL, 'admin', '2026-09-06 04:30:30', '2026-09-06 04:30:30'),
(2, 'Budi Santoso', 'budi@localskill.test', '$2y$12$.y4TQcqOSGf63nmrlBDY1Os6L1qgohXXPwL5EPfOf.Ox5/0pe89dm', '081234567890', 'Bandung', 'customer', '2026-09-06 04:30:30', '2026-09-06 04:30:30'),
(3, 'Siti Rahma', 'siti@localskill.test', '$2y$12$978sWguPiaKAlrnzgpkunOL0LQ4tXf.AUeah6A.KWgxri7mFax9hS', '081234567891', 'Bandung', 'customer', '2026-09-06 04:30:30', '2026-09-06 04:30:30'),
(4, 'Andi Pratama', 'andi@localskill.test', '$2y$12$q57Uj.I.iCiayQ5sFx/.0.sMdjx8kanu4e/oATZD5X6QZliGJmxhK', '081234567892', 'Bandung', 'customer', '2026-09-06 04:30:30', '2026-09-06 04:30:30'),
(5, 'Rizky Teknisi', 'rizky@localskill.test', '$2y$12$MNLvGjA5f7jVVnFkif87B.5bG4fkzMK5/H.248ttSDxKORkOomrGe', '081234567893', 'Bandung', 'provider', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(6, 'Dimas Elektronik', 'dimas@localskill.test', '$2y$12$XMHamqoFiAyBsY/7goYmiO./XzAQ7Jyy.3VeDP96OBAeJbP1A3aT.', '081234567894', 'Cimahi', 'provider', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(7, 'Nanda Kreatif', 'nanda@localskill.test', '$2y$12$IQjoJnWDgpnVgGJHFYZQL.60k.Z0etS1yRk/euJan5FWnvUvzKkgi', '081234567895', 'Bandung', 'provider', '2026-09-06 04:30:31', '2026-09-06 04:30:31'),
(8, 'Fajar Komputer', 'fajar@localskill.test', '$2y$12$C5QqcEBCXyskOrWmX/jv8usS8BG7dUu94ojb2fuY/mHScwSwWmvCy', '081234567896', 'Jakarta', 'provider', '2026-09-06 04:30:31', '2026-09-06 04:30:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversations_customer_id_foreign` (`customer_id`),
  ADD KEY `conversations_provider_id_foreign` (`provider_id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `provider_profiles`
--
ALTER TABLE `provider_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `provider_profiles_provider_id_unique` (`provider_id`);

--
-- Indeks untuk tabel `provider_skill`
--
ALTER TABLE `provider_skill`
  ADD PRIMARY KEY (`provider_id`,`skill_id`),
  ADD KEY `provider_skill_skill_id_foreign` (`skill_id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_service_request_id_unique` (`service_request_id`),
  ADD KEY `reviews_customer_id_foreign` (`customer_id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_provider_id_foreign` (`provider_id`),
  ADD KEY `services_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_requests_customer_id_foreign` (`customer_id`),
  ADD KEY `service_requests_service_id_foreign` (`service_id`);

--
-- Indeks untuk tabel `service_skill`
--
ALTER TABLE `service_skill`
  ADD PRIMARY KEY (`service_id`,`skill_id`),
  ADD KEY `service_skill_skill_id_foreign` (`skill_id`);

--
-- Indeks untuk tabel `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `provider_profiles`
--
ALTER TABLE `provider_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `provider_profiles`
--
ALTER TABLE `provider_profiles`
  ADD CONSTRAINT `provider_profiles_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `provider_skill`
--
ALTER TABLE `provider_skill`
  ADD CONSTRAINT `provider_skill_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `provider_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_service_request_id_foreign` FOREIGN KEY (`service_request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `services_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `service_requests_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

--
-- Ketidakleluasaan untuk tabel `service_skill`
--
ALTER TABLE `service_skill`
  ADD CONSTRAINT `service_skill_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
