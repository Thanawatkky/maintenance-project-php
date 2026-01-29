<?php
require 'db.php';

// Add solution_detail to repairs if not exists
$sql = "SHOW COLUMNS FROM `repairs` LIKE 'solution_detail'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) {
    $sql = "ALTER TABLE `repairs` ADD COLUMN `solution_detail` text DEFAULT NULL AFTER `technician_name`";
    if (mysqli_query($conn, $sql)) {
        echo "Column 'solution_detail' added to 'repairs' table.<br>";
    } else {
        echo "Error adding column: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Column 'solution_detail' already exists in 'repairs' table.<br>";
}

// Ensure repair_history table exists (redundant check)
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
    echo "Table 'repair_history' check passed.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
?>
