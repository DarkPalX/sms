-- phpMyAdmin SQL Dump
-- version 4.8.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2020 at 05:03 AM
-- Server version: 10.1.33-MariaDB
-- PHP Version: 7.2.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `street` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transition_in` int(11) NOT NULL DEFAULT '1',
  `transition_out` int(11) NOT NULL DEFAULT '2',
  `transition` int(11) NOT NULL DEFAULT '6',
  `type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sub_banner',
  `banner_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `user_id` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`id`, `name`, `transition_in`, `transition_out`, `transition`, `type`, `banner_type`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Home Banner', 1, 2, 6, 'main_banner', 'image', 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 'Sub Banner 1', 1, 2, 6, 'sub_banner', 'image', 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `approvals`
--

CREATE TABLE `approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `template_id` int(10) UNSIGNED NOT NULL,
  `submission_date` datetime NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approval_message_boards`
--

CREATE TABLE `approval_message_boards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `approval_step_id` int(10) UNSIGNED NOT NULL,
  `from_id` int(11) NOT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approval_steps`
--

CREATE TABLE `approval_steps` (
  `id` int(10) UNSIGNED NOT NULL,
  `approval_id` bigint(20) UNSIGNED NOT NULL,
  `approver_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_date` datetime NOT NULL,
  `hold_date` datetime NOT NULL,
  `denied_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approvers`
--

CREATE TABLE `approvers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approver_templates`
--

CREATE TABLE `approver_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `approver_id` bigint(20) UNSIGNED NOT NULL,
  `template_id` int(10) UNSIGNED NOT NULL,
  `sequence_no` int(11) NOT NULL,
  `is_alternate_approver` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(11) NOT NULL DEFAULT '0',
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL DEFAULT '2020-11-18',
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contents` text COLLATE utf8mb4_unicode_ci,
  `teaser` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_featured` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `image_url` text COLLATE utf8mb4_unicode_ci,
  `thumbnail_url` text COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `user_id` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `category_id`, `slug`, `date`, `name`, `contents`, `teaser`, `status`, `is_featured`, `image_url`, `thumbnail_url`, `meta_title`, `meta_keyword`, `meta_description`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 0, 'lorem-ipsum-1', '2020-04-24', 'Lorem ipsum 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Published', '1', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', NULL, 'title', 'keyword', 'description', '1', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 0, 'lorem-ipsum-2', '2020-04-15', 'Lorem ipsum 2', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Published', '1', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', NULL, 'title', 'keyword', 'description', '1', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(3, 0, 'lorem-ipsum-3', '2020-03-16', 'Lorem ipsum 3', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Published', '1', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', NULL, 'title', 'keyword', 'description', '1', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(4, 0, 'lorem-ipsum-4', '2020-02-17', 'Lorem ipsum 4', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Published', '0', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', NULL, 'title', 'keyword', 'description', '1', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(5, 0, 'lorem-ipsum-5', '2020-01-18', 'Lorem ipsum 5', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Published', '0', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', NULL, 'title', 'keyword', 'description', '1', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `article_categories`
--

CREATE TABLE `article_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `album_id` int(11) NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `alt` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_text` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` text COLLATE utf8mb4_unicode_ci,
  `order` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `album_id`, `title`, `description`, `alt`, `image_path`, `button_text`, `url`, `order`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Lorem ipsum1', 'Lorem ipsum1 Lorem ipsum1 Lorem ipsum1 Lorem ipsum1', 'Banner 1', 'http://localhost/theme/richams/images/banners/image1.jpg', NULL, 'http://localhost', 1, 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 1, 'Lorem ipsum2', 'Lorem ipsum2 Lorem ipsum2 Lorem ipsum2 Lorem ipsum2', 'Banner 2', 'http://localhost/theme/richams/images/banners/image2.jpg', NULL, 'http://localhost', 2, 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(3, 2, NULL, NULL, NULL, 'http://localhost/theme/richams/images/banners/sub-banner-bg.jpg', NULL, NULL, 1, 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(4, 2, NULL, NULL, NULL, 'http://localhost/theme/richams/images/banners/sub-banner-bg.jpg', NULL, NULL, 2, 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `business_types`
--

CREATE TABLE `business_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_requirements`
--

CREATE TABLE `category_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `has_expiration` date NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cms_activity_logs`
--

CREATE TABLE `cms_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activity_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dashboard_activity` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activity_desc` text COLLATE utf8mb4_unicode_ci,
  `activity_date` datetime DEFAULT NULL,
  `db_table` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_value` text COLLATE utf8mb4_unicode_ci,
  `new_value` text COLLATE utf8mb4_unicode_ci,
  `reference` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_persons`
--

CREATE TABLE `contact_persons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fax` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skype` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_recipients`
--

CREATE TABLE `email_recipients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` int(11) NOT NULL DEFAULT '0',
  `pages_json` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `is_active`, `pages_json`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Menu 1', 1, '[]', NULL, '2020-11-18 00:55:55', '2020-11-20 03:40:01', NULL),
