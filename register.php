<?php
require 'db.php';
// Fetch Departments
$dept_res = mysqli_query($conn, "SELECT * FROM departments ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก | Maintenance Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <!-- Cover Side -->
            <div class="auth-cover bg-success">
                <i class="fas fa-user-plus fa-4x mb-4 opacity-75"></i>
                <h2 class="fw-bold mb-3">Join Us!</h2>
                <p class="mb-0 opacity-75">สมัครสมาชิกเพื่อเริ่มต้นใช้งานระบบแจ้งซ่อม</p>
                <div class="mt-4 border border-white border-opacity-25 rounded-pill px-4 py-2 small">
                    <i class="fas fa-check-circle me-2"></i> สะดวก รวดเร็ว
                </div>
            </div>

            <!-- Form Side -->
            <div class="auth-form">
                <div class="mb-4 text-center text-md-start">
                    <h3 class="fw-bold text-dark">ลงทะเบียนใหม่</h3>
                    <p class="text-muted">กรอกข้อมูลเพื่อสร้างบัญชีผู้ใช้</p>
                </div>

                <form action="register_db.php" method="post">
                    <?php if(isset($_GET['error'])) { ?>
                        <div class="alert alert-danger rounded-4 py-2 mb-4 d-flex align-items-center small">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                        </div>
                    <?php } ?>

                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control rounded-pill px-4" id="floatingName" placeholder="สมชาย ใจดี" required>
                        <label for="floatingName" class="px-4">ชื่อ-นามสกุล</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control rounded-pill px-4" id="floatingUser" placeholder="username" required>
                        <label for="floatingUser" class="px-4">Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select name="department_id" class="form-select rounded-pill px-4" id="floatingDept" required>
                            <option value="">-- เลือกแผนก --</option>
                            <?php while($row = mysqli_fetch_assoc($dept_res)) { ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                            <?php } ?>
                        </select>
                        <label for="floatingDept" class="px-4">ประจำแผนก</label>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="password" name="password_1" class="form-control rounded-pill px-4" id="pass1" placeholder="รหัสผ่าน" required>
                                <label for="pass1" class="px-4">รหัสผ่าน</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="password" name="password_2" class="form-control rounded-pill px-4" id="pass2" placeholder="ยืนยัน" required>
                                <label for="pass2" class="px-4">ยืนยัน</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="reg_user" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow-sm mb-3">
                        ลงทะเบียน <i class="fas fa-check-circle ms-2"></i>
                    </button>
                    
                    <div class="text-center text-muted small">
                        มีบัญชีอยู่แล้ว? 
                        <a href="login.php" class="text-success fw-bold text-decoration-none">เข้าสู่ระบบ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>