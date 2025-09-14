-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 14, 2025 at 07:57 AM
-- Server version: 5.7.40
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `course` varchar(50) DEFAULT NULL,
  `grade` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `course`, `grade`) VALUES
(1, 'Dui', 'Desmond Chi Ye', 'desmonddui0526@gmail.com', 'Computer Sciences', '3.0'),
(2, 'test', '123', 'test123@gmail.com', 'Science', '4.5'),
(3, 'asd', 'qweqe', 'asdads@gmail.com', 'test', '8'),
(4, 'zxczc', 'asdasd', 'asdasd@gmail.com', 'Business', '3'),
(5, 'asdghe3t', '124qdac', 'asd@gmail.com', 'Data Structure', '3.4'),
(6, 'Tes', 'asdasd', 'Tes@gmail.com', 'Engineering', '4'),
(7, 'asdasd', 'ewqqweqwe', 'ewr@gmail.com', 'Test', '4');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Desmond', 'desmonddui0526@gmail.com', '$2y$10$Ka2/Zf68TL4Xx/1fEaIAruI8rtjjNtv7L5P0eLQPDKcehQqsJ1Q3a'),
(2, 'Test', 'test123@gmail.com', '$2y$10$ZzS2JyaTNJ43ZNdkzCAkz.eAJBM0mwCDJ..Jc4JfgAQHN9DrZUaK.');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
