<?php
session_start();
require '../db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Delete
    $sql = "DELETE FROM repairs WHERE id = '$id'";
    mysqli_query($conn, $sql);
    
    $sql2 = "DELETE FROM repair_history WHERE id = '$id'";
    mysqli_query($conn, $sql2);
    
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_repairs.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: manage_repairs.php");
}
?>
