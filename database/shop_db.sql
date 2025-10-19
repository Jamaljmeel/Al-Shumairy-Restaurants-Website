-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 11, 2024 at 07:59 AM
-- Server version: 5.1.53
-- PHP Version: 5.3.4

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'Gamal', '774583030');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` longblob NOT NULL,
  `quantity` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `name`, `price`, `image`, `quantity`) VALUES
(5, 2, 'Ø³Ù†Ø¯ÙˆØªØ´ Ø²Ù†Ø¬Ø±', '10$', 0x696d616765732f41d8b8d88cd8b8c2a02e6a7067, 1),
(6, 2, 'ÙƒØ±Ø³Ø¨ÙŠ', '10$', 0x696d616765732f41d9a0d9a92e6a7067, 1),
(7, 3, 'ahmed', '10$', 0x696d616765732f41d9a0d9a82e6a7067, 1),
(8, 3, 'ÙƒØ¨Ø§Ø¨ Ù„Ø­Ù…', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a32e6a7067, 1),
(9, 2, 'ÙƒØ¨Ø§Ø¨ Ù„Ø­Ù…', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a32e6a7067, 2),
(10, 2, 'Ø§Ø³Ø¨Ø§ÙŠØ³ÙŠ Ù…Ø§ÙƒØ³', ' 2$', 0x696d616765732f41d9a0d9a32e6a7067, 1),
(11, 2, 'ahmed', '10$', 0x696d616765732f41d9a0d9a82e6a7067, 1),
(12, 4, 'ÙƒØ±Ø³Ø¨ÙŠ', '10$', 0x696d616765732f41d9a0d9a92e6a7067, 4),
(14, 10, 'Ø³Ù†Ø¯ÙˆØªØ´ Ø²Ù†Ø¬Ø±', '10$', 0x696d616765732f41d8b8d88cd8b8c2a02e6a7067, 4),
(15, 12, 'Ø§Ø³Ø¨Ø§ÙŠØ³ÙŠ Ù…Ø§ÙƒØ³', '2500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a32e6a7067, 1),
(16, 12, 'Ù†ÙØ± ÙÙ‡ÙŠØªØ§', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a82e6a7067, 2),
(17, 12, 'ÙƒØ¨Ø§Ø¨ Ù„Ø­Ù…', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a32e6a7067, 2),
(18, 13, 'Ø§Ø³Ø¨Ø§ÙŠØ³ÙŠ Ù…Ø§ÙƒØ³', '2500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a32e6a7067, 1),
(19, 13, 'Ø³Ù†Ø¯ÙˆØªØ´ Ø²Ù†Ø¬Ø±', '1500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a02e6a7067, 1),
(20, 14, 'ÙƒØ¨Ø§Ø¨ Ù„Ø­Ù…', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a32e6a7067, 2);

-- --------------------------------------------------------

--
-- Table structure for table `conte`
--

CREATE TABLE IF NOT EXISTS `conte` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `phon` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `message` varchar(2250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `conte`
--

INSERT INTO `conte` (`id`, `name`, `email`, `phon`, `message`) VALUES
(1, 'shkeeb', 'sfag@ahjd.com', '9858', 'dghjs');

-- --------------------------------------------------------

--
-- Table structure for table `prod`
--

CREATE TABLE IF NOT EXISTS `prod` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `price` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `image` longblob NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=27 ;

--
-- Dumping data for table `prod`
--

INSERT INTO `prod` (`id`, `name`, `price`, `image`) VALUES
(22, 'Ø³Ù†Ø¯ÙˆØªØ´ ÙƒØ±Ø³Ø¨ÙŠ', '1500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a92e6a7067),
(21, 'Ø³Ù†Ø¯ÙˆØªØ´ Ø²Ù†Ø¬Ø±', '1500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a02e6a7067),
(20, 'Ø¨Ø±Ø¬Ø±', '10$', 0x696d616765732fd8aad986d8b2d98ad984202834292e6a7067),
(23, 'Ø¨ÙŠØªØ²Ø§', '4000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a12e6a7067),
(24, 'ÙƒØ¨Ø§Ø¨ Ù„Ø­Ù…', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a1d9a32e6a7067),
(25, 'Ù†ÙØ± ÙÙ‡ÙŠØªØ§', '3000 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a82e6a7067),
(26, 'Ø§Ø³Ø¨Ø§ÙŠØ³ÙŠ Ù…Ø§ÙƒØ³', '2500 Ø±ÙŠØ§Ù„', 0x696d616765732f41d9a0d9a32e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=15 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(11, 'moha', 'amed@gemil.com', 'd79c8788088c2193f0244d8f1f36d2db'),
(12, 'f', 'ahmed@gemil.com', '202cb962ac59075b964b07152d234b70'),
(13, 'shkeeb', 'sha@gmil.com', '4a7d1ed414474e4033ac29ccb8653d9b'),
(14, 'gamal', 'gamal@gimel.com', 'd79c8788088c2193f0244d8f1f36d2db');
