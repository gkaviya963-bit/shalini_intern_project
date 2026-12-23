-- Smart Hostel Management System Database Schema
-- Phase 1 & 2 Focus: Users, Roles, Students, Rooms, Fees, Complaints

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('superadmin','warden','student','parent') NOT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping sample data for table `users`
-- password for all sample users is 'password123' (hashed using BCRYPT)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `status`) VALUES
('admin', 'admin@hostel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', 'active'),
('warden1', 'warden@hostel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'warden', 'active'),
('student1', 'student@hostel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active'),
('parent1', 'parent@hostel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active');

-- --------------------------------------------------------

-- Table structure for table `rooms`
CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `block` varchar(50) NOT NULL,
  `floor` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `occupancy` int(11) DEFAULT 0,
  `type` enum('AC','Non-AC') DEFAULT 'Non-AC',
  `price_per_month` decimal(10,2) NOT NULL,
  `status` enum('available','full','maintenance') DEFAULT 'available',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_identifier` (`block`,`room_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping sample data for table `rooms`
INSERT INTO `rooms` (`block`, `floor`, `room_number`, `capacity`, `occupancy`, `type`, `price_per_month`, `status`) VALUES
('A', 1, '101', 2, 1, 'AC', 5000.00, 'available'),
('A', 1, '102', 3, 0, 'Non-AC', 3000.00, 'available'),
('B', 1, '101', 2, 2, 'AC', 5000.00, 'full');

-- --------------------------------------------------------

-- Table structure for table `students`
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `registration_number` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `phone` varchar(20) NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `registration_number` (`registration_number`),
  KEY `user_id` (`user_id`),
  KEY `parent_id` (`parent_id`),
  KEY `room_id` (`room_id`),
  CONSTRAINT `fk_student_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_student_parent` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_student_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping sample data for table `students`
INSERT INTO `students` (`user_id`, `parent_id`, `room_id`, `registration_number`, `first_name`, `last_name`, `gender`, `dob`, `phone`) VALUES
(3, 4, 1, 'REG2023001', 'John', 'Doe', 'Male', '2000-01-15', '+1234567890');

COMMIT;
