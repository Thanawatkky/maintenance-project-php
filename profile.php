<?php
session_start();
require 'db.php';

if (!isset($_SESSION['userid'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['userid'];
$msg = "";
$error = "";

// Handle Update
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $sql = "UPDATE users SET name='$name'";
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password='$hashed'";
    }
    $sql .= " WHERE id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        $msg = "บันทึกข้อมูลสำเร็จ";
    } else {
        $error = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }
}

// Fetch User
$sql = "SELECT u.*, d.name as department_name 
        FROM users u 
        LEFT JOIN departments d ON u.department_id = d.id 
        WHERE u.id = '$user_id'";
$user = mysqli_fetch_assoc(mysqli_query($conn, $sql));
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลส่วนตัว | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-chevron-left me-2"></i> กลับหน้าหลัก
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card-custom p-4 p-md-5">
                    
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-user-circle fs-1 text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-1"><?php echo $user['name']; ?></h4>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill mt-2">
                            <i class="fas fa-building me-1"></i> <?php echo $user['department_name'] ? $user['department_name'] : '-'; ?>
                        </span>
                    </div>

                    <?php if($msg) { ?>
                        <div class="alert alert-success text-center rounded-pill py-2 small mb-4">
                            <i class="fas fa-check-circle me-1"></i> <?php echo $msg; ?>
                        </div>
                    <?php } ?>
                    <?php if($error) { ?>
                        <div class="alert alert-danger text-center rounded-pill py-2 small mb-4">
                            <i class="fas fa-exclamation-circle me-1"></i> <?php echo $error; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-pill px-4 bg-light" value="<?php echo $user['username']; ?>" disabled readonly>
                            <label class="px-4">Username</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control rounded-pill px-4" id="fname" value="<?php echo $user['name']; ?>" required>
                            <label for="fname" class="px-4">ชื่อ - นามสกุล</label>
                        </div>

                        <div class="form-floating mb-4">
                            <input type="password" name="password" class="form-control rounded-pill px-4" id="fpass" placeholder="เปลี่ยนรหัสผ่าน...">
                            <label for="fpass" class="px-4">รหัสผ่านใหม่ (เว้นว่างถ้าไม่เปลี่ยน)</label>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i> บันทึกการเปลี่ยนแปลง
                        </button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</body>
</html>
