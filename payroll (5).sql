-- phpMyAdmin SQL Dump
-- version 4.8.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2020 at 09:31 PM
-- Server version: 10.1.33-MariaDB
-- PHP Version: 7.2.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `payroll`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `userTypeId` int(10) NOT NULL,
  `date` date NOT NULL,
  `present` tinyint(1) NOT NULL,
  `expenses` int(10) NOT NULL,
  `sitePhoto` varchar(50) NOT NULL,
  `sites` varchar(25) NOT NULL,
  `supervisorName` varchar(25) NOT NULL,
  `supervisorId` int(10) NOT NULL,
  `siteId` int(10) NOT NULL,
  `lattitude` varchar(20) NOT NULL,
  `longitude` varchar(20) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy` int(10) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifiedBy` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `userId`, `userTypeId`, `date`, `present`, `expenses`, `sitePhoto`, `sites`, `supervisorName`, `supervisorId`, `siteId`, `lattitude`, `longitude`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 6, 1, '2019-12-25', 1, 0, 'siteUpload/61.jpg', '', '', 6, 1, '18.6031525', '73.7449173', '2019-12-25 09:47:34', 0, '0000-00-00 00:00:00', 0),
(2, 18, 2, '2019-12-25', 1, 123, '', '', '', 6, 1, '', '', '2019-12-25 09:48:17', 0, '0000-00-00 00:00:00', 0),
(3, 11, 2, '2019-12-25', 0, 0, '', '', '', 6, 1, '', '', '2019-12-25 09:49:49', 0, '0000-00-00 00:00:00', 0),
(4, 0, 1, '2019-12-25', 1, 0, 'siteUpload/00.', '', '', 0, 0, '18.603132', '73.74496080000002', '2019-12-25 09:57:51', 0, '0000-00-00 00:00:00', 0),
(5, 0, 1, '2019-12-25', 1, 0, 'siteUpload/00.', '', '', 0, 0, '18.6031418', '73.74497579999999', '2019-12-25 10:01:16', 0, '0000-00-00 00:00:00', 0),
(6, 0, 1, '2019-12-25', 1, 0, 'siteUpload/00.', '', '', 0, 0, '18.6031767', '73.7449553', '2019-12-25 10:02:06', 0, '0000-00-00 00:00:00', 0),
(7, 10, 1, '2019-12-25', 1, 0, 'siteUpload/103.PNG', '', '', 10, 3, '18.6031618', '73.7449309', '2019-12-25 10:03:24', 0, '0000-00-00 00:00:00', 0),
(8, 13, 1, '2019-12-25', 1, 0, 'siteUpload/133.PNG', '', '', 13, 3, '18.6031646', '73.74493869999999', '2019-12-25 10:14:22', 0, '0000-00-00 00:00:00', 0),
(9, 6, 1, '2019-12-31', 1, 0, 'siteUpload/63.PNG', '', '', 6, 3, '18.603210900000004', '73.74486809999999', '2019-12-31 20:43:07', 0, '0000-00-00 00:00:00', 0),
(10, 6, 1, '2020-01-01', 1, 0, 'siteUpload/63.PNG', '', '', 6, 3, '18.603215499999997', '73.7448629', '2020-01-01 17:01:51', 0, '0000-00-00 00:00:00', 0),
(11, 18, 2, '2020-01-01', 1, 123, '', '', '', 6, 3, '', '', '2020-01-01 17:02:02', 0, '0000-00-00 00:00:00', 0),
(12, 6, 1, '2020-01-02', 1, 0, 'siteUpload/62.PNG', '', '', 6, 2, '18.603121299999998', '73.7449764', '2020-01-02 17:45:58', 0, '0000-00-00 00:00:00', 0),
(13, 18, 2, '2020-01-02', 1, 100, '', '', '', 6, 2, '', '', '2020-01-02 17:46:09', 0, '0000-00-00 00:00:00', 0),
(14, 13, 1, '2020-01-10', 1, 0, 'siteUpload/131.PNG', '', '', 13, 1, '18.603158399999998', '73.744951', '2020-01-10 16:31:43', 0, '0000-00-00 00:00:00', 0),
(15, 18, 2, '2020-01-10', 1, 1236, '', '', '', 13, 1, '', '', '2020-01-10 16:32:01', 0, '0000-00-00 00:00:00', 0),
(16, 29, 1, '2020-01-12', 1, 0, 'siteUpload/291200112093843.PNG', '', '', 29, 1, '18.6031111', '73.74491549999999', '2020-01-12 16:08:43', 0, '0000-00-00 00:00:00', 0),
(17, 6, 1, '2020-01-12', 1, 0, 'siteUpload/62200112112728.png', '', '', 6, 2, '18.603130099999998', '73.744908', '2020-01-12 17:57:28', 0, '0000-00-00 00:00:00', 0),
(18, 18, 2, '2020-01-12', 1, 200, '', '', '', 6, 2, '', '', '2020-01-12 17:57:51', 0, '0000-00-00 00:00:00', 0),
(19, 30, 1, '2020-01-12', 1, 0, 'siteUpload/301200112112811.png', '', '', 30, 1, '18.6030961', '73.74489439999999', '2020-01-12 17:58:11', 0, '0000-00-00 00:00:00', 0),
(20, 11, 2, '2020-01-12', 1, 100, '', '', '', 30, 1, '', '', '2020-01-12 17:58:25', 0, '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `siteId` int(10) NOT NULL,
  `amount` int(10) NOT NULL,
  `avalAmt` float NOT NULL,
  `date` date NOT NULL,
  `amountInfo` varchar(150) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdBy` int(10) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifiedBy` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `userId`, `siteId`, `amount`, `avalAmt`, `date`, `amountInfo`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 6, 1, 15, 0, '2019-12-19', 'for testing', '2019-12-19 18:32:06', 0, '0000-00-00 00:00:00', 0),
