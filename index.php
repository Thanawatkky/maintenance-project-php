<?php
session_start();
require 'db.php';

if (!isset($_SESSION['userid'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['userid'];

// Fetch User Info with Dept
$user_sql = "SELECT u.*, d.name as department_name 
             FROM users u 
             LEFT JOIN departments d ON u.department_id = d.id 
             WHERE u.id = '$user_id'";
$u_res = mysqli_query($conn, $user_sql);
$cur_user = mysqli_fetch_assoc($u_res);

// Stats (My Repairs)
$s_active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE reporter_id='$user_id' AND status IN ('pending','in_progress')"))['c'];
$s_done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE reporter_id='$user_id' AND status='completed'"))['c'];

// My Repairs List
// Use explicit columns to avoid mismatch
$cols_repairs = "id, reporter_id, device_name, device_id, problem_detail, status, technician_name, created_at, complete_date, '' as solution_detail";

$sql = "SELECT $cols_repairs FROM repairs WHERE reporter_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Link Global Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">Maintenance <span class="text-dark">User</span></a>
            <div class="d-flex gap-2">
                <a href="profile.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fas fa-user-circle me-1"></i> โปรไฟล์
                </a>
                <a href="logout.php" class="btn btn-light text-danger btn-sm rounded-pill px-3">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4 main-content-user" style="padding-bottom: 80px;">
        
        <div class="hero-card text-center text-md-start">
            <i class="fas fa-tools hero-pattern"></i>
            <div class="row align-items-center position-relative">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">สวัสดี, คุณ<?php echo $cur_user['name']; ?></h2>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-building me-1"></i> แผนก: <?php echo $cur_user['department_name'] ? $cur_user['department_name'] : '-'; ?>
                    </p>
                </div>
                <!-- Hide button on mobile, use FAB instead -->
                <div class="col-md-12 text-md-end mt-3 mt-md-0 d-none d-md-block">
                    <button class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#repairModal">
                        <i class="fas fa-plus-circle me-2"></i> แจ้งซ่อมใหม่
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-6 col-md-6">
                <div class="stat-card d-flex flex-column flex-md-row align-items-center text-center text-md-start h-100">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary me-md-3 mb-2 mb-md-0">
                        <i class="fas fa-hourglass-half fs-3"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 text-muted small">กำลังซ่อม</h5>
                        <h2 class="fw-bold mb-0"><?php echo $s_active; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="stat-card d-flex flex-column flex-md-row align-items-center text-center text-md-start h-100">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success me-md-3 mb-2 mb-md-0">
                        <i class="fas fa-check-double fs-3"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 text-muted small">เสร็จแล้ว</h5>
                        <h2 class="fw-bold mb-0"><?php echo $s_done; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white p-3 border-bottom-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-list me-2 text-primary"></i>ประวัติการแจ้งซ่อม</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle table-responsive-stack">
                    <thead class="table-light">
                        <tr>
                            <th>วันที่แจ้ง</th>
                            <th>อุปกรณ์</th>
                            <th>อาการ</th>
                            <th>สถานะ</th>
                            <th>วันที่เสร็จ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { 
                            $st = $row['status'];
                            $badge = 'st-pending'; $label = 'รอรับเรื่อง';
                            if($st=='in_progress') { $badge='st-in_progress'; $label='กำลังซ่อม'; }
                            if($st=='completed') { $badge='st-completed'; $label='เสร็จสิ้น'; }
                            if($st=='cancelled') { $badge='st-cancelled'; $label='ยกเลิก'; }
                        ?>
                        <tr>
                            <td data-label="วันที่แจ้ง" class="text-secondary small">
                                <?php echo date('d/m/y H:i', strtotime($row['created_at'])); ?>
                            </td>
                            <td data-label="อุปกรณ์" class="fw-bold text-primary"><?php echo $row['device_name']; ?></td>
                            <td data-label="อาการ/วิธีแก้" class="text-muted small">
                                <div><?php echo $row['problem_detail']; ?></div>
                                <?php if(!empty($row['solution_detail'])) { ?>
                                    <div class="mt-1 text-success bg-success bg-opacity-10 p-1 px-2 rounded d-inline-block">
                                        <i class="fas fa-hammer me-1"></i> <?php echo $row['solution_detail']; ?>
                                    </div>
                                <?php } ?>
                            </td>
                            <td data-label="สถานะ">
                                <span class="status-badge <?php echo $badge; ?>"><?php echo $label; ?></span>
                            </td>
                            <td data-label="วันที่เสร็จ" class="text-secondary small">
                                <?php echo $row['complete_date'] ? date('d/m/y H:i', strtotime($row['complete_date'])) : '-'; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if(mysqli_num_rows($result) == 0) { ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">ไม่พบข้อมูลการแจ้งซ่อม</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Floating Action Button for Mobile -->
    <div class="fab-container d-md-none">
        <button class="fab-btn shadow" data-bs-toggle="modal" data-bs-target="#repairModal">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Modal Repair -->
    <div class="modal fade" id="repairModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">แจ้งซ่อมพัสดุ/ครุภัณฑ์</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="save_repair.php" method="POST">
                    <div class="modal-body p-4">
                        <div class="alert alert-info small py-2 mb-3">
                            <i class="fas fa-info-circle me-1"></i> 
                            รายการซ่อมจะถูกระบุภายใต้แผนก <strong><?php echo $cur_user['department_name']; ?></strong> โดยอัตโนมัติ
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ชื่ออุปกรณ์/ครุภัณฑ์</label>
                            <input type="text" name="device_name" class="form-control" required placeholder="เช่น คอมพิวเตอร์, ปริ้นเตอร์...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">รหัสครุภัณฑ์ (ถ้ามี)</label>
                            <input type="text" name="device_id" class="form-control" placeholder="เช่น COM-001">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">รายละเอียดปัญหา</label>
                            <textarea name="problem_detail" class="form-control" rows="3" required placeholder="อาการเสีย..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">ยืนยันแจ้งซ่อม</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>