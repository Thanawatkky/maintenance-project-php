<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    // Verify Password
    if (password_verify($password, $row['password'])) {
    $_SESSION['userid'] = $row['id'];
    $_SESSION['name'] = $row['name'];
    $_SESSION['role'] = $row['role'];

    if ($row['role'] == 'admin') {
        header("Location: admin/index.php"); // ถ้าเป็นช่าง ไปหน้า Admin
    } else {
        header("Location: index.php"); // ถ้าเป็นหัวหน้าแผนก ไปหน้าแจ้งซ่อม
    }
    } else {
        echo "<script>alert('รหัสผ่านผิด'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('ไม่พบผู้ใช้งาน'); window.location='login.php';</script>";
}
?>