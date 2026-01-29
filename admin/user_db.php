<?php
session_start();
require '../db.php';

if (isset($_POST['save'])) {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $dept_id = isset($_POST['department_id']) && $_POST['department_id'] != '' ? $_POST['department_id'] : 'NULL';
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = $_POST['password']; // Plain text as per legacy

    if ($id != '') {
        // Update
        $sql = "UPDATE users SET username='$username', name='$name', department_id=$dept_id, role='$role'";
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password='$hashed'";
        }
        $sql .= " WHERE id='$id'";
    } else {
        // Insert
        // Check duplicate
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        if(mysqli_num_rows($check) > 0) {
            echo "<script>alert('Username นี้มีผู้ใช้แล้ว'); window.location='manage_users.php';</script>";
            exit();
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, name, department_id, role) VALUES ('$username', '$hashed', '$name', $dept_id, '$role')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_users.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    $sql = "DELETE FROM users WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_users.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
