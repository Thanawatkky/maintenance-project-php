<?php
require 'db.php';

// Password to hash
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$user_pass = password_hash("1234", PASSWORD_DEFAULT);

// Clear old users (Optional, or just Insert/Update)
// mysqli_query($conn, "TRUNCATE TABLE users");

// Insert Admin
$sql_admin = "INSERT INTO users (id, username, password, name, department_id, role) 
              VALUES (1, 'admin', '$admin_pass', 'System Administrator', 1, 'admin')
              ON DUPLICATE KEY UPDATE password='$admin_pass'";
mysqli_query($conn, $sql_admin);

// Insert User
$sql_user = "INSERT INTO users (id, username, password, name, department_id, role) 
             VALUES (2, 'user01', '$user_pass', 'Somchai Jaidee', 2, 'user')
             ON DUPLICATE KEY UPDATE password='$user_pass'";
mysqli_query($conn, $sql_user);

echo "Database seeded with hashed passwords success!";
?>
