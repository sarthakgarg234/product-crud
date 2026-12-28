-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2026 at 09:32 AM
-- Server version: 8.4.13-0ubuntu0.26.04.1
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `product_crud`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `properties`, `ip_address`, `created_at`) VALUES
(10, 6, 'auth.registered', NULL, NULL, 'Account created', NULL, '127.0.0.1', '2026-12-18 05:13:44'),
(11, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-18 05:13:47'),
(12, 6, 'auth.verified', NULL, NULL, 'Email verified', NULL, '127.0.0.1', '2026-12-18 05:14:01'),
(13, 6, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-18 05:14:39'),
(14, 7, 'auth.registered', NULL, NULL, 'Account created', NULL, '127.0.0.1', '2026-12-18 05:15:14'),
(15, 7, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-18 05:15:17'),
(16, 7, 'auth.verified', NULL, NULL, 'Email verified', NULL, '127.0.0.1', '2026-12-18 05:15:27'),
(17, 7, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-18 05:15:34'),
(18, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-18 05:15:40'),
(19, 6, 'created', 'App\\Models\\Category', 5, 'Category \"Pro\" created', '{\"new\": {\"name\": \"Pro\"}}', '127.0.0.1', '2026-12-18 06:14:50'),
(20, 6, 'created', 'App\\Models\\Category', 6, 'Category \"Nova\" created', '{\"new\": {\"name\": \"Nova\"}}', '127.0.0.1', '2026-12-18 06:14:53'),
(21, 6, 'created', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" created', '{\"new\": {\"name\": \"Boat Airpod\", \"image\": \"products/pjjYbuAqlHDJJhocj6niFLxkZqKoZvn8A49AFOvH.jpg\", \"price\": \"1000\", \"stock\": \"10\", \"category_id\": \"5\", \"description\": null}}', '127.0.0.1', '2026-12-18 06:15:09'),
(22, 6, 'created', 'App\\Models\\Product', 33, 'Product \"Boat Airpod\" created', '{\"new\": {\"name\": \"Boat Airpod\", \"image\": \"products/JbPVg6WdaTcmwCqZdzZZFZD5UxXkbJ3ENhyOWGI9.jpg\", \"price\": \"2000\", \"stock\": \"10\", \"category_id\": \"6\", \"description\": null}}', '127.0.0.1', '2026-12-18 06:15:22'),
(23, 6, 'updated', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": \"20\"}, \"old\": {\"stock\": 10}}', '127.0.0.1', '2026-12-18 06:26:22'),
(24, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-20 22:53:54'),
(25, 6, 'deleted', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" moved to trash', NULL, '127.0.0.1', '2026-12-21 00:26:43'),
(26, 6, 'restored', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" restored', NULL, '127.0.0.1', '2026-12-21 00:26:46'),
(27, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-21 05:11:30'),
(28, 6, 'created', 'App\\Models\\Product', 34, 'Product \"Nirvana\" created', '{\"new\": {\"name\": \"Nirvana\", \"image\": \"products/MDZ9EDab1xdoYDJFeaTnTqhwrcTAofIn8WVG6Mmj.jpg\", \"price\": \"1999\", \"stock\": \"10\", \"category_id\": \"5\", \"description\": \"Nirvana Ion, 120H Battery,Quad Mic,ENx,In-Ear Detection,Dual EQ Modes,BEAST Mode Bluetooth Headset 75% 7,990 ₹1,999\"}}', '127.0.0.1', '2026-12-21 05:29:34'),
(29, 6, 'created', 'App\\Models\\Category', 7, 'Category \"Ion ANC Pro\" created', '{\"new\": {\"name\": \"Ion ANC Pro\"}}', '127.0.0.1', '2026-12-21 05:33:30'),
(30, 6, 'updated', 'App\\Models\\Product', 34, 'Product \"Nirvana\" updated', '{\"new\": {\"category_id\": \"7\"}, \"old\": {\"category_id\": 5}}', '127.0.0.1', '2026-12-21 05:33:39'),
(31, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-21 07:43:14'),
(32, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-21 23:13:06'),
(33, 6, 'updated', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": 5}, \"old\": {\"stock\": 20}}', '127.0.0.1', '2026-12-21 23:13:58'),
(34, 6, 'updated', 'App\\Models\\Product', 33, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": 5}, \"old\": {\"stock\": 10}}', '127.0.0.1', '2026-12-21 23:13:58'),
(35, 6, 'updated', 'App\\Models\\Product', 34, 'Product \"Nirvana\" updated', '{\"new\": {\"stock\": 5}, \"old\": {\"stock\": 10}}', '127.0.0.1', '2026-12-21 23:13:58'),
(36, 6, 'updated', 'App\\Models\\Product', 34, 'Product \"Nirvana\" updated', '{\"new\": {\"price\": \"999.00\", \"stock\": \"10\"}, \"old\": {\"price\": \"1999.00\", \"stock\": 5}}', '127.0.0.1', '2026-12-21 23:15:07'),
(37, 6, 'updated', 'App\\Models\\Product', 34, 'Product \"Nirvana\" updated', '{\"new\": {\"stock\": \"20\"}, \"old\": {\"stock\": 10}}', '127.0.0.1', '2026-12-21 23:15:13'),
(38, 6, 'deleted', 'App\\Models\\Product', 34, 'Product \"Nirvana\" moved to trash', NULL, '127.0.0.1', '2026-12-22 00:10:36'),
(39, 6, 'deleted', 'App\\Models\\Product', 33, 'Product \"Boat Airpod\" moved to trash', NULL, '127.0.0.1', '2026-12-22 00:10:38'),
(40, 6, 'deleted', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" moved to trash', NULL, '127.0.0.1', '2026-12-22 00:10:40'),
(41, 6, 'restored', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" restored', NULL, '127.0.0.1', '2026-12-22 00:10:49'),
(42, 6, 'restored', 'App\\Models\\Product', 33, 'Product \"Boat Airpod\" restored', NULL, '127.0.0.1', '2026-12-22 00:10:50'),
(43, 6, 'restored', 'App\\Models\\Product', 34, 'Product \"Nirvana\" restored', NULL, '127.0.0.1', '2026-12-22 00:10:50'),
(44, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-24 01:07:36'),
(45, 6, 'created', 'App\\Models\\Category', 8, 'Category \"Plus 550\" created', '{\"new\": {\"name\": \"Plus 550\"}}', '127.0.0.1', '2026-12-24 01:09:16'),
(46, 6, 'created', 'App\\Models\\Product', 35, 'Product \"Boat Rockerz\" created', '{\"new\": {\"name\": \"Boat Rockerz\", \"image\": \"products/P52N04IQwf8LgHHuNb0IRldKqAcDD2fhvnXmy64W.jpg\", \"price\": \"2299\", \"stock\": \"30\", \"category_id\": \"8\", \"description\": \"Wireless Headphones with 100H Playback, 50mm Drivers & boAt Signature Sound\"}}', '127.0.0.1', '2026-12-24 01:12:44'),
(47, 6, 'updated', 'App\\Models\\Product', 33, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": \"10\"}, \"old\": {\"stock\": 5}}', '127.0.0.1', '2026-12-24 01:13:40'),
(48, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-24 04:56:17'),
(49, 6, 'created', 'App\\Models\\Category', 9, 'Category \"Xtend\" created', '{\"new\": {\"name\": \"Xtend\"}}', '127.0.0.1', '2026-12-24 04:58:39'),
(50, 6, 'created', 'App\\Models\\Product', 36, 'Product \"Boat\" created', '{\"new\": {\"name\": \"Boat\", \"image\": \"products/sNprl0HGu7P42iBTPvWjC3SwpMJVNqfi28g5CLqy.png\", \"price\": \"1299\", \"stock\": \"40\", \"category_id\": \"9\", \"description\": null}}', '127.0.0.1', '2026-12-24 04:59:50'),
(51, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 22:45:50'),
(52, 6, 'created', 'App\\Models\\Category', 10, 'Category \"Plus 311\" created', '{\"new\": {\"name\": \"Plus 311\"}}', '127.0.0.1', '2026-12-27 23:11:51'),
(53, 6, 'created', 'App\\Models\\Product', 37, 'Product \"Boat Airpod\" created', '{\"new\": {\"name\": \"Boat Airpod\", \"price\": \"1099\", \"stock\": \"50\", \"category_id\": \"10\", \"description\": \"Wireless Earbuds with 50 Hours Playback, Dual Mics with ENx™ Technology, BEAST™ Mode, ASAP™ Charge\"}}', '127.0.0.1', '2026-12-27 23:12:20'),
(54, 6, 'updated', 'App\\Models\\Product', 37, 'Product \"Boat Airpod\" gallery updated', NULL, '127.0.0.1', '2026-12-27 23:12:20'),
(55, 6, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-27 23:17:26'),
(56, 7, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 23:17:39'),
(57, 7, 'created', 'App\\Models\\Category', 11, 'Category \"Harry Potter Edition\" created', '{\"new\": {\"name\": \"Harry Potter Edition\"}}', '127.0.0.1', '2026-12-27 23:18:20'),
(58, 7, 'created', 'App\\Models\\Product', 38, 'Product \"Boat Airpod\" created', '{\"new\": {\"name\": \"Boat Airpod\", \"price\": \"1899\", \"stock\": \"10\", \"category_id\": \"11\", \"description\": \"35dB ANC & 55H Playback featuring Spatial Audio\"}}', '127.0.0.1', '2026-12-27 23:18:45'),
(59, 7, 'updated', 'App\\Models\\Product', 38, 'Product \"Boat Airpod\" gallery updated', NULL, '127.0.0.1', '2026-12-27 23:18:45'),
(60, 7, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-27 23:18:54'),
(61, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 23:18:59'),
(62, 6, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-27 23:29:23'),
(63, 7, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 23:29:33'),
(64, 7, 'profile.password_changed', 'App\\Models\\User', 7, 'Password changed', NULL, '127.0.0.1', '2026-12-27 23:30:29'),
(65, 7, 'profile.updated', 'App\\Models\\User', 7, 'Profile updated', '{\"new\": {\"name\": \"Rahul Garg\"}, \"old\": {\"name\": \"Sarthak Garg\"}}', '127.0.0.1', '2026-12-27 23:31:56'),
(66, 7, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-27 23:32:01'),
(67, 7, 'auth.failed', NULL, NULL, 'Failed login attempt', NULL, '127.0.0.1', '2026-12-27 23:32:11'),
(68, 7, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 23:32:20'),
(69, 7, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-27 23:32:25'),
(70, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-27 23:32:32'),
(71, 6, 'updated', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": \"0\"}, \"old\": {\"stock\": 5}}', '127.0.0.1', '2026-12-28 02:28:02'),
(72, 6, 'updated', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" updated', '{\"new\": {\"stock\": \"6\"}, \"old\": {\"stock\": 0}}', '127.0.0.1', '2026-12-28 02:28:18'),
(73, 6, 'updated', 'App\\Models\\Product', 32, 'Product \"Boat Airpod\" gallery updated', NULL, '127.0.0.1', '2026-12-28 02:28:18'),
(74, 6, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-28 03:50:38'),
(75, 6, 'auth.login', NULL, NULL, 'Logged in', NULL, '127.0.0.1', '2026-12-28 03:50:54'),
(76, 6, 'auth.logout', NULL, NULL, 'Logged out', NULL, '127.0.0.1', '2026-12-28 03:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `created_at`, `updated_at`) VALUES
(5, 6, 'Pro', '2026-12-18 06:14:50', '2026-12-18 06:14:50'),
(6, 6, 'Nova', '2026-12-18 06:14:53', '2026-12-18 06:14:53'),
(7, 6, 'Ion ANC Pro', '2026-12-21 05:33:30', '2026-12-21 05:33:30'),
(8, 6, 'Plus 550', '2026-12-24 01:09:16', '2026-12-24 01:09:16'),
(9, 6, 'Xtend', '2026-12-24 04:58:39', '2026-12-24 04:58:39'),
(10, 6, 'Plus 311', '2026-12-27 23:11:51', '2026-12-27 23:11:51'),
(11, 7, 'Harry Potter Edition', '2026-12-27 23:18:20', '2026-12-27 23:18:20');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `attempts` smallint UNSIGNED NOT NULL,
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
(4, '2026_12_18_044344_create_products_table', 1),
(5, '2026_12_18_055615_create_categories_table', 2),
(6, '2026_12_18_055616_add_category_and_image_to_products_table', 2),
(7, '2026_12_18_061735_add_user_id_to_products_and_categories_tables', 3),
(8, '2026_12_18_062125_add_soft_deletes_to_products_table', 3),
(9, '2026_12_18_064245_create_activities_table', 4),
(10, '2026_12_18_103433_add_is_admin_to_users_table', 5),
(11, '2026_12_22_043622_create_product_histories_table', 6),
(12, '2026_12_22_100000_create_product_images_table', 7);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(32, 6, 5, 'Boat Airpod', NULL, 1000.00, 6, 'products/pjjYbuAqlHDJJhocj6niFLxkZqKoZvn8A49AFOvH.jpg', '2026-12-18 06:15:09', '2026-12-28 02:28:18', NULL),
(33, 6, 6, 'Boat Airpod', NULL, 2000.00, 10, 'products/JbPVg6WdaTcmwCqZdzZZFZD5UxXkbJ3ENhyOWGI9.jpg', '2026-12-18 06:15:22', '2026-12-24 01:13:40', NULL),
(34, 6, 7, 'Nirvana', 'Nirvana Ion, 120H Battery,Quad Mic,ENx,In-Ear Detection,Dual EQ Modes,BEAST Mode Bluetooth Headset 75% 7,990 ₹1,999', 999.00, 20, 'products/MDZ9EDab1xdoYDJFeaTnTqhwrcTAofIn8WVG6Mmj.jpg', '2026-12-21 05:29:34', '2026-12-22 00:10:50', NULL),
(35, 6, 8, 'Boat Rockerz', 'Wireless Headphones with 100H Playback, 50mm Drivers & boAt Signature Sound', 2299.00, 30, 'products/P52N04IQwf8LgHHuNb0IRldKqAcDD2fhvnXmy64W.jpg', '2026-12-24 01:12:44', '2026-12-24 01:12:44', NULL),
(36, 6, 9, 'Boat', NULL, 1299.00, 40, 'products/sNprl0HGu7P42iBTPvWjC3SwpMJVNqfi28g5CLqy.png', '2026-12-24 04:59:50', '2026-12-24 04:59:50', NULL),
(37, 6, 10, 'Boat Airpod', 'Wireless Earbuds with 50 Hours Playback, Dual Mics with ENx™ Technology, BEAST™ Mode, ASAP™ Charge', 1099.00, 50, 'products/YPECMKcAneznFPQC1fguI8o4LOkFuvLQ9OmGZgxM.jpg', '2026-12-27 23:12:20', '2026-12-27 23:12:20', NULL),
(38, 7, 11, 'Boat Airpod', '35dB ANC & 55H Playback featuring Spatial Audio', 1899.00, 10, 'products/99pykwyVaaqibETSbYMnCMExdFvHZruwxpYcQkMt.jpg', '2026-12-27 23:18:45', '2026-12-27 23:18:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_histories`
--

CREATE TABLE `product_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `field` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_value` decimal(12,2) DEFAULT NULL,
  `new_value` decimal(12,2) NOT NULL,
  `source` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'edit',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_histories`
--

INSERT INTO `product_histories` (`id`, `product_id`, `user_id`, `field`, `old_value`, `new_value`, `source`, `created_at`) VALUES
(1, 32, NULL, 'stock', NULL, 20.00, 'import', '2026-12-21 23:09:32'),
(2, 32, NULL, 'price', NULL, 1000.00, 'import', '2026-12-21 23:09:32'),
(3, 33, NULL, 'stock', NULL, 10.00, 'import', '2026-12-21 23:09:32'),
(4, 33, NULL, 'price', NULL, 2000.00, 'import', '2026-12-21 23:09:32'),
(5, 34, NULL, 'stock', NULL, 10.00, 'import', '2026-12-21 23:09:32'),
(6, 34, NULL, 'price', NULL, 1999.00, 'import', '2026-12-21 23:09:32'),
(7, 32, 6, 'stock', 20.00, 5.00, 'bulk', '2026-12-21 23:13:58'),
(8, 33, 6, 'stock', 10.00, 5.00, 'bulk', '2026-12-21 23:13:58'),
(9, 34, 6, 'stock', 10.00, 5.00, 'bulk', '2026-12-21 23:13:58'),
(10, 34, 6, 'stock', 5.00, 10.00, 'edit', '2026-12-21 23:15:07'),
(11, 34, 6, 'price', 1999.00, 999.00, 'edit', '2026-12-21 23:15:07'),
(12, 34, 6, 'stock', 10.00, 20.00, 'edit', '2026-12-21 23:15:13'),
(13, 35, 6, 'stock', NULL, 30.00, 'create', '2026-12-24 01:12:44'),
(14, 35, 6, 'price', NULL, 2299.00, 'create', '2026-12-24 01:12:44'),
(15, 33, 6, 'stock', 5.00, 10.00, 'edit', '2026-12-24 01:13:40'),
(16, 36, 6, 'stock', NULL, 40.00, 'create', '2026-12-24 04:59:50'),
(17, 36, 6, 'price', NULL, 1299.00, 'create', '2026-12-24 04:59:50'),
(18, 37, 6, 'stock', NULL, 50.00, 'create', '2026-12-27 23:12:20'),
(19, 37, 6, 'price', NULL, 1099.00, 'create', '2026-12-27 23:12:20'),
(20, 38, 7, 'stock', NULL, 10.00, 'create', '2026-12-27 23:18:45'),
(21, 38, 7, 'price', NULL, 1899.00, 'create', '2026-12-27 23:18:45'),
(22, 32, 6, 'stock', 5.00, 0.00, 'edit', '2026-12-28 02:28:02'),
(23, 32, 6, 'stock', 0.00, 6.00, 'edit', '2026-12-28 02:28:18');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT '0',
  `position` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`, `is_main`, `position`, `created_at`, `updated_at`) VALUES
(1, 32, 'products/pjjYbuAqlHDJJhocj6niFLxkZqKoZvn8A49AFOvH.jpg', 1, 1, '2026-12-27 22:49:40', '2026-12-28 02:28:18'),
(2, 33, 'products/JbPVg6WdaTcmwCqZdzZZFZD5UxXkbJ3ENhyOWGI9.jpg', 1, 1, '2026-12-27 22:49:40', '2026-12-27 22:49:40'),
(3, 34, 'products/MDZ9EDab1xdoYDJFeaTnTqhwrcTAofIn8WVG6Mmj.jpg', 1, 1, '2026-12-27 22:49:40', '2026-12-27 22:49:40'),
(4, 35, 'products/P52N04IQwf8LgHHuNb0IRldKqAcDD2fhvnXmy64W.jpg', 1, 1, '2026-12-27 22:49:40', '2026-12-27 22:49:40'),
(5, 36, 'products/sNprl0HGu7P42iBTPvWjC3SwpMJVNqfi28g5CLqy.png', 1, 1, '2026-12-27 22:49:40', '2026-12-27 22:49:40'),
(6, 37, 'products/YPECMKcAneznFPQC1fguI8o4LOkFuvLQ9OmGZgxM.jpg', 1, 1, '2026-12-27 23:12:20', '2026-12-27 23:12:20'),
(7, 38, 'products/99pykwyVaaqibETSbYMnCMExdFvHZruwxpYcQkMt.jpg', 1, 1, '2026-12-27 23:18:45', '2026-12-27 23:18:45');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1W07QupvGyi4a19bGOLSEyEHq9KuwIXkMz6hfktt', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ5eWIxZUNoUFozZlp3WHZWNjY5OFpCOGRjeThCVm9uZ2FaWHdUY1llIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luP2luYWN0aXZlPTEiLCJyb3V0ZSI6ImxvZ2luIn19', 1798449735);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `is_admin`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(6, 'Sarthak Garg', 'sarthakgarg234@gmail.com', '2026-12-18 05:14:01', 1, '$2y$12$joV3/SNI/RVvWUDW1tRX2uVf3VJh.UggesSnfHhVZHjwYW7Ie4rtu', NULL, '2026-12-18 05:13:44', '2026-12-18 05:14:01'),
(7, 'Rahul Garg', 'sarthak.garg@ebizondigital.com', '2026-12-18 05:15:27', 0, '$2y$12$zXoHy/VBKk/ENWq8OmcFSeGK4s8NRtWoM94hzKFnbqxpcWbqBvz5G', NULL, '2026-12-18 05:15:13', '2026-12-27 23:31:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `activities_subject_type_subject_id_index` (`subject_type`,`subject_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_user_id_name_unique` (`user_id`,`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_user_id_foreign` (`user_id`);

--
-- Indexes for table `product_histories`
--
ALTER TABLE `product_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_histories_user_id_foreign` (`user_id`),
  ADD KEY `product_histories_product_id_field_created_at_index` (`product_id`,`field`,`created_at`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_position_index` (`product_id`,`position`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `product_histories`
--
ALTER TABLE `product_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_histories`
--
ALTER TABLE `product_histories`
  ADD CONSTRAINT `product_histories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