(2, 'Supplier Menu', 1, '[{\"label\":\"Products\",\"type\":\"page\",\"page_id\":6,\"id\":6},{\"label\":\"Supplier Portal\",\"type\":\"page\",\"page_id\":7,\"id\":7},{\"label\":\"Becoming A Supplier\",\"type\":\"page\",\"page_id\":8,\"id\":8}]', NULL, '2020-11-20 03:39:16', '2020-11-20 03:42:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menus_has_pages`
--

CREATE TABLE `menus_has_pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `page_id` int(11) DEFAULT NULL,
  `page_order` int(11) NOT NULL,
  `label` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uri` text COLLATE utf8mb4_unicode_ci,
  `target` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus_has_pages`
--

INSERT INTO `menus_has_pages` (`id`, `menu_id`, `parent_id`, `page_id`, `page_order`, `label`, `uri`, `target`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 0, 1, 1, '', '', '', 'page', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 1, 0, 2, 2, '', '', '', 'page', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(3, 1, 0, 3, 3, '', '', '', 'page', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(4, 1, 0, 4, 4, '', '', '', 'page', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(5, 1, 0, 6, 5, '', '', '', 'page', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(6, 2, 0, 6, 1, 'Products', NULL, '', 'page', '2020-11-20 03:39:16', '2020-11-20 03:39:16', NULL),
(7, 2, 0, 7, 2, 'Supplier Portal', NULL, '', 'page', '2020-11-20 03:39:16', '2020-11-20 03:39:16', NULL),
(8, 2, 0, 8, 3, 'Becoming A Supplier', NULL, '', 'page', '2020-11-20 03:39:16', '2020-11-20 03:39:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_01_070553_create_banners_table', 1),
(4, '2019_08_01_074749_create_albums_table', 1),
(5, '2019_08_01_080124_create_pages_table', 1),
(6, '2019_08_01_081226_create_menus_table', 1),
(7, '2019_08_01_081727_create_menus_has_pages_table', 1),
(8, '2019_08_01_083635_create_settings_table', 1),
(9, '2019_08_02_023228_create_permission_table', 1),
(10, '2019_08_02_023316_create_role_table', 1),
(11, '2019_08_02_023344_create_role_permission_table', 1),
(12, '2019_08_07_085124_create_options_table', 1),
(13, '2019_09_06_001827_create_article_table', 1),
(14, '2019_09_06_014453_create_view_role_permission', 1),
(15, '2019_09_06_015345_create_view_access_permission_per_role', 1),
(16, '2019_09_06_061723_create_cms_activity_logs', 1),
(17, '2019_09_10_060247_create_view_activity_logs', 1),
(18, '2019_09_12_070707_create_article_category_table', 1),
(19, '2019_11_17_120625_create_social_media_accounts_table', 1),
(20, '2020_04_15_192111_add_contact_us_email_layout_in_settings_table', 1),
(21, '2020_04_15_192215_create_email_recipients_table', 1),
(22, '2020_04_17_151740_add_banner_type_in_albums_table', 1),
(23, '2020_04_17_183608_add_thumbnail_in_articles_table', 1),
(24, '2020_10_20_112024_create_suppliers_table', 1),
(25, '2020_10_20_114843_create_address_table', 1),
(26, '2020_10_20_130902_create_supplier_customers_table', 1),
(27, '2020_10_20_131853_create_contact_persons_table', 1),
(28, '2020_10_20_132116_create_supplier_details_table', 1),
(29, '2020_10_20_135818_create_supplier_requirements_table', 1),
(30, '2020_10_20_140806_create_supplier_certifications_table', 1),
(31, '2020_10_20_140945_create_business_types_table', 1),
(32, '2020_10_20_141342_create_supplier_officers_table', 1),
(33, '2020_10_20_141617_create_supplier_bank_details_table', 1),
(34, '2020_10_20_141811_create_supplier_financial_status_table', 1),
(35, '2020_10_20_141937_create_supplier_credits_table', 1),
(36, '2020_10_20_142325_create_categories_table', 1),
(37, '2020_10_20_142435_create_category_requirements_table', 1),
(38, '2020_10_20_143756_create_supplier_categories_table', 1),
(39, '2020_10_20_143935_create_templates_table', 1),
(40, '2020_10_20_144451_create_approvals_table', 1),
(41, '2020_10_20_145227_create_approvers_table', 1),
(42, '2020_10_20_145448_create_approver_templates_table', 1),
(43, '2020_10_20_150111_create_approval_steps_table', 1),
(44, '2020_10_20_150425_create_approval_message_boards_table', 1),
(47, '2020_11_24_103155_create_supplier_categories_custom_fields_table', 2),
(48, '2020_11_26_105132_create_supplier_applicants_table', 3),
(49, '2020_11_26_105601_create_supplier_applicant_products_table', 3),
(50, '2020_12_03_132338_create_supplier_contact_details', 4),
(51, '2020_12_05_111846_update_supplier_details_tablee', 4);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(10) UNSIGNED NOT NULL,
  `type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `field_type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `type`, `name`, `value`, `field_type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'animation', 'Fade In', 'fadeIn', 'entrance', NULL, NULL, NULL),
