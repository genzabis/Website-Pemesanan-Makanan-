-- ============================================
-- DATABASE RAMENKU
-- Website Pemesanan Ramen
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS `ramenku` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ramenku`;

-- ============================================
-- TABEL USERS
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data user sample
INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@ramenku.com', '$2y$10$7g6GyEvwRPKrQGcgm1a0xeG8irO/5lk5jWey4hnSwHCJpnm8Y8wsO', 'admin', NOW()),
(2, 'user', 'user@gmail.com', '$2y$10$UhtGbd.Dd.deNGjA9n5XyOVNqs0vOh4vW5lPms6HBOySYAnFygLBO', 'customer', NOW());
-- 
-- SIMPLE LOGIN:
-- Admin: username = admin, password = admin
-- User: email = user@gmail.com, password = user

-- ============================================
-- TABEL PRODUCTS
-- ============================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT '0.0',
  `sold` int(11) DEFAULT '0',
  `stock` int(11) DEFAULT '100',
  `category` varchar(50) DEFAULT 'ramen',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data produk
INSERT INTO `products` (`id`, `name`, `description`, `image`, `original_price`, `discount_price`, `rating`, `sold`, `stock`, `category`, `is_active`) VALUES
(1, 'Ramen Original', 'Ramen klasik dengan kuah gurih yang lezat. Dilengkapi dengan telur, sayuran segar, dan daging ayam pilihan.', 'ramen1.jpg', 35000.00, 28000.00, 4.5, 150, 100, 'ramen', 1),
(2, 'Ramen Spicy', 'Ramen pedas level 5 untuk pecinta pedas sejati. Kuah merah menggoda dengan topping lengkap.', 'ramen2.jpg', 40000.00, 35000.00, 4.8, 200, 100, 'ramen', 1),
(3, 'Ramen Seafood', 'Ramen dengan topping seafood segar: udang, cumi, dan kerang. Kuah kaldu laut yang gurih.', 'ramen3.jpg', 50000.00, 45000.00, 4.7, 180, 100, 'ramen', 1),
(4, 'Ramen Chicken', 'Ramen dengan ayam goreng crispy. Perpaduan sempurna antara renyah dan gurih.', 'ramen4.jpg', 38000.00, 32000.00, 4.6, 160, 100, 'ramen', 1),
(5, 'Ramen Vegetarian', 'Ramen sayuran segar untuk vegetarian. Sehat, lezat, dan bergizi tinggi.', 'ramen5.jpg', 32000.00, 28000.00, 4.4, 120, 100, 'ramen', 1),
(6, 'Ramen Beef', 'Ramen dengan daging sapi premium. Kuah kental dan daging yang empuk.', 'ramen6.jpg', 45000.00, 40000.00, 4.9, 220, 100, 'ramen', 1),
(7, 'Ramen Miso', 'Ramen dengan kuah miso khas Jepang. Rasa umami yang kuat dan menggugah selera.', 'ramen1.jpg', 42000.00, 38000.00, 4.7, 140, 100, 'ramen', 1),
(8, 'Ramen Tonkotsu', 'Ramen dengan kuah tulang babi yang kental dan creamy. Sangat populer!', 'ramen2.jpg', 48000.00, 43000.00, 4.8, 190, 100, 'ramen', 1);

-- ============================================
-- TABEL CART
-- ============================================
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL ORDERS
-- ============================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) DEFAULT '15000.00',
  `status` enum('dipesan','disiapkan','dikirim','sampai','selesai','dibatalkan') DEFAULT 'dipesan',
  `payment_method` varchar(50) DEFAULT 'COD',
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample order
INSERT INTO `orders` (`id`, `user_id`, `total`, `shipping`, `status`, `payment_method`, `address`, `phone`, `notes`) VALUES
(1, 2, 93000.00, 15000.00, 'dikirim', 'COD', 'Jl. Contoh No. 123, Jakarta', '081234567890', 'Antar siang ya');

-- ============================================
-- TABEL ORDER_ITEMS
-- ============================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample order items
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 2, 28000.00),
(2, 1, 2, 1, 35000.00);

-- ============================================
-- TABEL MESSAGES (untuk fitur chat)
-- ============================================
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_admin` tinyint(1) DEFAULT '0',
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL FAVORITES (untuk fitur spesial/favorit)
-- ============================================
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SELESAI
-- ============================================
-- Database ramenku berhasil dibuat!
-- 
-- Informasi Login:
-- Admin: admin@ramenku.com / password123
-- Customer: customer@gmail.com / password123
-- ============================================
