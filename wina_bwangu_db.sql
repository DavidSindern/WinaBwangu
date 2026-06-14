-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 08:46 AM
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
-- Database: `wina_bwangu_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `booths`
--

CREATE TABLE `booths` (
  `BoothID` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Location` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booths`
--

INSERT INTO `booths` (`BoothID`, `Location`) VALUES
('Wina1', 'Lusaka CPD'),
('Wina2', 'Libala'),
('Wina3', 'Kabwata'),
('Wina4', 'Mandevu'),
('Wina5', 'Woodlands'),
('Wina6', 'Matero East');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `Service Name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'ID linked to the mobile service ',
  `Monthly Limit` int(11) NOT NULL,
  `Revenue per Kwacha` decimal(5,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`Service Name`, `Monthly Limit`, `Revenue per Kwacha`) VALUES
('Airtel Money', 350000, 0.050),
('FNB', 80000, 0.040),
('MTN Money', 160000, 0.060),
('Zamtel Money', 70000, 0.045),
('Zanaco', 80000, 0.035);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `Transaction ID` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Booth ID` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Transaction Amount` decimal(10,2) NOT NULL,
  `Service Name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`Transaction ID`, `Booth ID`, `Transaction Amount`, `Service Name`) VALUES
('WB0000001', 'Wina1', 964.00, 'Airtel Money'),
('WB0000002', 'Wina1', 220.00, 'MTN Money'),
('WB0000003', 'Wina2', 582.00, 'MTN Money'),
('WB0000004', 'Wina3', 349.00, 'Zamtel Money'),
('WB0000005', 'Wina4', 328.00, 'Airtel Money'),
('WB0000006', 'Wina3', 192.00, 'MTN Money'),
('WB0000007', 'Wina3', 1519.00, 'Zanaco'),
('WB0000008', 'Wina4', 1113.00, 'Zamtel Money'),
('WB0000009', 'Wina1', 1999.00, 'FNB'),
('WB0000010', 'Wina3', 3810.00, 'Airtel Money'),
('WB0000011', 'Wina6', 3270.00, 'Zamtel Money'),
('WB0000012', 'Wina3', 1092.00, 'Zanaco'),
('WB0000013', 'Wina2', 1056.00, 'Airtel Money'),
('WB0000014', 'Wina3', 509.00, 'Airtel Money'),
('WB0000015', 'Wina5', 34.00, 'FNB'),
('WB0000016', 'Wina2', 1658.00, 'MTN Money'),
('WB0000017', 'Wina5', 2167.00, 'Zamtel Money'),
('WB0000018', 'Wina3', 2594.00, 'Airtel Money'),
('WB0000019', 'Wina4', 3656.00, 'Airtel Money'),
('WB0000020', 'Wina3', 4030.00, 'Airtel Money'),
('WB0000021', 'Wina3', 989.00, 'Zanaco'),
('WB0000022', 'Wina3', 4081.00, 'Airtel Money'),
('WB0000023', 'Wina4', 925.00, 'Airtel Money'),
('WB0000024', 'Wina2', 2312.00, 'MTN Money'),
('WB0000025', 'Wina3', 3280.00, 'Zanaco'),
('WB0000026', 'Wina4', 90.00, 'Airtel Money'),
('WB0000027', 'Wina5', 2556.00, 'FNB'),
('WB0000028', 'Wina3', 673.00, 'Zanaco'),
('WB0000029', 'Wina4', 4185.00, 'MTN Money'),
('WB0000030', 'Wina1', 412.00, 'Zanaco'),
('WB0000031', 'Wina1', 310.00, 'MTN Money'),
('WB0000032', 'Wina2', 4248.00, 'MTN Money'),
('WB0000033', 'Wina3', 4105.00, 'Airtel Money'),
('WB0000034', 'Wina4', 1147.00, 'Airtel Money'),
('WB0000035', 'Wina3', 1815.00, 'Zamtel Money'),
('WB0000036', 'Wina3', 1653.00, 'Zanaco'),
('WB0000037', 'Wina4', 1045.00, 'Airtel Money'),
('WB0000038', 'Wina1', 4364.00, 'FNB'),
('WB0000039', 'Wina3', 2822.00, 'MTN Money'),
('WB0000040', 'Wina6', 2046.00, 'Airtel Money'),
('WB0000041', 'Wina3', 1985.00, 'Zamtel Money'),
('WB0000042', 'Wina2', 3023.00, 'MTN Money'),
('WB0000043', 'Wina3', 3728.00, 'Airtel Money'),
('WB0000044', 'Wina5', 58.00, 'MTN Money'),
('WB0000045', 'Wina2', 2744.00, 'Airtel Money'),
('WB0000046', 'Wina5', 1654.00, 'FNB'),
('WB0000047', 'Wina3', 1331.00, 'Airtel Money'),
('WB0000048', 'Wina4', 801.00, 'Airtel Money'),
('WB0000049', 'Wina3', 967.00, 'MTN Money'),
('WB0000050', 'Wina3', 1988.00, 'MTN Money');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booths`
--
ALTER TABLE `booths`
  ADD PRIMARY KEY (`BoothID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`Service Name`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`Transaction ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
