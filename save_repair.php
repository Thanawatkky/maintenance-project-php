<?php
session_start();
require 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reporter_id = $_SESSION['userid'];
    $device_name = mysqli_real_escape_string($conn, $_POST['device_name']);
    $device_id = mysqli_real_escape_string($conn, $_POST['device_id']);
    $problem = mysqli_real_escape_string($conn, $_POST['problem_detail']);

    $sql = "INSERT INTO repairs (reporter_id, device_name, device_id, problem_detail, status) 
            VALUES ('$reporter_id', '$device_name', '$device_id', '$problem', 'pending')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>