-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2025 at 03:37 PM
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
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('aisyah20@gmail.com|127.0.0.1', 'i:2;', 1754147136),
('aisyah20@gmail.com|127.0.0.1:timer', 'i:1754147136;', 1754147136);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guest_token` char(36) DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `coupon_name` varchar(255) NOT NULL,
  `coupon_discount` varchar(255) NOT NULL,
  `coupon_validity` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `course_image` varchar(255) DEFAULT NULL,
  `course_title` text DEFAULT NULL,
  `course_name` text DEFAULT NULL,
  `course_name_slug` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `resources` varchar(255) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `duration` decimal(8,2) DEFAULT NULL,
  `selling_price` int(11) DEFAULT NULL,
  `discount_price` int(11) DEFAULT NULL,
  `prerequisites` text DEFAULT NULL,
  `bestseller` varchar(255) DEFAULT NULL,
  `featured` varchar(255) DEFAULT NULL,
  `highestrated` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=Inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_goals`
--

CREATE TABLE `course_goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `goal_name` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_lectures`
--

CREATE TABLE `course_lectures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `lecture_title` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `video_duration` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `section_title` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fukushuus`
--

CREATE TABLE `fukushuus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuus`
--

INSERT INTO `fukushuus` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'A1 - 0', 'jepang', 'Hiraukan ini sample', '2025-06-29 01:03:42', '2025-07-27 04:41:16'),
(2, 'A1A', 'pt-yemi', 'Batch 01 PT YEMI 2024', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(4, 'A1B', 'pt-yemi-02', 'Batch 02 PT YEMI 2024', '2025-07-27 04:35:22', '2025-07-27 04:35:22'),
(5, 'A1C', 'pt-ympi', 'Batch 01 PT YMPI 2024', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(6, 'A1D', 'regular', 'Batch 01 - Regular', '2025-07-27 04:40:45', '2025-07-27 04:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `fukushuu_materials`
--

CREATE TABLE `fukushuu_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuu_materials`
--

INSERT INTO `fukushuu_materials` (`id`, `fukushuu_id`, `title`, `description`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 1, 'Katakana V1', 'Belajar dengan benar', 'materi/AFEhY0PenC5pev0LxzMnEv5ygZlyWWwO3Zy2O4nI.pdf', '2025-06-29 01:05:04', '2025-06-29 01:05:04');

-- --------------------------------------------------------

--
-- Table structure for table `fukushuu_meets`
--

CREATE TABLE `fukushuu_meets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `meeting_link` varchar(255) NOT NULL,
  `scheduled_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuu_meets`
--

INSERT INTO `fukushuu_meets` (`id`, `fukushuu_id`, `title`, `description`, `meeting_link`, `scheduled_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Meet traine', 'Silahkan ikuti', 'https://phinma-edu-ph.zoom.us/j/81085387342?pwd=GTwJHTtYiZCSKoqUqbjpyW5mLdlpHW.1', '2025-07-18 07:46:00', '2025-07-24 20:42:46', '2025-07-24 20:42:46'),
(2, 1, 'Meet katakana', 'Silahkan ikutan', 'https://phinma-edu-ph.zoom.us/j/81085387342?pwd=GTwJHTtYiZCSKoqUqbjpyW5mLdlpHW.1', '2025-07-19 07:43:00', '2025-07-24 20:43:50', '2025-07-24 20:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `fukushuu_tests`
--

CREATE TABLE `fukushuu_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuu_tests`
--

INSERT INTO `fukushuu_tests` (`id`, `fukushuu_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Test Katakana', 'Kerjakan dengan teliti', '2025-06-29 01:06:04', '2025-06-29 01:06:04'),
(2, 1, 'Test Hiragana', 'Harap kerjakan dengan teliti', '2025-06-29 01:43:32', '2025-06-29 01:43:32');

-- --------------------------------------------------------

--
-- Table structure for table `fukushuu_test_questions`
--

CREATE TABLE `fukushuu_test_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_test_id` bigint(20) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuu_test_questions`
--

INSERT INTO `fukushuu_test_questions` (`id`, `fukushuu_test_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`, `created_at`, `updated_at`) VALUES
(1, 1, 'お金がなくなったらどうしますか？', '仕事を探す', '食べてください', '私たちは飲みます', 'たぶん来年', 'A', '2025-06-29 01:07:43', '2025-06-29 01:07:43'),
(2, 1, '誰かが助けを求めてきたらどうしますか？', '仕事を探す', 'シャワーを浴びてください', 'ヘルプ', '走ろう', 'C', '2025-06-29 01:10:47', '2025-06-29 01:10:47'),
(3, 2, 'Apakah kamu bisa bahasa jepang ?', 'tidak', 'bisa', 'sedikit', 'tidak sama sekali', 'B', '2025-06-29 02:03:08', '2025-06-29 02:03:08');

-- --------------------------------------------------------

--
-- Table structure for table `fukushuu_user`
--

CREATE TABLE `fukushuu_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('student','instructor') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fukushuu_user`
--

INSERT INTO `fukushuu_user` (`id`, `fukushuu_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(2, 1, 2, 'instructor', '2025-06-29 01:03:42', '2025-07-27 04:41:16'),
(3, 1, 4, 'student', '2025-06-29 08:46:26', '2025-07-27 04:41:16'),
(4, 1, 3, 'student', '2025-06-29 08:46:35', '2025-07-27 04:41:16'),
(5, 2, 5, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(6, 2, 6, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(7, 2, 7, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(8, 2, 8, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(9, 2, 9, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(10, 2, 10, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(11, 2, 11, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(12, 2, 12, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(13, 2, 13, 'student', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(14, 2, 34, 'instructor', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(15, 2, 41, 'instructor', '2025-07-27 04:32:37', '2025-07-27 04:32:37'),
(16, 4, 14, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(17, 4, 15, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(18, 4, 16, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(19, 4, 17, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(20, 4, 18, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(21, 4, 19, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(22, 4, 20, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(23, 4, 21, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(24, 4, 22, 'student', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(25, 4, 34, 'instructor', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(26, 4, 40, 'instructor', '2025-07-27 04:35:22', '2025-07-27 04:38:29'),
(27, 5, 26, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(28, 5, 27, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(29, 5, 28, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(30, 5, 29, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(31, 5, 30, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(32, 5, 31, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(33, 5, 32, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(34, 5, 33, 'student', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(35, 5, 35, 'instructor', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(36, 5, 41, 'instructor', '2025-07-27 04:38:07', '2025-07-27 04:38:07'),
(37, 4, 23, 'student', '2025-07-27 04:38:29', '2025-07-27 04:38:29'),
(38, 6, 36, 'student', '2025-07-27 04:40:45', '2025-07-27 04:40:45'),
(39, 6, 37, 'student', '2025-07-27 04:40:45', '2025-07-27 04:40:45'),
(40, 6, 38, 'student', '2025-07-27 04:40:45', '2025-07-27 04:40:45'),
(41, 6, 39, 'student', '2025-07-27 04:40:45', '2025-07-27 04:40:45'),
(42, 6, 40, 'instructor', '2025-07-27 04:40:45', '2025-07-27 04:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `info_boxes`
--

CREATE TABLE `info_boxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `icon` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meets`
--

CREATE TABLE `meets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `schedule` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_28_174557_create_categories_table', 1),
(5, '2025_01_30_033840_create_sub_categories_table', 1),
(6, '2025_02_04_174735_create_sliders_table', 1),
(7, '2025_02_08_180721_create_info_boxes_table', 1),
(8, '2025_02_21_032758_create_courses_table', 1),
(9, '2025_02_22_023806_create_course_goals_table', 1),
(10, '2025_03_08_022906_create_course_sections_table', 1),
(11, '2025_03_08_023029_create_course_lectures_table', 1),
(12, '2025_04_21_032032_create_wishlists_table', 1),
(13, '2025_05_01_135504_create_carts_table', 1),
(14, '2025_05_11_032228_create_coupons_table', 1),
(15, '2025_05_18_153021_create_stripes_table', 1),
(16, '2025_05_24_170819_create_payments_table', 1),
(17, '2025_05_24_172105_create_orders_table', 1),
(18, '2025_06_21_201256_create_fukushuus_table', 1),
(19, '2025_06_21_201549_create_fukushuu_user_table', 1),
(20, '2025_06_21_211803_create_fukushuu_meets_table', 1),
(21, '2025_06_21_214221_create_meets_table', 1),
(22, '2025_06_27_131009_create_fukushuu_materials_table', 1),
(23, '2025_06_27_135020_create_fukushuu_tests_table', 1),
(24, '2025_06_27_135651_create_fukushuu_test_questions_table', 1),
(25, '2025_06_28_031526_create_notifications_table', 1),
(26, '2025_06_29_070817_create_user_test_answers_table', 1),
(27, '2025_07_26_020038_create_answers_table', 2),
(28, '2025_07_26_042642_add_is_correct_to_user_test_answers', 2),
(29, '2025_07_27_033222_add_noreg_to_users_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `course_title` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `cash_delivery` varchar(255) DEFAULT NULL,
  `total_amount` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `invoice_no` varchar(255) DEFAULT NULL,
  `order_date` varchar(255) DEFAULT NULL,
  `order_month` varchar(255) DEFAULT NULL,
  `order_year` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2qAAA3qPbX7gyNJ7jgVNs6iDnx3ZAt13Pb8p0eYQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVlRkbTlhSndpZlFCRHlteWJHd1QwaGpqRzFrN0F2dnJ0dFIzNE5kVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fX0=', 1754208303),
('ZFB4WJ6QBKGySx5YXXYbud2InxCPacKeoVBAfw4i', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ2ozSUhHMnRxZ29jTjJDd2hlQWh1cXp6S2NmdTFCUWliWjloTGFidCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1754206307);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `short_description` text NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stripes`
--

CREATE TABLE `stripes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `publish_key` varchar(255) DEFAULT NULL,
  `secret_key` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `noreg` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('user','instructor','admin') NOT NULL DEFAULT 'user',
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `bio` longtext DEFAULT NULL,
  `day` int(11) DEFAULT NULL,
  `month` varchar(255) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `experience` longtext DEFAULT NULL,
  `gender` enum('male','female') NOT NULL DEFAULT 'male',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `noreg`, `first_name`, `last_name`, `name`, `email`, `email_verified_at`, `password`, `photo`, `phone`, `address`, `role`, `status`, `bio`, `day`, `month`, `year`, `city`, `country`, `experience`, `gender`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Admin', 'Zenpo', 'Admin Zenpo', 'zenpo@gmail.com', NULL, '$2y$12$OE1gGQoylq4pERAijBix4.d99si531CRO2odHsOYGScykiod.4sBq', 'http://127.0.0.1:8000/upload/user/68860d23d3883.jpg', '088976986722', 'Karawang Klari Gintung', 'admin', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'female', NULL, NULL, '2025-07-27 04:28:37'),
(2, NULL, 'Athaya', 'Shafa Nashwa', 'Athaya Shafa Nashwa', 'athaya20@gmail.com', NULL, '$2y$12$M5W.GUudVLgkKhpOF5UMxONribEw1D19BEHyfBGCzbFDdzRumQDpW', 'http://127.0.0.1:8000/upload/user/6860f21e7d6a3.jpg', '087787117498', 'Karawang', 'instructor', '1', 'Aku seorang grafik desainer profesional', NULL, NULL, NULL, 'Bogor', 'Indonesia', 'Graphic Designer', 'male', NULL, '2025-06-29 00:30:07', '2025-06-29 00:58:22'),
(3, NULL, 'Yusril', 'Mubaroq', 'Yusril Mubaroq', 'yusrilmubaroq21@gmail.com', NULL, '$2y$12$vStHuA7ygJyxPyF7HCtQTe3HQEIyYmZQFF0cQh/6.EBrX1RD4IHia', 'http://127.0.0.1:8000/upload/user/6860f1cd9c53b.jpeg', '081802112956', 'Cibeureum', 'user', '1', 'Aku seorang IT', NULL, NULL, NULL, 'Kota Tasikmalaya', 'Indonesia', 'IT Application', 'male', NULL, '2025-06-29 00:31:31', '2025-07-26 20:10:26'),
(4, NULL, 'Syaeful', 'Bachtiar', 'Syaeful Bachtiar', 'syaeful20@gmail.com', NULL, '$2y$12$dDfEv7IaGRbtwu1UhRdqFe326cDsITLOA7DsWxHs01sBLdo.GDd/S', NULL, NULL, NULL, 'user', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-06-29 08:46:02', '2025-06-29 08:46:09'),
(5, 'YEMI01-001', 'Abdurrahman', 'Yusuf', 'Abdurrahman Yusuf', 'abdurrahmanyusuf@gmail.com', NULL, '$2y$12$a4O3dbqKmP/2c9/A7uxxZ.mC0bDTgWw66xwvv8tFHXeLJHss/Esb2', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:48:38', '2025-07-26 20:48:38'),
(6, 'YEMI01-002', 'Angga', 'Adhitya', 'Angga Adhitya', 'anggaadhitya@gmail.com', NULL, '$2y$12$e6pxjR7joTr42urF8.EApeWZh4Uyw8.o/vLDgaEf3IRAPdY1VsRS.', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:50:27', '2025-07-26 20:50:27'),
(7, 'YEMI01-003', 'Ferry', 'Herdhiyanto', 'Ferry Herdhiyanto', 'ferryherdhiyanto@gmail.com', NULL, '$2y$12$mAjmxfpCNdVevC981FS2nuhn0FGoknKnXwhyxInEwWXbqelO/n9g2', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:52:06', '2025-07-26 20:52:06'),
(8, 'YEMI01-004', 'Frenky', 'Cahya Purnama', 'Frenky Cahya Purnama', 'frenkycahya@gmail.com', NULL, '$2y$12$314bG5eu8jaPQFba4692XuI2u/w7LqC29JlthLNRJZArAAw5kYnlC', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:53:51', '2025-07-26 20:53:51'),
(9, 'YEMI01-005', 'Iswandhari', 'Widyas Anggraini', 'Iswandhari Widyas Anggraini', 'iswandhari@gmail.com', NULL, '$2y$12$pr8rnPbFeEV.ePVYFiQSyuwDL7XEGDrvHMMyQP7e6WI8OXa.oN6Fe', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:55:25', '2025-07-26 20:55:25'),
(10, 'YEMI01-006', 'Mar\'atul', 'Farikhah', 'Mar\'atul Farikhah', 'Mar\'atul@gmail.com', NULL, '$2y$12$.rHfPJw83NVsL.YbXAmerejdQ6dwio1yrypDkyJHoLfNU0o0ZYBi2', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:57:01', '2025-07-26 20:57:01'),
(11, 'YEMI01-007', 'Muhammad Faiz', 'Ardiansyah', 'Muhammad Faiz Ardiansyah', 'muhammadfaiz@gmail.com', NULL, '$2y$12$nPIrWAkbTCSO.w9PWddUXeDQVW/0hy3UDxH/6YO5ZyYFbr74FxiXe', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 20:59:29', '2025-07-26 20:59:29'),
(12, 'YEMI01-008', 'Nunun', 'Hilyatul Masun', 'Nunun Hilyatul Masun', 'nununhilyatul@gmail.com', NULL, '$2y$12$hch4enCzkFvLIroSg6oCbufNeb7lnuSA2x12/M/sf9a/vb7bT/SS6', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:00:47', '2025-07-26 21:00:47'),
(13, 'YEMI01-009', 'Suhadak', '01', 'Suhadak', 'suhadak@gmail.com', NULL, '$2y$12$wqnG8/MIntMBZzfORcJF0e3HHBMqEvdqCj3LpnMOAySsmkQuVrTMC', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:02:31', '2025-07-26 21:02:31'),
(14, 'YEMI02-001', 'Mochammad', 'Romdhoni', 'Mochammad Romdhoni', 'romdhoni@gmail.com', NULL, '$2y$12$MH9I/HyXM3LNFng1pURH8uJxrXd2DrBLAgOevAUVUiW7rNiCAknpy', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:03:46', '2025-07-26 21:03:46'),
(15, 'YEMI02-002', 'Farhan', 'Ali Imron', 'Farhan Ali Imron', 'farhanali@gmail.com', NULL, '$2y$12$csgZeLy0IU9H3MN.s6nGSeylnpch/MCdJMTa17Jr6u7rqHx3XY7JK', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:05:15', '2025-07-26 21:05:15'),
(16, 'YEMI02-003', 'Naufal', 'Haedir Hilal', 'Naufal Haedir Hilal', 'naufalhaedir@gmail.com', NULL, '$2y$12$nP8Yp4PFWcZ40b5Ft1wlgu4oMJ79BrGCccMJeNSAmneaeRVpy0IO6', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:06:35', '2025-07-26 21:06:35'),
(17, 'YEMI02-004', 'Muhammad Taufik', 'Prayitno', 'Muhammad Taufik Prayitno', 'muhammadtaufik@gmail.com', NULL, '$2y$12$F9k/6gk1VxwJMdjE4gtm5O2/Esy6v5b4BmxBX0Imm/Eb7y4SbmMtG', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:08:10', '2025-07-26 21:08:10'),
(18, 'YEMI02-005', 'Imron', 'Rosyadi', 'Imron Rosyadi', 'imronrosyadi@gmail.com', NULL, '$2y$12$OV9t8CLef51Jlx0E4xUMwesSJ6o0MtAN7OHlpmEVO6EK7A8Es3vyS', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:09:11', '2025-07-26 21:09:11'),
(19, 'YEMI02-006', 'Erwin', 'Yulianto', 'Erwin Yulianto', 'erwinyulianto@gmail.com', NULL, '$2y$12$qRQd5rUG1upIEixYdqRHduoUXr5Td8JWefhTa9ao6GUjMLh8oFouK', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:10:28', '2025-07-26 21:10:28'),
(20, 'YEMI02-007', 'Muhammad Wildan', 'Triyanto', 'Muhammad Wildan Triyanto', 'wildantriyanto@gmail.com', NULL, '$2y$12$OQng0m9sLulSWvmSAhdtzOqZKmrpysKxbsv47rK92lJWJ7Q6IvGIe', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:11:51', '2025-07-26 21:11:51'),
(21, 'YEMI02-008', 'Muhammad Billy', 'Rahman', 'Muhammad Billy Rahman', 'billyrahman@gmail.com', NULL, '$2y$12$UE2hkthwYJmi07b7Kvub6.nJkMLPQx0vtVGQs2P/sa/jWa7frrIpm', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:13:58', '2025-07-26 21:13:58'),
(22, 'YEMI02-009', 'Iswadi', '01', 'Iswadi', 'iswadi@gmail.com', NULL, '$2y$12$i297Gll7OtDANIc3M9yice8sbj3Hu3L.bgzymTqun1wZpfx.fdXRi', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:15:09', '2025-07-26 21:15:09'),
(23, 'YEMI02-010', 'Wahyu', 'Kamiludin', 'Wahyu Kamiludin', 'wahyukamiludin@gmail.com', NULL, '$2y$12$viRGehjHwFrFHsNe9TEUSunW6jNCCixf4rt98VJocQ84NWzcU7b8q', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:16:09', '2025-07-26 21:16:09'),
(24, 'YMPI01-001', 'Evi', 'Nur Cholifah', 'Evi Nur Cholifah', 'evinur@gmail.com', NULL, '$2y$12$.t0ohWqo98MQN2pV1GhdyeI6m9Byzm.zHKKJehR8UDj4sUErVtyQ.', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:18:34', '2025-07-26 21:18:34'),
(25, 'YMPI01-002', 'Fathor', 'Rahman', 'Fathor Rahman', 'fathorrahman@gmail.com', NULL, '$2y$12$axZz5s60P8ymTBGK267jIeb.pjCieDIz1Osrh6/zGeHTLE6isW.Qy', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:22:39', '2025-07-26 21:22:39'),
(26, 'YMPI01-003', 'Ipung', 'Dwi Setiawan', 'Ipung Dwi Setiawan', 'ipungdwi@gmail.com', NULL, '$2y$12$WNiSGlMwq1mIGdf5hJMsrOMCsI1f1OCvt3XkNZdNdvkZciJYOD23m', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:25:29', '2025-07-26 21:25:29'),
(27, 'YMPI01-004', 'Lailatul', 'Chusnah', 'Lailatul Chusnah', 'lailatulchusnah@gmail.com', NULL, '$2y$12$m.02dwB6zC8ykanKtO2JUO.npMjrm/9hD8uG0wqVPgWQiZVhyUlmC', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:28:31', '2025-07-26 21:28:31'),
(28, 'YMPI01-005', 'Muhammad Ikhlas', 'Dermawan', 'Muhammad Ikhlas Dermawan', 'muhammadikhlas@gmail.com', NULL, '$2y$12$WLePaHNucsiaaLKW/D.AYOShrA0kbiQ7DUo0fUw779FfQi1Vpvqw.', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:30:19', '2025-07-26 21:30:19'),
(29, 'YMPI01-006', 'Rani', 'Nurdiyana Sara', 'Rani Nurdiyana Sara', 'raninurdiyana@gmail.com', NULL, '$2y$12$gihMlrOVcCsBsr53XnEWteg5GRxRj0w.NDTNfQ1rAhwTZZMX3csrq', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:31:39', '2025-07-26 21:31:39'),
(30, 'YMPI01-007', 'Rio', 'Irvansyah', 'Rio Irvansyah', 'rioirvansyah@gmail.com', NULL, '$2y$12$vNxnaTLSfHlveO2FdbIvVOCkGoTCaNCiYVl9DG3G9XyYXZdXqI8Py', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:32:46', '2025-07-26 21:32:46'),
(31, 'YMPI01-008', 'Sutrisno', '(C)', 'Sutrisno', 'sutrisno@gmail.com', NULL, '$2y$12$7ZmGXDosbpJKait4m0Gi0.QLEXrnDo8CZnDJAlhGDSLgRcU0nWxlW', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:34:46', '2025-07-26 21:34:46'),
(32, 'YMPI01-009', 'Telasati', 'Murnomo Fitri', 'Telasati Murnomo Fitri', 'telasatimurnomo@gmail.com', NULL, '$2y$12$6st26NxfKQmOVDhAT2z/Geod4LajcZKvj8e2mLJP6OHteRsNJ8QQW', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:36:18', '2025-07-26 21:36:18'),
(33, 'YMPI01-010', 'Vidiya', 'Chalista', 'Vidiya Chalista', 'vidiyachalista@gmail.com', NULL, '$2y$12$4WJaUUHjIPTHzbORLZT8Y.Tf9ERso0aOBLuprHfRUYHW.RA1k57NS', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:37:22', '2025-07-26 21:37:22'),
(34, 'YEMI-PIC01', 'Vidiatur', 'Rohmah', 'Vidiatur Rohmah', 'vidiaturrohmah@gmail.com', NULL, '$2y$12$OQBpRG6l4AN/loxA9OArueeOxRpZ7313emubCzui0U1il64Xqkwwu', NULL, NULL, NULL, 'instructor', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:51:40', '2025-07-26 21:51:40'),
(35, 'YMPI-PIC01', 'Mahendra', 'Putra', 'Mahendra Putra', 'mahendraputra@gmail.com', NULL, '$2y$12$LrFnTbn5/Bzfy9ibUMLLeeksIt1pPGohJhLTXz5BUz9/gsGzX483K', NULL, NULL, NULL, 'instructor', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 21:53:03', '2025-07-26 21:53:03'),
(36, 'R01-001', 'Haifa', 'Sarah Labibah', 'Haifa Sarah Labibah', 'haifasarah@gmail.com', NULL, '$2y$12$gJLFFh91DgIML58YGiuDDO4TKPZ1FOsTsmq9k1BBFTIiSd2c0byb6', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 22:10:53', '2025-07-26 22:10:53'),
(37, 'R01-002', 'Aika', 'Putri Deano', 'Aika Putri Deano', 'aikaputri@gmail.com', NULL, '$2y$12$i7U6BVqF6Otk3lAzB4WQduRCH2kAj4Fm9qyM13eGSTCOdQqVLK0Pu', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 22:12:26', '2025-07-26 22:12:26'),
(38, 'R01-003', 'Thomas', 'Abraham Uktolseja', 'Thomas Abraham Uktolseja', 'thomasabraham@gmail.com', NULL, '$2y$12$7WfkwWLCif.3od2brJjyJudyswHOrYJ7VnJClJt1NjiwBoeskYT2q', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 22:13:38', '2025-07-26 22:13:38'),
(39, 'R01-004', 'Nurul', 'Aeni', 'Nurul Aeni', 'nurulaeni@gmail.com', NULL, '$2y$12$jK4MiaOt.m.PYAXB3IlyGOUyF460A7nb79XS0vDtNbvceyp1I.9ay', NULL, NULL, NULL, 'user', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-26 22:14:48', '2025-07-26 22:14:48'),
(40, '-', 'Amanda', 'Auliana Putri', 'Amanda Auliana Putri', 'amanda@gmail.com', NULL, '$2y$12$gs5qLP4ezSRLk/5PCTR7M.UJ.L/qFAnVg1FJbu3XcrXyFsSwOMkJK', NULL, NULL, NULL, 'instructor', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-27 04:23:44', '2025-07-27 04:23:44'),
(41, '--', 'Arista', 'Aisyah Fitri', 'Arista Aisyah Fitri', 'arista@gmail.com', NULL, '$2y$12$kXPynxdz98edg96PK1S5TeMHT654H3KlZOXO0vf49fqF7Mek6YBrK', NULL, NULL, NULL, 'instructor', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'male', NULL, '2025-07-27 04:25:12', '2025-07-27 04:25:12');

-- --------------------------------------------------------

--
-- Table structure for table `user_test_answers`
--

CREATE TABLE `user_test_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_test_id` bigint(20) UNSIGNED NOT NULL,
  `fukushuu_test_question_id` bigint(20) UNSIGNED NOT NULL,
  `answer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_test_answers`
--

INSERT INTO `user_test_answers` (`id`, `user_id`, `fukushuu_test_id`, `fukushuu_test_question_id`, `answer`, `created_at`, `updated_at`, `is_correct`) VALUES
(1, 4, 1, 1, 'A', '2025-07-25 21:56:43', '2025-07-25 21:56:43', 1),
(2, 4, 1, 2, 'B', '2025-07-25 21:56:43', '2025-07-25 21:56:43', 0),
(3, 3, 1, 1, 'A', '2025-07-26 19:54:44', '2025-07-26 19:54:44', 1),
(4, 3, 1, 2, 'C', '2025-07-26 19:54:44', '2025-07-26 19:54:44', 1);

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_course_id_foreign` (`course_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_goals`
--
ALTER TABLE `course_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_goals_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_lectures`
--
ALTER TABLE `course_lectures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_lectures_section_id_foreign` (`section_id`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_sections_course_id_foreign` (`course_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fukushuus`
--
ALTER TABLE `fukushuus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fukushuus_slug_unique` (`slug`);

--
-- Indexes for table `fukushuu_materials`
--
ALTER TABLE `fukushuu_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fukushuu_materials_fukushuu_id_foreign` (`fukushuu_id`);

--
-- Indexes for table `fukushuu_meets`
--
ALTER TABLE `fukushuu_meets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fukushuu_meets_fukushuu_id_foreign` (`fukushuu_id`);

--
-- Indexes for table `fukushuu_tests`
--
ALTER TABLE `fukushuu_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fukushuu_tests_fukushuu_id_foreign` (`fukushuu_id`);

--
-- Indexes for table `fukushuu_test_questions`
--
ALTER TABLE `fukushuu_test_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fukushuu_test_questions_fukushuu_test_id_foreign` (`fukushuu_test_id`);

--
-- Indexes for table `fukushuu_user`
--
ALTER TABLE `fukushuu_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fukushuu_user_fukushuu_id_foreign` (`fukushuu_id`),
  ADD KEY `fukushuu_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `info_boxes`
--
ALTER TABLE `info_boxes`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `meets`
--
ALTER TABLE `meets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meets_fukushuu_id_foreign` (`fukushuu_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stripes`
--
ALTER TABLE `stripes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_test_answers`
--
ALTER TABLE `user_test_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_test_answers_user_id_foreign` (`user_id`),
  ADD KEY `user_test_answers_fukushuu_test_id_foreign` (`fukushuu_test_id`),
  ADD KEY `user_test_answers_fukushuu_test_question_id_foreign` (`fukushuu_test_question_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`),
  ADD KEY `wishlists_course_id_foreign` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_goals`
--
ALTER TABLE `course_goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_lectures`
--
ALTER TABLE `course_lectures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fukushuus`
--
ALTER TABLE `fukushuus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fukushuu_materials`
--
ALTER TABLE `fukushuu_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fukushuu_meets`
--
ALTER TABLE `fukushuu_meets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fukushuu_tests`
--
ALTER TABLE `fukushuu_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fukushuu_test_questions`
--
ALTER TABLE `fukushuu_test_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fukushuu_user`
--
ALTER TABLE `fukushuu_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `info_boxes`
--
ALTER TABLE `info_boxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meets`
--
ALTER TABLE `meets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stripes`
--
ALTER TABLE `stripes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `user_test_answers`
--
ALTER TABLE `user_test_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_goals`
--
ALTER TABLE `course_goals`
  ADD CONSTRAINT `course_goals_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_lectures`
--
ALTER TABLE `course_lectures`
  ADD CONSTRAINT `course_lectures_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fukushuu_materials`
--
ALTER TABLE `fukushuu_materials`
  ADD CONSTRAINT `fukushuu_materials_fukushuu_id_foreign` FOREIGN KEY (`fukushuu_id`) REFERENCES `fukushuus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fukushuu_meets`
--
ALTER TABLE `fukushuu_meets`
  ADD CONSTRAINT `fukushuu_meets_fukushuu_id_foreign` FOREIGN KEY (`fukushuu_id`) REFERENCES `fukushuus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fukushuu_tests`
--
ALTER TABLE `fukushuu_tests`
  ADD CONSTRAINT `fukushuu_tests_fukushuu_id_foreign` FOREIGN KEY (`fukushuu_id`) REFERENCES `fukushuus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fukushuu_test_questions`
--
ALTER TABLE `fukushuu_test_questions`
  ADD CONSTRAINT `fukushuu_test_questions_fukushuu_test_id_foreign` FOREIGN KEY (`fukushuu_test_id`) REFERENCES `fukushuu_tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fukushuu_user`
--
ALTER TABLE `fukushuu_user`
  ADD CONSTRAINT `fukushuu_user_fukushuu_id_foreign` FOREIGN KEY (`fukushuu_id`) REFERENCES `fukushuus` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fukushuu_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meets`
--
ALTER TABLE `meets`
  ADD CONSTRAINT `meets_fukushuu_id_foreign` FOREIGN KEY (`fukushuu_id`) REFERENCES `fukushuus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_test_answers`
--
ALTER TABLE `user_test_answers`
  ADD CONSTRAINT `user_test_answers_fukushuu_test_id_foreign` FOREIGN KEY (`fukushuu_test_id`) REFERENCES `fukushuu_tests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_test_answers_fukushuu_test_question_id_foreign` FOREIGN KEY (`fukushuu_test_question_id`) REFERENCES `fukushuu_test_questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_test_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
