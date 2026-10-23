-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 08:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `campus_cart`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CATEGORY_ID` int(11) NOT NULL,
  `CATEGORY_NAME` varchar(80) NOT NULL,
  `DESCRIPTION` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CATEGORY_ID`, `CATEGORY_NAME`, `DESCRIPTION`) VALUES
(2, 'SDF', NULL),
(4, 'fafdaf', NULL),
(5, 'Groceries', NULL),
(6, 'Beverages', NULL),
(7, 'Bakery', NULL),
(8, 'Fresh & Frozen', NULL),
(9, 'Snacks', NULL),
(10, 'Toiletries', NULL),
(11, 'Stationery', NULL),
(12, 'Household', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_address`
--

CREATE TABLE `delivery_address` (
  `ADDRESS_ID` int(11) NOT NULL,
  `ADDRESS_DETAILS` varchar(255) NOT NULL,
  `HOSTEL_NAME` varchar(80) DEFAULT NULL,
  `ROOM_NUMBER` varchar(30) DEFAULT NULL,
  `USER_ID` int(11) NOT NULL,
  `IS_DEFAULT` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_address`
--

INSERT INTO `delivery_address` (`ADDRESS_ID`, `ADDRESS_DETAILS`, `HOSTEL_NAME`, `ROOM_NUMBER`, `USER_ID`, `IS_DEFAULT`) VALUES
(52, 'AIU', '25A', '18', 11, 1);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_assignment`
--

CREATE TABLE `delivery_assignment` (
  `DELIVERY_ID` int(11) NOT NULL,
  `DELIVERY_STATUS` varchar(30) NOT NULL DEFAULT 'assigned',
  `ORDER_ID` int(11) NOT NULL,
  `RIDER_ID` int(11) NOT NULL,
  `ASSIGNED_DATE` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `INVENTORY_ID` int(11) NOT NULL,
  `QUANTITY_AVAILABLE` int(11) NOT NULL DEFAULT 0,
  `PRODUCT_ID` int(11) NOT NULL
) ;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`INVENTORY_ID`, `QUANTITY_AVAILABLE`, `PRODUCT_ID`) VALUES
(2, 100, 2),
(9, 45, 19),
(10, 50, 20),
(11, 60, 21),
(12, 50, 22),
(13, 0, 23),
(14, 40, 24),
(15, 100, 25),
(16, 44, 26),
(18, 111, 28),
(19, 12, 29),
(20, 11, 30);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `ORDER_ID` int(11) NOT NULL,
  `ORDER_DATE` datetime NOT NULL DEFAULT current_timestamp(),
  `ORDER_STATUS` varchar(30) NOT NULL DEFAULT 'pending',
  `USER_ID` int(11) NOT NULL,
  `TOTAL_AMOUNT` decimal(10,2) NOT NULL DEFAULT 0.00
) ;

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `ORDER_ITEM_ID` int(11) NOT NULL,
  `QUANTITY` int(11) NOT NULL,
  `SUBTOTAL` decimal(10,2) NOT NULL,
  `ORDER_ID` int(11) NOT NULL,
  `PRODUCT_ID` int(11) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PAYMENT_ID` int(11) NOT NULL,
  `PAYMENT_STATUS` varchar(20) NOT NULL DEFAULT 'pending',
  `PAYMENT_DATE` datetime DEFAULT NULL,
  `ORDER_ID` int(11) NOT NULL,
  `PAYMENT_METHOD_ID` int(11) NOT NULL,
  `AMOUNT` decimal(10,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `PAYMENT_METHOD_ID` int(11) NOT NULL,
  `METHOD_NAME` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`PAYMENT_METHOD_ID`, `METHOD_NAME`) VALUES
(2, 'COD'),
(1, 'QR');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `PRODUCT_ID` int(11) NOT NULL,
  `PRODUCT_NAME` varchar(120) NOT NULL,
  `PRICE` decimal(10,2) NOT NULL,
  `DESCRIPTION` varchar(255) DEFAULT NULL,
  `IMAGE_PATH` varchar(255) DEFAULT NULL,
  `CATEGORY_ID` int(11) NOT NULL
) ;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`PRODUCT_ID`, `PRODUCT_NAME`, `PRICE`, `DESCRIPTION`, `IMAGE_PATH`, `CATEGORY_ID`) VALUES
(2, 'ASFA', 22.00, 'FDAF', NULL, 2),
(19, 'Maggi Curry 5-pack', 4.90, 'Instant noodles', NULL, 5),
(20, 'Saji Cooking Oil 1kg', 6.90, 'Cooking oil 1kg', NULL, 5),
(21, 'CSR Brown Sugar 1kg', 6.96, 'Brown sugar 1kg', NULL, 5),
(22, 'Adabi Salt 400g', 2.00, 'Salt 400g', NULL, 5),
(23, 'llll', 3.00, NULL, NULL, 6),
(24, 'Fish', 7.00, 'alfjka', NULL, 8),
(25, 'Chillies', 4.00, 'kfjl', NULL, 9),
(26, 'nnnn', 4.00, 'fad', NULL, 6),
(28, 'AFD', 12.00, 'ADFA', 'Images/products/1768847254_Full_Module (2).png', 7),
(29, 'fad', 12.00, 'adfaf', 'Images/products/1768847582_Final_Corrected_ERD.png', 7),
(30, 'fad', 11.00, 'adfaf', 'Images/products/1768847817_Full_Module.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `rider`
--

CREATE TABLE `rider` (
  `RIDER_ID` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `CONTACT_INFORMATION` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rider`
--

INSERT INTO `rider` (`RIDER_ID`, `NAME`, `CONTACT_INFORMATION`) VALUES
(1, 'Rider One', '012345678'),
(2, 'Rider', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `ROLE_ID` int(11) NOT NULL,
  `ROLE_NAME` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`ROLE_ID`, `ROLE_NAME`) VALUES
(3, 'admin'),
(1, 'customer'),
(2, 'rider');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `TRANSACTION_ID` int(11) NOT NULL,
  `TRANSACTION_REFERENCE` varchar(80) NOT NULL,
  `TRANSACTION_DATE` datetime NOT NULL DEFAULT current_timestamp(),
  `PAYMENT_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `USER_ID` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `EMAIL` varchar(120) NOT NULL,
  `CONTACT_NUMBER` varchar(30) DEFAULT NULL,
  `PASSWORD_HASH` varchar(255) NOT NULL,
  `ROLE_ID` int(11) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`USER_ID`, `NAME`, `EMAIL`, `CONTACT_NUMBER`, `PASSWORD_HASH`, `ROLE_ID`, `CREATED_AT`) VALUES
(6, 'Kyaw Kyaw', 'kyawzin.win@gmail.com', '00001', '$2y$10$HKp.wQa6.2Zm8yRnBXIpXOgjOQcfPnlKoT9BFvqjPQxrhb5AjGfkm', 3, '2026-01-15 20:35:33'),
(8, 'elias sumairi2004', 'eliassumairi@gmail.com', '11 2866 7177', '$2y$10$VLagkhC/IqLwQOESSSX.aOzKIj.uqhiitmdukhvg0PsfIfy1VXa9G', 1, '2026-01-16 16:14:35'),
(9, 'Admin', 'admin@campuscart.com', '0123456789', '$2a$12$K/NLy0HUk8WgYox61FiB7u8fsLk6qnOCZlBkTG5Cr53YprbxWoTCa', 3, '2026-01-17 08:29:59'),
(10, 'Rider', 'rider@campuscart', '007', '$2y$10$eZAlnnBJqbLRmE9YkyruLeKuJQ4GYC1mG.4hY6Kcr.e1Pr/brb7lq', 2, '2026-01-17 21:23:17'),
(11, 'Kyaw Kyaw', 'kyaw@gmail.com', '0004', '$2y$10$vD93TUYkHWTokwkwqFwX7eJRdnuqWWkR/ACHm4S3U.iUgvSu9FIXi', 1, '2026-01-17 21:28:48'),
(12, 'Rider One', 'rider@tf.com', NULL, '$2y$10$MwiUG9PLSg4.XmDAIgOXvOClvvB1p/eaF6p9SV9XGbkdLvrd6FmaG', 2, '2026-01-18 14:22:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CATEGORY_ID`),
  ADD UNIQUE KEY `CATEGORY_NAME` (`CATEGORY_NAME`);

--
-- Indexes for table `delivery_address`
--
ALTER TABLE `delivery_address`
  ADD PRIMARY KEY (`ADDRESS_ID`),
  ADD KEY `FK_ADDRESS_USER` (`USER_ID`);

--
-- Indexes for table `delivery_assignment`
--
ALTER TABLE `delivery_assignment`
  ADD PRIMARY KEY (`DELIVERY_ID`),
  ADD UNIQUE KEY `ORDER_ID` (`ORDER_ID`),
  ADD KEY `IDX_DELIVERY_RIDER` (`RIDER_ID`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`INVENTORY_ID`),
  ADD UNIQUE KEY `PRODUCT_ID` (`PRODUCT_ID`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`ORDER_ID`),
  ADD KEY `IDX_ORDER_USER` (`USER_ID`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`ORDER_ITEM_ID`),
  ADD KEY `FK_ITEM_PRODUCT` (`PRODUCT_ID`),
  ADD KEY `IDX_ITEM_ORDER` (`ORDER_ID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PAYMENT_ID`),
  ADD UNIQUE KEY `ORDER_ID` (`ORDER_ID`),
  ADD KEY `FK_PAYMENT_METHOD` (`PAYMENT_METHOD_ID`),
  ADD KEY `IDX_PAYMENT_STATUS` (`PAYMENT_STATUS`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`PAYMENT_METHOD_ID`),
  ADD UNIQUE KEY `METHOD_NAME` (`METHOD_NAME`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`PRODUCT_ID`),
  ADD KEY `FK_PRODUCT_CATEGORY` (`CATEGORY_ID`);

--
-- Indexes for table `rider`
--
ALTER TABLE `rider`
  ADD PRIMARY KEY (`RIDER_ID`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`ROLE_ID`),
  ADD UNIQUE KEY `ROLE_NAME` (`ROLE_NAME`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`TRANSACTION_ID`),
  ADD UNIQUE KEY `TRANSACTION_REFERENCE` (`TRANSACTION_REFERENCE`),
  ADD UNIQUE KEY `PAYMENT_ID` (`PAYMENT_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`USER_ID`),
  ADD UNIQUE KEY `EMAIL` (`EMAIL`),
  ADD KEY `FK_USER_ROLE` (`ROLE_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `CATEGORY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `delivery_address`
--
ALTER TABLE `delivery_address`
  MODIFY `ADDRESS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `delivery_assignment`
--
ALTER TABLE `delivery_assignment`
  MODIFY `DELIVERY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `INVENTORY_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `ORDER_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `ORDER_ITEM_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PAYMENT_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `PAYMENT_METHOD_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `PRODUCT_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider`
--
ALTER TABLE `rider`
  MODIFY `RIDER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `ROLE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `TRANSACTION_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `USER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery_address`
--
ALTER TABLE `delivery_address`
  ADD CONSTRAINT `FK_ADDRESS_USER` FOREIGN KEY (`USER_ID`) REFERENCES `user` (`USER_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `delivery_assignment`
--
ALTER TABLE `delivery_assignment`
  ADD CONSTRAINT `FK_DELIVERY_ORDER` FOREIGN KEY (`ORDER_ID`) REFERENCES `order` (`ORDER_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_DELIVERY_RIDER` FOREIGN KEY (`RIDER_ID`) REFERENCES `rider` (`RIDER_ID`) ON UPDATE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `FK_INVENTORY_PRODUCT` FOREIGN KEY (`PRODUCT_ID`) REFERENCES `product` (`PRODUCT_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `FK_ORDER_USER` FOREIGN KEY (`USER_ID`) REFERENCES `user` (`USER_ID`) ON UPDATE CASCADE;

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `FK_ITEM_ORDER` FOREIGN KEY (`ORDER_ID`) REFERENCES `order` (`ORDER_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_ITEM_PRODUCT` FOREIGN KEY (`PRODUCT_ID`) REFERENCES `product` (`PRODUCT_ID`) ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `FK_PAYMENT_METHOD` FOREIGN KEY (`PAYMENT_METHOD_ID`) REFERENCES `payment_method` (`PAYMENT_METHOD_ID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_PAYMENT_ORDER` FOREIGN KEY (`ORDER_ID`) REFERENCES `order` (`ORDER_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `FK_PRODUCT_CATEGORY` FOREIGN KEY (`CATEGORY_ID`) REFERENCES `category` (`CATEGORY_ID`) ON UPDATE CASCADE;

--
-- Constraints for table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `FK_TRANSACTION_PAYMENT` FOREIGN KEY (`PAYMENT_ID`) REFERENCES `payment` (`PAYMENT_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `FK_USER_ROLE` FOREIGN KEY (`ROLE_ID`) REFERENCES `role` (`ROLE_ID`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
