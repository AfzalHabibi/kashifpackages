-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2024 at 08:14 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kashifpackages`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `branch_id` int(11) NOT NULL,
  `branch_name` varchar(50) DEFAULT NULL,
  `branch_owner` varchar(50) DEFAULT NULL,
  `branch_address` varchar(75) DEFAULT NULL,
  `branch_phone` varchar(255) DEFAULT NULL,
  `branch_created` datetime DEFAULT NULL,
  `branch_updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`branch_id`, `branch_name`, `branch_owner`, `branch_address`, `branch_phone`, `branch_created`, `branch_updated`) VALUES
(1, 'Head Office', 'Kashif', 'Dhamkay', '03004496598', '2017-02-27 09:29:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `branch_meta`
--

CREATE TABLE `branch_meta` (
  `id` int(15) NOT NULL,
  `branch_id` int(15) NOT NULL,
  `meta_key` varchar(50) NOT NULL,
  `meta_value` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brandID` int(11) NOT NULL,
  `brandName` varchar(255) NOT NULL,
  `brandImage` varchar(255) NOT NULL
) ENGINE=MyISAM AVG_ROW_LENGTH=25 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `orderItemID` int(11) NOT NULL,
  `orderID` int(11) NOT NULL,
  `productID` int(11) NOT NULL,
  `unitPrice` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` int(10) NOT NULL DEFAULT 10,
  `p_desc` varchar(1000) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int(11) NOT NULL,
  `invoiceNumber` int(5) NOT NULL DEFAULT 0,
  `userID` int(11) NOT NULL,
  `orderDdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_date` date NOT NULL,
  `description` varchar(1000) NOT NULL,
  `quantity` int(11) NOT NULL,
  `gate_pass` int(11) NOT NULL,
  `gross_amount` int(11) NOT NULL,
  `credit` int(11) NOT NULL,
  `balance` int(11) NOT NULL,
  `orderSstatus` varchar(10) NOT NULL DEFAULT 'pending',
  `customer_id` int(11) NOT NULL,
  `po` varchar(20) NOT NULL,
  `date_order` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `payment_user_id` varchar(255) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `payment_category_id` int(11) DEFAULT NULL,
  `payment_type` int(1) NOT NULL DEFAULT 0 COMMENT '0 income, 1 expense ',
  `payment_status` int(1) NOT NULL DEFAULT 1 COMMENT '0 not paid , 1 paid',
  `payment_date` date DEFAULT NULL,
  `payment_amount` varchar(200) DEFAULT NULL,
  `payment_description` varchar(255) DEFAULT NULL,
  `payment_created` datetime NOT NULL,
  `payment_updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `payment_category`
--

CREATE TABLE `payment_category` (
  `payment_category_id` int(11) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `category_type` int(1) NOT NULL DEFAULT 0 COMMENT '0 income, 1 expense ',
  `created` datetime NOT NULL,
  `updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `payment_meta`
--

CREATE TABLE `payment_meta` (
  `id` int(15) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `meta_key` varchar(50) NOT NULL,
  `meta_value` varchar(500) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productID` int(11) NOT NULL,
  `productName` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `productFeatures` text DEFAULT NULL,
  `unitPrice` decimal(10,2) DEFAULT NULL,
  `saleprice` decimal(10,2) DEFAULT 0.00,
  `quantity` int(11) DEFAULT NULL,
  `viewCount` int(11) DEFAULT NULL,
  `productImage` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT NULL,
  `brandID` int(11) DEFAULT NULL,
  `categoryID` int(11) DEFAULT NULL
) ENGINE=MyISAM AVG_ROW_LENGTH=141 DEFAULT CHARSET=latin1;


--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `purchase_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `purchaseDdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `purchase_title` varchar(255) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(11,2) NOT NULL,
  `gate_pass` int(11) NOT NULL,
  `gross_amount` int(11) NOT NULL,
  `credit` int(11) NOT NULL,
  `balance` int(11) NOT NULL,
  `purchasestatus` varchar(10) NOT NULL DEFAULT 'pending',
  `size` varchar(255) NOT NULL,
  `created` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `var_name` varchar(32) DEFAULT NULL,
  `var_value` text DEFAULT NULL,
  `group` varchar(55) NOT NULL,
  `type` varchar(15) NOT NULL,
  `options` varchar(255) NOT NULL,
  `created` datetime DEFAULT NULL,
  `updated` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `var_name`, `var_value`, `group`, `type`, `options`, `created`, `updated`) VALUES
(48, 'records_per_page', '1000', 'general', 'text', 'test', NULL, NULL),
(49, 'site_url', 'http://localhost/kashifpackages/', 'general', 'text', 'test', '2014-05-25 23:18:47', NULL),
(56, 'purchase_category_id', '9', 'general_2', 'text', 'test', '2014-05-25 23:18:47', NULL),
(57, 'system_name', 'Kashif Packages', 'general', 'text', 'test', NULL, NULL),
(58, 'currency_symbol', 'Rs', 'general', 'text', 'test', NULL, NULL),
(59, 'sale_category_id', '1', 'general_2', 'text', 'test', '2014-05-25 23:18:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `email` varchar(200) DEFAULT NULL,
  `userName` varchar(20) DEFAULT NULL,
  `password` char(40) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `resetCode` char(32) NOT NULL,
  `role` enum('0','1','3','4') NOT NULL DEFAULT '3' COMMENT '0 user,1 admin, 3 customer, 4 puchaser',
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB AVG_ROW_LENGTH=8192 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

-- password adminkashif
INSERT INTO `users` (`user_id`, `branch_id`, `email`, `userName`, `password`, `active`, `resetCode`, `role`, `created`, `updated`) VALUES
(1, 0, 'attachaudhury@gmail.com', 'adminkashif', '37c7a4c122d15dbe8735d5a66e9074cb13975c2c', 1, '', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users_meta`
--

CREATE TABLE `users_meta` (
  `id` int(15) NOT NULL,
  `user_id` int(11) NOT NULL,
  `meta_key` varchar(50) NOT NULL,
  `meta_value` varchar(500) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users_meta`
--

INSERT INTO `users_meta` (`id`, `user_id`, `meta_key`, `meta_value`, `created`, `updated`) VALUES
(1, 1, 'phone', '03004496598', '2017-05-10 13:33:41', '2017-10-28 02:53:40'),
(2, 1, 'firstName', 'Kashif', '2017-05-10 13:33:41', '2017-10-28 02:53:40'),
(3, 1, 'lastName', 'Ali', '2017-05-10 13:33:41', '2017-10-28 02:53:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`branch_id`);

--
-- Indexes for table `branch_meta`
--
ALTER TABLE `branch_meta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brandID`),
  ADD UNIQUE KEY `BrandName` (`brandName`);

--
-- Indexes for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD PRIMARY KEY (`orderItemID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `payment_category`
--
ALTER TABLE `payment_category`
  ADD PRIMARY KEY (`payment_category_id`);

--
-- Indexes for table `payment_meta`
--
ALTER TABLE `payment_meta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`),
  ADD KEY `brandID` (`brandID`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`purchase_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `users_meta`
--
ALTER TABLE `users_meta`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `branch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `branch_meta`
--
ALTER TABLE `branch_meta`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brandID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `orderItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment_category`
--
ALTER TABLE `payment_category`
  MODIFY `payment_category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_meta`
--
ALTER TABLE `payment_meta`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `users_meta`
--
ALTER TABLE `users_meta`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=546;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
