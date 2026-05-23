-- ============================================
-- SETUP DATABASE RAMENKU - SIMPLE VERSION
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS `ramenku` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ramenku`;

-- Hapus tabel lama jika ada
DROP TABLE IF EXISTS `favorites`;
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `users`;

-- ============================================
-- TABEL USERS
-- ============================================
CREATE TABLE `users` (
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

-- Insert user dengan password SIMPLE
-- Password hash untuk "admin" dan "user"
INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@ramenku.com', '$2y$10$7g6GyEvwRPKrQGcgm1a0xeG8irO/5lk5jWey4hnSwHCJpnm8Y8wsO', 'admin', NOW()),
(2, 'user', 'user@gmail.com', '$2y$10$UhtGbd.Dd.deNGjA9n5XyOVNqs0vOh4vW5lPms6HBOySYAnFygLBO', 'customer', NOW());

-- ============================================
-- TABEL PRODUCTS
-- ============================================
CREATE TABLE `products` (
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

-- Insert produk
INSERT INTO `products` (`id`, `name`, `description`, `image`, `original_price`, `discount_price`, `rating`, `sold`, `stock`, `category`, `is_active`) VALUES
(1, 'Ramen Original', 'Ramen klasik dengan kuah gurih yang lezat', 'ramen1.jpg', 35000.00, 28000.00, 4.5, 150, 100, 'ramen', 1),
(2, 'Ramen Spicy', 'Ramen pedas level 5 untuk pecinta pedas', 'ramen2.jpg', 40000.00, 35000.00, 4.8, 200, 100, 'ramen', 1),
(3, 'Ramen Seafood', 'Ramen dengan topping seafood segar', 'ramen3.jpg', 50000.00, 45000.00, 4.7, 180, 100, 'ramen', 1),
(4, 'Ramen Chicken', 'Ramen dengan ayam goreng crispy', 'ramen4.jpg', 38000.00, 32000.00, 4.6, 160, 100, 'ramen', 1),
(5, 'Ramen Vegetarian', 'Ramen sayuran segar untuk vegetarian', 'ramen5.jpg', 32000.00, 28000.00, 4.4, 120, 100, 'ramen', 1),
(6, 'Ramen Beef', 'Ramen dengan daging sapi premium', 'ramen6.jpg', 45000.00, 40000.00, 4.9, 220, 100, 'ramen', 1);

-- ============================================
-- TABEL CART
-- ============================================
CREATE TABLE `cart` (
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
CREATE TABLE `orders` (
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

-- ============================================
-- TABEL ORDER_ITEMS
-- ============================================
CREATE TABLE `order_items` (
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

-- ============================================
-- TABEL MESSAGES
-- ============================================
CREATE TABLE `messages` (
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
-- TABEL FAVORITES
-- ============================================
CREATE TABLE `favorites` (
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
-- SELESAI!
-- ============================================

SELECT '✅ Database berhasil dibuat!' as Status;
SELECT '' as '';
SELECT '📝 LOGIN CREDENTIALS:' as Info;
SELECT '' as '';
SELECT 'ADMIN LOGIN:' as Type, 'Username: admin' as Username, 'Password: admin' as Password
UNION ALL
SELECT 'USER LOGIN:' as Type, 'Email: user@gmail.com' as Email, 'Password: user' as Password;
