CREATE DATABASE IF NOT EXISTS simple_shop_db;
USE simple_shop_db;

-- 1. ตารางสำหรับผู้ดูแลระบบ
CREATE TABLE `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- เพิ่ม admin เริ่มต้น (user: admin, pass: password123)
-- หมายเหตุ: เราใช้ password_hash() เพื่อความปลอดภัย
INSERT INTO `admin` (`username`, `password`) VALUES
('admin', '$2y$10$dts4h9/8ONg0naBAkBoSM.oGLUTbqUYhkzl2b9h316xjKzPDNp1Bq');
-- รหัสผ่านคือ 'password123' (PHP 7.3.5 --> https://onlinephp.io/password-hash)

-- 2. ตารางหมวดหมู่สินค้า
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- เพิ่มข้อมูลหมวดหมู่เริ่มต้น
INSERT INTO `categories` (`name`) VALUES
('Electronics'),
('Books'),
('Clothing');

-- 3. ตารางสินค้า
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10, 2) NOT NULL,
  `image_url` VARCHAR(255) DEFAULT 'images/no_photo.png',
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- เพิ่มข้อมูลสินค้าเริ่มต้น
INSERT INTO `products` (`category_id`, `name`, `description`, `price`) VALUES
(1, 'Smartphone', 'A smart phone with 6GB RAM', 15000.00),
(1, 'Laptop', 'A powerful laptop for coding', 35000.00),
(2, 'PHP Programming Book', 'Learn PHP from scratch', 450.00);