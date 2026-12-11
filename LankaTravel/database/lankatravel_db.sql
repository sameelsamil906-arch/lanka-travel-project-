-- =====================================================
-- LankaTravel Database Schema
-- Complete Relational Database for National Transport Booking System
-- Compatible with MySQL 8.0+ / MariaDB
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
START TRANSACTION;
SET time_zone = '+05:30';

-- Create Database
CREATE DATABASE IF NOT EXISTS `lankatravel_db` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `lankatravel_db`;

-- =====================================================
-- 1. USERS (Core authentication table)
-- =====================================================
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('passenger','driver','owner','company_admin','super_admin') NOT NULL DEFAULT 'passenger',
  `status` ENUM('pending','active','suspended','banned') NOT NULL DEFAULT 'pending',
  `email_verified_at` DATETIME DEFAULT NULL,
  `phone_verified_at` DATETIME DEFAULT NULL,
  `otp_code` VARCHAR(255) DEFAULT NULL,
  `otp_expires_at` DATETIME DEFAULT NULL,
  `last_login_at` DATETIME DEFAULT NULL,
  `last_login_ip` VARCHAR(45) DEFAULT NULL,
  `login_attempts` INT UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` DATETIME DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_uuid` (`uuid`),
  UNIQUE KEY `uk_users_email` (`email`),
  UNIQUE KEY `uk_users_phone` (`phone`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. PASSENGERS
-- =====================================================
CREATE TABLE `passengers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `nic` VARCHAR(20) DEFAULT NULL,
  `date_of_birth` DATE DEFAULT NULL,
  `gender` ENUM('male','female','other') DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `district` VARCHAR(100) DEFAULT NULL,
  `province` VARCHAR(100) DEFAULT NULL,
  `postal_code` VARCHAR(20) DEFAULT NULL,
  `profile_image` VARCHAR(255) DEFAULT NULL,
  `preferred_language` ENUM('en','si','ta') NOT NULL DEFAULT 'en',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_passengers_user_id` (`user_id`),
  KEY `idx_passengers_nic` (`nic`),
  CONSTRAINT `fk_passengers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. DRIVERS
-- =====================================================
CREATE TABLE `drivers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `nic` VARCHAR(20) NOT NULL,
  `license_number` VARCHAR(50) NOT NULL,
  `license_expiry` DATE NOT NULL,
  `license_type` VARCHAR(50) DEFAULT NULL,
  `date_of_birth` DATE DEFAULT NULL,
  `gender` ENUM('male','female','other') DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `district` VARCHAR(100) DEFAULT NULL,
  `profile_image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending','active','inactive','suspended') NOT NULL DEFAULT 'pending',
  `rating` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `total_trips` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_earnings` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_drivers_user_id` (`user_id`),
  UNIQUE KEY `uk_drivers_nic` (`nic`),
  UNIQUE KEY `uk_drivers_license` (`license_number`),
  KEY `idx_drivers_status` (`status`),
  CONSTRAINT `fk_drivers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. VEHICLE OWNERS
-- =====================================================
CREATE TABLE `vehicle_owners` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `company_name` VARCHAR(191) DEFAULT NULL,
  `owner_name` VARCHAR(150) NOT NULL,
  `nic` VARCHAR(20) DEFAULT NULL,
  `business_registration` VARCHAR(50) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `district` VARCHAR(100) DEFAULT NULL,
  `province` VARCHAR(100) DEFAULT NULL,
  `bank_name` VARCHAR(100) DEFAULT NULL,
  `bank_account` VARCHAR(50) DEFAULT NULL,
  `bank_branch` VARCHAR(100) DEFAULT NULL,
  `profile_image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending','active','suspended') NOT NULL DEFAULT 'pending',
  `verified_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_owners_user_id` (`user_id`),
  KEY `idx_owners_status` (`status`),
  CONSTRAINT `fk_owners_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. TRANSPORT COMPANIES
-- =====================================================
CREATE TABLE `transport_companies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'Company admin user',
  `name` VARCHAR(191) NOT NULL,
  `registration_number` VARCHAR(50) DEFAULT NULL,
  `type` ENUM('bus','train','mixed') NOT NULL DEFAULT 'bus',
  `phone` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(191) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `district` VARCHAR(100) DEFAULT NULL,
  `province` VARCHAR(100) DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending','active','suspended') NOT NULL DEFAULT 'pending',
  `verified_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_companies_user` (`user_id`),
  KEY `idx_companies_status` (`status`),
  CONSTRAINT `fk_companies_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. TRANSPORT CATEGORIES
-- =====================================================
CREATE TABLE `transport_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. VEHICLES
-- =====================================================
CREATE TABLE `vehicles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `owner_id` BIGINT UNSIGNED DEFAULT NULL,
  `company_id` BIGINT UNSIGNED DEFAULT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `registration_number` VARCHAR(30) NOT NULL,
  `type` ENUM('government_bus','private_bus','luxury_bus','ac_bus','non_ac_bus',
              'passenger_train','intercity_train','express_train') NOT NULL,
  `make` VARCHAR(50) DEFAULT NULL,
  `model` VARCHAR(50) DEFAULT NULL,
  `year` YEAR DEFAULT NULL,
  `color` VARCHAR(30) DEFAULT NULL,
  `capacity` INT UNSIGNED NOT NULL DEFAULT 1,
  `features` JSON DEFAULT NULL COMMENT 'AC, WiFi, USB, etc.',
  `amenities` TEXT DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `status` ENUM('pending','approved','rejected','active','inactive','maintenance') NOT NULL DEFAULT 'pending',
  `is_ac` TINYINT(1) NOT NULL DEFAULT 0,
  `is_luxury` TINYINT(1) NOT NULL DEFAULT 0,
  `base_price` DECIMAL(10,2) DEFAULT NULL,
  `price_per_km` DECIMAL(8,2) DEFAULT NULL,
  `approved_at` DATETIME DEFAULT NULL,
  `approved_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_vehicles_uuid` (`uuid`),
  UNIQUE KEY `uk_vehicles_reg` (`registration_number`),
  KEY `idx_vehicles_owner` (`owner_id`),
  KEY `idx_vehicles_company` (`company_id`),
  KEY `idx_vehicles_category` (`category_id`),
  KEY `idx_vehicles_status` (`status`),
  KEY `idx_vehicles_type` (`type`),
  CONSTRAINT `fk_vehicles_owner` FOREIGN KEY (`owner_id`) REFERENCES `vehicle_owners` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_vehicles_company` FOREIGN KEY (`company_id`) REFERENCES `transport_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_vehicles_category` FOREIGN KEY (`category_id`) REFERENCES `transport_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. VEHICLE IMAGES
-- =====================================================
CREATE TABLE `vehicle_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `alt_text` VARCHAR(191) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_vehicle_images_vehicle` (`vehicle_id`),
  CONSTRAINT `fk_vehicle_images_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. VEHICLE DOCUMENTS
-- =====================================================
CREATE TABLE `vehicle_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `document_type` ENUM('registration','insurance','revenue_license','fitness','permit','other') NOT NULL,
  `document_number` VARCHAR(100) DEFAULT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `expiry_date` DATE DEFAULT NULL,
  `status` ENUM('pending','verified','rejected','expired') NOT NULL DEFAULT 'pending',
  `verified_at` DATETIME DEFAULT NULL,
  `verified_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_vehicle_docs_vehicle` (`vehicle_id`),
  CONSTRAINT `fk_vehicle_docs_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. ROUTES
-- =====================================================
CREATE TABLE `routes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `origin` VARCHAR(100) NOT NULL,
  `destination` VARCHAR(100) NOT NULL,
  `origin_district` VARCHAR(100) DEFAULT NULL,
  `destination_district` VARCHAR(100) DEFAULT NULL,
  `origin_province` VARCHAR(100) DEFAULT NULL,
  `destination_province` VARCHAR(100) DEFAULT NULL,
  `distance_km` DECIMAL(8,2) DEFAULT NULL,
  `estimated_duration_minutes` INT UNSIGNED DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_routes_uuid` (`uuid`),
  UNIQUE KEY `uk_routes_slug` (`slug`),
  KEY `idx_routes_category` (`category_id`),
  KEY `idx_routes_origin` (`origin`),
  KEY `idx_routes_destination` (`destination`),
  KEY `idx_routes_active` (`is_active`),
  CONSTRAINT `fk_routes_category` FOREIGN KEY (`category_id`) REFERENCES `transport_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10A. DISTRICT DESTINATIONS
-- =====================================================
CREATE TABLE `tourist_destinations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(80) NOT NULL,
  `district` VARCHAR(40) NOT NULL,
  `province` VARCHAR(40) NOT NULL,
  `attraction` VARCHAR(150) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `image_file` VARCHAR(160) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tourist_destinations_slug` (`slug`),
  UNIQUE KEY `uk_tourist_destinations_district` (`district`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 11. ROUTE STOPS
-- =====================================================
CREATE TABLE `route_stops` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` BIGINT UNSIGNED NOT NULL,
  `stop_name` VARCHAR(150) NOT NULL,
  `stop_order` INT UNSIGNED NOT NULL,
  `latitude` DECIMAL(10,8) DEFAULT NULL,
  `longitude` DECIMAL(11,8) DEFAULT NULL,
  `arrival_offset_minutes` INT DEFAULT NULL COMMENT 'Minutes from origin departure',
  `departure_offset_minutes` INT DEFAULT NULL,
  `is_boarding` TINYINT(1) NOT NULL DEFAULT 1,
  `is_dropping` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_route_stops_route` (`route_id`),
  UNIQUE KEY `uk_route_stop_order` (`route_id`,`stop_order`),
  CONSTRAINT `fk_route_stops_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. SCHEDULES
-- =====================================================
CREATE TABLE `schedules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `route_id` BIGINT UNSIGNED NOT NULL,
  `driver_id` BIGINT UNSIGNED DEFAULT NULL,
  `departure_time` TIME NOT NULL,
  `arrival_time` TIME NOT NULL,
  `days_of_week` SET('mon','tue','wed','thu','fri','sat','sun') NOT NULL,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE DEFAULT NULL,
  `base_fare` DECIMAL(10,2) NOT NULL,
  `status` ENUM('active','inactive','cancelled') NOT NULL DEFAULT 'active',
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_schedules_uuid` (`uuid`),
  KEY `idx_schedules_vehicle` (`vehicle_id`),
  KEY `idx_schedules_route` (`route_id`),
  KEY `idx_schedules_driver` (`driver_id`),
  KEY `idx_schedules_status` (`status`),
  CONSTRAINT `fk_schedules_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_driver` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 13. TRIPS (Specific instances of schedules on a date)
-- =====================================================
CREATE TABLE `trips` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `schedule_id` BIGINT UNSIGNED NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `route_id` BIGINT UNSIGNED NOT NULL,
  `driver_id` BIGINT UNSIGNED DEFAULT NULL,
  `trip_date` DATE NOT NULL,
  `departure_datetime` DATETIME NOT NULL,
  `arrival_datetime` DATETIME DEFAULT NULL,
  `actual_departure` DATETIME DEFAULT NULL,
  `actual_arrival` DATETIME DEFAULT NULL,
  `status` ENUM('scheduled','boarding','departed','in_transit','arrived','cancelled','delayed') NOT NULL DEFAULT 'scheduled',
  `available_seats` INT UNSIGNED NOT NULL,
  `total_seats` INT UNSIGNED NOT NULL,
  `fare` DECIMAL(10,2) NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_trips_uuid` (`uuid`),
  UNIQUE KEY `uk_trips_schedule_date` (`schedule_id`,`trip_date`),
  KEY `idx_trips_date` (`trip_date`),
  KEY `idx_trips_status` (`status`),
  KEY `idx_trips_vehicle` (`vehicle_id`),
  KEY `idx_trips_route` (`route_id`),
  CONSTRAINT `fk_trips_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_trips_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_trips_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_trips_driver` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 14. COACHES (For trains mainly)
-- =====================================================
CREATE TABLE `coaches` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `coach_number` VARCHAR(20) NOT NULL,
  `coach_type` ENUM('first_class','second_class','third_class','observation','sleeper','general') NOT NULL,
  `total_seats` INT UNSIGNED NOT NULL,
  `layout` JSON DEFAULT NULL COMMENT 'Seat layout configuration',
  `amenities` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_coaches_vehicle` (`vehicle_id`),
  UNIQUE KEY `uk_coach_vehicle_number` (`vehicle_id`,`coach_number`),
  CONSTRAINT `fk_coaches_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 15. SEATS
-- =====================================================
CREATE TABLE `seats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `coach_id` BIGINT UNSIGNED DEFAULT NULL,
  `seat_number` VARCHAR(10) NOT NULL,
  `seat_type` ENUM('window','aisle','middle','sleeper_lower','sleeper_upper','disabled') NOT NULL DEFAULT 'aisle',
  `row_number` INT UNSIGNED DEFAULT NULL,
  `column_letter` CHAR(1) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_seats_vehicle` (`vehicle_id`),
  KEY `idx_seats_coach` (`coach_id`),
  UNIQUE KEY `uk_seat_vehicle_number` (`vehicle_id`,`seat_number`),
  CONSTRAINT `fk_seats_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_seats_coach` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 16. SEAT BOOKINGS (Real-time availability with locking)
-- =====================================================
CREATE TABLE `seat_bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trip_id` BIGINT UNSIGNED NOT NULL,
  `seat_id` BIGINT UNSIGNED NOT NULL,
  `booking_id` BIGINT UNSIGNED DEFAULT NULL,
  `status` ENUM('available','held','booked','blocked') NOT NULL DEFAULT 'available',
  `held_by` BIGINT UNSIGNED DEFAULT NULL COMMENT 'user_id who is holding',
  `held_until` DATETIME DEFAULT NULL,
  `booked_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_seat_trip` (`trip_id`,`seat_id`),
  KEY `idx_seat_bookings_status` (`status`),
  KEY `idx_seat_bookings_held` (`held_by`,`held_until`),
  CONSTRAINT `fk_seat_bookings_trip` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_seat_bookings_seat` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 17. BOOKINGS
-- =====================================================
CREATE TABLE `bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `booking_reference` VARCHAR(20) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `trip_id` BIGINT UNSIGNED NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `route_id` BIGINT UNSIGNED NOT NULL,
  `booking_type` ENUM('seat') NOT NULL DEFAULT 'seat',
  `total_seats` INT UNSIGNED NOT NULL DEFAULT 1,
  `total_amount` DECIMAL(12,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` DECIMAL(12,2) NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'LKR',
  `status` ENUM('pending','confirmed','cancelled','completed','refunded','no_show') NOT NULL DEFAULT 'pending',
  `boarding_point` VARCHAR(150) DEFAULT NULL,
  `dropping_point` VARCHAR(150) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `cancelled_at` DATETIME DEFAULT NULL,
  `cancellation_reason` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_bookings_uuid` (`uuid`),
  UNIQUE KEY `uk_bookings_reference` (`booking_reference`),
  KEY `idx_bookings_user` (`user_id`),
  KEY `idx_bookings_trip` (`trip_id`),
  KEY `idx_bookings_status` (`status`),
  KEY `idx_bookings_created` (`created_at`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_trip` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 18. BOOKING PASSENGERS
-- =====================================================
CREATE TABLE `booking_passengers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `seat_id` BIGINT UNSIGNED DEFAULT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `nic` VARCHAR(20) DEFAULT NULL,
  `age` INT UNSIGNED DEFAULT NULL,
  `gender` ENUM('male','female','other') DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_booking_passengers_booking` (`booking_id`),
  CONSTRAINT `fk_booking_passengers_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_passengers_seat` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 19. TICKETS
-- =====================================================
CREATE TABLE `tickets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `ticket_number` VARCHAR(30) NOT NULL,
  `qr_code` VARCHAR(255) DEFAULT NULL,
  `pdf_path` VARCHAR(255) DEFAULT NULL,
  `seat_numbers` VARCHAR(100) DEFAULT NULL,
  `passenger_names` TEXT DEFAULT NULL,
  `issued_at` DATETIME NOT NULL,
  `status` ENUM('valid','used','cancelled','expired') NOT NULL DEFAULT 'valid',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tickets_uuid` (`uuid`),
  UNIQUE KEY `uk_tickets_number` (`ticket_number`),
  KEY `idx_tickets_booking` (`booking_id`),
  CONSTRAINT `fk_tickets_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 20. NOTIFICATIONS
-- =====================================================
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `title` VARCHAR(191) NOT NULL,
  `message` TEXT NOT NULL,
  `data` JSON DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`),
  KEY `idx_notifications_read` (`is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 21. REVIEWS
-- =====================================================
CREATE TABLE `reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `driver_id` BIGINT UNSIGNED DEFAULT NULL,
  `rating` TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `title` VARCHAR(191) DEFAULT NULL,
  `comment` TEXT DEFAULT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reviews_booking` (`booking_id`),
  KEY `idx_reviews_vehicle` (`vehicle_id`),
  KEY `idx_reviews_user` (`user_id`),
  CONSTRAINT `fk_reviews_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_driver` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 22. OFFERS
-- =====================================================
CREATE TABLE `offers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `discount_type` ENUM('percentage','fixed') NOT NULL,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_amount` DECIMAL(10,2) DEFAULT NULL,
  `max_discount` DECIMAL(10,2) DEFAULT NULL,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `valid_from` DATETIME NOT NULL,
  `valid_to` DATETIME NOT NULL,
  `usage_limit` INT UNSIGNED DEFAULT NULL,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_offers_slug` (`slug`),
  KEY `idx_offers_active` (`is_active`),
  KEY `idx_offers_dates` (`valid_from`,`valid_to`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 23. COUPONS
-- =====================================================
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `offer_id` BIGINT UNSIGNED DEFAULT NULL,
  `discount_type` ENUM('percentage','fixed') NOT NULL,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_amount` DECIMAL(10,2) DEFAULT NULL,
  `max_discount` DECIMAL(10,2) DEFAULT NULL,
  `usage_limit` INT UNSIGNED DEFAULT NULL,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `per_user_limit` INT UNSIGNED DEFAULT 1,
  `valid_from` DATETIME NOT NULL,
  `valid_to` DATETIME NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupons_code` (`code`),
  KEY `idx_coupons_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 24. COMPLAINTS
-- =====================================================
CREATE TABLE `complaints` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `booking_id` BIGINT UNSIGNED DEFAULT NULL,
  `subject` VARCHAR(191) NOT NULL,
  `description` TEXT NOT NULL,
  `category` ENUM('booking','vehicle','driver','service','other') NOT NULL DEFAULT 'other',
  `status` ENUM('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
  `priority` ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `admin_response` TEXT DEFAULT NULL,
  `resolved_by` BIGINT UNSIGNED DEFAULT NULL,
  `resolved_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_complaints_uuid` (`uuid`),
  KEY `idx_complaints_user` (`user_id`),
  KEY `idx_complaints_status` (`status`),
  CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 25. SYSTEM SETTINGS
-- =====================================================
CREATE TABLE `system_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `setting_type` ENUM('string','number','boolean','json') NOT NULL DEFAULT 'string',
  `description` VARCHAR(255) DEFAULT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 26. ADMIN LOGS
-- =====================================================
CREATE TABLE `admin_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(50) DEFAULT NULL,
  `entity_id` BIGINT UNSIGNED DEFAULT NULL,
  `old_values` JSON DEFAULT NULL,
  `new_values` JSON DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_logs_user` (`user_id`),
  KEY `idx_admin_logs_action` (`action`),
  KEY `idx_admin_logs_created` (`created_at`),
  CONSTRAINT `fk_admin_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ADDITIONAL: Driver-Vehicle assignment
-- =====================================================
CREATE TABLE `driver_vehicle_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `driver_id` BIGINT UNSIGNED NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `assigned_from` DATE NOT NULL,
  `assigned_to` DATE DEFAULT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dva_driver` (`driver_id`),
  KEY `idx_dva_vehicle` (`vehicle_id`),
  CONSTRAINT `fk_dva_driver` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dva_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Transport Categories
INSERT INTO `transport_categories` (`name`, `slug`, `icon`, `description`, `sort_order`) VALUES
('Bus', 'bus', 'bus', 'Government, Private, Luxury and AC Buses across Sri Lanka', 1),
('Train', 'train', 'train', 'Sri Lanka Railways passenger and intercity trains', 2);

-- System Settings
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('site_name', 'LankaTravel', 'string', 'Website name', 1),
('site_tagline', 'Your Trusted National Transport Partner', 'string', 'Tagline', 1),
('currency', 'LKR', 'string', 'Default currency', 1),
('currency_symbol', 'Rs.', 'string', 'Currency symbol', 1),
('default_language', 'en', 'string', 'Default language', 1),
('supported_languages', '["en","si","ta"]', 'json', 'Supported languages', 1),
('booking_hold_minutes', '10', 'number', 'Seat hold duration in minutes', 0),
('cancellation_hours', '24', 'number', 'Hours before departure for free cancellation', 0),
('tax_percentage', '0', 'number', 'Tax percentage on bookings', 0),
('contact_email', 'support@lankatravel.lk', 'string', 'Contact email', 1),
('contact_phone', '+94 11 234 5678', 'string', 'Contact phone', 1);

-- Super Admin (password: Admin@12345)
INSERT INTO `users` (`uuid`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`) VALUES
(UUID(), 'admin@lankatravel.lk', '+94770000001', '$2y$12$SytDbYPYnk0VdXx1MTfkOuB8nxfruef7Byz2Q5zBfeAu4E2x5sKee', 'super_admin', 'active', NOW());

-- Sample Passenger (password: Passenger@123)
INSERT INTO `users` (`uuid`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`) VALUES
(UUID(), 'passenger@example.com', '+94771234567', '$2y$12$tRbBPeYsamc2P06/T8/NmeuK1.pGgUrhwSBUeCKsT42dv8I/AJdia', 'passenger', 'active', NOW());

INSERT INTO `passengers` (`user_id`, `first_name`, `last_name`, `city`, `district`, `province`, `preferred_language`) VALUES
(2, 'Kamal', 'Perera', 'Colombo', 'Colombo', 'Western', 'en');

-- Sample Driver (password: Driver@123)
INSERT INTO `users` (`uuid`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`) VALUES
(UUID(), 'driver@example.com', '+94772345678', '$2y$12$A/5gxsWDNgTvhXpwxyWZEu2JlCOb5wNudHd5duldd7ZPqWL8ld/Ra', 'driver', 'active', NOW());

INSERT INTO `drivers` (`user_id`, `first_name`, `last_name`, `nic`, `license_number`, `license_expiry`, `city`, `district`, `status`, `rating`) VALUES
(3, 'Nimal', 'Silva', '198512345678', 'B1234567', '2027-12-31', 'Kandy', 'Kandy', 'active', 4.75);

-- Sample Owner (password: Owner@123)
INSERT INTO `users` (`uuid`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`) VALUES
(UUID(), 'owner@example.com', '+94773456789', '$2y$12$2MZC6kGjJJZb3IgBee64lOklXY7Pj8cqcT1/7WA2K1Gc.8lc0m.4C', 'owner', 'active', NOW());

INSERT INTO `vehicle_owners` (`user_id`, `owner_name`, `company_name`, `city`, `district`, `province`, `status`, `verified_at`) VALUES
(4, 'Sunil Fernando', 'Fernando Travels', 'Galle', 'Galle', 'Southern', 'active', NOW());

-- Sample Routes (Popular Sri Lankan routes)
INSERT INTO `routes` (`uuid`, `name`, `slug`, `category_id`, `origin`, `destination`, `origin_district`, `destination_district`, `origin_province`, `destination_province`, `distance_km`, `estimated_duration_minutes`, `is_active`) VALUES
(UUID(), 'Colombo - Kandy', 'colombo-kandy', 1, 'Colombo', 'Kandy', 'Colombo', 'Kandy', 'Western', 'Central', 115.00, 180, 1),
(UUID(), 'Colombo - Galle', 'colombo-galle', 1, 'Colombo', 'Galle', 'Colombo', 'Galle', 'Western', 'Southern', 116.00, 150, 1),
(UUID(), 'Colombo - Jaffna', 'colombo-jaffna', 1, 'Colombo', 'Jaffna', 'Colombo', 'Jaffna', 'Western', 'Northern', 396.00, 480, 1),
(UUID(), 'Kandy - Nuwara Eliya', 'kandy-nuwara-eliya', 1, 'Kandy', 'Nuwara Eliya', 'Kandy', 'Nuwara Eliya', 'Central', 'Central', 76.00, 150, 1),
(UUID(), 'Colombo - Anuradhapura', 'colombo-anuradhapura', 2, 'Colombo', 'Anuradhapura', 'Colombo', 'Anuradhapura', 'Western', 'North Central', 206.00, 300, 1),
(UUID(), 'Colombo Fort - Kandy', 'colombo-fort-kandy', 2, 'Colombo Fort', 'Kandy', 'Colombo', 'Kandy', 'Western', 'Central', 120.00, 160, 1);

-- Popular attractions for all 25 Sri Lankan districts
INSERT INTO `tourist_destinations`
  (`slug`, `district`, `province`, `attraction`, `description`, `image_file`, `is_featured`)
VALUES
  ('colombo-gangaramaya', 'Colombo', 'Western', 'Gangaramaya Temple', 'Visit a landmark Buddhist temple beside Beira Lake in the heart of Colombo.', 'colombo-gangaramaya-temple.jpg', 1),
  ('gampaha-negombo-lagoon', 'Gampaha', 'Western', 'Negombo Lagoon', 'Explore the lagoon, fishing villages and coastal wetlands near Negombo.', 'gampaha-negombo-lagoon.jpg', 0),
  ('kalutara-richmond-castle', 'Kalutara', 'Western', 'Richmond Castle', 'Discover an early twentieth-century mansion surrounded by gardens near Kalutara.', 'kalutara-richmond-castle.jpg', 0),
  ('kandy-temple-of-tooth', 'Kandy', 'Central', 'Temple of the Sacred Tooth Relic', 'Experience Kandy heritage at the lakeside temple and its historic precinct.', 'kandy-tooth-temple.jpg', 1),
  ('matale-dambulla-cave-temple', 'Matale', 'Central', 'Dambulla Cave Temple', 'See the historic cave shrines and painted interiors of the Dambulla complex.', 'matale-dambulla-cave-temple.jpg', 0),
  ('nuwara-eliya-horton-plains', 'Nuwara Eliya', 'Central', 'Horton Plains National Park', 'Walk through highland grasslands and cloud forest to the famous World''s End viewpoint.', 'nuwara-eliya-horton-plains.jpg', 1),
  ('galle-fort', 'Galle', 'Southern', 'Galle Fort', 'Walk the ramparts and streets of this historic coastal fort in southern Sri Lanka.', 'galle-galle-fort.jpg', 1),
  ('matara-dondra-lighthouse', 'Matara', 'Southern', 'Dondra Head Lighthouse', 'Visit the southernmost lighthouse and nearby coastal scenery at Dondra.', 'matara-dondra-lighthouse.jpg', 0),
  ('hambantota-bundala', 'Hambantota', 'Southern', 'Bundala National Park', 'Explore wetlands known for migratory birds and wildlife near Hambantota.', 'hambantota-bundala-national-park.jpg', 0),
  ('jaffna-fort', 'Jaffna', 'Northern', 'Jaffna Fort', 'Explore the historic fort beside Jaffna Lagoon and the northern peninsula.', 'jaffna-jaffna-fort.jpg', 1),
  ('kilinochchi-iranamadu', 'Kilinochchi', 'Northern', 'Iranamadu Tank', 'See one of the region''s major reservoirs and the surrounding dry-zone landscape.', 'kilinochchi-iranamadu-tank.jpg', 0),
  ('mannar-baobab', 'Mannar', 'Northern', 'Mannar Baobab Tree', 'Visit a notable old baobab tree on the island of Mannar.', 'mannar-baobab-tree.jpg', 0),
  ('mullaitivu-nanthi-kadal', 'Mullaitivu', 'Northern', 'Vadduvahal Bridge', 'Explore the northern coastal landscape around Vadduvahal Bridge and nearby Nanthi Kadal Lagoon.', 'mullaitivu-vadduvahal-bridge.jpg', 0),
  ('vavuniya-kandasamy-kovil', 'Vavuniya', 'Northern', 'Vavuniya Railway Station', 'See the northern rail gateway and its historic station at the centre of Vavuniya town.', 'vavuniya-railway-station.jpg', 0),
  ('trincomalee-koneswaram', 'Trincomalee', 'Eastern', 'Koneswaram Temple', 'Enjoy ocean views from the historic temple on Swami Rock in Trincomalee.', 'trincomalee-koneswaram-temple.jpg', 1),
  ('batticaloa-lighthouse', 'Batticaloa', 'Eastern', 'Batticaloa Lighthouse', 'See the coastal lighthouse and lagoon landscapes around Batticaloa.', 'batticaloa-lighthouse.jpg', 0),
  ('ampara-gal-oya', 'Ampara', 'Eastern', 'Gal Oya National Park', 'Explore the reservoirs, forests and wildlife of the Gal Oya region.', 'ampara-gal-oya-national-park.jpg', 0),
  ('kurunegala-yapahuwa', 'Kurunegala', 'North Western', 'Yapahuwa Rock Fortress', 'Climb to the ruins of a medieval capital set on a dramatic granite outcrop.', 'kurunegala-yapahuwa-rock-fortress.jpg', 0),
  ('puttalam-kalpitiya', 'Puttalam', 'North Western', 'Kalpitiya Lagoon', 'Enjoy the coast, lagoon and peninsula landscapes around Kalpitiya.', 'puttalam-kalpitiya-lagoon.jpg', 0),
  ('anuradhapura-ruwanwelisaya', 'Anuradhapura', 'North Central', 'Ruwanwelisaya', 'Visit the great white stupa in the sacred ancient city of Anuradhapura.', 'anuradhapura-ruwanwelisaya.jpg', 1),
  ('polonnaruwa-vatadage', 'Polonnaruwa', 'North Central', 'Polonnaruwa Vatadage', 'Explore the carved stone shrine at the heart of the ancient Polonnaruwa city.', 'polonnaruwa-vatadage.jpg', 0),
  ('badulla-nine-arch-bridge', 'Badulla', 'Uva', 'Nine Arch Bridge', 'See the famous railway viaduct surrounded by the green hills of Ella.', 'badulla-nine-arch-bridge.jpg', 1),
  ('monaragala-maligawila', 'Monaragala', 'Uva', 'Maligawila Buddha Statue', 'Visit the monumental standing Buddha statue in the Monaragala District.', 'monaragala-maligawila-buddha.jpg', 0),
  ('ratnapura-bopath-ella', 'Ratnapura', 'Sabaragamuwa', 'Bopath Ella Falls', 'Enjoy the waterfall and rainforest scenery near Kuruwita in Ratnapura District.', 'ratnapura-bopath-ella.jpg', 0),
  ('kegalle-pinnawala', 'Kegalle', 'Sabaragamuwa', 'Pinnawala Elephant Orphanage', 'Plan a visit to the well-known elephant care centre in Kegalle District.', 'kegalle-pinnawala-elephants.jpg', 0);

-- Sample Vehicles
INSERT INTO `vehicles` (`uuid`, `owner_id`, `category_id`, `name`, `registration_number`, `type`, `make`, `model`, `year`, `capacity`, `is_ac`, `is_luxury`, `status`, `base_price`, `features`) VALUES
(UUID(), 1, 1, 'Luxury Express AC', 'WP CAB-1234', 'luxury_bus', 'Ashok Leyland', 'Viking', 2022, 45, 1, 1, 'approved', 1500.00, '["AC","WiFi","USB Charging","Reclining Seats","Entertainment"]'),
(UUID(), 1, 1, 'Southern Express', 'SP NB-5678', 'private_bus', 'Tata', 'Marcopolo', 2020, 50, 0, 0, 'approved', 800.00, '["Non-AC","Basic Seating"]'),
(UUID(), NULL, 2, 'Udarata Menike', 'SLR-UM-01', 'intercity_train', 'Sri Lanka Railways', 'Intercity', 2018, 300, 1, 0, 'approved', 600.00, '["AC First Class","Second Class","Third Class"]');

-- Sample Seats for first bus (45 seats simplified)
INSERT INTO `seats` (`vehicle_id`, `seat_number`, `seat_type`, `row_number`, `column_letter`)
SELECT 1, CONCAT(r, c), 
  CASE WHEN c IN ('A','D') THEN 'window' WHEN c IN ('B','C') THEN 'aisle' ELSE 'middle' END,
  r, c
FROM (
  SELECT 1 AS r UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 
  UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10
  UNION SELECT 11 UNION SELECT 12
) seat_rows
CROSS JOIN (
  SELECT 'A' AS c UNION SELECT 'B' UNION SELECT 'C' UNION SELECT 'D'
) cols
LIMIT 45;

-- Sample seats for the remaining demo vehicles (for local booking flow tests)
INSERT INTO `seats` (`vehicle_id`, `seat_number`, `seat_type`, `row_number`, `column_letter`)
SELECT 2, CONCAT(r, c), IF(c IN ('A','D'),'window',IF(c IN ('B','C'),'aisle','middle')), r, c
FROM (SELECT 1 r UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13) seat_rows2
CROSS JOIN (SELECT 'A' c UNION SELECT 'B' UNION SELECT 'C' UNION SELECT 'D') cols2 LIMIT 50;
INSERT INTO `seats` (`vehicle_id`, `seat_number`, `seat_type`, `row_number`, `column_letter`)
SELECT 3, CONCAT('T', n), 'aisle', FLOOR((n-1)/4)+1, CHAR(65+MOD(n-1,4))
FROM (SELECT a.d+b.d*10+c.d*100+1 n FROM (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a CROSS JOIN (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b CROSS JOIN (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3) c) nums WHERE n<=300;
-- Sample Schedules
INSERT INTO `schedules` (`uuid`, `vehicle_id`, `route_id`, `driver_id`, `departure_time`, `arrival_time`, `days_of_week`, `valid_from`, `base_fare`, `status`) VALUES
(UUID(), 1, 1, 1, '06:30:00', '09:30:00', 'mon,tue,wed,thu,fri,sat,sun', '2025-01-01', 1500.00, 'active'),
(UUID(), 1, 1, 1, '14:00:00', '17:00:00', 'mon,tue,wed,thu,fri,sat,sun', '2025-01-01', 1500.00, 'active'),
(UUID(), 2, 2, NULL, '07:00:00', '09:30:00', 'mon,tue,wed,thu,fri,sat,sun', '2025-01-01', 800.00, 'active'),
(UUID(), 3, 6, NULL, '07:00:00', '09:40:00', 'mon,tue,wed,thu,fri,sat,sun', '2025-01-01', 600.00, 'active');

-- Sample Offers
INSERT INTO `offers` (`title`, `slug`, `description`, `discount_type`, `discount_value`, `valid_from`, `valid_to`, `is_active`) VALUES
('Weekend Special', 'weekend-special', '15% off on all weekend bus bookings', 'percentage', 15.00, '2025-01-01 00:00:00', '2026-12-31 23:59:59', 1),
('First Booking Bonus', 'first-booking', 'Rs. 200 off on your first booking', 'fixed', 200.00, '2025-01-01 00:00:00', '2026-12-31 23:59:59', 1);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- =====================================================
-- END OF SCHEMA
-- =====================================================
