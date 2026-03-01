-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Mar 01, 2026 at 01:51 PM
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
-- Database: `fooddb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `name`, `phone`, `address`, `password`) VALUES
(1, 'paachu', '9999999999', 'kochi', '1234'),
(2, 'farzil', '8714122439', 'thaivalappil', '12345678'),
(3, 'roshan', '8714122439', 'dnddhd', 'roshan1234'),
(4, 'pavan', '8714122439', 'kdjfiijfijfjf', 'pavan12345'),
(5, 'kaman', '87876575755', 'kameshwaram house,kadiyan veetil', 'oombiko');

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `food_id` int(11) NOT NULL,
  `food_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`food_id`, `food_name`, `price`) VALUES
(3, 'Shawarma', 150.00),
(4, 'Veg Burger', 120.00),
(5, 'Chicken Burger', 150.00),
(6, 'Paneer Tikka', 200.00),
(7, 'Veg Pizza', 250.00),
(8, 'Margherita Pizza', 220.00),
(9, 'Pepperoni Pizza', 280.00),
(10, 'BBQ Chicken Pizza', 300.00),
(11, 'Veg Sandwich', 100.00),
(12, 'Chicken Sandwich', 130.00),
(13, 'Veg Pasta', 180.00),
(14, 'Spaghetti Bolognese', 200.00),
(15, 'Veg Noodles', 150.00),
(16, 'Chicken Noodles', 180.00),
(17, 'Shawarma', 180.00),
(18, 'Falafel Wrap', 150.00),
(19, 'Veg Salad', 120.00),
(20, 'Caesar Salad', 180.00),
(21, 'Greek Salad', 200.00),
(22, 'Chicken Wings', 220.00),
(23, 'Fish and Chips', 250.00),
(24, 'Samosa', 50.00),
(25, 'Spring Rolls', 60.00),
(26, 'Chole Bhature', 180.00),
(27, 'Butter Chicken', 300.00),
(28, 'Tandoori Chicken', 250.00),
(29, 'kuzhi mandhi', 700.00),
(30, 'abc', 234.00);

-- --------------------------------------------------------

--
-- Table structure for table `fooditem`
--

CREATE TABLE `fooditem` (
  `food_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `price` decimal(6,2) DEFAULT NULL,
  `restaurant_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fooditem`
--

INSERT INTO `fooditem` (`food_id`, `name`, `price`, `restaurant_id`) VALUES
(1, 'Margherita Pizza', 250.00, 1),
(2, 'Veg Burger', 120.00, 2),
(3, 'Veg Burger', 60.00, NULL),
(4, 'Chicken Burger', 120.00, NULL),
(5, 'Cheese Pizza', 180.00, NULL),
(6, 'Margherita Pizza', 150.00, NULL),
(7, 'Paneer Roll', 90.00, NULL),
(8, 'Chicken Roll', 110.00, NULL),
(9, 'French Fries', 70.00, NULL),
(10, 'Veg Momos', 80.00, NULL),
(11, 'Chicken Momos', 100.00, NULL),
(12, 'Grilled Sandwich', 75.00, NULL),
(13, 'Cold Coffee', 70.00, NULL),
(14, 'Chocolate Milkshake', 90.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `food_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `food_id`, `quantity`, `order_date`, `status`) VALUES
(2, 3, 3, 3, '2026-02-22 10:13:06', 'Paid'),
(3, 4, 10, 38999, '2026-02-24 07:13:47', 'Paid'),
(4, 4, 3, 8765, '2026-02-24 07:14:02', 'Paid'),
(5, 5, 3, 200, '2026-02-24 07:18:54', 'Paid'),
(6, 5, 3, 500000000, '2026-02-24 07:19:26', 'Paid'),
(7, 5, 3, 2147483647, '2026-02-24 07:19:58', 'Paid'),
(8, 5, 3, 2147483647, '2026-02-24 07:20:27', 'Paid'),
(9, 3, 30, 10, '2026-02-24 07:37:21', 'Paid');

-- --------------------------------------------------------

--
-- Stand-in structure for view `ordersummary`
-- (See below for the actual view)
--
CREATE TABLE `ordersummary` (
);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `order_id`, `amount`, `status`) VALUES
(2, 2, 120.00, 'Pending'),
(3, 3, 120.00, 'Pending'),
(4, 4, 120.00, 'Pending'),
(5, 5, 500.00, 'Pending'),
(6, 6, 500.00, 'Pending'),
(7, 7, 500.00, 'Pending'),
(8, 8, 500.00, 'Pending'),
(9, 9, 500.00, 'Pending'),
(10, 10, 500.00, 'Pending'),
(11, 11, 250.00, 'Pending'),
(12, 12, 250.00, 'Pending'),
(13, 13, 500.00, 'Pending'),
(14, 14, 70.00, 'Pending'),
(15, 15, 250.00, 'Pending'),
(16, 16, 8250.00, 'Pending'),
(17, 17, 11000.00, 'Pending'),
(18, 18, 250.00, 'Pending'),
(19, 19, 120.00, 'Pending'),
(20, 20, 250.00, 'Pending'),
(21, 21, 750.00, 'Pending'),
(22, 22, 3960.00, 'Pending'),
(23, 23, 360.00, 'Pending'),
(24, 24, 1000.00, 'Pending'),
(25, 25, 240.00, 'Pending'),
(26, 26, 320.00, 'Pending'),
(27, 27, 400.00, 'Pending'),
(28, 28, 500.00, 'Pending'),
(29, 29, 240.00, 'Pending'),
(30, 30, 250.00, 'Pending'),
(31, 31, 250.00, 'Pending'),
(32, 31, 250.00, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `location` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`restaurant_id`, `name`, `location`) VALUES
(1, 'Pizza Hub', 'City Center'),
(2, 'Burger Point', 'MG Road');

-- --------------------------------------------------------

--
-- Structure for view `ordersummary`
--
DROP TABLE IF EXISTS `ordersummary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ordersummary`  AS SELECT `o`.`order_id` AS `order_id`, `c`.`name` AS `customer`, sum(`od`.`quantity` * `f`.`price`) AS `total_amount` FROM (((`orders` `o` join `customer` `c` on(`o`.`customer_id` = `c`.`customer_id`)) join `orderdetails` `od` on(`o`.`order_id` = `od`.`order_id`)) join `fooditem` `f` on(`od`.`food_id` = `f`.`food_id`)) GROUP BY `o`.`order_id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `fooditem`
--
ALTER TABLE `fooditem`
  ADD PRIMARY KEY (`food_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`restaurant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `fooditem`
--
ALTER TABLE `fooditem`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `restaurant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fooditem`
--
ALTER TABLE `fooditem`
  ADD CONSTRAINT `fooditem_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurant` (`restaurant_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food` (`food_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
