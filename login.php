<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ | Maintenance Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <!-- Cover Side -->
            <div class="auth-cover">
                <i class="fas fa-tools fa-4x mb-4 opacity-75"></i>
                <h2 class="fw-bold mb-3">Maintenance Pro</h2>
                <p class="mb-0 opacity-75">ระบบแจ้งซ่อมออนไลน์ที่ทันสมัยและใช้งานง่าย</p>
                <div class="mt-4 border border-white border-opacity-25 rounded-pill px-4 py-2 small">
                    <i class="fas fa-shield-alt me-2"></i> ปลอดภัยระดับ Enterprise
                </div>
            </div>

            <!-- Form Side -->
            <div class="auth-form">
                <div class="mb-5 text-center text-md-start">
                    <h3 class="fw-bold text-dark">ยินดีต้อนรับ</h3>
                    <p class="text-muted">กรุณาเข้าสู่ระบบเพื่อดำเนินการต่อ</p>
                </div>

                <form action="login_db.php" method="post">
                    
                    <?php if(isset($_GET['error'])) { ?>
                        <div class="alert alert-danger rounded-4 py-2 mb-4 d-flex align-items-center small">
                            <i class="fas fa-exclamation-circle me-2"></i> ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง
                        </div>
                    <?php } ?>

                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control rounded-pill px-4" id="floatingInput" placeholder="name@example.com" required>
                        <label for="floatingInput" class="px-4">ชื่อผู้ใช้งาน (Username)</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="password" name="password" class="form-control rounded-pill px-4" id="floatingPassword" placeholder="Password" required>
                        <label for="floatingPassword" class="px-4">รหัสผ่าน (Password)</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm mb-3">
                        เข้าสู่ระบบ <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    
                    <div class="text-center text-muted small">
                        ยังไม่มีบัญชีใช่หรือไม่? 
                        <a href="register.php" class="text-primary fw-bold text-decoration-none">สมัครสมาชิก</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>