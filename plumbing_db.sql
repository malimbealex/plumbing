-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2025 at 11:20 AM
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
-- Database: `plumbing_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'logout', 'Admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-28 23:28:20');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','manager') DEFAULT 'manager',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@proflow.com', '0192023a7bbd73250516f069df18b500', 'Administrator', 'admin', '2025-12-28 06:10:20', '2025-12-28 12:32:17', '2025-12-28 14:10:20');

-- --------------------------------------------------------

--
-- Table structure for table `emergencies`
--

CREATE TABLE `emergencies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `emergency_type` varchar(50) NOT NULL,
  `emergency_dsc` text NOT NULL,
  `service_address` varchar(255) NOT NULL,
  `access_instruction` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `category` enum('before_after','completed_work','team','equipment') DEFAULT 'completed_work',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `urgency` enum('emergency','urgent','normal') DEFAULT 'normal',
  `preferred_date` date DEFAULT NULL,
  `preferred_time` time DEFAULT NULL,
  `source` enum('website','whatsapp','phone','social') DEFAULT 'website',
  `status` enum('new','contacted','scheduled','completed','cancelled') DEFAULT 'new',
  `assigned_to` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `name`, `email`, `phone`, `service_id`, `service_type`, `message`, `address`, `urgency`, `preferred_date`, `preferred_time`, `source`, `status`, `assigned_to`, `notes`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 'alex paul', 'test@gmail.com', '0777777777', 7, 'Bathroom Plumbing', 'urgent vistors', 'gayaza', 'normal', '2025-12-30', NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:19:41', '2025-12-27 10:19:41'),
