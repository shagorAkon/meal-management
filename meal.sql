-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2026 at 08:18 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `meal`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `mess_id`, `user_id`, `action`, `description`, `created_at`) VALUES
(1, 1, 55, 'member_added', 'Member \'Arafat Rahman\' was added to the mess.', '2026-05-24 06:14:08'),
(2, 1, 55, 'member_added', 'Member \'Sajid Islam\' was added to the mess.', '2026-05-24 06:14:08'),
(3, 1, 55, 'member_added', 'Member \'Imran Khan\' was added to the mess.', '2026-05-24 06:14:08'),
(4, 1, 55, 'member_added', 'Member \'Tanvir Ahmed\' was added to the mess.', '2026-05-24 06:14:08'),
(5, 1, 55, 'member_added', 'Member \'Fahim Faisal\' was added to the mess.', '2026-05-24 06:14:08'),
(6, 1, 55, 'payment_recorded', 'Recorded deposit of BDT 3,000.00 from member \'Imran Khan\'.', '2026-05-24 06:14:08'),
(7, 1, 55, 'expense_recorded', 'Recorded expense of BDT 1,450.00 for category \'Daily Bazaar\'.', '2026-05-24 06:14:08'),
(8, 1, 55, 'notice_posted', 'Notice \'Important Mess Meeting\' was posted.', '2026-05-24 06:14:08'),
(9, 1, 58, 'complaint_filed', 'Complaint \'Wi-Fi router downtime\' was filed.', '2026-05-24 06:14:08'),
(10, 1, 55, 'complaint_resolved', 'Complaint \'Wi-Fi router downtime\' status updated to \'resolved\'.', '2026-05-24 06:14:08'),
(11, 1, 56, 'inventory_adjusted', 'Inventory item \'Miniket Rice\' was restocked by 50.00 kg.', '2026-05-24 06:14:08'),
(12, 1, 56, 'inventory_adjusted', 'Inventory item \'Miniket Rice\' was consumed by 5.00 kg.', '2026-05-24 06:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `resolved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `resolution_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `mess_id`, `user_id`, `title`, `description`, `status`, `resolved_by`, `resolution_notes`, `resolved_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 58, 'Wi-Fi router downtime', 'Internet connection has been dropping frequently since yesterday evening. It takes a long time to load pages.', 'resolved', 55, 'ISP support team replaced the fiber splicer patch cable. Connection is now fully stable.', '2026-05-23 00:14:08', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 57, 'Water basin pipeline leak', 'There is a water leakage beneath the basin in Room 102 washroom. Water is dripping slowly.', 'pending', NULL, NULL, NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dues`
--

CREATE TABLE `dues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `monthly_closing_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `total_meals` decimal(8,2) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `total_deposit` decimal(10,2) NOT NULL,
  `total_bazaar_paid` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `expense_category_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `mess_id`, `expense_category_id`, `amount`, `expense_date`, `description`, `paid_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '1450.00', '2026-05-22', 'Rice, chicken, oil, onions', 2, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 1, '820.00', '2026-05-23', 'Fish, eggs, vegetables', 4, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 1, 3, '600.00', '2026-05-20', 'Internet Wi-Fi bill', 1, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `mess_id`, `name`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Daily Bazaar', 'daily-bazaar', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 'House Rent', 'house-rent', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 1, 'Utility Bills', 'utility-bills', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(4, 1, 'Others', 'others', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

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
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `mess_id`, `name`, `unit`, `stock_quantity`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Miniket Rice', 'kg', '45.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 'Soybean Oil', 'litre', '18.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 1, 'Red Lentils', 'kg', '10.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(4, 1, 'Table Salt', 'kg', '2.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inventory_transactions`
--

CREATE TABLE `inventory_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inventory_item_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logged_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_transactions`
--

INSERT INTO `inventory_transactions` (`id`, `inventory_item_id`, `transaction_type`, `quantity`, `unit_price`, `notes`, `logged_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'in', '50.00', '65.00', 'Bought 1 bag of rice', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(2, 1, 'out', '5.00', NULL, 'Cooked for 2 days meals', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(3, 2, 'in', '20.00', '175.00', 'Bought 20L can', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(4, 2, 'out', '2.00', NULL, 'Consumed in cooking', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(5, 3, 'in', '10.00', '120.00', 'Bought lentils', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(6, 4, 'in', '2.00', '38.00', 'Bought salt packets', 56, '2026-05-24 00:14:08', '2026-05-24 00:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`id`, `mess_id`, `date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-05-22', 'open', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(2, 1, '2026-05-23', 'open', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(3, 1, '2026-05-24', 'open', '2026-05-24 00:14:08', '2026-05-24 00:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `meal_entries`
--

CREATE TABLE `meal_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `meal_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `breakfast` decimal(4,2) NOT NULL DEFAULT 0.00,
  `lunch` decimal(4,2) NOT NULL DEFAULT 0.00,
  `dinner` decimal(4,2) NOT NULL DEFAULT 0.00,
  `guest_breakfast` decimal(4,2) NOT NULL DEFAULT 0.00,
  `guest_lunch` decimal(4,2) NOT NULL DEFAULT 0.00,
  `guest_dinner` decimal(4,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meal_entries`
--

INSERT INTO `meal_entries` (`id`, `meal_id`, `member_id`, `breakfast`, `lunch`, `dinner`, `guest_breakfast`, `guest_lunch`, `guest_dinner`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(2, 1, 2, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(3, 1, 3, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(4, 1, 4, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(5, 1, 5, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(6, 2, 1, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(7, 2, 2, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(8, 2, 3, '1.00', '1.00', '1.00', '1.00', '1.00', '1.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(9, 2, 4, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(10, 2, 5, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(11, 3, 1, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(12, 3, 2, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(13, 3, 3, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(14, 3, 4, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(15, 3, 5, '1.00', '1.00', '1.00', '0.00', '0.00', '0.00', '2026-05-24 00:14:08', '2026-05-24 00:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `seat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `user_id`, `mess_id`, `room_id`, `seat_id`, `name`, `phone`, `email`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 55, 1, 1, 1, 'Arafat Rahman', '01711223344', 'manager@test.com', 'active', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 56, 1, 1, 2, 'Sajid Islam', '01811223344', 'assistant@test.com', 'active', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 57, 1, 2, 3, 'Imran Khan', '01911223344', 'member1@test.com', 'active', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(4, 58, 1, 2, 4, 'Tanvir Ahmed', '01511223344', 'member2@test.com', 'active', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(5, 59, 1, 2, 5, 'Fahim Faisal', '01611223344', 'member3@test.com', 'active', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messes`
--

CREATE TABLE `messes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messes`
--

INSERT INTO `messes` (`id`, `name`, `address`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Green Valley Student Mess', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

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
(5, '2026_05_24_035930_create_messes_table', 1),
(6, '2026_05_24_035931_create_rooms_table', 1),
(7, '2026_05_24_035932_create_seats_table', 1),
(8, '2026_05_24_035933_create_roles_table', 1),
(9, '2026_05_24_035934_create_permissions_table', 1),
(10, '2026_05_24_035935_create_permission_role_table', 1),
(11, '2026_05_24_035936_modify_users_table', 1),
(12, '2026_05_24_035937_create_members_table', 1),
(13, '2026_05_24_052640_create_meals_table', 1),
(14, '2026_05_24_052641_create_meal_entries_table', 1),
(15, '2026_05_24_052642_create_expense_categories_table', 1),
(16, '2026_05_24_052643_create_expenses_table', 1),
(17, '2026_05_24_053510_create_payments_table', 1),
(18, '2026_05_24_053511_create_monthly_closings_table', 1),
(19, '2026_05_24_053512_create_dues_table', 1),
(20, '2026_05_24_060001_create_notices_table', 1),
(21, '2026_05_24_060002_create_complaints_table', 1),
(22, '2026_05_24_060003_create_inventory_items_table', 1),
(23, '2026_05_24_060004_create_inventory_transactions_table', 1),
(24, '2026_05_24_070001_add_indexes_for_performance', 1),
(25, '2026_05_24_080001_create_activity_logs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_closings`
--

CREATE TABLE `monthly_closings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `month` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_meals` decimal(10,2) NOT NULL,
  `total_expenses` decimal(10,2) NOT NULL,
  `meal_rate` decimal(8,4) NOT NULL,
  `closed_by` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'closed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `mess_id`, `title`, `content`, `is_pinned`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Important Mess Meeting', 'We will hold a mandatory general assembly tonight at 9:30 PM in Room 102.\nWe need to discuss next month\'s bazaar schedule, seat shifting, and utility bills sharing rules. Please make sure to attend on time.', 1, 55, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 'Wi-Fi Bandwidth Limits', 'Please refrain from running game downloads or torrenting during peak hours (7 PM to 11 PM) to ensure fair access for everyone doing study work.', 0, 55, '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cash',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `mess_id`, `member_id`, `amount`, `payment_date`, `payment_method`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2000.00', '2026-05-19', 'Cash', 'Advance deposit', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, 2, '1500.00', '2026-05-19', 'Cash', 'Advance deposit', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 1, 3, '3000.00', '2026-05-19', 'bKash', 'TrxID: BK839210', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(4, 1, 4, '2500.00', '2026-05-19', 'Nagad', 'TrxID: NG109283', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(5, 1, 5, '2000.00', '2026-05-19', 'Cash', 'Advance deposit', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(257, 'Manage Messes (SaaS Admin)', 'manage_messes', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(258, 'Manage Mess Members', 'manage_members', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(259, 'Manage Daily Meals', 'manage_meals', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(260, 'Manage Bazaar & Expenses', 'manage_expenses', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(261, 'View Meal Rate & Reports', 'view_reports', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(262, 'Manage Mess Notices', 'manage_notices', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(263, 'Resolve Mess Complaints', 'manage_complaints', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(264, 'Manage Pantry Inventory', 'manage_inventory', '2026-05-24 00:14:08', '2026-05-24 00:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(257, 161),
(257, 162),
(258, 161),
(258, 163),
(259, 161),
(259, 163),
(259, 164),
(260, 161),
(260, 163),
(260, 164),
(261, 161),
(261, 163),
(261, 164),
(261, 165),
(262, 161),
(262, 163),
(262, 164),
(263, 161),
(263, 163),
(263, 164),
(264, 161),
(264, 163),
(264, 164);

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
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(161, 'Super Admin', 'super_admin', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(162, 'System Admin', 'admin', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(163, 'Mess Manager', 'manager', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(164, 'Assistant Manager', 'assistant_manager', '2026-05-24 00:14:08', '2026-05-24 00:14:08'),
(165, 'General Member', 'member', '2026-05-24 00:14:08', '2026-05-24 00:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mess_id` bigint(20) UNSIGNED NOT NULL,
  `room_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `mess_id`, `room_no`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '101', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, '102', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `seat_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'vacant',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `room_id`, `seat_no`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '101-A', 'occupied', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(2, 1, '101-B', 'occupied', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(3, 2, '102-A', 'occupied', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(4, 2, '102-B', 'occupied', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL),
(5, 2, '102-C', 'occupied', '2026-05-24 00:14:08', '2026-05-24 00:14:08', NULL);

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
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mess_id` bigint(20) UNSIGNED DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `mess_id`, `phone`, `status`, `deleted_at`) VALUES
(54, 'Super Admin', 'superadmin@test.com', NULL, '$2y$10$ou.LQ7end.ghko.dP0WDbe7yZ4uyKbqRORcaMrCwOoXTJOP4b.mF.', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 161, 1, '01700000000', 'active', NULL),
(55, 'Arafat Rahman', 'manager@test.com', NULL, '$2y$10$.BZcDa4cCG6F3egXj5hSCO6R7dLID1.XZfjxZAihJ1T5ANhxX6cz.', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 163, 1, '01711223344', 'active', NULL),
(56, 'Sajid Islam', 'assistant@test.com', NULL, '$2y$10$t0B5aosf56H5kkQgrbr.reRqBVmHc1HJuDoo431KVm37THF/2ihim', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 164, 1, '01811223344', 'active', NULL),
(57, 'Imran Khan', 'member1@test.com', NULL, '$2y$10$vWTFz63ZOfjCQXrVE2dDve2timhsA7RW.zBT5COH0XtKwot6RiVG6', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 165, 1, '01911223344', 'active', NULL),
(58, 'Tanvir Ahmed', 'member2@test.com', NULL, '$2y$10$hfyRtSQVQksaC6pnGZHV4OOwlM7X8WXiC8riLFx6Ia9hT4f7kh.Mm', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 165, 1, '01511223344', 'active', NULL),
(59, 'Fahim Faisal', 'member3@test.com', NULL, '$2y$10$odAauT7A4DhDLl9VL.oML.sB1mgG.DW02TcpIFVTfYLSfCGoFlK36', NULL, '2026-05-24 00:14:08', '2026-05-24 00:14:08', 165, 1, '01611223344', 'active', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_mess_id_index` (`mess_id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaints_mess_id_foreign` (`mess_id`),
  ADD KEY `complaints_user_id_foreign` (`user_id`),
  ADD KEY `complaints_resolved_by_foreign` (`resolved_by`),
  ADD KEY `complaints_created_at_index` (`created_at`);

--
-- Indexes for table `dues`
--
ALTER TABLE `dues`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dues_monthly_closing_id_member_id_unique` (`monthly_closing_id`,`member_id`),
  ADD KEY `dues_member_id_foreign` (`member_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_mess_id_foreign` (`mess_id`),
  ADD KEY `expenses_expense_category_id_foreign` (`expense_category_id`),
  ADD KEY `expenses_paid_by_foreign` (`paid_by`),
  ADD KEY `expenses_expense_date_index` (`expense_date`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_categories_mess_id_slug_unique` (`mess_id`,`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_items_mess_id_name_unique` (`mess_id`,`name`);

--
-- Indexes for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_transactions_inventory_item_id_foreign` (`inventory_item_id`),
  ADD KEY `inventory_transactions_logged_by_foreign` (`logged_by`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meals_mess_id_date_unique` (`mess_id`,`date`),
  ADD KEY `meals_date_index` (`date`);

--
-- Indexes for table `meal_entries`
--
ALTER TABLE `meal_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meal_entries_meal_id_member_id_unique` (`meal_id`,`member_id`),
  ADD KEY `meal_entries_member_id_foreign` (`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `members_user_id_foreign` (`user_id`),
  ADD KEY `members_mess_id_foreign` (`mess_id`),
  ADD KEY `members_room_id_foreign` (`room_id`),
  ADD KEY `members_seat_id_foreign` (`seat_id`);

--
-- Indexes for table `messes`
--
ALTER TABLE `messes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_closings`
--
ALTER TABLE `monthly_closings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `monthly_closings_mess_id_month_unique` (`mess_id`,`month`),
  ADD KEY `monthly_closings_closed_by_foreign` (`closed_by`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notices_mess_id_foreign` (`mess_id`),
  ADD KEY `notices_created_by_foreign` (`created_by`),
  ADD KEY `notices_created_at_index` (`created_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_mess_id_foreign` (`mess_id`),
  ADD KEY `payments_member_id_foreign` (`member_id`),
  ADD KEY `payments_payment_date_index` (`payment_date`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_mess_id_foreign` (`mess_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seats_room_id_foreign` (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_mess_id_foreign` (`mess_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dues`
--
ALTER TABLE `dues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `meal_entries`
--
ALTER TABLE `meal_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messes`
--
ALTER TABLE `messes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `monthly_closings`
--
ALTER TABLE `monthly_closings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaints_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dues`
--
ALTER TABLE `dues`
  ADD CONSTRAINT `dues_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dues_monthly_closing_id_foreign` FOREIGN KEY (`monthly_closing_id`) REFERENCES `monthly_closings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `members` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD CONSTRAINT `expense_categories_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD CONSTRAINT `inventory_items_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD CONSTRAINT `inventory_transactions_inventory_item_id_foreign` FOREIGN KEY (`inventory_item_id`) REFERENCES `inventory_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_transactions_logged_by_foreign` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_entries`
--
ALTER TABLE `meal_entries`
  ADD CONSTRAINT `meal_entries_meal_id_foreign` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meal_entries_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `members_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `members_seat_id_foreign` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `monthly_closings`
--
ALTER TABLE `monthly_closings`
  ADD CONSTRAINT `monthly_closings_closed_by_foreign` FOREIGN KEY (`closed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `monthly_closings_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notices_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_mess_id_foreign` FOREIGN KEY (`mess_id`) REFERENCES `messes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
