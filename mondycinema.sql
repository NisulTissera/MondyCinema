-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 08:11 PM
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
-- Database: `mondycinema`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Main Admin', 'admin@mondycinema.com', '$2y$10$pi7mr.PfG1GcdKEkC1hUnO1jUjbTgts1dWNjP6udSWyFKypGsIB/a', '2025-09-11 10:30:54');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `customer_id`, `movie_id`, `status`, `created_at`) VALUES
(1, 1, 7, 'approved', '2025-09-11 11:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Nisul Chanila Tissera', 'nisultissera@gmail.com', 'I need to book four tickets for F1 movie', '2025-09-11 11:45:42');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `password`, `phone`, `created_at`) VALUES
(1, 'Nisul', 'nisultissera@gmail.com', '$2y$10$gNBikUoYZPVq8ClR2XYwd.D6MN5tt9bTHSnsbwn/1hU784tW8bY8K', '0761647635', '2025-09-11 11:43:30');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `duration` int(11) NOT NULL,
  `showtime` datetime NOT NULL,
  `poster` varchar(200) DEFAULT 'placeholder.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `genre`, `duration`, `showtime`, `poster`, `created_at`) VALUES
(3, 'Bad Guys 2', 'Family/Comedy', 120, '2025-09-11 17:00:00', '1757587464_badguys.jpg', '2025-09-11 10:44:24'),
(4, 'Superman', 'Action/sci-fi', 120, '2025-09-11 20:00:00', '1757589812_superman.jpg', '2025-09-11 11:23:32'),
(5, 'How To Train Your Dragon ', 'Fantasy/Adventure', 125, '2025-09-12 17:00:00', '1757589891_how to train.webp', '2025-09-11 11:24:51'),
(6, 'The Bad Guys 2', 'Family/Comedy', 100, '2025-09-12 19:30:00', '1757589962_badguys.jpg', '2025-09-11 11:26:02'),
(7, 'F1 ', 'Sports/Action', 155, '2025-09-13 09:00:00', '1757590141_MV5BZTYwYjJhNzYtY2ZiZS00ZmYxLWJkZjctYjRlNGIxYjI3ZTU0XkEyXkFqcGc@._V1_.jpg', '2025-09-11 11:28:25'),
(8, 'Mission: Impossible - The Final Reckoning', 'Action/Thriller', 180, '2025-09-13 17:00:00', '1757590257_MI.jpeg', '2025-09-11 11:30:57'),
(9, 'Jurassic World Rebirth ', 'Action/sci-fi', 130, '2025-09-13 20:00:00', '1757590346_jurassic.jpg', '2025-09-11 11:32:26'),
(10, 'A Minecraft Movie', 'Adventure/Comedy', 100, '2025-09-14 09:00:00', '1757590413_minecraft.jpg', '2025-09-11 11:33:33'),
(11, 'Lilo and Stitch', 'Comedy/Sci-fi', 110, '2025-09-14 13:00:00', '1757590498_Lilo_&_Stitch_2025_Theatrical_Poster.jpg', '2025-09-11 11:34:58'),
(12, 'The Fantastic Four: First Step', 'Action/sci-fi', 120, '2025-09-14 17:00:00', '1757590565_au_movies_marvel_fantasticfourfirststeps_official_poste_daf083fc.jpeg', '2025-09-11 11:36:05'),
(13, 'Captain America: Brave New World', 'Action/sci-fi', 120, '2025-09-14 20:00:00', '1757590623_Captain_America_Brave_New_World_poster.jpg', '2025-09-11 11:37:03'),
(15, 'Thunderbolts*', 'Action/sci-fi', 120, '2025-09-15 19:00:00', '1757590970_thunderbolts.jpg', '2025-09-11 11:42:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
