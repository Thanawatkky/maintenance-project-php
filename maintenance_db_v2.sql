-- Database: maintenance_db
-- Version: 2.0 (Normalized Departments)

CREATE DATABASE IF NOT EXISTS maintenance_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE maintenance_db;

-- --------------------------------------------------------

-- Table: departments
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Departments
INSERT INTO `departments` (`id`, `name`) VALUES
(1, 'IT Support'),
(2, 'Human Resources (HR)'),
(3, 'Accounting'),
(4, 'Sales'),
(5, 'General Administration');

-- --------------------------------------------------------

-- Table: users
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL, -- Plain text as per original (not secure but following legacy style)
  `name` varchar(100) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_user_department` (`department_id`),
  CONSTRAINT `fk_user_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Users
-- Passwords will be handled by seed_users.php to ensure proper hashing.
-- Run seed_users.php after importing this database.

-- --------------------------------------------------------

-- Table: repairs
CREATE TABLE `repairs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reporter_id` int(11) NOT NULL COMMENT 'User who reported',
  `device_name` varchar(100) NOT NULL,
  `device_id` varchar(50) DEFAULT NULL,
  `problem_detail` text NOT NULL,
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `technician_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `complete_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reporter_id` (`reporter_id`),
  CONSTRAINT `fk_repair_user` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Data
INSERT INTO `repairs` (`reporter_id`, `device_name`, `device_id`, `problem_detail`, `status`, `created_at`) VALUES
(2, 'Printer Epson', 'PRN-001', 'Paper Jam', 'pending', NOW()),
(2, 'Monitor Dell', 'MON-023', 'No signal', 'completed', NOW() - INTERVAL 1 DAY);

-- --------------------------------------------------------

-- Table: repair_history
CREATE TABLE `repair_history` (
  `id` int(11) NOT NULL, -- Not Auto Increment, preserves original ID
  `reporter_id` int(11) NOT NULL,
  `device_name` varchar(100) NOT NULL,
  `device_id` varchar(50) DEFAULT NULL,
  `problem_detail` text NOT NULL,
  `status` enum('completed','cancelled') NOT NULL,
  `technician_name` varchar(100) DEFAULT NULL,
  `solution_detail` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `complete_date` datetime DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `reporter_id` (`reporter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add solution_detail to repairs if missing (for reference)
-- ALTER TABLE `repairs` ADD COLUMN `solution_detail` text DEFAULT NULL AFTER `technician_name`;
