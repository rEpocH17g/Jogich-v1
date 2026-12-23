-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 23 Ara 2026, 14:44:49
-- Sunucu sürümü: 10.4.16-MariaDB
-- PHP Sürümü: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `jogich`
--

DELIMITER $$
--
-- Yordamlar
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `AddColumnIfNotExists` (IN `dbName` VARCHAR(255), IN `tableName` VARCHAR(255), IN `columnName` VARCHAR(255), IN `columnDefinition` VARCHAR(255))  BEGIN
    DECLARE cnt INT;
    SELECT COUNT(*) INTO cnt
    FROM information_schema.columns
    WHERE table_schema = dbName
      AND table_name = tableName
      AND column_name = columnName;

    IF cnt = 0 THEN
        SET @query = CONCAT('ALTER TABLE ', tableName, ' ADD COLUMN ', columnName, ' ', columnDefinition);
        PREPARE stmt FROM @query;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `clear_jogich_database` ()  BEGIN
    DECLARE finished INT DEFAULT 0;
    DECLARE table_name VARCHAR(255);

    DECLARE table_cursor CURSOR FOR
        SELECT TABLE_NAME
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_TYPE = 'BASE TABLE';

    DECLARE CONTINUE HANDLER FOR NOT FOUND
        SET finished = 1;

    SET FOREIGN_KEY_CHECKS = 0;

    OPEN table_cursor;

    truncate_loop: LOOP
        FETCH table_cursor INTO table_name;

        IF finished = 1 THEN
            LEAVE truncate_loop;
        END IF;

        SET @sql = CONCAT(
            'TRUNCATE TABLE `',
            REPLACE(table_name, '`', '``'),
            '`'
        );

        PREPARE stmt FROM @sql;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;

    END LOOP;

    CLOSE table_cursor;

    SET FOREIGN_KEY_CHECKS = 1;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `alisveris_kalemleri`
--

