-- Database: `hotel_booking` (Restructured for Restaurant Reservation)
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Drop tables if they exist to start fresh
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `restaurant_menu`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `restaurant_tables`;
DROP TABLE IF EXISTS `table_types`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `admins`;

-- 1. Tabel Admins
CREATE TABLE `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Inserting default admin (password: 123456)
INSERT INTO `admins` (`id`, `username`, `password`, `email`, `is_active`, `created_at`) VALUES
(1, 'admin', '$2y$10$pZV0Z5TnZknkp8csazI/YOte8IvFf7CwNdugNVVKIjSTP.465rJAS', 'admin@gmail.com', 1, CURRENT_TIMESTAMP);

-- 2. Tabel Users (Customer)
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Inserting default user Carerra (password: 123456)
INSERT INTO `users` (`id`, `username`, `password`, `email`, `is_active`, `created_at`) VALUES
(1, 'Carerra', '$2y$10$pZV0Z5TnZknkp8csazI/YOte8IvFf7CwNdugNVVKIjSTP.465rJAS', 'Carrera1@gmail.com', 1, CURRENT_TIMESTAMP);

-- 3. Tabel Table Types
CREATE TABLE `table_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL UNIQUE,
  `description` text,
  `min_spend` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `table_types` (`id`, `name`, `description`, `min_spend`) VALUES
(1, 'Indoor', 'Meja ber-AC di dalam ruangan utama yang nyaman.', 0.00),
(2, 'Outdoor', 'Meja di area terbuka dengan pemandangan taman/kolam yang sejuk.', 0.00),
(3, 'VIP', 'Ruangan privat VIP eksklusif untuk pertemuan bisnis atau acara khusus.', 200000.00),
(4, 'Family', 'Meja panjang berkapasitas besar untuk acara keluarga.', 100000.00);

-- 4. Tabel Restaurant Tables
CREATE TABLE `restaurant_tables` (
  `id` int NOT NULL AUTO_INCREMENT,
  `table_number` varchar(20) NOT NULL UNIQUE,
  `type_id` int NOT NULL,
  `capacity` int NOT NULL,
  `status` enum('available','reserved','occupied') DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type_id` (`type_id`),
  CONSTRAINT `restaurant_tables_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `table_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `restaurant_tables` (`id`, `table_number`, `type_id`, `capacity`, `status`, `image`) VALUES
(1, 'Meja 01 (Indoor)', 1, 2, 'available', 'indoor_2p.jpg'),
(2, 'Meja 02 (Indoor)', 1, 4, 'available', 'indoor_4p.jpg'),
(3, 'Meja 03 (Outdoor)', 2, 2, 'available', 'outdoor_2p.jpg'),
(4, 'Meja 04 (Outdoor)', 2, 4, 'available', 'outdoor_4p.jpg'),
(5, 'Meja VIP A', 3, 6, 'available', 'vip_room.jpg'),
(6, 'Meja Family 01', 4, 10, 'available', 'family_table.jpg');

-- 5. Tabel Reservations
CREATE TABLE `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `table_id` int NOT NULL,
  `guest_name` varchar(100) NOT NULL,
  `guest_email` varchar(100) NOT NULL,
  `guest_phone` varchar(20) NOT NULL,
  `reservation_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `num_guests` int NOT NULL,
  `special_requests` text,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `table_id` (`table_id`),
  CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Tabel Restaurant Menu
CREATE TABLE `restaurant_menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` enum('food','drink','dessert') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `is_available` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `restaurant_menu` (`id`, `name`, `category`, `price`, `image`, `description`) VALUES
(1, 'Steak Wagyu Meltique', 'food', 185000.00, 'steak.jpg', 'Daging steak Wagyu Meltique lembut disajikan dengan saus pilihan.'),
(2, 'Nasi Goreng Spesial Harmony', 'food', 45000.00, 'nasgor.jpg', 'Nasi goreng khas Harmony dengan tambahan sate, telur, dan seafood.'),
(3, 'Ice Lychee Tea', 'drink', 22000.00, 'lychee_tea.jpg', 'Teh leci segar dengan buah leci asli.'),
(4, 'Vanilla Pannacotta', 'dessert', 35000.00, 'pannacotta.jpg', 'Puding vanilla lembut dengan saus strawberry segar.');

-- 7. Tabel Payments
CREATE TABLE `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reservation_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `virtual_account` varchar(50) DEFAULT NULL,
  `status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
