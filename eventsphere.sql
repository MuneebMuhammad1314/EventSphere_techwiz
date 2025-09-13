-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 11:49 AM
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
-- Database: `eventsphere`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `enrollment_no` varchar(50) DEFAULT NULL,
  `attended` tinyint(1) DEFAULT 0,
  `marked_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `event_id`, `student_id`, `name`, `email`, `enrollment_no`, `attended`, `marked_on`) VALUES
(8, 4, 2, 'Ausaf Abbas', 'ausaf@gmail.com', '12333', 1, '2025-09-10 12:35:26'),
(10, 4, 2, 'Numan', 'numan@gmail.com', '3444', 0, '2025-09-11 18:17:48'),
(11, 4, 2, 'Numan', 'numan@gmail.com', '3444', 1, '2025-09-11 18:17:48'),
(12, 4, 2, 'MUNEEB', 'muneebmeo14@gmail.com', '1579840', 1, '2025-09-12 18:39:47'),
(13, 4, 2, 'Hasnain', 'hasnain@gmail.com', '145678', 1, '2025-09-12 18:39:51'),
(14, 4, 2, 'Ausaf Abbas', 'ausaf@gmail.com', '1579870', 0, '2025-09-13 01:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `certificate_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `certificate_url` varchar(255) NOT NULL,
  `issued_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`certificate_id`, `event_id`, `student_id`, `certificate_url`, `issued_on`) VALUES
(3, 12, 2, 'uploads/certificates/1757593878_3.png', '2025-09-11 17:31:18'),
(4, 10, 2, 'uploads/certificates/1757596944_5.png', '2025-09-11 18:22:24'),
(5, 12, 2, 'uploads/certificates/1757596987_1.png', '2025-09-11 18:23:07'),
(6, 12, 15, 'uploads/certificates/1757748897_4.png', '2025-09-13 12:34:57');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `user_id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 2, 'muneeb', 'muneeb@gmail.com', 'Hello', 'hello', '2025-09-12 13:18:35');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `time` time NOT NULL,
  `venue` varchar(100) DEFAULT NULL,
  `total_seats` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `organizer_id` int(11) DEFAULT NULL,
  `status` enum('approved','expired','booked','pending','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `title`, `description`, `category`, `date`, `end_date`, `end_time`, `time`, `venue`, `total_seats`, `image`, `organizer_id`, `status`, `created_at`) VALUES
(4, 'Workshop', 'Workshop ha', 'workshop', '2025-09-12', NULL, NULL, '17:00:00', 'Lab3', 0, '1757486506_featured-1-1024x534.png', 1, 'booked', '2025-09-10 11:41:46'),
(6, 'PT Sports', 'PT sports child exercise', 'Sports', '2024-09-13', NULL, NULL, '15:10:00', 'Sports Room', 13, '1757582101_1.png', 1, 'pending', '2025-09-11 14:15:01'),
(7, 'College Camping', 'People to learn how to study.', 'Camping', '2025-09-15', NULL, NULL, '12:30:00', 'College Ground', 15, '1757582249_2.png', 1, 'expired', '2025-09-11 14:17:29'),
(8, 'College Event', 'Annual Events', 'Seminar', '2025-09-17', NULL, NULL, '13:03:00', 'ceminar hall', 4, '1757582391_3.png', 1, 'booked', '2025-09-11 14:19:51'),
(9, 'Fun Events', 'Fun for students', 'Fun', '2025-09-20', NULL, NULL, '09:00:00', 'College Ground', 5, '1757582497_4.png', 1, 'approved', '2025-09-11 14:21:37'),
(10, 'Copmuter tech', 'Teaching Computer', 'Study', '2025-09-22', NULL, NULL, '11:00:00', 'Copmputer Labs', 5, '1757582588_5.png', 1, 'approved', '2025-09-11 14:23:08'),
(11, 'Seminar', 'Annoucment Something', 'Seminar', '2025-09-25', NULL, NULL, '12:00:00', 'Seminar hall', 13, '1757582765_6.png', 1, 'approved', '2025-09-11 14:26:05'),
(12, 'Music', 'Tech to Musics', 'Music', '2025-09-27', NULL, NULL, '13:20:00', 'Musics Room', 10, '1757582957_7.png', 1, 'approved', '2025-09-11 14:29:17'),
(13, 'Result Annoucment', 'Graduation Annoucment', 'Seminar', '2025-09-29', NULL, NULL, '09:00:00', 'Seminar hall', 20, '1757583107_8.png', 1, 'approved', '2025-09-11 14:31:47');

-- --------------------------------------------------------

--
-- Table structure for table `event_seating`
--

CREATE TABLE `event_seating` (
  `event_id` int(11) NOT NULL,
  `venue_id` int(11) DEFAULT NULL,
  `total_seats` int(11) NOT NULL,
  `seats_booked` int(11) DEFAULT 0,
  `seats_available` int(11) GENERATED ALWAYS AS (`total_seats` - `seats_booked`) STORED,
  `waitlist_enabled` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_seating`
--

INSERT INTO `event_seating` (`event_id`, `venue_id`, `total_seats`, `seats_booked`, `waitlist_enabled`) VALUES
(4, NULL, 5, 5, 1),
(6, NULL, 13, 0, 1),
(7, NULL, 15, 0, 1),
(8, NULL, 4, 0, 1),
(9, NULL, 5, 0, 1),
(10, NULL, 5, 0, 1),
(11, NULL, 13, 0, 1),
(12, NULL, 10, 0, 1),
(13, NULL, 20, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_waitlist`
--

CREATE TABLE `event_waitlist` (
  `waitlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `waitlist_time` datetime DEFAULT current_timestamp(),
  `status` enum('waiting','confirmed','cancelled') DEFAULT 'waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_waitlist`
--

INSERT INTO `event_waitlist` (`waitlist_id`, `user_id`, `event_id`, `waitlist_time`, `status`) VALUES
(3, 2, 4, '2025-09-12 18:40:38', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comments` text DEFAULT NULL,
  `submitted_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `event_id`, `student_id`, `rating`, `comments`, `submitted_on`) VALUES
(3, 8, 2, 2, 'ggod', '2025-09-12 16:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `media_gallery`
--

CREATE TABLE `media_gallery` (
  `media_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `file_type` enum('image','video') NOT NULL,
  `file_url` varchar(255) NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media_gallery`
--

INSERT INTO `media_gallery` (`media_id`, `event_id`, `file_type`, `file_url`, `caption`, `uploaded_by`, `uploaded_on`) VALUES
(2, 12, 'image', '68c298414ec77.png', 'Music Class', 4, '2025-09-11 14:37:05'),
(3, 13, 'image', '68c2985a11853.png', 'Result Annoucment', 4, '2025-09-11 14:37:30'),
(4, 11, 'image', '68c2988bf41ed.png', 'Some thing Annoucment', 4, '2025-09-11 14:38:20'),
(5, 8, 'video', '68c29bcdb341f.mp4', 'Graduation', 4, '2025-09-11 14:52:13'),
(6, 12, 'video', '68c29c4e9125b.mp4', 'Graduation', 4, '2025-09-11 14:54:22'),
(7, 13, 'image', '68c29c66b962c.png', 'Result Annoucment', 4, '2025-09-11 14:54:46'),
(8, 9, 'video', '68c29cc28f3a7.mp4', 'Fun Enjoyment', 4, '2025-09-11 14:56:18'),
(9, 9, 'image', '68c29dac0900b.png', 'Fun Enjoyment', 4, '2025-09-11 15:00:12'),
(10, 13, 'video', '68c2cdc91c4ac.mp4', 'reult', NULL, '2025-09-11 18:25:29'),
(11, 13, 'video', '68c43926c216e.mp4', 'Setting up the auditorium ', 4, '2025-09-12 20:15:50'),
(12, 12, 'image', '68c43996824aa.png', 'Practice for coding and data handling ', 4, '2025-09-12 20:17:42'),
(13, 12, 'image', '68c439da839b1.png', 'Olympic/Athletic Events', 4, '2025-09-12 20:18:50'),
(14, 12, 'image', '68c43a2ecc206.png', 'Dance Competition Events ', 4, '2025-09-12 20:20:14'),
(16, 12, 'image', '68c51e7682652.png', 'events', 4, '2025-09-13 12:34:14');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `registration_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `enrollment_no` varchar(50) DEFAULT NULL,
  `registered_on` datetime DEFAULT current_timestamp(),
  `status` enum('confirmed','cancelled','waitlist') DEFAULT 'confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`registration_id`, `event_id`, `student_id`, `name`, `email`, `enrollment_no`, `registered_on`, `status`) VALUES
(8, 4, 2, 'Ausaf Abbas', 'ausaf@gmail.com', '12333', '2025-09-10 12:33:00', 'confirmed'),
(11, 4, 2, 'MUNEEB', 'muneebmeo14@gmail.com', '1579840', '2025-09-11 17:33:02', 'confirmed'),
(13, 10, 2, 'nasir ahmed', 'nasir@gmail.com', '1233333', '2025-09-11 18:12:48', ''),
(14, 4, 2, 'Numan', 'numan@gmail.com', '3444', '2025-09-11 18:17:25', 'confirmed'),
(16, 4, 2, 'Hasnain', 'hasnain@gmail.com', '145678', '2025-09-12 18:38:10', 'confirmed'),
(17, 4, 2, 'Numan Ali', 'numan@gmail.com', '234788', '2025-09-12 18:38:54', ''),
(18, 4, 2, 'farooq', 'farooq@gmail.com', '45673', '2025-09-12 18:39:35', ''),
(23, 9, 15, 'Hasnain', 'muneebarshad1314@gmail.com', '1579840', '2025-09-13 12:27:05', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','organizer','admin') NOT NULL DEFAULT 'student',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'muneebmeo14@gmail.com', '$2y$10$M/uHznT5TieY/75LkpaCPejgezIObq67zzAxE/0mpvZN6DKCYAAgq', 'organizer', '2025-09-09 16:48:31'),
(2, 'ausaf@gmail.com', '$2y$10$9A/mLjzq04wMTkJhYzaD7ua/xc2Ym6MIA8MLvUZcaWtlUNZGwYRa.', 'student', '2025-09-09 17:45:58'),
(3, 'admin@example.com', '$2y$10$e0NRrJfB8QxN8j6Gv5khuuE1yGz3lE0b9g7q4r9oJNv0g3V0fQfXy', 'admin', '2025-09-10 18:18:37'),
(4, 'admin@gmail.com', '$2y$10$jITxoKYtiWmEex.8DcAmTu8traDRPSETpOn2SxUkRsqTSdFaWQ8TC', 'admin', '2025-09-10 19:01:55'),
(5, 'wali@gmail.com', '$2y$10$lWZNgxTdQ5q3Jt71aV.YkuYJC.8YzE6cC98JnqW/h8rRNqqLwlFzu', 'student', '2025-09-13 00:28:34'),
(6, 'numan@gmail.com', '$2y$10$cLFIqTKVgtcwIczuILzZz.KbeZZjBB2I/s/XUDCHoyflN1y5WJPUi', 'student', '2025-09-13 00:46:25'),
(15, 'muneebarshad1314@gmail.com', '$2y$10$Jvz9CG57VxRCn9LUGss8vucexi4AnKa9tq0IGOr8fZifce7vraOEq', 'student', '2025-09-13 12:25:04'),
(16, 'nasir@gmail.com', '$2y$10$F5RLyk6GG8X2o/nXoF2Ar.ZmjDJ0cW8rJguj5Wd9aeY06ZaLg8gKW', 'organizer', '2025-09-13 12:28:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `detail_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `enrollment_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`detail_id`, `user_id`, `full_name`, `profile_pic`, `mobile`, `department`, `enrollment_no`) VALUES
(1, 1, 'Muneeb Muhammad', '1757684147_user-4.png', '03135958178', 'Medicals', '1579840'),
(2, 2, 'Ausaf Abbas', '1757480893_embroidered-velvet-jodhpuri-jacket-in-black-v1-mxx1043.webp', '7874984874', 'Copmuter engineer', '1579870'),
(3, 4, 'Administrator', NULL, '03135958178', 'Head', '1579841'),
(4, 5, 'wali', NULL, '7874984874', 'Copmuter engineer', '134556'),
(5, 6, 'Numan Ali', NULL, '03157373628', 'Medicals', '2334455'),
(14, 15, 'muneeb arshad', '1757748458_InShot_20240617_010345284.jpg', '03135958178', 'HR', '1579840'),
(15, 16, 'Nasir', '1757748555_certificate cards.png', '03492347490', 'computer engineering', '1233334');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`certificate_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `organizer_id` (`organizer_id`);

--
-- Indexes for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD PRIMARY KEY (`waitlist_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `certificate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  MODIFY `waitlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media_gallery`
--
ALTER TABLE `media_gallery`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD CONSTRAINT `event_seating_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD CONSTRAINT `event_waitlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_waitlist_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD CONSTRAINT `media_gallery_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_gallery_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
