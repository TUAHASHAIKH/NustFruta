-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 01:14 PM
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
-- Database: `nustfruta`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `role`) VALUES
(4, 'tuaha', '$2y$10$ieUH7Nd5tF9Zul/c0wG14OVIbVw6IZqkvM2IAE69aYLfOh4cvSOr.', 'admin'),
(5, 'admin', '$2y$10$BHaS93CHU/H791YuNNpizeRuduTc.WanUWkcy5YM7TOPB8MIv6.g6', 'admin'),
(6, 'delivery boy', '$2y$10$wxMZrMEAc0I8I5oRN/eBhufxmuosdiB3HnMS.WpVmlPek0DdAw0tK', 'delivery_boy');

-- --------------------------------------------------------

--
-- Stand-in structure for view `daily_profit_per_product`
-- (See below for the actual view)
--
CREATE TABLE `daily_profit_per_product` (
`ProductID` int(11)
,`ProductName` varchar(100)
,`OrderDate` date
,`DailyProfit` decimal(43,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `ContactNumber` varchar(20) NOT NULL,
  `HostelName` varchar(100) NOT NULL,
  `TotalBill` decimal(10,2) NOT NULL,
  `OrderDate` datetime NOT NULL DEFAULT current_timestamp(),
  `Status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `UserName`, `ContactNumber`, `HostelName`, `TotalBill`, `OrderDate`, `Status`) VALUES
(1, 'tuaha', '03116102777', 'zakariaaaa', 150.00, '2026-02-04 17:03:10', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `OrderItemID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`OrderItemID`, `OrderID`, `ProductID`, `Quantity`) VALUES
(1, 1, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Unit` varchar(20) NOT NULL,
  `ImageFilename` varchar(255) DEFAULT NULL,
  `is_listed` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `ProductName`, `Price`, `Unit`, `ImageFilename`, `is_listed`) VALUES
(1, 'Red Apples', 250.00, 'kg', 'redapples.jpg', 1),
(2, 'Green Apples', 280.00, 'kg', 'greenapples.jpg', 1),
(3, 'Bananas', 150.00, 'dozen', 'bananas.jpg', 1),
(4, 'Watermelon', 100.00, 'kg', 'watermelon.jpg', 1),
(5, 'Melon', 120.00, 'kg', 'melon.jpg', 1),
(6, 'Kiwi', 300.00, 'kg', 'kiwi.jpg', 1),
(7, 'Guava', 180.00, 'kg', 'guava.jpg', 1),
(8, 'Peaches', 350.00, 'kg', 'peaches.jpg', 1),
(9, 'Louquat', 200.00, 'kg', 'louquat.jpg', 1),
(13, 'Guava', 180.00, 'kg', 'guava.jpg', 1),
(14, 'Peaches', 350.00, 'kg', 'peaches.jpg', 1),
(15, 'Louquat', 200.00, 'kg', 'louquat.jpg', 1),
(16, 'Red Apples', 250.00, 'kg', 'redapples.jpg', 1),
(17, 'Green Apples', 280.00, 'kg', 'greenapples.jpg', 1),
(18, 'Bananas', 120.00, 'dozen', 'bananas.jpg', 1),
(19, 'Kiwi', 400.00, 'kg', 'kiwi.jpg', 1),
(20, 'Watermelon', 80.00, 'kg', 'watermelon.jpg', 1),
(21, 'Melon', 100.00, 'kg', 'melon.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `profit`
--

CREATE TABLE `profit` (
  `ProfitID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `ProfitPerOrder` decimal(10,2) NOT NULL,
  `OrderDate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profit`
--

INSERT INTO `profit` (`ProfitID`, `OrderID`, `ProfitPerOrder`, `OrderDate`) VALUES
(1, 1, 50.00, '2026-02-04 17:03:10');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `StockID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL DEFAULT 0,
  `PurchasingPrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`StockID`, `ProductID`, `Quantity`, `PurchasingPrice`) VALUES
(1, 1, 50, 200.00),
(2, 2, 40, 230.00),
(3, 3, 99, 100.00),
(4, 4, 30, 70.00),
(5, 5, 35, 90.00),
(6, 6, 20, 350.00),
(7, 7, 45, 140.00),
(8, 8, 25, 280.00),
(9, 9, 30, 150.00);

--
-- Triggers `stocks`
--
DELIMITER $$
CREATE TRIGGER `before_stocks_insert` BEFORE INSERT ON `stocks` FOR EACH ROW BEGIN
    IF NEW.Quantity < 0 THEN
        SET NEW.Quantity = 0;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `before_stocks_update` BEFORE UPDATE ON `stocks` FOR EACH ROW BEGIN
    IF NEW.Quantity < 0 THEN
        SET NEW.Quantity = 0;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure for view `daily_profit_per_product`
--
DROP TABLE IF EXISTS `daily_profit_per_product`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `daily_profit_per_product`  AS SELECT `p`.`ProductID` AS `ProductID`, `p`.`ProductName` AS `ProductName`, cast(`o`.`OrderDate` as date) AS `OrderDate`, sum(`oi`.`Quantity` * (`p`.`Price` - `s`.`PurchasingPrice`)) AS `DailyProfit` FROM (((`orders` `o` join `order_items` `oi` on(`o`.`OrderID` = `oi`.`OrderID`)) join `products` `p` on(`oi`.`ProductID` = `p`.`ProductID`)) join `stocks` `s` on(`p`.`ProductID` = `s`.`ProductID`)) GROUP BY `p`.`ProductID`, `p`.`ProductName`, cast(`o`.`OrderDate` as date) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`OrderItemID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `profit`
--
ALTER TABLE `profit`
  ADD PRIMARY KEY (`ProfitID`),
  ADD KEY `OrderID` (`OrderID`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`StockID`),
  ADD UNIQUE KEY `ProductID` (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `OrderItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `profit`
--
ALTER TABLE `profit`
  MODIFY `ProfitID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `StockID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE;

--
-- Constraints for table `profit`
--
ALTER TABLE `profit`
  ADD CONSTRAINT `profit_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`) ON DELETE CASCADE;

--
-- Constraints for table `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `stocks_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
