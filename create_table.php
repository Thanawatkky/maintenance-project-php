<?php
require 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS `repair_history` (
  `id` int(11) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($conn, $sql)) {
    echo "Table 'repair_history' created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
?>
