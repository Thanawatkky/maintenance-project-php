-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS maintenance_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE maintenance_db;

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `users`
-- ใช้สำหรับ login_db.php และ register_db.php
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `phone number` int(10) NOT NULL AUTO_INCREMENT,
  `department` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- เพิ่มข้อมูลจำลองสำหรับตาราง `users` (Admin และ User ทั่วไป)
-- Password ตั้งตามที่ register_db.php บันทึก (ไม่ได้เข้ารหัส Hash ตามโค้ดต้นฉบับ)
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `role`) VALUES
(1, 'admin', 'admin123', 'ผู้ดูแลระบบ', 'admin'),
(2, 'user01', '1234', 'สมชาย ใจดี', 'user');

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `repairs`
-- ใช้สำหรับเก็บข้อมูลแจ้งซ่อม (save_repair.php, admin/index.php)
--

CREATE TABLE `repairs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reporter_id` int(11) NOT NULL COMMENT 'เชื่อมโยงกับ users.id',
  `location` varchar(100) NOT NULL COMMENT 'แผนก/สถานที่',
  `device_name` varchar(100) NOT NULL,
  `device_id` varchar(50) DEFAULT NULL COMMENT 'รหัสครุภัณฑ์',
  `problem_detail` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'รอการเข้าซ่อม',
  `technician_name` varchar(100) DEFAULT NULL COMMENT 'ชื่อช่าง (admin/status_db.php)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `complete_date` datetime DEFAULT NULL COMMENT 'วันที่ซ่อมเสร็จ',
  PRIMARY KEY (`id`),
  KEY `reporter_id` (`reporter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- เพิ่มข้อมูลจำลองสำหรับตาราง `repairs`
--

INSERT INTO `repairs` (`id`, `reporter_id`, `location`, `device_name`, `device_id`, `problem_detail`, `status`, `technician_name`, `created_at`, `complete_date`) VALUES
(1, 2, 'แผนกไอที (IT)', 'คอมพิวเตอร์ PC', 'IT-001', 'เปิดไม่ติด จอฟ้า', 'รอการเข้าซ่อม', NULL, NOW(), NULL);

-- --------------------------------------------------------

--
-- สร้าง Foreign Key (Optional: เพื่อความสมบูรณ์ของข้อมูล)
--
ALTER TABLE `repairs`
  ADD CONSTRAINT `fk_repair_user` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;