CREATE TABLE `alisveris_kalemleri` (
  `id` int(11) NOT NULL,
  `list_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `is_purchased` tinyint(1) DEFAULT 0,
  `purchased_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `alisveris_listeleri`
--

CREATE TABLE `alisveris_listeleri` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `anasayfa_mesajlari`
--

CREATE TABLE `anasayfa_mesajlari` (
  `id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL,
  `message` text COLLATE utf8_turkish_ci NOT NULL,
  `show_from` time DEFAULT NULL,
  `show_to` time DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `assets_amortization`
--

CREATE TABLE `assets_amortization` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `asset_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_price` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `useful_life_years` int(11) DEFAULT NULL,
  `salvage_value` decimal(15,2) DEFAULT 0.00,
  `depreciation_method` enum('straight_line','declining_balance') COLLATE utf8_turkish_ci DEFAULT 'straight_line',
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `bildirim_mesajlari`
--

CREATE TABLE `bildirim_mesajlari` (
  `id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL,
  `message` text COLLATE utf8_turkish_ci NOT NULL,
  `min_interval_seconds` int(11) DEFAULT 300,
  `max_interval_seconds` int(11) DEFAULT 900,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `borclar`
--

CREATE TABLE `borclar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cashbox_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `type` enum('debt','receivable') COLLATE utf8_turkish_ci NOT NULL,
  `counterparty` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `principal` decimal(15,2) NOT NULL,
  `remaining_principal` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `interest_rate` decimal(5,2) DEFAULT 0.00,
  `monthly_installment` decimal(15,2) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `taken_at` date DEFAULT NULL,
  `is_closed` tinyint(1) DEFAULT 0,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `borc_odemeleri`
--

CREATE TABLE `borc_odemeleri` (
  `id` int(11) NOT NULL,
  `debt_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_amount` decimal(15,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `note` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cashboxes`
--

CREATE TABLE `cashboxes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_shared` tinyint(1) NOT NULL DEFAULT 0,
  `shared_with_user_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` enum('income','expense','debt','receivable','other') COLLATE utf8_turkish_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('person','company') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'person',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iban` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `conversations`
--

CREATE TABLE `conversations` (
  `id` int(11) NOT NULL,
  `user1_id` int(11) NOT NULL,
  `user2_id` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_interactions`
--

CREATE TABLE `craft_interactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `channel` varchar(100) DEFAULT 'instagram',
  `interaction_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','ordered','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_materials`
--

CREATE TABLE `craft_materials` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `stock` decimal(10,2) DEFAULT 0.00,
  `min_stock` decimal(10,2) DEFAULT 5.00,
  `unit` varchar(50) DEFAULT 'adet',
  `price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `supplier_name` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(100) DEFAULT NULL,
  `supplier_link` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_orders`
--

CREATE TABLE `craft_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `deadline` datetime DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `cost` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_order_items`
--

CREATE TABLE `craft_order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) DEFAULT 0.00,
  `cost` decimal(10,2) DEFAULT 0.00,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_order_tasks`
--

CREATE TABLE `craft_order_tasks` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `order_item_id` int(11) DEFAULT NULL,
  `task_name` varchar(255) NOT NULL,
  `estimated_hours` decimal(10,2) DEFAULT 0.00,
  `is_completed` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_posts`
--

CREATE TABLE `craft_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `platform` varchar(50) DEFAULT 'instagram',
  `post_date` datetime DEFAULT NULL,
  `status` enum('idea','preparing','published') DEFAULT 'idea',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_products`
--

CREATE TABLE `craft_products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profit_margin_percent` decimal(5,2) DEFAULT 0.00,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `craft_product_materials`
--

CREATE TABLE `craft_product_materials` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `debts`
--

CREATE TABLE `debts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cashbox_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `type` enum('debt','receivable') COLLATE utf8_turkish_ci NOT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `related_user_id` int(11) DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `counterparty` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `principal` decimal(15,2) NOT NULL,
  `remaining_principal` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `interest_rate` decimal(5,2) DEFAULT 0.00,
  `monthly_installment` decimal(15,2) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `taken_at` date DEFAULT NULL,
  `reminder_date` date DEFAULT NULL,
  `reminder_days` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `is_reminded` tinyint(1) NOT NULL DEFAULT 0,
  `is_closed` tinyint(1) DEFAULT 0,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `debt_payments`
--

CREATE TABLE `debt_payments` (
  `id` int(11) NOT NULL,
  `debt_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_amount` decimal(15,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `note` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gelir_hedefleri`
--

CREATE TABLE `gelir_hedefleri` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `target_amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `period` enum('monthly','yearly','custom') COLLATE utf8_turkish_ci DEFAULT 'monthly',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hareketler`
--

CREATE TABLE `hareketler` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cashbox_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `type` enum('income','expense','capital','transfer','other') COLLATE utf8_turkish_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `amount_try` decimal(15,2) DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `transaction_time` time DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `home_messages`
--

CREATE TABLE `home_messages` (
  `id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL,
  `message` text COLLATE utf8_turkish_ci NOT NULL,
  `show_from` time DEFAULT NULL,
  `show_to` time DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `income_goals`
--

CREATE TABLE `income_goals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `target_amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `period` enum('monthly','yearly','custom') COLLATE utf8_turkish_ci DEFAULT 'monthly',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `isler`
--

CREATE TABLE `isler` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` enum('github','website','freelance','other') COLLATE utf8_turkish_ci DEFAULT 'other',
  `url` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `github_repo` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `cost` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate_at_time` decimal(15,6) DEFAULT 1.000000,
  `intermediary` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `status` enum('ongoing','completed','cancelled') COLLATE utf8_turkish_ci DEFAULT 'ongoing',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `is_gorevleri`
--

CREATE TABLE `is_gorevleri` (
  `id` int(11) NOT NULL,
  `work_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kasalar`
--

CREATE TABLE `kasalar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE `kategoriler` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` enum('income','expense','debt','receivable','other') COLLATE utf8_turkish_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `email` varchar(191) COLLATE utf8_turkish_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `role` enum('admin','user_a','user_b','user_c') COLLATE utf8_turkish_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `loglar`
--

CREATE TABLE `loglar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `module` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_value` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `new_value` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `module` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_value` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `new_value` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8_turkish_ci DEFAULT NULL,
  `severity` enum('info','warning','critical') COLLATE utf8_turkish_ci NOT NULL DEFAULT 'info',
  `url` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `details` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mesajlar`
--

CREATE TABLE `mesajlar` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `body` text COLLATE utf8_turkish_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `body` text COLLATE utf8_turkish_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Yeni Not',
  `content` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'default',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-file-alt',
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emoji` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_pinned` tinyint(1) DEFAULT 0,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `note_history`
--

CREATE TABLE `note_history` (
  `id` int(11) NOT NULL,
  `note_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` longtext COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `notification_messages`
--

CREATE TABLE `notification_messages` (
  `id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL,
  `message` text COLLATE utf8_turkish_ci NOT NULL,
  `min_interval_seconds` int(11) DEFAULT 300,
  `max_interval_seconds` int(11) DEFAULT 900,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `notlar`
--

CREATE TABLE `notlar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL DEFAULT 'Yeni Not',
  `content` longtext COLLATE utf8_turkish_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8_turkish_ci DEFAULT 'default',
  `icon` varchar(50) COLLATE utf8_turkish_ci DEFAULT 'fa-file-alt',
  `is_pinned` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_history`
--

CREATE TABLE `password_history` (
  `id` int(11) NOT NULL,
  `vault_id` int(11) NOT NULL,
  `old_password_encrypted` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_vault`
--

CREATE TABLE `password_vault` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `site_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `site_url` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `password_encrypted` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `is_rotating` tinyint(1) DEFAULT 0,
  `verify_method` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `account_opened_at` date DEFAULT NULL,
  `account_closed_at` date DEFAULT NULL,
  `close_requested` tinyint(1) DEFAULT 0,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `shopping_items`
--

CREATE TABLE `shopping_items` (
  `id` int(11) NOT NULL,
  `list_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `is_purchased` tinyint(1) DEFAULT 0,
  `purchased_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `shopping_lists`
--

CREATE TABLE `shopping_lists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sifre_gecmisi`
--

CREATE TABLE `sifre_gecmisi` (
  `id` int(11) NOT NULL,
  `vault_id` int(11) NOT NULL,
  `old_password_encrypted` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sifre_kasasi`
--

CREATE TABLE `sifre_kasasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `site_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `site_url` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `password_encrypted` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `is_rotating` tinyint(1) DEFAULT 0,
  `verify_method` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `account_opened_at` date DEFAULT NULL,
  `account_closed_at` date DEFAULT NULL,
  `close_requested` tinyint(1) DEFAULT 0,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `takipciler`
--

CREATE TABLE `takipciler` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `reminder_days_before` int(11) DEFAULT 7,
  `cost` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `status` enum('active','expired','cancelled') COLLATE utf8_turkish_ci DEFAULT 'active',
  `linked_debt_id` int(11) DEFAULT NULL,
  `linked_transaction_id` int(11) DEFAULT NULL,
  `notes` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `todos`
--

CREATE TABLE `todos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `work_id` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `is_shared` tinyint(1) DEFAULT 0,
  `shared_with` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `trackers`
--

CREATE TABLE `trackers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `reminder_days_before` int(11) DEFAULT 7,
  `cost` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `status` enum('active','expired','cancelled') COLLATE utf8_turkish_ci DEFAULT 'active',
  `linked_debt_id` int(11) DEFAULT NULL,
  `linked_transaction_id` int(11) DEFAULT NULL,
  `notes` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cashbox_id` int(11) DEFAULT NULL,
  `to_cashbox_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `is_shared` tinyint(1) NOT NULL DEFAULT 0,
  `shared_with_user_id` int(11) DEFAULT NULL,
  `type` enum('income','expense','capital','transfer','other') COLLATE utf8_turkish_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `amount_try` decimal(15,2) DEFAULT NULL,
  `personal_amount` decimal(15,2) DEFAULT NULL,
  `to_amount` decimal(15,2) DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `transaction_time` time DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `notes` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(191) COLLATE utf8_turkish_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8_turkish_ci DEFAULT NULL,
  `nickname` varchar(50) COLLATE utf8_turkish_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8_turkish_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `role` enum('admin','user_a','user_b') COLLATE utf8_turkish_ci NOT NULL,
  `permissions` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `varlik_amortismani`
--

CREATE TABLE `varlik_amortismani` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `asset_name` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_price` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate` decimal(15,6) DEFAULT 1.000000,
  `useful_life_years` int(11) DEFAULT NULL,
  `salvage_value` decimal(15,2) DEFAULT 0.00,
  `depreciation_method` enum('straight_line','declining_balance') COLLATE utf8_turkish_ci DEFAULT 'straight_line',
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `works`
--

CREATE TABLE `works` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_shared` tinyint(1) DEFAULT 0,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `type` enum('github','website','freelance','other') COLLATE utf8_turkish_ci DEFAULT 'other',
  `url` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `github_repo` varchar(500) COLLATE utf8_turkish_ci DEFAULT NULL,
  `cost` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8_turkish_ci DEFAULT 'TRY',
  `exchange_rate_at_time` decimal(15,6) DEFAULT 1.000000,
  `intermediary` varchar(255) COLLATE utf8_turkish_ci DEFAULT NULL,
  `status` enum('ongoing','completed','cancelled') COLLATE utf8_turkish_ci DEFAULT 'ongoing',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Tablo döküm verisi `works`
--

INSERT INTO `works` (`id`, `user_id`, `is_shared`, `title`, `type`, `url`, `github_repo`, `cost`, `currency`, `exchange_rate_at_time`, `intermediary`, `status`, `start_date`, `end_date`, `planned_end_date`, `description`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 2, 0, 'jogich', 'website', NULL, NULL, '0.00', 'TRY', '1.000000', NULL, '', NULL, NULL, NULL, '', '2026-09-07 11:41:58', '2026-09-07 11:41:58', 0),
(2, 3, 0, 'crochet nuve ', 'website', NULL, NULL, '0.00', 'TRY', '1.000000', NULL, '', '2026-09-08', NULL, '2026-09-30', 'aaa', '2026-09-08 08:29:05', '2026-09-08 08:29:05', 0),
(5, 2, 1, 'jogich', 'website', NULL, NULL, '15000.00', 'TRY', '1.000000', NULL, 'ongoing', '2026-09-11', NULL, '2026-11-17', 'birlikte başlanan ilk proje ', '2026-09-11 07:28:20', '2026-09-11 07:28:20', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `work_tasks`
--

CREATE TABLE `work_tasks` (
  `id` int(11) NOT NULL,
  `work_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `kanban_status` varchar(20) COLLATE utf8_turkish_ci DEFAULT 'todo',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `due_date` date DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Tablo döküm verisi `work_tasks`
--

INSERT INTO `work_tasks` (`id`, `work_id`, `user_id`, `title`, `is_completed`, `kanban_status`, `completed_at`, `created_at`, `due_date`, `is_deleted`) VALUES
(1, 2, 3, 'asdfgh', 0, 'todo', NULL, '2026-09-08 09:04:27', '2026-09-11', 0),
(2, 1, 2, 'düzenlemeler yapılacak ', 0, 'todo', NULL, '2026-09-11 07:13:43', NULL, 0),
(3, 5, 3, 'el işi kısmındaki hata ', 0, 'todo', NULL, '2026-09-11 07:28:49', '2026-09-12', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yapilacaklar`
--

CREATE TABLE `yapilacaklar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `work_id` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_turkish_ci NOT NULL,
  `description` text COLLATE utf8_turkish_ci DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `is_shared` tinyint(1) DEFAULT 0,
  `shared_with` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `alisveris_kalemleri`
--
ALTER TABLE `alisveris_kalemleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `list_id` (`list_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `alisveris_listeleri`
--
ALTER TABLE `alisveris_listeleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `anasayfa_mesajlari`
--
ALTER TABLE `anasayfa_mesajlari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Tablo için indeksler `assets_amortization`
--
ALTER TABLE `assets_amortization`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `bildirim_mesajlari`
--
ALTER TABLE `bildirim_mesajlari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Tablo için indeksler `borclar`
--
ALTER TABLE `borclar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cashbox_id` (`cashbox_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `borc_odemeleri`
--
ALTER TABLE `borc_odemeleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `debt_id` (`debt_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `cashboxes`
--
ALTER TABLE `cashboxes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_pair` (`user1_id`,`user2_id`);

--
-- Tablo için indeksler `craft_interactions`
--
ALTER TABLE `craft_interactions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_materials`
--
ALTER TABLE `craft_materials`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_orders`
--
ALTER TABLE `craft_orders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_order_items`
--
ALTER TABLE `craft_order_items`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_order_tasks`
--
ALTER TABLE `craft_order_tasks`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_posts`
--
ALTER TABLE `craft_posts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_products`
--
ALTER TABLE `craft_products`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `craft_product_materials`
--
ALTER TABLE `craft_product_materials`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `debts`
--
ALTER TABLE `debts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cashbox_id` (`cashbox_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `debt_payments`
--
ALTER TABLE `debt_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `debt_id` (`debt_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `gelir_hedefleri`
--
ALTER TABLE `gelir_hedefleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `hareketler`
--
ALTER TABLE `hareketler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cashbox_id` (`cashbox_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `home_messages`
--
ALTER TABLE `home_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Tablo için indeksler `income_goals`
--
ALTER TABLE `income_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `isler`
--
ALTER TABLE `isler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `is_gorevleri`
--
ALTER TABLE `is_gorevleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `work_id` (`work_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `kasalar`
--
ALTER TABLE `kasalar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `loglar`
--
ALTER TABLE `loglar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `mesajlar`
--
ALTER TABLE `mesajlar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Tablo için indeksler `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Tablo için indeksler `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Tablo için indeksler `note_history`
--
ALTER TABLE `note_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `note_id` (`note_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `notification_messages`
--
ALTER TABLE `notification_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Tablo için indeksler `notlar`
--
ALTER TABLE `notlar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `password_history`
--
ALTER TABLE `password_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vault_id` (`vault_id`);

--
-- Tablo için indeksler `password_vault`
--
ALTER TABLE `password_vault`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `shopping_items`
--
ALTER TABLE `shopping_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `list_id` (`list_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `shopping_lists`
--
ALTER TABLE `shopping_lists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `sifre_gecmisi`
--
ALTER TABLE `sifre_gecmisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vault_id` (`vault_id`);

--
-- Tablo için indeksler `sifre_kasasi`
--
ALTER TABLE `sifre_kasasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `takipciler`
--
ALTER TABLE `takipciler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `todos`
--
ALTER TABLE `todos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `work_id` (`work_id`),
  ADD KEY `shared_with` (`shared_with`);

--
-- Tablo için indeksler `trackers`
--
ALTER TABLE `trackers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cashbox_id` (`cashbox_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `varlik_amortismani`
--
ALTER TABLE `varlik_amortismani`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `work_tasks`
--
ALTER TABLE `work_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `work_id` (`work_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `yapilacaklar`
--
ALTER TABLE `yapilacaklar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `work_id` (`work_id`),
  ADD KEY `shared_with` (`shared_with`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `alisveris_kalemleri`
--
ALTER TABLE `alisveris_kalemleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `alisveris_listeleri`
--
ALTER TABLE `alisveris_listeleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `anasayfa_mesajlari`
--
ALTER TABLE `anasayfa_mesajlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `assets_amortization`
--
ALTER TABLE `assets_amortization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `bildirim_mesajlari`
--
ALTER TABLE `bildirim_mesajlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `borclar`
--
ALTER TABLE `borclar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `borc_odemeleri`
--
ALTER TABLE `borc_odemeleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `cashboxes`
--
ALTER TABLE `cashboxes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `craft_interactions`
--
ALTER TABLE `craft_interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `craft_materials`
--
ALTER TABLE `craft_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `craft_orders`
--
ALTER TABLE `craft_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `craft_order_items`
--
ALTER TABLE `craft_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `craft_order_tasks`
--
ALTER TABLE `craft_order_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `craft_posts`
--
ALTER TABLE `craft_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `craft_products`
--
ALTER TABLE `craft_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `craft_product_materials`
--
ALTER TABLE `craft_product_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `debts`
--
ALTER TABLE `debts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `debt_payments`
--
ALTER TABLE `debt_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `gelir_hedefleri`
--
ALTER TABLE `gelir_hedefleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `hareketler`
--
ALTER TABLE `hareketler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `home_messages`
--
ALTER TABLE `home_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `income_goals`
--
ALTER TABLE `income_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `isler`
--
ALTER TABLE `isler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `is_gorevleri`
--
ALTER TABLE `is_gorevleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `kasalar`
--
ALTER TABLE `kasalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `kategoriler`
--
ALTER TABLE `kategoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `loglar`
--
ALTER TABLE `loglar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2023;

--
-- Tablo için AUTO_INCREMENT değeri `mesajlar`
--
ALTER TABLE `mesajlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Tablo için AUTO_INCREMENT değeri `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `note_history`
--
ALTER TABLE `note_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `notification_messages`
--
ALTER TABLE `notification_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `notlar`
--
ALTER TABLE `notlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `password_history`
--
ALTER TABLE `password_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `password_vault`
--
ALTER TABLE `password_vault`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `shopping_items`
--
ALTER TABLE `shopping_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `shopping_lists`
--
ALTER TABLE `shopping_lists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `sifre_gecmisi`
--
ALTER TABLE `sifre_gecmisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `sifre_kasasi`
--
ALTER TABLE `sifre_kasasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `takipciler`
--
ALTER TABLE `takipciler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `todos`
--
ALTER TABLE `todos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `trackers`
--
ALTER TABLE `trackers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `varlik_amortismani`
--
ALTER TABLE `varlik_amortismani`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `works`
--
ALTER TABLE `works`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `work_tasks`
--
ALTER TABLE `work_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `yapilacaklar`
--
ALTER TABLE `yapilacaklar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `alisveris_kalemleri`
--
ALTER TABLE `alisveris_kalemleri`
  ADD CONSTRAINT `alisveris_kalemleri_ibfk_1` FOREIGN KEY (`list_id`) REFERENCES `alisveris_listeleri` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `alisveris_kalemleri_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `alisveris_listeleri`
--
ALTER TABLE `alisveris_listeleri`
  ADD CONSTRAINT `alisveris_listeleri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`),
  ADD CONSTRAINT `alisveris_listeleri_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `kategoriler` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `anasayfa_mesajlari`
--
ALTER TABLE `anasayfa_mesajlari`
  ADD CONSTRAINT `anasayfa_mesajlari_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `assets_amortization`
--
ALTER TABLE `assets_amortization`
  ADD CONSTRAINT `assets_amortization_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `bildirim_mesajlari`
--
ALTER TABLE `bildirim_mesajlari`
  ADD CONSTRAINT `bildirim_mesajlari_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `borclar`
--
ALTER TABLE `borclar`
  ADD CONSTRAINT `borclar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`),
  ADD CONSTRAINT `borclar_ibfk_2` FOREIGN KEY (`cashbox_id`) REFERENCES `kasalar` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `borclar_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `kategoriler` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `borc_odemeleri`
--
ALTER TABLE `borc_odemeleri`
  ADD CONSTRAINT `borc_odemeleri_ibfk_1` FOREIGN KEY (`debt_id`) REFERENCES `borclar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borc_odemeleri_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `cashboxes`
--
ALTER TABLE `cashboxes`
  ADD CONSTRAINT `cashboxes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `debts`
--
ALTER TABLE `debts`
  ADD CONSTRAINT `debts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `debts_ibfk_2` FOREIGN KEY (`cashbox_id`) REFERENCES `cashboxes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `debts_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `debt_payments`
--
ALTER TABLE `debt_payments`
  ADD CONSTRAINT `debt_payments_ibfk_1` FOREIGN KEY (`debt_id`) REFERENCES `debts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `debt_payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `gelir_hedefleri`
--
ALTER TABLE `gelir_hedefleri`
  ADD CONSTRAINT `gelir_hedefleri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `hareketler`
--
ALTER TABLE `hareketler`
  ADD CONSTRAINT `hareketler_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`),
  ADD CONSTRAINT `hareketler_ibfk_2` FOREIGN KEY (`cashbox_id`) REFERENCES `kasalar` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `hareketler_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `kategoriler` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `home_messages`
--
ALTER TABLE `home_messages`
  ADD CONSTRAINT `home_messages_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `income_goals`
--
ALTER TABLE `income_goals`
  ADD CONSTRAINT `income_goals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `isler`
--
ALTER TABLE `isler`
  ADD CONSTRAINT `isler_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `is_gorevleri`
--
ALTER TABLE `is_gorevleri`
  ADD CONSTRAINT `is_gorevleri_ibfk_1` FOREIGN KEY (`work_id`) REFERENCES `isler` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `is_gorevleri_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `kasalar`
--
ALTER TABLE `kasalar`
  ADD CONSTRAINT `kasalar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD CONSTRAINT `kategoriler_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `loglar`
--
ALTER TABLE `loglar`
  ADD CONSTRAINT `loglar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `mesajlar`
--
ALTER TABLE `mesajlar`
  ADD CONSTRAINT `mesajlar_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `kullanicilar` (`id`),
  ADD CONSTRAINT `mesajlar_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notes_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `notes` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `note_history`
--
ALTER TABLE `note_history`
  ADD CONSTRAINT `note_history_ibfk_1` FOREIGN KEY (`note_id`) REFERENCES `notes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `note_history_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `notification_messages`
--
ALTER TABLE `notification_messages`
  ADD CONSTRAINT `notification_messages_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `notlar`
--
ALTER TABLE `notlar`
  ADD CONSTRAINT `notlar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `password_history`
--
ALTER TABLE `password_history`
  ADD CONSTRAINT `password_history_ibfk_1` FOREIGN KEY (`vault_id`) REFERENCES `password_vault` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `password_vault`
--
ALTER TABLE `password_vault`
  ADD CONSTRAINT `password_vault_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `shopping_items`
--
ALTER TABLE `shopping_items`
  ADD CONSTRAINT `shopping_items_ibfk_1` FOREIGN KEY (`list_id`) REFERENCES `shopping_lists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shopping_items_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `shopping_lists`
--
ALTER TABLE `shopping_lists`
  ADD CONSTRAINT `shopping_lists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `shopping_lists_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `sifre_gecmisi`
--
ALTER TABLE `sifre_gecmisi`
  ADD CONSTRAINT `sifre_gecmisi_ibfk_1` FOREIGN KEY (`vault_id`) REFERENCES `sifre_kasasi` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `sifre_kasasi`
--
ALTER TABLE `sifre_kasasi`
  ADD CONSTRAINT `sifre_kasasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `takipciler`
--
ALTER TABLE `takipciler`
  ADD CONSTRAINT `takipciler_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `todos`
--
ALTER TABLE `todos`
  ADD CONSTRAINT `todos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `todos_ibfk_2` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `todos_ibfk_3` FOREIGN KEY (`shared_with`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `trackers`
--
ALTER TABLE `trackers`
  ADD CONSTRAINT `trackers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`cashbox_id`) REFERENCES `cashboxes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `varlik_amortismani`
--
ALTER TABLE `varlik_amortismani`
  ADD CONSTRAINT `varlik_amortismani_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`);

--
-- Tablo kısıtlamaları `works`
--
ALTER TABLE `works`
  ADD CONSTRAINT `works_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `work_tasks`
--
ALTER TABLE `work_tasks`
  ADD CONSTRAINT `work_tasks_ibfk_1` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_tasks_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Tablo kısıtlamaları `yapilacaklar`
--
ALTER TABLE `yapilacaklar`
  ADD CONSTRAINT `yapilacaklar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kullanicilar` (`id`),
  ADD CONSTRAINT `yapilacaklar_ibfk_2` FOREIGN KEY (`work_id`) REFERENCES `isler` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `yapilacaklar_ibfk_3` FOREIGN KEY (`shared_with`) REFERENCES `kullanicilar` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
 