(2, 4, 1, 125, 0, '2019-12-19', 'for testing', '2019-12-19 18:34:55', 1, '0000-00-00 00:00:00', 0),
(3, 16, 2, 34, 0, '2019-12-19', 'for testing', '2019-12-19 18:39:30', 1, '0000-00-00 00:00:00', 0),
(4, 4, 2, 23, 0, '2019-12-19', 'fd', '2019-12-19 18:40:23', 1, '0000-00-00 00:00:00', 0),
(5, 14, 1, 234, 0, '2019-12-19', 'for testing', '2019-12-19 18:40:39', 1, '0000-00-00 00:00:00', 0),
(6, 6, 2, 23434, 0, '2019-12-26', 'for testing', '2019-12-26 17:10:26', 1, '0000-00-00 00:00:00', 0),
(7, 15, 1, 123, 0, '2019-12-26', 'qwerty', '2019-12-26 17:12:58', 1, '0000-00-00 00:00:00', 0),
(8, 29, 1, 10000, 0, '2020-01-11', 'need', '2020-01-11 15:34:59', 1, '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `expensevoucher`
--

CREATE TABLE `expensevoucher` (
  `id` int(20) NOT NULL,
  `userId` int(20) NOT NULL,
  `amountUsed` int(20) NOT NULL,
  `avalAmount` int(20) NOT NULL,
  `voucherPath` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `createdBy` int(20) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modifiedBy` int(20) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expensevoucher`
--

INSERT INTO `expensevoucher` (`id`, `userId`, `amountUsed`, `avalAmount`, `voucherPath`, `date`, `createdBy`, `createdAt`, `modifiedBy`, `modifiedAt`) VALUES
(1, 29, 500, 9500, 'expenseVoucher/29200112093537.PNG', '2020-01-12', 29, '2020-01-12 16:05:37', 0, '0000-00-00 00:00:00'),
(2, 29, 100, 9400, 'expenseVoucher/29200112093722.PNG', '2020-01-12', 29, '2020-01-12 16:07:22', 0, '0000-00-00 00:00:00'),
(3, 29, 50, 9350, 'expenseVoucher/29200112094106.PNG', '2020-01-12', 29, '2020-01-12 16:11:06', 0, '0000-00-00 00:00:00'),
(4, 29, 100, 9250, 'expenseVoucher/29200112103940.PNG', '2020-01-12', 29, '2020-01-12 17:09:40', 0, '0000-00-00 00:00:00'),
(5, 29, 100, 9150, 'expenseVoucher/29200112104134.PNG', '2020-01-12', 29, '2020-01-12 17:11:34', 0, '0000-00-00 00:00:00'),
(6, 29, 100, 9050, 'expenseVoucher/29200112104256.PNG', '2020-01-12', 29, '2020-01-12 17:12:56', 0, '0000-00-00 00:00:00'),
(7, 29, 100, 8950, 'expenseVoucher/29200112104331.PNG', '2020-01-12', 29, '2020-01-12 17:13:31', 0, '0000-00-00 00:00:00'),
(8, 29, 100, 8850, 'expenseVoucher/29200112104406.jpg', '2020-01-12', 29, '2020-01-12 17:14:06', 0, '0000-00-00 00:00:00'),
(9, 29, 200, 8650, 'expenseVoucher/29200112104624.png', '2020-01-12', 29, '2020-01-12 17:16:24', 0, '0000-00-00 00:00:00'),
(10, 29, 500, 8150, 'expenseVoucher/29200112105453.png', '2020-01-12', 0, '2020-01-12 17:24:53', 0, '0000-00-00 00:00:00'),
(11, 29, 500, 7650, 'expenseVoucher/29200112110735.png', '2020-01-12', 0, '2020-01-12 17:37:35', 0, '0000-00-00 00:00:00'),
(12, 29, 500, 7150, 'expenseVoucher/29200112110850.png', '2020-01-12', 29, '2020-01-12 17:38:50', 0, '0000-00-00 00:00:00'),
(13, 29, 500, 6650, 'expenseVoucher/29200112110928.png', '2020-01-12', 29, '2020-01-12 17:39:28', 0, '0000-00-00 00:00:00'),
(14, 29, 100, 6550, 'expenseVoucher/29200112113330.png', '2020-01-12', 29, '2020-01-12 18:03:30', 0, '0000-00-00 00:00:00'),
(15, 29, 200, 6350, 'expenseVoucher/29200112113343.png', '2020-01-12', 29, '2020-01-12 18:03:43', 0, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lcdetails`
--

CREATE TABLE `lcdetails` (
  `id` int(11) NOT NULL,
  `firstName` varchar(20) NOT NULL,
  `middleName` varchar(20) NOT NULL,
  `lastName` varchar(20) NOT NULL,
  `motherName` varchar(20) NOT NULL,
  `language` varchar(25) NOT NULL,
  `phoneNo` int(10) NOT NULL,
  `aadharNo` varchar(15) NOT NULL,
  `birthDate` date NOT NULL,
  `nationality` varchar(20) NOT NULL,
  `religion` varchar(20) NOT NULL,
  `city` varchar(20) NOT NULL,
  `taluka` varchar(20) NOT NULL,
  `district` varchar(20) NOT NULL,
  `caste` varchar(20) NOT NULL,
  `state` varchar(20) NOT NULL,
  `nation` varchar(10) NOT NULL,
  `schoolName` varchar(30) NOT NULL,
  `schoolAddDate` date NOT NULL,
  `leavingDate` date NOT NULL,
  `remark` varchar(30) NOT NULL,
  `createdBy` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modifiedBy` int(11) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lcdetails`
--

INSERT INTO `lcdetails` (`id`, `firstName`, `middleName`, `lastName`, `motherName`, `language`, `phoneNo`, `aadharNo`, `birthDate`, `nationality`, `religion`, `city`, `taluka`, `district`, `caste`, `state`, `nation`, `schoolName`, `schoolAddDate`, `leavingDate`, `remark`, `createdBy`, `createdAt`, `modifiedBy`, `modifiedAt`) VALUES
(1, 'p', 'd', 'k', 's', 'm', 2147483647, '1230456987', '2020-01-17', 'Indian', '0', 'k', 'k', 'k', '', 'Maharashtra', 'India', 'm', '2020-01-16', '2020-01-21', 'sd', 1, '2020-01-14 19:55:31', 0, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `ridedetails`
--

CREATE TABLE `ridedetails` (
  `id` int(11) NOT NULL,
  `vehicalId` int(11) NOT NULL,
  `startKm` float(11,0) NOT NULL,
  `endKm` float NOT NULL,
  `startKmPhoto` varchar(50) NOT NULL,
  `endKmPhoto` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy` int(11) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifiedBy` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ridedetails`
--

INSERT INTO `ridedetails` (`id`, `vehicalId`, `startKm`, `endKm`, `startKmPhoto`, `endKmPhoto`, `date`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 2, 123, 123, '', '', '2019-12-31', '2019-12-31 20:42:28', 0, '0000-00-00 00:00:00', 0),
(2, 2, 45, 45, '', '', '2020-01-01', '2020-01-01 16:56:14', 0, '0000-00-00 00:00:00', 0),
(3, 3, 456, 456, '', '', '2020-01-01', '2020-01-01 17:00:20', 0, '0000-00-00 00:00:00', 0),
(4, 2, 12, 12, '', '', '2020-01-06', '2020-01-06 18:18:51', 0, '0000-00-00 00:00:00', 0),
(5, 2, 100, 100, '', '', '2020-01-08', '2020-01-08 18:33:40', 0, '0000-00-00 00:00:00', 0),
(6, 2, 123, 123, '', '', '2020-01-09', '2020-01-08 18:37:10', 0, '0000-00-00 00:00:00', 0),
(7, 1, 123334, 1234560, 'vehicleReading/StartKm20_01_11_12_09_22 .PNG', 'vehicleReading/EndKm20_01_11_12_09_22 .PNG', '2020-01-11', '2020-01-10 18:39:22', 0, '0000-00-00 00:00:00', 0),
(8, 1, 4566, 234234, 'vehicleReading/StartKm200111121136.PNG', 'vehicleReading/EndKm200111121136.PNG', '2020-01-11', '2020-01-10 18:41:36', 0, '0000-00-00 00:00:00', 0),
(9, 1, 123234, 1324230, 'vehicleReading/StartKm200111011029.PNG', 'vehicleReading/EndKm200111011029.PNG', '2020-01-11', '2020-01-10 19:40:29', 0, '0000-00-00 00:00:00', 0),
(10, 1, 1245, 123, 'vehicleReading/StartKm200111013505.PNG', 'vehicleReading/EndKm200111013505.PNG', '2020-01-11', '2020-01-10 20:05:05', 0, '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `salary`
--

CREATE TABLE `salary` (
  `id` int(10) NOT NULL,
  `userTypeId` int(10) NOT NULL,
  `perDaySalary` int(10) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy` int(10) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifedBy` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `salary`
--

INSERT INTO `salary` (`id`, `userTypeId`, `perDaySalary`, `createdAt`, `createdBy`, `modifiedAt`, `modifedBy`) VALUES
(1, 1, 50, '2019-12-11 19:17:17', 1, '0000-00-00 00:00:00', 1),
(2, 2, 50, '2019-12-11 19:38:47', 1, '2019-12-10 18:30:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sites`
--

CREATE TABLE `sites` (
  `id` int(10) NOT NULL,
  `siteName` varchar(25) NOT NULL,
  `active` tinyint(1) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdBy` int(10) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifiedBy` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sites`
--

INSERT INTO `sites` (`id`, `siteName`, `active`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 'Hinjewadi', 0, '2019-12-26 17:19:53', 0, '0000-00-00 00:00:00', 0),
(2, 'Wakad', 0, '2019-12-26 17:19:53', 0, '0000-00-00 00:00:00', 0),
(3, 'Baner12', 0, '2019-12-26 17:19:53', 0, '0000-00-00 00:00:00', 0),
(4, 'qwe', 0, '2019-12-26 17:19:53', 0, '0000-00-00 00:00:00', 0),
(5, 'shivajinagar', 0, '2019-12-26 17:19:53', 0, '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `userName` varchar(20) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `email` varchar(40) DEFAULT NULL,
  `password` varchar(20) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `perDaySalary` int(10) NOT NULL,
  `perMonthSalary` int(10) NOT NULL,
  `paymentCycle` varchar(50) NOT NULL,
  `typeId` int(10) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdBy` varchar(50) NOT NULL,
  `modifiedAt` timestamp NULL DEFAULT NULL,
  `modifiedBy` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `userName`, `fullName`, `email`, `password`, `phone`, `perDaySalary`, `perMonthSalary`, `paymentCycle`, `typeId`, `isActive`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 'vedvrat', '', 'vedvrat.d@gmail.com', 'admin', 9096075571, 0, 0, '', 3, 0, '2019-12-25 07:15:39', 'admin', NULL, 0),
(3, 'userTypeId=2', '', '', '', 0, 0, 0, '', 0, 0, '2019-12-12 20:22:00', '', NULL, 0),
(4, 'PriyankaKantak', '', 'priyanka@gmail.com', 'priyanka', 7057043887, 0, 50, '', 1, 0, '2019-12-12 20:28:40', '', NULL, 0),
(5, 'priya', '', '', '', 7878457854, 100, 0, '', 2, 0, '2019-12-12 20:29:45', '', NULL, 0),
(6, 'priyanka', '', 'qwe@dfg.com', 'priyanka7000', 7896541230, 0, 7000, '', 1, 0, '2019-12-26 17:23:16', '', NULL, 0),
(7, 'qw', '', '', '', 123, 123, 0, '', 2, 0, '2019-12-16 17:42:46', '', NULL, 0),
(8, 'qw', '', '', '', 123, 123, 0, '', 2, 0, '2019-12-16 17:42:48', '', NULL, 0),
(9, 'w', '', 'priyanka@gmail.com', 'qwe', 789, 7898, 1234, '', 2, 0, '2019-12-16 17:45:46', '', NULL, 0),
(10, 'w', '', 'priyanka@gmail.com', 'qwe', 789654123, 0, 789, '', 1, 0, '2019-12-16 18:01:06', '', NULL, 0),
(11, 'poiuy', '', '', '', 7895121, 1232123, 0, '', 2, 0, '2019-12-26 17:25:01', '', NULL, 0),
(12, 'jhk', '', 'qwe@dfg.com', 'poi', 78984351, 0, 123, '', 1, 0, '2019-12-16 18:36:13', '', NULL, 0),
(13, 'sdf', '', 'priyanka@gmail.com', 'qwe', 7894, 0, 123, '', 1, 0, '2019-12-16 18:38:49', '', NULL, 0),
(14, 'cv', '', 'priyanka@gmail.com', '12', 78965, 0, 12, '', 1, 0, '2019-12-16 18:40:35', '', NULL, 0),
(15, 'bg', '', 'qwe@dfg.com', '123', 78984351, 0, 20000, '', 1, 1, '2019-12-19 16:50:05', '', NULL, 0),
(16, 'm', '', 'qwe@dfg.com', 'iu', 7895121, 0, 566, '', 1, 0, '2019-12-16 18:53:42', '', NULL, 0),
(17, 'wdf', '', 'qwe@dfg.com', '1', 1222, 0, 122, '', 1, 0, '2019-12-16 18:54:51', '', NULL, 0),
(18, 'f', '', '', '', 12325646, 456, 0, '', 2, 0, '2019-12-19 16:50:25', '', NULL, 0),
(19, 'ghjgh', '', 'priyanka@gmail.com', 'qwerty', 123, 0, 12222, '', 1, 0, '2019-12-19 17:48:35', '', NULL, 0),
(20, 'hjh', '', 'priyanka@gmail.com', '123', 7895121, 0, 70000, '', 1, 0, '2019-12-20 18:51:01', '', NULL, 0),
(21, 'wer', '', 'priyanka@gmail.com', '123', 78984351, 0, 789654, '', 1, 0, '2019-12-20 18:54:52', '', NULL, 0),
(22, 'sdfsdf', '', 'priyanka@gmail.com', '123', 78984351, 0, 70000, '', 1, 0, '2019-12-20 20:24:41', '', NULL, 0),
(23, 'fdgfj', '', 'priyanka@gmail.com', '12344', 7895121, 0, 789654, '', 1, 0, '2019-12-20 20:25:41', '', NULL, 0),
(24, 'qwerwrer', '', '', '', 7896541230, 7898, 0, '', 2, 0, '2019-12-20 20:28:01', '', NULL, 0),
(25, 'qwerty', '', '', '', 78984351, 15, 0, '', 2, 0, '2019-12-20 20:31:20', '', NULL, 0),
(26, 'qweasdfcgvh', '', 'priyanka@gmail.com', '12345', 7894, 0, 345, '15 days', 1, 0, '2019-12-20 20:32:04', '', NULL, 0),
(27, 'puio', '', 'priyanka@gmail.com', 'piuuy', 123, 0, 100, 'Monthly', 1, 0, '2019-12-26 17:06:01', '', NULL, 0),
(28, 'pkantak', 'priyanka Kantak', '', 'priyanka', 7896541230, 0, 0, '0', 4, 0, '2020-01-11 14:13:54', '', NULL, 0),
(29, 'prashant', 'Prashant Kantak', 'priyanka@gmail.com', 'prashant', 7896541230, 0, 70000, 'Monthly', 1, 0, '2020-01-11 14:33:52', '', NULL, 0),
(30, 'abcd', 'abcd', 'priyanka@gmail.com', 'abcd', 7896541230, 0, 70000, 'Monthly', 1, 0, '2020-01-11 14:36:19', '', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `usertype`
--

CREATE TABLE `usertype` (
  `id` int(10) NOT NULL,
  `type` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `vehical`
--

CREATE TABLE `vehical` (
  `id` int(11) NOT NULL,
  `vehicalName` varchar(25) NOT NULL,
  `number` varchar(10) NOT NULL,
  `active` tinyint(1) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdBy` int(25) NOT NULL,
  `modifiedAt` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifiedBy` int(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vehical`
--

INSERT INTO `vehical` (`id`, `vehicalName`, `number`, `active`, `createdAt`, `createdBy`, `modifiedAt`, `modifiedBy`) VALUES
(1, 'Swift', 'MH12-1234', 0, '2020-01-10 19:00:47', 0, '0000-00-00 00:00:00', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expensevoucher`
--
ALTER TABLE `expensevoucher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lcdetails`
--
ALTER TABLE `lcdetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ridedetails`
--
ALTER TABLE `ridedetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary`
--
ALTER TABLE `salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sites`
--
ALTER TABLE `sites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usertype`
--
ALTER TABLE `usertype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehical`
--
ALTER TABLE `vehical`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `expensevoucher`
--
ALTER TABLE `expensevoucher`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `lcdetails`
--
ALTER TABLE `lcdetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ridedetails`
--
ALTER TABLE `ridedetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `salary`
--
ALTER TABLE `salary`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sites`
--
ALTER TABLE `sites`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `usertype`
--
ALTER TABLE `usertype`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vehical`
--
ALTER TABLE `vehical`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
