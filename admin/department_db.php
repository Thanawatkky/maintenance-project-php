<?php
session_start();
require '../db.php';

if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $id = isset($_POST['id']) ? $_POST['id'] : '';

    if ($id != '') {
        // Update
        $sql = "UPDATE departments SET name = '$name' WHERE id = '$id'";
    } else {
        // Insert
        $sql = "INSERT INTO departments (name) VALUES ('$name')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_departments.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    $sql = "DELETE FROM departments WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_departments.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
