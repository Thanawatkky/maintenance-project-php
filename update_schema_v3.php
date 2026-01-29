<?php
require 'db.php';

// Add solution_detail column
$sql = "ALTER TABLE repairs ADD COLUMN solution_detail TEXT NULL AFTER problem_detail";

if (mysqli_query($conn, $sql)) {
    echo "Added 'solution_detail' column successfully.";
} else {
    echo "Error updating table: " . mysqli_error($conn);
}
?>