(2, 'animation', 'Fade Out', 'fadeOut', 'exit', NULL, NULL, NULL),
(3, 'animation', 'Fade In Down', 'fadeInDown', 'entrance', NULL, NULL, NULL),
(4, 'animation', 'Fade Out Down', 'fadeOutDown', 'exit', NULL, NULL, NULL),
(5, 'animation', 'Fade In Down Big', 'fadeInDownBig', 'entrance', NULL, NULL, NULL),
(6, 'animation', 'Fade Out Down Big', 'fadeOutDownBig', 'exit', NULL, NULL, NULL),
(7, 'animation', 'Fade In Left', 'fadeInLeft', 'entrance', NULL, NULL, NULL),
(8, 'animation', 'Fade Out Left', 'fadeOutLeft', 'exit', NULL, NULL, NULL),
(9, 'animation', 'Fade In Left Big', 'fadeInLeftBig', 'entrance', NULL, NULL, NULL),
(10, 'animation', 'Fade Out Left Big', 'fadeOutDownBig', 'exit', NULL, NULL, NULL),
(11, 'animation', 'Fade In Right', 'fadeInRight', 'entrance', NULL, NULL, NULL),
(12, 'animation', 'Fade Out Right', 'fadeOutRight', 'exit', NULL, NULL, NULL),
(13, 'animation', 'Fade In Right Big', 'fadeInRightBig', 'entrance', NULL, NULL, NULL),
(14, 'animation', 'Fade Out Right Big', 'fadeInRightBig', 'exit', NULL, NULL, NULL),
(15, 'animation', 'Fade In Up', 'fadeInUp', 'entrance', NULL, NULL, NULL),
(16, 'animation', 'Fade Out Up', 'fadeOutUp', 'exit', NULL, NULL, NULL),
(17, 'animation', 'Fade In Up Big', 'fadeInUpBig', 'entrance', NULL, NULL, NULL),
(18, 'animation', 'Fade Out Up Big', 'fadeInUpBig', 'exit', NULL, NULL, NULL),
(19, 'animation', 'Bounce In', 'bounceIn', 'entrance', NULL, NULL, NULL),
(20, 'animation', 'Bounce Out', 'bounceOut', 'exit', NULL, NULL, NULL),
(21, 'animation', 'Bounce In Down', 'bounceInDown', 'entrance', NULL, NULL, NULL),
(22, 'animation', 'Bounce Out Down', 'bounceOutDown', 'exit', NULL, NULL, NULL),
(23, 'animation', 'Bounce In Left', 'bounceInLeft', 'entrance', NULL, NULL, NULL),
(24, 'animation', 'Bounce Out Left', 'bounceOutLeft', 'exit', NULL, NULL, NULL),
(25, 'animation', 'Bounce In Right', 'bounceInRight', 'entrance', NULL, NULL, NULL),
(26, 'animation', 'Bounce Out Right', 'bounceOutRight', 'exit', NULL, NULL, NULL),
(27, 'animation', 'Bounce In Up', 'bounceInUp', 'entrance', NULL, NULL, NULL),
(28, 'animation', 'Bounce Out Up', 'bounceOutUp', 'exit', NULL, NULL, NULL),
(29, 'animation', 'Route In', 'rotateIn', 'entrance', NULL, NULL, NULL),
(30, 'animation', 'Route Out', 'rotateOut', 'exit', NULL, NULL, NULL),
(31, 'animation', 'Route In Down Left', 'rotateInDownLeft', 'entrance', NULL, NULL, NULL),
(32, 'animation', 'Route Out Down Left', 'rotateOutDownLeft', 'exit', NULL, NULL, NULL),
(33, 'animation', 'Route In Down Right', 'rotateInDownRight', 'entrance', NULL, NULL, NULL),
(34, 'animation', 'Route Out Down Right', 'rotateOutDownRight', 'exit', NULL, NULL, NULL),
(35, 'animation', 'Route In Up Left', 'rotateInUpLeft', 'entrance', NULL, NULL, NULL),
(36, 'animation', 'Route Out Up Left', 'rotateOutUpLeft', 'exit', NULL, NULL, NULL),
(37, 'animation', 'Route In Up Right', 'rotateInUpRight', 'entrance', NULL, NULL, NULL),
(38, 'animation', 'Route Out Up Right', 'rotateOutUpRight', 'exit', NULL, NULL, NULL),
(39, 'animation', 'Slide In Up', 'slideInUp', 'entrance', NULL, NULL, NULL),
(40, 'animation', 'Slide Out Up', 'slideOutUp', 'exit', NULL, NULL, NULL),
(41, 'animation', 'Slide In Down', 'slideInDown', 'entrance', NULL, NULL, NULL),
(42, 'animation', 'Slide Out Down', 'slideOutDown', 'exit', NULL, NULL, NULL),
(43, 'animation', 'Slide In Left', 'slideInLeft', 'entrance', NULL, NULL, NULL),
(44, 'animation', 'Slide Out Left', 'slideOutLeft', 'exit', NULL, NULL, NULL),
(45, 'animation', 'Slide In Right', 'slideInRight', 'entrance', NULL, NULL, NULL),
(46, 'animation', 'Slide Out Right', 'slideOutRight', 'exit', NULL, NULL, NULL),
(47, 'animation', 'Zoom In', 'zoomIn', 'entrance', NULL, NULL, NULL),
(48, 'animation', 'Zoom Out', 'zoomOut', 'exit', NULL, NULL, NULL),
(49, 'animation', 'Zoom In Down', 'zoomInDown', 'entrance', NULL, NULL, NULL),
(50, 'animation', 'Zoom Out Down', 'zoomOutDown', 'exit', NULL, NULL, NULL),
(51, 'animation', 'Zoom In Left', 'zoomInLeft', 'entrance', NULL, NULL, NULL),
(52, 'animation', 'Zoom Out Left', 'zoomOutLeft', 'exit', NULL, NULL, NULL),
(53, 'animation', 'Zoom In Right', 'zoomInRight', 'entrance', NULL, NULL, NULL),
(54, 'animation', 'Zoom Out Right', 'zoomOutRight', 'exit', NULL, NULL, NULL),
(55, 'animation', 'Zoom In Up', 'zoomInUp', 'entrance', NULL, NULL, NULL),
(56, 'animation', 'Zoom Out Up', 'zoomOutUp', 'exit', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_page_id` int(11) NOT NULL DEFAULT '0',
  `album_id` int(11) DEFAULT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `page_type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `image_url` text COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `user_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `module` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `parent_page_id`, `album_id`, `slug`, `name`, `label`, `contents`, `status`, `page_type`, `image_url`, `meta_title`, `meta_keyword`, `meta_description`, `user_id`, `template`, `created_at`, `updated_at`, `deleted_at`, `module`) VALUES
(1, 0, 1, 'home', 'Home', 'Home', '<section class=\"product-promo-wrapper wrapper\">\r\n            <div class=\"container\">\r\n                <div class=\"row\">\r\n                    <div class=\"col-lg-12\">\r\n                        <div class=\"product-promo-items\">\r\n                            <div class=\"product-promo-item\">\r\n                                <div class=\"product-promo-image\"><a href=\"http://localhost/products\"><img src=\"http://localhost/theme/richams/images/misc/promo1.jpg\" /></a></div>\r\n                            </div>\r\n                            <div class=\"product-promo-item\">\r\n                                <div class=\"product-promo-image\"><a href=\"http://localhost/products\"><img src=\"http://localhost/theme/richams/images/misc/promo2.jpg\" /></a></div>\r\n                            </div>\r\n                            <div class=\"product-promo-item\">\r\n                                <div class=\"product-promo-image\"><a href=\"http://localhost/products\"><img src=\"http://localhost/theme/richams/images/misc/promo3.jpg\" /></a></div>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n        </section>\r\n        {Featured Products}\r\n        {Best Seller Products}\r\n        {Featured Articles}', 'PUBLISHED', 'default', '', 'Home', 'home', 'Home page', '1', 'home', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(2, 0, 0, 'about-us', 'About Us', 'About Us', '<p>Sed quis iaculis risus, in dapibus nisi. Etiam dictum, ligula eget vehicula facilisis, turpis ipsum euismod tortor, at tristique lectus turpis vel lorem. Praesent in libero commodo dolor mollis consequat. Quisque in metus fringilla, aliquam sem eu, ornare ipsum. Donec commodo sagittis lacinia. Aenean elementum porttitor metus, ac rutrum ex condimentum eget. Ut est purus, interdum id sem nec, vehicula scelerisque purus. Quisque nec neque risus. Aliquam rhoncus lectus vitae massa imperdiet ullamcorper. Nunc sodales vehicula iaculis. </p>\r\n					<p>Sed vel placerat metus. Etiam consequat, nisi semper lobortis posuere, ex sem pretium lectus, ac pulvinar diam nibh tincidunt felis. Duis eget facilisis quam, in accumsan erat. Duis ornare ut augue nec efficitur. Donec in sem accumsan, dapibus magna vel, iaculis nisi. Duis sed ante vulputate, fermentum ligula eget, luctus nulla. Nunc sodales congue quam, non cursus elit pellentesque sed. Integer a congue sapien, vel pulvinar erat. Vestibulum eu ullamcorper nibh. Nullam euismod ex quis arcu fermentum molestie. Vivamus volutpat ut urna eget cursus. </p>', 'PUBLISHED', 'standard', 'http://localhost/theme/pmc_sms/images/banners/sub-banner-bg.jpg', 'About Us', 'About Us', 'About Us page', '1', '', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(3, 0, 2, 'contact-us', 'Contact Us', 'Contact Us', '<div class=\"col-md-4\">\r\n                <div class=\"contact-details\">\r\n                    <h4 class=\"secondary-title\">Office Address</h4>\r\n                    <i class=\"fa fa-map-marker-alt fa-3x\"></i>\r\n                    <p>Aliquam iaculis metus eget magna feugiat hendrerit</p>\r\n                    <div class=\"gap-50\"></div>\r\n                </div>\r\n            </div>\r\n            <div class=\"col-md-4\">\r\n                <div class=\"contact-details\">\r\n                    <h4 class=\"secondary-title\">Contact Number</h4>\r\n                    <i class=\"fa fa-phone fa-3x\"></i>\r\n                    <p>+63 919 172 3412\r\n                        <br>+63 2 283 9047</p>\r\n                    <div class=\"gap-50\"></div>\r\n                </div>\r\n            </div>\r\n            <div class=\"col-md-4\">\r\n                <div class=\"contact-details\">\r\n                    <h4 class=\"secondary-title\">Email Address</h4>\r\n                    <i class=\"fa fa-envelope-open fa-3x\"></i>\r\n                    <p><a href=\"#\">name@website.com.ph</a></p>\r\n                    <p><a href=\"#\">othename@webstie.com.ph</a></p>\r\n                    <div class=\"gap-50\"></div>\r\n                </div>\r\n            </div>', 'PUBLISHED', 'customize', '', 'Contact Us', 'Contact Us', 'Contact Us page', '1', 'contact-us.index', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(4, 0, 0, 'news', 'News', 'News', '', 'PUBLISHED', 'customize', '', 'News', 'news', 'News page', '1', 'news', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(5, 0, 0, 'footer', 'Footer', 'footer', '<div class=\"container\">\r\n			<div class=\"row\">\r\n				<div class=\"col-md-6\">\r\n					<h3 class=\"footer-title\">About us</h3>\r\n					<p>Zenshop is a premium Templates theme with advanced admin module. It’s extremely customizable, easy to use and fully responsive and retina ready.</p>\r\n					<img src=\"http://localhost/theme/richams/images/rich-ams-logo-small.png\" />\r\n				</div>\r\n				<div class=\"col-md-2\">\r\n					<h3 class=\"footer-title\">Information</h3>\r\n					<ul>\r\n						<li><a href=\"http://localhost\">home</a></li>\r\n						<li><a href=\"http://localhost/about-us\">about us</a></li>\r\n						<li><a href=\"http://localhost/products\">our products</a></li>\r\n						<li><a href=\"http://localhost/contact-us\">contact us</a></li>\r\n					</ul>\r\n				</div>\r\n				<div class=\"col-md-4\">\r\n					<h3 class=\"footer-title\">Contact us</h3>\r\n					<ul>\r\n						<li>+84 3333 6789</li>\r\n						<li>262 Milacina Mrest Street Behansed, United State.</li>\r\n						<li class=\"social-media\"><a href=\"#\"><i class=\"fab fa-facebook-f\"></i></a><a href=\"#\"><i class=\"fab fa-twitter\"></i></a><a href=\"#\"><i class=\"fab fa-instagram\"></i></a></li>\r\n					</ul>\r\n				</div>\r\n				<div class=\"col-md-12\">\r\n					<div class=\"footer-copyright\">\r\n						Created by WebFocus Solutions, Inc. © 2019 - <span>Rich Ams Global</span>\r\n					</div>\r\n				</div>\r\n			</div>\r\n		</div>', 'PUBLISHED', 'default', '', '', '', '', '1', '', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(6, 0, 0, 'products', 'Products', 'Products', '', 'PUBLISHED', 'customize', '', '', '', '', '1', '', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL, NULL),
(7, 0, 0, 'supplier-portal', 'Supplier Portal', 'Supplier Portal', '<p>supplier portal</p>', 'PUBLISHED', 'standard', '', NULL, NULL, NULL, '1', NULL, '2020-11-18 02:47:32', '2020-11-18 02:47:32', NULL, 'sp'),
(8, 0, 0, 'becoming-a-supplier', 'Becoming A Supplier', 'Becoming A Supplier', '<div class=\"col-lg-6\">\r\n<div class=\"heading-block fancy-title border-bottom-0 title-bottom-border\">\r\n<h4>What We <span>Look For</span>.</h4>\r\n</div>\r\n\r\n<p>At Philsaga, innovation is key. We are constantly seeking innovative suppliers that can offer unique goods and/or services that&rsquo;ll ultimately benefit our business and our patients. We also welcome new suppliers who can offer competitive pricing, excellent quality and reliable supply.</p>\r\n\r\n<p>Our Partners Need to:</p>\r\n\r\n<ul class=\"iconlist\">\r\n	<li><i class=\"icon-ok\"></i>Share our commitment to safety and environmental stewardship and respect diversity</li>\r\n	<li><i class=\"icon-ok\"></i>Engage proactively to enable efficient business-to-business processes</li>\r\n	<li><i class=\"icon-ok\"></i>Collaborate continuously to drive innovation and meet our needs</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-lg-6\">\r\n<div class=\"heading-block fancy-title border-bottom-0 title-bottom-border\">\r\n<h4>Our <span>Sourcing Process</span>.</h4>\r\n</div>\r\n\r\n<p>Philsaga colleagues follow a documented strategic sourcing process, which helps ensure appropriate alignment between a project or a spend category&rsquo;s requirements and a supplier&#39;s capability. We encourage potential suppliers to familiarize themselves with our process so that when an opportunity arises, they will understand where and how they might add value.</p>\r\n\r\n<p>Strategic Sourcing Process:</p>\r\n\r\n<ul class=\"iconlist\">\r\n	<li><i class=\"icon-ok\"></i>Identify business need; conduct pre-project planning; review applicable supplier diversity registrations</li>\r\n	<li><i class=\"icon-ok\"></i>Form cross-functional team and define project</li>\r\n	<li><i class=\"icon-ok\"></i>Collect internal and external data</li>\r\n	<li><i class=\"icon-ok\"></i>Perform strategic analysis</li>\r\n	<li><i class=\"icon-ok\"></i>Formulate strategies and develop implementation plans</li>\r\n	<li><i class=\"icon-ok\"></i>Refine implementation plan and select supplier</li>\r\n	<li><i class=\"icon-ok\"></i>Measure, monitor and report project progress</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-md-12 clearfix\">\r\n<div class=\"promo promo-light promo-full promo-uppercase bottommargin\">\r\n<div class=\"container clearfix\">\r\n<h3>If you have something <span>unique to offer,</span> Register Now.</h3>\r\n<a class=\"button button-xlarge button-rounded\" href=\"#\">Contact Us</a></div>\r\n</div>\r\n</div>', 'PUBLISHED', 'standard', '', NULL, NULL, NULL, '1', NULL, '2020-11-20 02:53:24', '2020-11-20 02:59:46', NULL, 'sp');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('jatano@philsaga.com', '$2y$10$KC8QYnIPcgeztM9s2J5NsO0B8USSsUvTfyF0jrlsO2bs8vUwAOQIS', '2020-11-24 05:33:08');

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `routes` text COLLATE utf8mb4_unicode_ci,
  `methods` text COLLATE utf8mb4_unicode_ci,
  `user_id` int(11) NOT NULL,
  `is_view_page` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `name`, `module`, `description`, `routes`, `methods`, `user_id`, `is_view_page`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'View Page', 'page', 'User can view page list and detail', '[\"pages.index\",\"pages.show\",\"pages.index.advance-search\"]', '[\"index\",\"show\",\"advance_index\"]', 1, 1, NULL, NULL, NULL),
(2, 'Create Page', 'page', 'User can create pages', '[\"pages.create\",\"pages.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(3, 'Edit Page', 'page', 'User can edit pages', '[\"pages.edit\",\"pages.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(4, 'Delete/Restore page', 'page', 'User can delete and restore pages', '[\"pages.destroy\",\"pages.delete\",\"pages.restore\"]', '[\"destroy\",\"delete\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(5, 'Change Status of Page', 'page', 'User can change status of pages', '[\"pages.change.status\"]', '[\"change_status\"]', 1, 0, NULL, NULL, NULL),
(6, 'View Album', 'banner', 'User can view album list and detail', '[\"albums.index\",\"albums.show\"]', '[\"index\",\"show\"]', 1, 1, NULL, NULL, NULL),
(7, 'Create Album', 'banner', 'User can create albums', '[\"albums.create\",\"albums.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(8, 'Edit Album', 'banner', 'User can edit albums', '[\"albums.edit\",\"albums.update\",\"albums.quick_update\"]', '[\"edit\",\"update\",\"quick_update\"]', 1, 0, NULL, NULL, NULL),
(9, 'Delete/Restore album', 'banner', 'User can delete and restore albums', '[\"albums.destroy\",\"albums.destroy_many\",\"albums.restore\"]', '[\"destroy\",\"destroy_many\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(10, 'Manage File manager', 'file_manager', 'User can manage file manager', '[\"file-manager.show\",\"file-manager.upload\",\"file-manager.index\"]', '[\"show\",\"upload\",\"index\"]', 1, 0, NULL, NULL, NULL),
(11, 'View menu', 'menu', 'User can view menu list and detail', '[\"menus.index\",\"menus.show\"]', '[\"index\",\"show\"]', 1, 1, NULL, NULL, NULL),
(12, 'Create Menu', 'menu', 'User can create menus', '[\"menus.create\",\"menus.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(13, 'Edit Menu', 'menu', 'User can edit menus', '[\"menus.edit\",\"menus.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(14, 'Delete/Restore menu', 'menu', 'User can delete and restore menus', '[\"menus.destroy\",\"menus.destroy_many\",\"menus.restore\"]', '[\"destroy\",\"destroy_many\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(15, 'View news', 'news', 'User can view news list and detail', '[\"news.index\",\"news.show\",\"news.index.advance-search\"]', '[\"index\",\"show\",\"advance_index\"]', 1, 1, NULL, NULL, NULL),
(16, 'Create News', 'news', 'User can create news', '[\"news.create\",\"news.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(17, 'Edit news', 'news', 'User can edit news', '[\"news.edit\",\"news.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(18, 'Delete/Restore News', 'news', 'User can delete and restore news', '[\"news.destroy\",\"news.delete\",\"news.restore\"]', '[\"destroy\",\"delete\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(19, 'Change Status of News', 'news', 'User can change status of news', '[\"news.change.status\"]', '[\"change_status\"]', 1, 0, NULL, NULL, NULL),
(20, 'View News Category', 'news_category', 'User can view news category list and details', '[\"news-categories.index\",\"news-categories.show\"]', '[\"index\",\"show\"]', 1, 1, NULL, NULL, NULL),
(21, 'Create news category', 'news_category', 'User can create news categories', '[\"news-categories.create\",\"news-categories.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(22, 'Edit news category', 'news_category', 'User can edit news categories', '[\"news-categories.edit\",\"news-categories.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(23, 'Delete/Restore news category', 'news_category', 'User can delete and restore news categories', '[\"news-categories.destroy\",\"news-categories.delete\",\"news-categories.restore\"]', '[\"destroy\",\"delete\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(24, 'Edit website settings', 'website_settings', 'User can edit website settings', '[\"website-settings.edit\",\"website-settings.update\",\"website-settings.update-contacts\",\"website-settings.update-media-accounts\",\"website-settings.update-data-privacy\",\"website-settings.remove-logo\",\"website-settings.remove-icon\",\"website-settings.remove-media\"]', '[\"edit\",\"update\",\"update_contacts\",\"update_media_accounts\",\"update_data_privacy\",\"remove_logo\",\"remove_icon\",\"remove_media\"]', 1, 1, NULL, NULL, NULL),
(25, 'View audit logs', 'audit_logs', 'User can view audit logs', '[\"audit-logs.index\"]', '[\"index\"]', 1, 1, NULL, NULL, NULL),
(26, 'View users', 'user', 'User can view user list and detail', '[\"users.index\",\"users.show\",\"user.search\",\"user.activity.search\"]', '[\"index\",\"show\",\"search\",\"filter\"]', 1, 1, NULL, NULL, NULL),
(27, 'Create user', 'user', 'User can create users', '[\"users.create\",\"users.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(28, 'Edit user', 'user', 'User can edit users', '[\"users.edit\",\"users.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(29, 'Change status of user', 'user', 'User can change status of users', '[\"users.deactivate\",\"users.activate\"]', '[\"deactivate\",\"activate\"]', 1, 0, NULL, NULL, NULL),
(30, 'View Product Category', 'product_category', 'User can view product category list and details', '[\"product-categories.index\",\"product-categories.show\"]', '[\"index\",\"show\"]', 1, 1, NULL, NULL, NULL),
(31, 'Create Product Category', 'product_category', 'User can create product categories', '[\"product-categories.create\",\"product-categories.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(32, 'Edit Product Category', 'product_category', 'User can edit product categories', '[\"product-categories.edit\",\"product-categories.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(33, 'Delete/Restore Product Category', 'product_category', 'User can delete and restore product categories', '[\"product-categories.destroy\",\"product-categories.destroy_many\",\"product-categories.restore\"]', '[\"destroy\",\"destroy_many\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(34, 'Change Status of Product Category', 'product_category', 'User can change status of product categories', '[\"product-categories.change.status\"]', '[\"change_status\"]', 1, 0, NULL, NULL, NULL),
(35, 'View Product', 'products', 'User can view product listing and details', '[\"products.index\",\"products.show\"]', '[\"index\",\"show\"]', 1, 1, NULL, NULL, NULL),
(36, 'Create Product', 'products', 'User can create products', '[\"products.create\",\"products.store\"]', '[\"create\",\"store\"]', 1, 0, NULL, NULL, NULL),
(37, 'Edit Product', 'products', 'User can edit products', '[\"products.edit\",\"products.update\"]', '[\"edit\",\"update\"]', 1, 0, NULL, NULL, NULL),
(38, 'Delete/Restore Product', 'products', 'User can delete and restore products', '[\"products.destroy\",\"products.destroy_many\",\"products.restore\"]', '[\"destroy\",\"destroy_many\",\"restore\"]', 1, 0, NULL, NULL, NULL),
(39, 'Change Status of Product', 'products', 'User can change status of products', '[\"products.change.status\"]', '[\"change_status\"]', 1, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`, `description`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'Administrator of the system', 1, '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 'Supplier', 'Registered Supplier', 1, '2020-11-23 07:55:42', '2020-11-23 07:55:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_permission`
--

CREATE TABLE `role_permission` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `isAllowed` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `api_key` text COLLATE utf8mb4_unicode_ci,
  `website_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website_favicon` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_logo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_favicon` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_about` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_analytics` text COLLATE utf8mb4_unicode_ci,
  `google_map` text COLLATE utf8mb4_unicode_ci,
  `google_recaptcha_sitekey` text COLLATE utf8mb4_unicode_ci,
  `google_recaptcha_secret` text COLLATE utf8mb4_unicode_ci,
  `data_privacy_title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_privacy_popup_content` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_privacy_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tel_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_media_accounts` text COLLATE utf8mb4_unicode_ci,
  `copyright` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `contact_us_email_layout` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `api_key`, `website_name`, `website_favicon`, `company_logo`, `company_favicon`, `company_name`, `company_about`, `company_address`, `google_analytics`, `google_map`, `google_recaptcha_sitekey`, `google_recaptcha_secret`, `data_privacy_title`, `data_privacy_popup_content`, `data_privacy_content`, `mobile_no`, `fax_no`, `tel_no`, `email`, `social_media_accounts`, `copyright`, `user_id`, `created_at`, `updated_at`, `deleted_at`, `contact_us_email_layout`) VALUES
(1, '', 'WebFocus Solutions, Inc.', 'favicon.ico', 'logo.png', '', 'WebFocus Solutions, Inc.', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '907-909 Antel Global Corporate, Brgy. San Antonio, Pasig City, Metro Manila', NULL, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.2714876990763!2d121.05972724792107!3d14.583599997065233!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c869d9acf3bd%3A0x3d08a34bc750b469!2sWebFocus%20Solutions%2C%20Inc.!5e0!3m2!1sen!2sph!4v1568093056927!5m2!1sen!2sph', '6Lfgj7cUAAAAAJfCgUcLg4pjlAOddrmRPt86tkQK', '6Lfgj7cUAAAAALOaFTbSFgCXpJldFkG8nFET9eRx', 'Privacy-Policy', 'This website uses cookies to ensure you get the best experience.', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '09123456789', '13232107114', '(044) 795-1234', 'support@webfocus.ph', '', '2019-2020', 1, NULL, NULL, NULL, '<style>\r\n                    body {\r\n                        font-family: \"Segoe UI\", Tahoma, Geneva, Verdana, sans-serif;\r\n                        background: #f0f0f0;\r\n                    }\r\n                \r\n                    h1,\r\n                    h2,\r\n                    h3,\r\n                    h4,\r\n                    h5,\r\n                    h6,\r\n                    p {\r\n                        margin: 10px 0;\r\n                        padding: 0;\r\n                        font-weight: normal;\r\n                    }\r\n                \r\n                    p {\r\n                        font-size: 13px;\r\n                    }\r\n                </style>\r\n                \r\n                <!-- BODY-->\r\n                <div style=\"max-width: 700px; width: 100%; background: #fff;margin: 30px auto;\">\r\n                \r\n                    <div style=\"padding:30px 60px;\">\r\n                        <div style=\"text-align: center;padding: 20px 0;\">\r\n                            {company_logo}\r\n                        </div>\r\n                \r\n                        <p style=\"margin-top: 30px;\"><strong>Dear {name},</strong></p>\r\n                \r\n                        <p>\r\n                            This is to inform you that your inquiry has been sent to our Admin for action.\r\n                        </p>\r\n                \r\n                        <p>\r\n                            For your reference, please see details of your inquiry below.\r\n                        </p>\r\n                \r\n                        <br />\r\n                \r\n                        <table style=\"width:100%; padding: 20px;background: #f0f0f0;font-size: 14px;\">\r\n                            <tbody>\r\n                            <tr>\r\n                                <td width=\"30%\"><strong>Name</strong></td>\r\n                                <td>{name}</td>\r\n                            </tr>\r\n                            <tr>\r\n                                <td><strong>Email</strong></td>\r\n                                <td>{email}</td>\r\n                            </tr>\r\n                            <tr>\r\n                                <td><strong>Contact Number</strong></td>\r\n                                <td>{contact}</td>\r\n                            </tr>\r\n                            <tr>\r\n                                <td><strong>Message</strong></td>\r\n                                <td>{message}</td>\r\n                            </tr>\r\n                            </tbody>\r\n                        </table>\r\n                \r\n                        <br />\r\n                \r\n                        <br />\r\n                \r\n                        <p>\r\n                            <strong>\r\n                                Regards, \r\n                                <br />\r\n                                {company_name}\r\n                            </strong>\r\n                        </p>\r\n                    </div>\r\n                \r\n                    <div style=\"padding: 30px;background: #fff;margin-top: 20px;border-top: solid 1px #eee;text-align: center;color: #aaa;\">\r\n                        <p style=\"font-size: 12px;\">\r\n                            <strong>{company_name}</strong> \r\n                            <br /> \r\n                            {company_address}\r\n                            <br /> \r\n                            {company_telephone_no} | {company_mobile_no}\r\n                            <br />\r\n                            <br /> \r\n                            {website_url}\r\n                        </p>\r\n                    </div>\r\n                </div>');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_account` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_applicants`
--

CREATE TABLE `supplier_applicants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `commodities` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `territory` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_applicants`
--

INSERT INTO `supplier_applicants` (`id`, `name`, `address`, `commodities`, `contact_person`, `territory`, `designation`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'company name', 'company address', '2|3', 'contact person', 'Global', 'designation ni contact', 'email@contact.com', 'Pending', '2020-11-27 06:38:20', '2020-11-27 06:38:20'),
(2, 'company name', 'company address', '2|3', 'contact person', 'Global', 'designation ni contact', 'email@contact.com', 'Pending', '2020-11-27 07:52:08', '2020-11-27 07:52:08'),
(3, 'company name', 'company address', '2|3', 'contact person', 'Global', 'designation ni contact', 'email@contact.com', 'Pending', '2020-11-27 07:52:38', '2020-11-27 07:52:38'),
(4, 'a', 's', 'Chemical, Lab equipment and Supplies', 's', 'Local', 's', 's@s.com', 'Pending', '2020-11-27 08:49:24', '2020-11-27 08:49:24'),
(5, 'a', 's', 'Chemical, Lab equipment and Supplies', 's', 'Local', 's', 's@s.com', 'Pending', '2020-11-27 08:49:54', '2020-11-27 08:49:54'),
(6, 'a', 's', 'Chemical, Lab equipment and Supplies', 's', 'Local', 's', 's@s.com', 'Pending', '2020-11-27 09:06:45', '2020-11-27 09:06:45'),
(7, 'Philsaga Mining Corp', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Tano', 'Global', 'pr', 'jundrie@gmail.com', 'Pending', '2020-12-01 03:22:30', '2020-12-01 03:22:30'),
(8, 'Philsaga Mining Corp', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Tano', 'Global', 'pr', 'jundrie@gmail.com', 'Pending', '2020-12-01 03:23:55', '2020-12-01 03:23:55'),
(9, 'Philsaga Mining Corp2', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Gwapo', 'Global', 'Gwapo\'s Job', 'jundrie@gmail.com', 'Pending', '2020-12-01 06:23:29', '2020-12-01 06:23:29'),
(10, 'Philsaga Mining Corp2', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Gwapo', 'Global', 'Gwapo\'s Job', 'jundrie@gmail.com', 'Pending', '2020-12-01 06:30:24', '2020-12-01 06:30:24'),
(11, 'Mindanao Mineral Processing', 'Queensland Australia, Times Beach Ecoland', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Tano', 'Local', 'Developer', 'jundrie@queensland.com', 'Pending', '2020-12-01 06:40:52', '2020-12-01 06:40:52'),
(12, 'Philsaga Mining Corp', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Tano', 'Global', 'designation ni contact', 'jundrie@gmail.com', 'Pending', '2020-12-01 08:55:36', '2020-12-01 08:55:36'),
(13, 'Philsaga Mining Corp', 'door 5 martinez apt pagasa st brgy 9a DAvao City', 'Electrical and Instrumentation Supplies|Explosives and Accessories', 'Jundrie Tano', 'Global', 'designation ni contact', 'jundrie@gmail.com', 'Pending', '2020-12-01 08:57:38', '2020-12-01 08:57:38'),
(14, 'Jollibee', 'CP GAcrcia Highway DAvao City', 'Chemical, Lab equipment and Supplies|Electrical and Instrumentation Supplies|Explosives and Accessories', 'Philip Galvez', 'Global', 'Manager', 'philip@jollibee.com', 'Pending', '2020-12-02 01:14:33', '2020-12-02 01:14:33'),
(15, 'wqe', 'eqwewq', 'Electrical and Instrumentation Supplies', 'wqe', 'Local', 'qwe', 'wewq@a.com', 'Pending', '2020-12-03 03:07:41', '2020-12-03 03:07:41');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_applicant_products`
--

CREATE TABLE `supplier_applicant_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `applicant_id` int(11) NOT NULL DEFAULT '0',
  `url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_applicant_products`
--

INSERT INTO `supplier_applicant_products` (`id`, `applicant_id`, `url`, `name`, `description`, `file_url`, `created_at`, `updated_at`) VALUES
(1, 0, 'url1', NULL, NULL, NULL, '2020-11-27 07:52:38', '2020-11-27 07:52:38'),
(2, 0, 'url2', NULL, NULL, NULL, '2020-11-27 07:52:38', '2020-11-27 07:52:38'),
(3, 10, 'http://localhost:8000/storage/supplier/applicants/10/Capture.PNG', 'Capture.PNG', NULL, 'supplier/applicants/10/Capture.PNG', '2020-12-01 06:30:24', '2020-12-01 06:30:24'),
(4, 10, 'http://localhost:8000/storage/supplier/applicants/10/aaa.png', 'aaa.png', NULL, 'supplier/applicants/10/aaa.png', '2020-12-01 06:30:24', '2020-12-01 06:30:24'),
(5, 10, 'http://localhost:8000/storage/supplier/applicants/10/1603957296097.JPEG', '1603957296097.JPEG', NULL, 'supplier/applicants/10/1603957296097.JPEG', '2020-12-01 06:30:24', '2020-12-01 06:30:24'),
(6, 11, 'http://localhost:8000/storage/supplier/applicants/11/Capture.PNG', 'Capture.PNG', 'Prices vary from item to item', 'supplier/applicants/11/Capture.PNG', '2020-12-01 06:40:52', '2020-12-01 06:40:52'),
(7, 11, 'http://localhost:8000/storage/supplier/applicants/11/aaa.png', 'aaa.png', '', 'supplier/applicants/11/aaa.png', '2020-12-01 06:40:52', '2020-12-01 06:40:52'),
(8, 11, 'http://localhost:8000/storage/supplier/applicants/11/1603957296097.JPEG', '1603957296097.JPEG', '', 'supplier/applicants/11/1603957296097.JPEG', '2020-12-01 06:40:52', '2020-12-01 06:40:52'),
(9, 12, 'https://google.com', NULL, NULL, NULL, '2020-12-01 08:55:36', '2020-12-01 08:55:36'),
(10, 12, 'https://github.com', NULL, NULL, NULL, '2020-12-01 08:55:36', '2020-12-01 08:55:36'),
(11, 12, 'https://wwe.com', NULL, NULL, NULL, '2020-12-01 08:55:36', '2020-12-01 08:55:36'),
(12, 13, 'https://google.com', NULL, NULL, NULL, '2020-12-01 08:57:38', '2020-12-01 08:57:38'),
(13, 13, 'https://github.com', NULL, NULL, NULL, '2020-12-01 08:57:38', '2020-12-01 08:57:38'),
(14, 13, 'https://wwe.com', NULL, NULL, NULL, '2020-12-01 08:57:38', '2020-12-01 08:57:38'),
(15, 14, 'http://localhost:8000/storage/supplier/applicants/14/1603957296097.JPEG', '1603957296097.JPEG', 'We have a wide range of items that are customizable dependeing on your preference', 'supplier/applicants/14/1603957296097.JPEG', '2020-12-02 01:14:34', '2020-12-02 01:14:34'),
(16, 14, 'http://localhost:8000/storage/supplier/applicants/14/Capture.PNG', 'Capture.PNG', '', 'supplier/applicants/14/Capture.PNG', '2020-12-02 01:14:34', '2020-12-02 01:14:34'),
(17, 14, 'http://localhost:8000/storage/supplier/applicants/14/aaa.png', 'aaa.png', '', 'supplier/applicants/14/aaa.png', '2020-12-02 01:14:34', '2020-12-02 01:14:34');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_bank_details`
--

CREATE TABLE `supplier_bank_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_type` varchar(70) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_categories`
--

CREATE TABLE `supplier_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_categories_custom_fields`
--

CREATE TABLE `supplier_categories_custom_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int(11) NOT NULL,
  `is_required` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_attachment_required` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_category_master`
--

CREATE TABLE `supplier_category_master` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `parent_id` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_category_master`
--

INSERT INTO `supplier_category_master` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`, `parent_id`) VALUES
(1, 'Explosives and Accessories', 'Explosives and Accessories', '2020-11-24 03:27:44', '2020-11-24 05:27:06', NULL, 0),
(2, 'Chemical, Lab equipment and Supplies', 'Chemical, Lab equipment and Supplies', '2020-11-24 03:34:35', '2020-11-24 05:26:19', NULL, 0),
(3, 'Electrical and Instrumentation Supplies', 'Electrical and Instrumentation Supplies', '2020-11-24 03:34:56', '2020-11-24 05:26:45', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_certifications`
--

CREATE TABLE `supplier_certifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_contact_details`
--

CREATE TABLE `supplier_contact_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skype` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `others` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_credits`
--

CREATE TABLE `supplier_credits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `institution` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_customers`
--

CREATE TABLE `supplier_customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_details`
--

CREATE TABLE `supplier_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tin` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vat_registered` tinyint(4) NOT NULL,
  `date_established` date NOT NULL,
  `website` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization_type` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `business_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_financial_status`
--

CREATE TABLE `supplier_financial_status` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_officers`
--

CREATE TABLE `supplier_officers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_requirements`
--

CREATE TABLE `supplier_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `templates`
--

CREATE TABLE `templates` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_override_allowed` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `middle_name` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(4) NOT NULL,
  `type` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `middle_name`, `last_name`, `email`, `username`, `email_verified_at`, `password`, `active`, `type`, `role_id`, `user_id`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', NULL, 'istrator', 'wsiprod.demo@gmail.com', 'admin', '2020-11-18 00:55:56', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'cms', 1, 1, 'WoRlEhv8ZGskitFlhB34EFHQfCToqNDHByUMRsbyyQo6ERTLHbdTb5hY9xsp', '2020-11-18 00:55:56', '2020-11-18 00:55:56', NULL),
(2, 'jundrie', NULL, 'tano', 'jatano@philsaga.com', 'jatano@philsaga.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, 2, 1, 'rNGSXQaTad', '2020-11-24 05:33:08', '2020-11-24 05:33:08', NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_access_permission_per_role`
-- (See below for the actual view)
--
CREATE TABLE `view_access_permission_per_role` (
`user_id` int(11)
,`role` int(11)
,`permissions` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_activity_logs`
-- (See below for the actual view)
--
CREATE TABLE `view_activity_logs` (
`id` bigint(20) unsigned
,`created_by` varchar(191)
,`activity_type` varchar(191)
,`dashboard_activity` varchar(191)
,`activity_desc` text
,`activity_date` datetime
,`db_table` varchar(191)
,`old_value` text
,`new_value` text
,`reference` text
,`email` varchar(150)
,`first_name` varchar(45)
,`last_name` varchar(45)
,`role_name` varchar(191)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_role_permission`
-- (See below for the actual view)
--
CREATE TABLE `view_role_permission` (
`user_id` int(11)
,`role` int(11)
,`name` varchar(191)
,`permission_module` varchar(191)
);

-- --------------------------------------------------------

--
-- Structure for view `view_access_permission_per_role`
--
DROP TABLE IF EXISTS `view_access_permission_per_role`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_access_permission_per_role`  AS  select `view_role_permission`.`user_id` AS `user_id`,`view_role_permission`.`role` AS `role`,group_concat(`view_role_permission`.`name` separator '|') AS `permissions` from `view_role_permission` group by `view_role_permission`.`user_id`,`view_role_permission`.`role` ;

-- --------------------------------------------------------

--
-- Structure for view `view_activity_logs`
--
DROP TABLE IF EXISTS `view_activity_logs`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_activity_logs`  AS  select `l`.`id` AS `id`,`l`.`created_by` AS `created_by`,`l`.`activity_type` AS `activity_type`,`l`.`dashboard_activity` AS `dashboard_activity`,`l`.`activity_desc` AS `activity_desc`,`l`.`activity_date` AS `activity_date`,`l`.`db_table` AS `db_table`,`l`.`old_value` AS `old_value`,`l`.`new_value` AS `new_value`,`l`.`reference` AS `reference`,`u`.`email` AS `email`,`u`.`first_name` AS `first_name`,`u`.`last_name` AS `last_name`,`r`.`name` AS `role_name` from ((`cms_activity_logs` `l` left join `users` `u` on((`u`.`id` = `l`.`created_by`))) left join `role` `r` on((`r`.`id` = `u`.`role_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `view_role_permission`
--
DROP TABLE IF EXISTS `view_role_permission`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_role_permission`  AS  select `role_permission`.`user_id` AS `user_id`,`role_permission`.`role_id` AS `role`,`permission`.`name` AS `name`,`permission`.`module` AS `permission_module` from (`role_permission` join `permission` on((`role_permission`.`permission_id` = `permission`.`id`))) where (`role_permission`.`isAllowed` = 1) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approval_message_boards`
--
ALTER TABLE `approval_message_boards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approval_steps`
--
ALTER TABLE `approval_steps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approvers`
--
ALTER TABLE `approvers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approver_templates`
--
ALTER TABLE `approver_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`);

--
-- Indexes for table `article_categories`
--
ALTER TABLE `article_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_types`
--
ALTER TABLE `business_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_requirements`
--
ALTER TABLE `category_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_activity_logs`
--
ALTER TABLE `cms_activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_persons`
--
ALTER TABLE `contact_persons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_recipients`
--
ALTER TABLE `email_recipients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus_has_pages`
--
ALTER TABLE `menus_has_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permission`
--
ALTER TABLE `role_permission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_applicants`
--
ALTER TABLE `supplier_applicants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_applicant_products`
--
ALTER TABLE `supplier_applicant_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_bank_details`
--
ALTER TABLE `supplier_bank_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_categories`
--
ALTER TABLE `supplier_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_categories_custom_fields`
--
ALTER TABLE `supplier_categories_custom_fields`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_category_master`
--
ALTER TABLE `supplier_category_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_certifications`
--
ALTER TABLE `supplier_certifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_contact_details`
--
ALTER TABLE `supplier_contact_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_credits`
--
ALTER TABLE `supplier_credits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_customers`
--
ALTER TABLE `supplier_customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_details`
--
ALTER TABLE `supplier_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_financial_status`
--
ALTER TABLE `supplier_financial_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_officers`
--
ALTER TABLE `supplier_officers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_requirements`
--
ALTER TABLE `supplier_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `templates`
--
ALTER TABLE `templates`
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
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `approvals`
--
ALTER TABLE `approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approval_message_boards`
--
ALTER TABLE `approval_message_boards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approval_steps`
--
ALTER TABLE `approval_steps`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approvers`
--
ALTER TABLE `approvers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approver_templates`
--
ALTER TABLE `approver_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `article_categories`
--
ALTER TABLE `article_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `business_types`
--
ALTER TABLE `business_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category_requirements`
--
ALTER TABLE `category_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cms_activity_logs`
--
ALTER TABLE `cms_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_persons`
--
ALTER TABLE `contact_persons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_recipients`
--
ALTER TABLE `email_recipients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menus_has_pages`
--
ALTER TABLE `menus_has_pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_permission`
--
ALTER TABLE `role_permission`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_applicants`
--
ALTER TABLE `supplier_applicants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `supplier_applicant_products`
--
ALTER TABLE `supplier_applicant_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `supplier_bank_details`
--
ALTER TABLE `supplier_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_categories`
--
ALTER TABLE `supplier_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_categories_custom_fields`
--
ALTER TABLE `supplier_categories_custom_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_category_master`
--
ALTER TABLE `supplier_category_master`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `supplier_certifications`
--
ALTER TABLE `supplier_certifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_contact_details`
--
ALTER TABLE `supplier_contact_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_credits`
--
ALTER TABLE `supplier_credits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_customers`
--
ALTER TABLE `supplier_customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_details`
--
ALTER TABLE `supplier_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_financial_status`
--
ALTER TABLE `supplier_financial_status`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_officers`
--
ALTER TABLE `supplier_officers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_requirements`
--
ALTER TABLE `supplier_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `templates`
--
ALTER TABLE `templates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