(2, 'alex paul', 'test@gmail.com', '0777777777', 7, 'Bathroom Plumbing', 'urgent vistors', 'gayaza', 'normal', '2025-12-30', NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:20:27', '2025-12-27 10:20:27'),
(3, 'alex paul', 'test@gmail.com', '0777777777', 3, 'Water Heater Installation', 'vistors', 'gayaza', 'normal', '2025-12-29', '12:00:00', 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:23:36', '2025-12-27 10:23:36'),
(4, 'alex paul', 'test@gmail.com', '0777777777', 3, 'Water Heater Installation', 'vistor', 'gayaza', 'normal', '2025-12-30', '00:00:00', 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:31:08', '2025-12-27 10:31:08'),
(5, 'alex paul', 'test@gmail.com', '0777777777', NULL, 'General Inquiry', 'hi', NULL, 'normal', NULL, NULL, '', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:35:43', '2025-12-27 10:35:43'),
(6, 'alex paul', '', '0777777777', 4, 'Drain Cleaning &amp; Unclogging', 'vist', '', 'normal', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:53:29', '2025-12-27 10:53:29'),
(7, 'alex paul', NULL, '0777777777', NULL, 'Emergency Plumbing', 'vist', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 10:59:57', '2025-12-27 10:59:57'),
(8, 'alex paul', NULL, '0777777777', NULL, 'Emergency Plumbing', 'vist', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 11:07:47', '2025-12-27 11:07:47'),
(9, 'alex paul', NULL, '0777777777', NULL, 'Emergency Plumbing', 'vist', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 11:30:32', '2025-12-27 11:30:32'),
(10, 'alex paul', 'malimbealexpaul@gmail.com', '0777777777', 3, 'Water Heater Installation', 'visit', 'gayaza', 'normal', '2025-12-29', '00:00:00', 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-27 11:38:12', '2025-12-27 11:38:12'),
(11, 'alex paul', NULL, '+256777777777', NULL, 'Emergency Plumbing', 'so bad', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 06:57:25', '2025-12-29 06:57:25'),
(12, 'alex paul', NULL, '+256777777777', NULL, 'Emergency Plumbing', 'so bad', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 06:57:53', '2025-12-29 06:57:53'),
(13, 'alex paul', NULL, '+256777777777', NULL, 'Emergency Plumbing', 'so bad', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 06:57:54', '2025-12-29 06:57:54'),
(14, 'alex paul', NULL, '+256777777777', NULL, 'Emergency Plumbing', 'so bad', 'gayaza', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 07:34:25', '2025-12-29 07:34:25'),
(15, 'fred', NULL, '+256888888888', NULL, 'Emergency Plumbing', 'massive', 'city centre', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 07:41:15', '2025-12-29 07:41:15'),
(16, 'fred', NULL, '+256888888888', NULL, 'Emergency Plumbing', 'massive', 'city centre', 'emergency', NULL, NULL, 'website', 'new', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-29 07:53:09', '2025-12-29 07:53:09');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'UGX',
  `payment_method` enum('mobile_money','credit_card','bank_transfer','cash') DEFAULT 'mobile_money',
  `transaction_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `payment_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_details`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `detailed_description` longtext DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `price_range` varchar(100) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `is_emergency` tinyint(1) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `slug`, `description`, `detailed_description`, `icon`, `image_url`, `price_range`, `duration`, `is_emergency`, `is_featured`, `display_order`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Emergency Plumbing Repair', 'emergency-plumbing-repair', '24/7 emergency plumbing services for burst pipes, major leaks, and urgent issues', NULL, 'fas fa-exclamation-triangle', NULL, '75,000 - 150,000 UGX', '1-3 hours', 1, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(2, 'Leak Detection & Repair', 'leak-detection-repair', 'Professional leak detection using advanced equipment and permanent repair solutions', NULL, 'fas fa-tint', NULL, '50,000 - 200,000 UGX', '2-4 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(3, 'Water Heater Installation', 'water-heater-installation', 'Installation of new water heaters with warranty and safety checks', NULL, 'fas fa-water', NULL, '300,000 - 800,000 UGX', '3-6 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(4, 'Drain Cleaning & Unclogging', 'drain-cleaning-unclogging', 'Powerful drain cleaning for stubborn clogs in sinks, toilets, and main lines', NULL, 'fas fa-shower', NULL, '40,000 - 120,000 UGX', '1-2 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(5, 'Toilet Repair & Installation', 'toilet-repair-installation', 'Complete toilet repair, replacement, and installation services', NULL, 'fas fa-toilet', NULL, '60,000 - 250,000 UGX', '1-3 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(6, 'Pipe Installation & Repair', 'pipe-installation-repair', 'Professional pipe installation, replacement, and repair for all pipe types', NULL, 'fas fa-wrench', NULL, '80,000 - 300,000 UGX', '2-5 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(7, 'Bathroom Plumbing', 'bathroom-plumbing', 'Complete bathroom plumbing including fixtures, showers, and vanity installation', NULL, 'fas fa-bath', NULL, '150,000 - 500,000 UGX', '4-8 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02'),
(8, 'Kitchen Plumbing', 'kitchen-plumbing', 'Sink installation, garbage disposal, and all kitchen plumbing needs', NULL, 'fas fa-sink', NULL, '100,000 - 350,000 UGX', '2-6 hours', 0, 1, 0, NULL, NULL, '2025-12-27 08:18:02', '2025-12-27 08:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `service_areas`
--

CREATE TABLE `service_areas` (
  `id` int(11) NOT NULL,
  `area_name` varchar(100) NOT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `radius_km` int(11) DEFAULT 10,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_group`, `created_at`) VALUES
(1, 'company_name', 'ProFlow Plumbing', 'general', '2025-12-27 08:18:02'),
(2, 'phone_number', '+256704496025', 'contact', '2025-12-27 08:18:02'),
(3, 'whatsapp_number', '+256704496025', 'contact', '2025-12-27 08:18:02'),
(4, 'email', 'info@proflowplumbing.com', 'contact', '2025-12-27 08:18:02'),
(5, 'address', 'Kampala, Uganda', 'contact', '2025-12-27 08:18:02'),
(6, 'working_hours', '24/7 Emergency Service', 'general', '2025-12-27 08:18:02'),
(7, 'facebook_url', 'https://facebook.com/proflowplumbing', 'social', '2025-12-27 08:18:02'),
(8, 'instagram_url', 'https://instagram.com/proflowplumbing', 'social', '2025-12-27 08:18:02'),
(9, 'twitter_url', 'https://twitter.com/proflowplumbing', 'social', '2025-12-27 08:18:02'),
(10, 'whatsapp_message', 'Hello! I need plumbing assistance. Can you help?', 'whatsapp', '2025-12-27 08:18:02'),
(11, 'google_maps_api', 'YOUR_GOOGLE_MAPS_API_KEY', 'api', '2025-12-27 08:18:02'),
(12, 'whatsapp_api_key', 'YOUR_WHATSAPP_API_KEY', 'api', '2025-12-27 08:18:02'),
(13, 'sms_api_key', 'YOUR_SMS_API_KEY', 'api', '2025-12-27 08:18:02'),
(14, 'currency', 'UGX', 'general', '2025-12-27 08:18:02'),
(15, 'emergency_contact_title', '24/7 Emergency Plumbing', 'contact', '2025-12-27 08:18:02'),
(16, 'about_us', 'Professional plumbing services with 15+ years experience...', 'general', '2025-12-27 08:18:02'),
(17, 'service_area_radius', '50', 'service', '2025-12-27 08:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `sms_messages`
--

CREATE TABLE `sms_messages` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','sent','failed') DEFAULT 'pending',
  `provider` varchar(50) DEFAULT NULL,
  `cost` decimal(8,2) DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_location` varchar(100) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `service_received` varchar(100) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `client_location`, `rating`, `content`, `image_url`, `service_received`, `is_approved`, `is_featured`, `created_at`) VALUES
(1, 'alex paul', 'kampala', 4, 'so good', NULL, 'Bathroom Plumbing', 0, 0, '2025-12-29 06:51:47');

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_queue`
--

CREATE TABLE `whatsapp_queue` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `message_type` enum('lead_notification','reminder','followup','promotional') DEFAULT 'lead_notification',
  `status` enum('pending','sent','failed','delivered','read') DEFAULT 'pending',
  `response_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response_data`)),
  `attempts` int(11) DEFAULT 0,
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `emergencies`
--
ALTER TABLE `emergencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lead_id` (`lead_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `service_areas`
--
ALTER TABLE `service_areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `sms_messages`
--
ALTER TABLE `sms_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `whatsapp_queue`
--
ALTER TABLE `whatsapp_queue`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `emergencies`
--
ALTER TABLE `emergencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `service_areas`
--
ALTER TABLE `service_areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sms_messages`
--
ALTER TABLE `sms_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `whatsapp_queue`
--
ALTER TABLE `whatsapp_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
