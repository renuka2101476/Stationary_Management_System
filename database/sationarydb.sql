-- Stationery Store Database Schema & Seed Data
-- Database: `sationarydb`

CREATE DATABASE IF NOT EXISTS `sationarydb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sationarydb`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

CREATE TABLE IF NOT EXISTS `userinfo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_no` varchar(15) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `userinfo` (`id`, `username`, `email`, `password`, `phone_no`) VALUES
(1, 'demo', 'demo@example.com', 'demo123', '9876543210');

CREATE TABLE IF NOT EXISTS `products` (
  `PRODUCT_ID` int(11) NOT NULL AUTO_INCREMENT,
  `PRODUCT_NAME` varchar(150) NOT NULL,
  `PRICE` double NOT NULL,
  `IMAGE` varchar(255) NOT NULL,
  `STOCK_QUANTITY` int(11) DEFAULT 0,
  PRIMARY KEY (`PRODUCT_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`PRODUCT_ID`, `PRODUCT_NAME`, `PRICE`, `IMAGE`, `STOCK_QUANTITY`) VALUES
(1, 'Notebook', 50, 'notebook.jpg', 145),
(2, 'Pen', 10, 'pen.jpg', 191),
(3, 'Pencil', 5, 'pencil.jpg', 298),
(4, 'Sticks', 10, 'Sticks.jpg', 150),
(5, 'Color Box', 15, 'colors.jpg', 80),
(6, 'Designer Paper', 25, 'paper.jpg', 58),
(7, 'Sharpener', 10, 'sharpener.jpeg', 8);

CREATE TABLE IF NOT EXISTS `cart` (
  `CART_ID` int(11) NOT NULL AUTO_INCREMENT,
  `USERNAME` varchar(100) NOT NULL,
  `PRODUCT_ID` int(11) NOT NULL,
  `PRODUCT_NAME` varchar(150) NOT NULL,
  `IMAGE` varchar(255) DEFAULT NULL,
  `QUANTITY` int(11) DEFAULT 1,
  `RATE` double DEFAULT NULL,
  `TOTAL` double DEFAULT NULL,
  PRIMARY KEY (`CART_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `productName` varchar(255) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Phone_No` varchar(15) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `TotalPrice` decimal(10,2) NOT NULL,
  `OrderDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `OrderStatus` varchar(50) DEFAULT 'placed',
  `PaymentStatus` varchar(50) DEFAULT 'pending',
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `processpayment` (
  `PAYMENT_ID` int(11) NOT NULL AUTO_INCREMENT,
  `NAME` varchar(100) DEFAULT NULL,
  `TOTAL_AMOUNT` decimal(10,2) DEFAULT NULL,
  `PAYMENT_METHOD` varchar(50) DEFAULT NULL,
  `STATUS` varchar(50) DEFAULT NULL,
  `PHONE_NO` varchar(15) DEFAULT NULL,
  `ADDRESS` text DEFAULT NULL,
  `PAYMENT_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `USER_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`PAYMENT_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `contactus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `suggestion` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
