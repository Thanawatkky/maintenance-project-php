<?php
$conn = mysqli_connect("api-db", "root", "Local@1234", "maintenance_db");
mysqli_set_charset($conn, "utf8");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
?>