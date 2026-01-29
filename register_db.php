<?php
session_start();
require 'db.php';

if (isset($_POST['reg_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $dept_id = mysqli_real_escape_string($conn, $_POST['department_id']);
    $password_1 = mysqli_real_escape_string($conn, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($conn, $_POST['password_2']);

    if (empty($username)) { header("Location: register.php?error=Username is required"); exit(); }
    if (empty($name)) { header("Location: register.php?error=Name is required"); exit(); }
    if (empty($dept_id)) { header("Location: register.php?error=Department is required"); exit(); }
    if ($password_1 != $password_2) { header("Location: register.php?error=The two passwords do not match"); exit(); }

    // Check existing username
    $user_check_query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($user['username'] === $username) {
            header("Location: register.php?error=Username already exists");
            exit();
        }
    }

    // Hash Password
    $password_hashed = password_hash($password_1, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, name, department_id, role) 
              VALUES('$username', '$password_hashed', '$name', '$dept_id', 'user')";
    mysqli_query($conn, $query);
    
    header('location: login.php');
}
?>