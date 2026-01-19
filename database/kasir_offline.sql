-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 02:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasir_offline`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Minuman', '2026-01-17 03:15:58', '2026-01-17 03:15:58'),
(2, 'Makanan', '2026-01-17 03:15:58', '2026-01-17 03:15:58'),
(3, 'Camilan', '2026-01-17 03:15:58', '2026-01-17 03:15:58');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_08_152809_create_produks_table', 1),
(5, '2025_12_08_161516_add_kategori_to_produk_table', 1),
(6, '2025_12_09_150637_create_transaksis_table', 1),
(7, '2026_01_14_095132_add_uang_bayar_to_transaksi_table', 2),
(8, '2026_01_17_030426_create_kategori_table', 3);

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
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `kategori_id`, `created_at`, `updated_at`) VALUES
(1, 'Kopi Tubruk', 'Minuman', 5000, 1, '2025-12-27 16:05:24', '2026-01-17 11:47:04'),
(2, 'Es Nutrisari', 'Minuman', 5000, 1, '2025-12-27 16:05:39', '2025-12-27 16:05:39'),
(3, 'Kopi Susu', 'Minuman', 7000, 1, '2025-12-27 16:16:53', '2025-12-27 16:16:53'),
(5, 'Es Americano', 'Minuman', 8000, 1, '2025-12-27 17:41:57', '2025-12-27 17:41:57'),
(12, 'Es Teh Manis', 'Minuman', 5000, NULL, '2026-01-17 11:40:00', '2026-01-17 11:40:00'),
(16, 'Cappucino', 'Minuman', 8000, NULL, '2026-01-17 11:47:36', '2026-01-17 11:47:36'),
(17, 'Es Coklat Spesial', 'Minuman', 8000, NULL, '2026-01-17 11:48:16', '2026-01-17 11:48:16'),
(18, 'Es Matcha', 'Minuman', 10000, NULL, '2026-01-17 11:53:01', '2026-01-17 11:53:01'),
(19, 'Es Beng-Beng', 'Minuman', 6000, NULL, '2026-01-17 11:53:25', '2026-01-17 11:53:25'),
(20, 'Kopi Gula Aren', 'Minuman', 8000, NULL, '2026-01-17 11:53:49', '2026-01-17 11:53:49'),
(21, 'Good Day Freeze', 'Minuman', 6000, NULL, '2026-01-17 11:55:25', '2026-01-17 11:55:25'),
(22, 'Soda Gembira', 'Minuman', 9000, NULL, '2026-01-17 11:56:04', '2026-01-17 11:56:04'),
(23, 'Nasi Goreng', 'Makanan', 12000, NULL, '2026-01-17 11:56:18', '2026-01-17 11:56:18'),
(24, 'Nasi Goreng Special', 'Makanan', 15000, NULL, '2026-01-17 11:56:35', '2026-01-17 11:56:35'),
(25, 'Nasi Goreng Jawa', 'Makanan', 13000, NULL, '2026-01-17 11:56:51', '2026-01-17 11:56:51'),
(26, 'Mie Goreng', 'Makanan', 8000, NULL, '2026-01-17 11:57:05', '2026-01-17 11:57:05'),
(27, 'Mie Kuah', 'Makanan', 8000, NULL, '2026-01-17 11:57:14', '2026-01-17 11:58:57'),
(28, 'Ayam Geprek', 'Makanan', 10000, NULL, '2026-01-17 11:57:29', '2026-01-17 11:57:29'),
(29, 'Ayam Geprek  Sambal Matah', 'Makanan', 12000, NULL, '2026-01-17 11:57:45', '2026-01-17 11:57:45'),
(30, 'Nasi Bakar', 'Makanan', 7000, NULL, '2026-01-17 11:58:05', '2026-01-17 11:58:05'),
(31, 'Nasi Jagung', 'Makanan', 9000, NULL, '2026-01-17 11:58:47', '2026-01-17 11:58:47'),
(32, 'Kentang Goreng', 'Camilan', 12000, NULL, '2026-01-17 11:59:12', '2026-01-17 11:59:12'),
(33, 'Pisang Goreng', 'Camilan', 10000, NULL, '2026-01-17 11:59:20', '2026-01-17 11:59:20'),
(34, 'Tahu Walik', 'Camilan', 10000, NULL, '2026-01-17 11:59:39', '2026-01-17 12:00:51'),
(35, 'Sempol Ayam', 'Camilan', 10000, NULL, '2026-01-17 12:01:10', '2026-01-17 12:02:35'),
(36, 'Tahu Kress', 'Camilan', 11000, NULL, '2026-01-17 12:01:54', '2026-01-17 12:01:54'),
(37, 'Siomay Bandung', 'Camilan', 12000, NULL, '2026-01-17 12:03:00', '2026-01-17 12:03:00'),
(39, 'Pentol Bakar', 'Camilan', 10000, NULL, '2026-01-19 09:41:02', '2026-01-19 09:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `items` json DEFAULT NULL,
  `total_harga` int NOT NULL,
  `uang_bayar` bigint NOT NULL,
  `kembalian` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode`, `tanggal`, `status`, `items`, `total_harga`, `uang_bayar`, `kembalian`, `created_at`, `updated_at`) VALUES
