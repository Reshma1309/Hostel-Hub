-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 15, 2025 at 03:42 PM
-- Server version: 10.6.21-MariaDB-cll-lve
-- PHP Version: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lsgyfvyd_online_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_adminlogin`
--

CREATE TABLE `tbl_adminlogin` (
  `id` int(11) NOT NULL,
  `username` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_adminlogin`
--

INSERT INTO `tbl_adminlogin` (`id`, `username`, `password`) VALUES
(1, 'Admin', 'Password');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `prod_img` varchar(500) NOT NULL,
  `prod_name` varchar(500) NOT NULL,
  `prod_price` varchar(500) NOT NULL,
  `prod_color` varchar(500) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cust_id`, `pid`, `prod_img`, `prod_name`, `prod_price`, `prod_color`, `status`) VALUES
(3, 1, 3, '../img/img1.png', '', '20000', 'gray', 1),
(6, 0, 1, 'img/img1.png', 'samsung', '15000', 'black', 1),
(7, 0, 1, 'img/img1.png', 'samsung', '15000', 'black', 1),
(8, 0, 1, 'img/img1.png', 'samsung', '15000', 'black', 1),
(9, 0, 1, 'img/img1.png', 'samsung', '15000', 'black', 1),
(12, 1, 3, '../img/img1.png', 'samsung s24', '20000', 'gray', 1),
(13, 2, 3, '../img/img1.png', 'samsung s24', '20000', 'gray', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `category_img` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`, `category_img`) VALUES
(4, 'Electronics', '../img/Screenshot_8.png'),
(5, 'Fashion', '../img/Screenshot_9.png'),
(6, 'Mobile', '../img/img2.png'),
(7, 'Computer', '../img/1.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cutomer`
--

CREATE TABLE `tbl_cutomer` (
  `cust_id` int(11) NOT NULL,
  `fullname` varchar(500) NOT NULL,
  `mobileno` bigint(20) NOT NULL,
  `emailid` varchar(500) NOT NULL,
  `address` varchar(500) NOT NULL,
  `userid` varchar(500) NOT NULL,
  `pass_word` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cutomer`
--

INSERT INTO `tbl_cutomer` (`cust_id`, `fullname`, `mobileno`, `emailid`, `address`, `userid`, `pass_word`) VALUES
(1, 'Ram Patil', 9805636454, 'ram@gmail.com', 'Gadhinglaj', 'ram', 'asdf'),
(2, 'Rohit', 9168849518, 'Rohit@gmail.com', 'Gadhinglaj', 'Rohit', 'password');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_deliverydetails`
--

CREATE TABLE `tbl_deliverydetails` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `delivery_status` varchar(500) NOT NULL,
  `location` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_deliverydetails`
--

INSERT INTO `tbl_deliverydetails` (`id`, `order_id`, `cust_id`, `delivery_status`, `location`, `date`) VALUES
(1, 7, 1, 'Dispatched', 'Gadhinglaj', '2025-01-09'),
(2, 7, 1, 'Out for Delivery', 'Kolhapur', '2025-01-09'),
(3, 7, 1, 'Out for Delivery', 'mumbai', '2025-01-10'),
(4, 7, 1, 'Out for Delivery', 'mumbai', '2025-01-10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `order_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `prod_img` varchar(500) NOT NULL,
  `prod_name` varchar(500) NOT NULL,
  `prod_price` int(11) NOT NULL,
  `prod_color` varchar(500) NOT NULL,
  `qty` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `full_name` varchar(500) NOT NULL,
  `mob_no` bigint(20) NOT NULL,
  `address` varchar(500) NOT NULL,
  `pincode` int(11) NOT NULL,
  `paid_by` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`order_id`, `cust_id`, `pid`, `prod_img`, `prod_name`, `prod_price`, `prod_color`, `qty`, `total_price`, `full_name`, `mob_no`, `address`, `pincode`, `paid_by`, `status`) VALUES
(6, 1, 3, '../img/img1.png', 'samsung s24', 20000, 'gray', 2, 0, 'ketan', 98767576576, 'gadh', 416502, 'UPI', 'Confirmed'),
(7, 1, 3, '../img/img1.png', 'samsung s24', 20000, 'gray', 3, 60000, 'ketan', 8805636454, 'asd', 416502, 'CARD', 'Delivered'),
(9, 2, 3, '../img/img1.png', 'samsung s24', 20000, 'gray', 1, 20000, 'Rohit pote', 9168849418, 'Gadhinglqj', 416502, 'COD', 'Confirmed'),
(10, 2, 0, '', '', 0, '', 0, 0, '', 0, '', 0, '', 'Confirmed'),
(11, 2, 0, '', '', 0, '', 0, 0, '', 0, '', 0, '', 'Confirmed'),
(12, 2, 1, 'img/img1.png', 'samsung', 15000, 'black', 0, 0, '', 0, '', 0, '', 'Confirmed'),
(13, 2, 1, 'img/img1.png', 'samsung', 15000, 'black', 1, 15000, 'Rohit ', 9168849418, 'Gad', 416502, 'COD', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `pid` int(11) NOT NULL,
  `pcat` varchar(500) NOT NULL,
  `psubcat` varchar(500) NOT NULL,
  `product_name` varchar(500) NOT NULL,
  `img1` varchar(500) NOT NULL,
  `pactualprice` int(11) NOT NULL,
  `pofferprice` int(11) NOT NULL,
  `pdesc` varchar(500) NOT NULL,
  `img2` varchar(500) NOT NULL,
  `img3` varchar(500) NOT NULL,
  `img4` varchar(500) NOT NULL,
  `pcolor` varchar(500) NOT NULL,
  `psize` varchar(500) NOT NULL,
  `model` varchar(500) NOT NULL,
  `used_material` varchar(500) NOT NULL,
  `other_desc` varchar(500) NOT NULL,
  `customization` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`pid`, `pcat`, `psubcat`, `product_name`, `img1`, `pactualprice`, `pofferprice`, `pdesc`, `img2`, `img3`, `img4`, `pcolor`, `psize`, `model`, `used_material`, `other_desc`, `customization`) VALUES
(1, 'Electronics', 'mobile', 'samsung', 'img/img1.png', 20000, 15000, 'light weight', 'img/img2.png', 'img/img3.png', 'img/img4.png', 'black', 'dsa', 'asd', 'sad', 'asd', 'asd'),
(3, 'Electronics', 'mobile', 'samsung s24', '../img/img1.png', 25000, 20000, 'dfgdfg', '../img/img2.png', '../img/img3.png', '../img/img4.png', 'gray', '5.5', '20124', 'metal', 'fdgdfg', 'vxvzc');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `category_name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `subcategory_name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `subcat_img` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `category_name`, `subcategory_name`, `subcat_img`) VALUES
(1, 'Electronics', 'mobile', '../img/img2.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_adminlogin`
--
ALTER TABLE `tbl_adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_cutomer`
--
ALTER TABLE `tbl_cutomer`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `tbl_deliverydetails`
--
ALTER TABLE `tbl_deliverydetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_adminlogin`
--
ALTER TABLE `tbl_adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_cutomer`
--
ALTER TABLE `tbl_cutomer`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_deliverydetails`
--
ALTER TABLE `tbl_deliverydetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
