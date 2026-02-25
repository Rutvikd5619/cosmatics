-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2022 at 07:37 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `opticalsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `addproducts`
--

CREATE TABLE `addproducts` (
  `productid` varchar(10) NOT NULL,
  `productname` varchar(25) NOT NULL,
  `category` varchar(25) NOT NULL,
  `productimage` varchar(500) NOT NULL,
  `ratings` int(11) NOT NULL,
  `price` varchar(10) NOT NULL,
  `framewidth` varchar(25) NOT NULL,
  `framesize` varchar(25) NOT NULL,
  `colors` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `addproducts`
--

INSERT INTO `addproducts` (`productid`, `productname`, `category`, `productimage`, `ratings`, `price`, `framewidth`, `framesize`, `colors`) VALUES
('ME1', 'Mens Eyeglasses', 'Mens', 'menseyeglass18.jpg', 4, '450', '12', '13', 'Brown'),
('ME2', 'Mens Eyeglasses', 'Mens', 'menseyeglass2.jpg', 5, '560', '14', '10', 'Black'),
('WE1', 'Womens Vincent Chase Eyeg', 'Womens', 'women1.jpg', 4, '450', '12', '10', 'Black'),
('WE2', 'Womens Eyeglasses', 'Womens', 'women2.jpg', 4, '540', '12', '10', 'Black'),
('KE1', 'Kids Eyeglasses', 'Kids', 'kids1.jpg', 4, '540', '8', '6', 'Black'),
('ME3', 'Mens Eyeglasses', 'Mens', 'menseyeglass3.jpg', 5, '800', '14', '10', 'Black'),
('WE3', 'Womens Vincent Chase Eyeg', 'Womens', 'women3.jpg', 5, '500', '12', '10', 'Brown'),
('WE3', 'Womens Vincent Chase Eyeg', 'Womens', 'women11.jpg', 4, '450', '14', '13', 'Black'),
('KE2', 'Kids Eyeglasses', 'Kids', 'kids2.jpg', 5, '600', '10', '6', 'Black'),
('KE3', 'Kids Eyeglasses', 'Kids', 'kids4.jpg', 4, '560', '12', '10', 'Brown'),
('KE4', 'Kids Eyeglasses', 'Kids', 'kids6.jpg', 5, '450', '10', '6', 'Brown'),
('WE5', 'Womens Vincent Chase Eyeg', 'Womens', 'women13.jpg', 4, '500', '12', '13', 'Black');

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `adminid` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `buy`
--

CREATE TABLE `buy` (
  `username` varchar(20) NOT NULL,
  `productid` int(10) NOT NULL,
  `productname` varchar(20) NOT NULL,
  `category` varchar(20) NOT NULL,
  `price` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buy`
--

INSERT INTO `buy` (`username`, `productid`, `productname`, `category`, `price`) VALUES
('Sbhagat', 0, 'Womens Eyeglasses', 'Womens', 540),
('Sbhagat', 0, 'Kids Eyeglasses', 'Kids', 540),
('Sbhagat', 0, 'Kids Eyeglasses', 'Kids', 540),
('shubham', 0, 'Mens Eyeglasses', 'Mens', 560);

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `address` varchar(100) NOT NULL,
  `contactno` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `delivery`
--

INSERT INTO `delivery` (`address`, `contactno`) VALUES
('satara', '3221455888'),
('Satara', '9763615874'),
('Satara', '32568741'),
('A/p- Koregaon Tal-Koregaon Dist- Satara', '8888888888');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `email` varchar(80) NOT NULL,
  `comment` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`email`, `comment`) VALUES
('shivanibhagat@gmail.com', 'good website'),
('shivanibhagat@gmail.com', 'good website'),
('shivanibhagat@gmail.com', 'good website'),
('bhagatshubham@gmail.com', 'very good products on this website'),
('bhagatshubham@gmail.com', 'very nice website'),
('shivanibhagat@gmail.com', 'Very Nice Website');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `amount` int(20) NOT NULL,
  `mode` varchar(30) NOT NULL,
  `num` int(10) NOT NULL,
  `username` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`amount`, `mode`, `num`, `username`) VALUES
(560, 'CreditCard', 560, 'Sbhagat'),
(540, 'COD', 540, 'Sbhagat'),
(560, 'CreditCard', 560, 'Sbhagat'),
(540, 'DebitCard', 540, 'Sbhagat'),
(540, 'DebitCard', 540, 'Sbhagat'),
(560, 'CreditCard', 560, 'shubham');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `name` varchar(50) NOT NULL,
  `address` varchar(80) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contactno` varchar(15) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`name`, `address`, `email`, `contactno`, `pincode`, `username`, `password`) VALUES
('Shivani Bhagat', 'Satara', 'bhagatpayal1999@gmail.com', '9763618457', '415501', 'Sbhagat', 'shivani'),
('Komal Jadhav', 'Satara', 'komal123@gmail.com', '8752569782', '415002', 'komal', 'komal@123'),
('Pooja Jadhav', 'Karad', 'poojajadhav123@gmail.com', '9856321478', '415501', 'pooja12', 'pooja12'),
('Shubham Jadhav', 'Satara', 'shubham@gmail.com', '9763618457', '415501', 'shubham', 'shubham');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