(1, 'TRX-1766823135', '2025-12-27', 'pending', '[{\"qty\": 2, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 10000, \"produk_id\": \"2\"}, {\"qty\": 1, \"nama\": \"Kopi\", \"harga\": 4000, \"subtotal\": 4000, \"produk_id\": \"1\"}]', 14000, 0, 0, '2025-12-27 16:12:15', '2025-12-27 16:12:15'),
(2, 'TRX-1766823365', '2025-12-27', 'pending', '[{\"qty\": 5, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 25000, \"produk_id\": \"2\"}]', 25000, 0, 0, '2025-12-27 16:16:05', '2025-12-27 16:16:05'),
(3, 'TRX-1766823445', '2025-12-27', 'pending', '[{\"qty\": 2, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": \"3\"}, {\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": \"2\"}, {\"qty\": 1, \"nama\": \"Kopi\", \"harga\": 4000, \"subtotal\": 4000, \"produk_id\": \"1\"}]', 23000, 0, 0, '2025-12-27 16:17:25', '2025-12-27 16:17:25'),
(4, 'TRX-1766823476', '2025-12-27', 'pending', '[{\"qty\": 7, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 49000, \"produk_id\": \"3\"}]', 49000, 0, 0, '2025-12-27 16:17:56', '2025-12-27 16:17:56'),
(5, 'TRX-1766823748', '2025-12-27', 'pending', '[{\"qty\": 4, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 28000, \"produk_id\": 3}]', 28000, 0, 0, '2025-12-27 16:22:28', '2025-12-27 16:22:28'),
(6, 'TRX-1766823769', '2025-12-27', 'pending', '[{\"qty\": 4, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 20000, \"produk_id\": 2}]', 20000, 0, 0, '2025-12-27 16:22:49', '2025-12-27 16:22:49'),
(7, 'TRX-1766823776', '2025-12-27', 'pending', '[{\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}]', 12000, 0, 0, '2025-12-27 16:22:56', '2025-12-27 16:22:56'),
(8, 'TRX-1766823843', '2025-12-27', 'pending', '[{\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}, {\"qty\": 1, \"nama\": \"Kopi\", \"harga\": 4000, \"subtotal\": 4000, \"produk_id\": 1}]', 16000, 0, 0, '2025-12-27 16:24:03', '2025-12-27 16:24:03'),
(9, 'TRX-1766828640', '2025-12-27', 'pending', '[{\"qty\": 2, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": 7}, {\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 1, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 8000, \"produk_id\": 6}, {\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}]', 34000, 0, 0, '2025-12-27 17:44:00', '2025-12-27 17:44:00'),
(10, 'TRX-1767746329', '2026-01-07', 'pending', '[{\"qty\": 2, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 10000, \"produk_id\": 2}, {\"qty\": 3, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 36000, \"produk_id\": 8}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 2, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": 4}, {\"qty\": 2, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 16000, \"produk_id\": 6}, {\"qty\": 1, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 7}]', 90000, 0, 0, '2026-01-07 08:38:49', '2026-01-07 08:38:49'),
(11, 'TRX-1767746330', '2026-01-07', 'pending', '[{\"qty\": 2, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 10000, \"produk_id\": 2}, {\"qty\": 3, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 36000, \"produk_id\": 8}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 2, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": 4}, {\"qty\": 2, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 16000, \"produk_id\": 6}, {\"qty\": 1, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 7}]', 90000, 0, 0, '2026-01-07 08:38:50', '2026-01-07 08:38:50'),
(12, 'TRX-1767746619', '2026-01-07', 'pending', '[{\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}, {\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 5, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 40000, \"produk_id\": 6}, {\"qty\": 4, \"nama\": \"Es Americano\", \"harga\": 8000, \"subtotal\": 32000, \"produk_id\": 5}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 12000, \"produk_id\": 8}, {\"qty\": 2, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": 7}]', 117000, 0, 0, '2026-01-07 08:43:39', '2026-01-07 08:43:39'),
(13, 'TRX-1767784932', '2026-01-07', 'pending', '[{\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}, {\"qty\": 1, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 8000, \"produk_id\": 6}]', 13000, 0, 0, '2026-01-07 19:22:12', '2026-01-07 19:22:12'),
(14, 'TRX-1767830664', '2026-01-08', 'pending', '[{\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 2, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 24000, \"produk_id\": 8}]', 31000, 0, 0, '2026-01-08 08:04:24', '2026-01-08 08:04:24'),
(15, 'TRX-1767830718', '2026-01-08', 'pending', '[{\"qty\": 5, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 35000, \"produk_id\": 7}, {\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 1, \"nama\": \"Kopi\", \"harga\": 4000, \"subtotal\": 4000, \"produk_id\": 1}]', 46000, 0, 0, '2026-01-08 08:05:18', '2026-01-08 08:05:18'),
(16, 'TRX-1768185605', '2026-01-12', 'pending', '[{\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 1, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 12000, \"produk_id\": 8}, {\"qty\": 2, \"nama\": \"Kentang Goreng\", \"harga\": 15000, \"subtotal\": 30000, \"produk_id\": 10}]', 49000, 0, 0, '2026-01-12 10:40:05', '2026-01-12 10:40:05'),
(17, 'TRX-1768384485', '2026-01-14', 'lunas', '[{\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}]', 7000, 10000, 3000, '2026-01-14 17:54:45', '2026-01-14 17:54:45'),
(18, 'TRX-1768384713', '2026-01-14', 'lunas', '[{\"qty\": 3, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 21000, \"produk_id\": 4}, {\"qty\": 1, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 12000, \"produk_id\": 8}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 7}, {\"qty\": 1, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 8000, \"produk_id\": 6}]', 55000, 60000, 5000, '2026-01-14 17:58:33', '2026-01-14 17:58:33'),
(19, 'TRX-20260114101746', '2026-01-14', 'lunas', '[{\"qty\": 2, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 24000, \"produk_id\": 8}, {\"qty\": 1, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 7}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Es Kopi Coklat\", \"harga\": 8000, \"subtotal\": 8000, \"produk_id\": 6}, {\"qty\": 2, \"nama\": \"Kentang Goreng\", \"harga\": 15000, \"subtotal\": 30000, \"produk_id\": 10}]', 76000, 100000, 24000, '2026-01-14 18:17:46', '2026-01-14 18:17:46'),
(20, 'TRX-20260114104027', '2026-01-14', 'lunas', '[{\"qty\": 6, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 42000, \"produk_id\": 4}]', 42000, 50000, 8000, '2026-01-14 18:40:27', '2026-01-14 18:40:27'),
(21, 'TRX-20260114104149', '2026-01-14', 'lunas', '[{\"qty\": 5, \"nama\": \"Nasi Goreng\", \"harga\": 12000, \"subtotal\": 60000, \"produk_id\": 8}, {\"qty\": 2, \"nama\": \"Kopi Gula Aren\", \"harga\": 7000, \"subtotal\": 14000, \"produk_id\": 7}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}]', 81000, 100000, 19000, '2026-01-14 18:41:49', '2026-01-14 18:41:49'),
(22, 'TRX-20260117033232', '2026-01-17', 'lunas', '[{\"qty\": 1, \"nama\": \"Kopi\", \"harga\": 4000, \"subtotal\": 4000, \"produk_id\": 1}, {\"qty\": 1, \"nama\": \"Es Nutrisari\", \"harga\": 5000, \"subtotal\": 5000, \"produk_id\": 2}, {\"qty\": 1, \"nama\": \"Kopi Susu\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 3}, {\"qty\": 1, \"nama\": \"Es Americano\", \"harga\": 8000, \"subtotal\": 8000, \"produk_id\": 5}, {\"qty\": 1, \"nama\": \"Mie Goreng\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 4}, {\"qty\": 1, \"nama\": \"Kentang Goreng\", \"harga\": 15000, \"subtotal\": 15000, \"produk_id\": 11}]', 46000, 50000, 4000, '2026-01-17 11:32:32', '2026-01-17 11:32:32'),
(23, 'TRX-20260117042341', '2026-01-17', 'lunas', '[{\"qty\": 1, \"nama\": \"Good Day Freeze\", \"harga\": 6000, \"subtotal\": 6000, \"produk_id\": 21}, {\"qty\": 1, \"nama\": \"Nasi Bakar\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 30}]', 13000, 20000, 7000, '2026-01-17 12:23:41', '2026-01-17 12:23:41'),
(24, 'TRX-20260117042352', '2026-01-17', 'lunas', '[{\"qty\": 1, \"nama\": \"Good Day Freeze\", \"harga\": 6000, \"subtotal\": 6000, \"produk_id\": 21}, {\"qty\": 1, \"nama\": \"Nasi Bakar\", \"harga\": 7000, \"subtotal\": 7000, \"produk_id\": 30}]', 13000, 20000, 7000, '2026-01-17 12:23:52', '2026-01-17 12:23:52');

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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$12$p8y4BxT5N044LwXHvWoRK.dLDD9H0Em4cYn47wLepJLZaNNUldYIG', NULL, '2025-12-27 16:04:56', '2025-12-27 16:04:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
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
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
