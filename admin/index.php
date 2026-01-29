<?php
session_start();
require '../db.php';

// Authentication Check
// if (!isset($_SESSION['userid']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit(); }

// 1. Stats
$s_wait = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='pending'"))['c'];
$s_doing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='in_progress'"))['c'];
$s_done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='completed'"))['c'];

// 2. Fetch Repairs
// Join Users and Departments to get Reporter Name and Department Name
$sql = "SELECT r.*, u.name as reporter_name, d.name as department_name 
        FROM repairs r 
        LEFT JOIN users u ON r.reporter_id = u.id 
        LEFT JOIN departments d ON u.department_id = d.id
        ORDER BY FIELD(r.status, 'pending', 'in_progress', 'completed', 'cancelled'), r.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Link Global Style -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark">Dashboard</h3>
                <p class="text-muted small">ภาพรวมระบบแจ้งซ่อมและสถิติ</p>
            </div>
            <div class="d-none d-md-flex gap-2">
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill fw-normal">
                    <i class="fas fa-calendar me-2 text-primary"></i> <?php echo date('d M Y'); ?>
                </span>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small">รอการเข้าซ่อม</p>
                        <h2 class="fw-bold mb-0 text-warning"><?php echo $s_wait; ?></h2>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small">กำลังดำเนินการ</p>
                        <h2 class="fw-bold mb-0 text-primary"><?php echo $s_doing; ?></h2>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="fas fa-tools"></i></div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small">ซ่อมเสร็จสิ้น</p>
                        <h2 class="fw-bold mb-0 text-success"><?php echo $s_done; ?></h2>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="main-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">รายการแจ้งซ่อมล่าสุด</h5>
                        <button class="btn btn-sm btn-light rounded-pill px-3 text-muted" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-1"></i>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-responsive-stack align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>วันที่</th>
                                    <th>ผู้แจ้ง / แผนก</th>
                                    <th>อุปกรณ์</th>
                                    <th>สถานะ</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)) { 
                                    $st = $row['status'];
                                    $badge = 'st-pending'; $icon = 'fa-clock';
                                    $st_label = 'รอซ่อม';
                                    if($st=='pending') { $badge='st-pending'; $icon='fa-clock'; $st_label='รอซ่อม'; }
                                    if($st=='in_progress') { $badge='st-in_progress'; $icon='fa-spinner fa-spin'; $st_label='กำลังซ่อม'; }
                                    if($st=='completed') { $badge='st-completed'; $icon='fa-check'; $st_label='เสร็จสิ้น'; }
                                    if($st=='cancelled') { $badge='st-cancelled'; $icon='fa-times'; $st_label='ยกเลิก'; }
                                    
                                    $tech_name = isset($row['technician_name']) ? $row['technician_name'] : '-';
                                    $dept_name = isset($row['department_name']) ? $row['department_name'] : 'N/A';
                                ?>
                                <tr>
                                    <td data-label="วันที่">
                                        <div class="fw-bold text-dark"><?php echo date('d/m/y', strtotime($row['created_at'])); ?></div>
                                        <small class="text-muted"><?php echo date('H:i', strtotime($row['created_at'])); ?> น.</small>
                                    </td>
                                    <td data-label="ผู้แจ้ง">
                                        <div class="fw-bold text-truncate" style="max-width: 150px;"><?php echo $row['reporter_name'] ? $row['reporter_name'] : 'Guest'; ?></div>
                                        <small class="badge bg-light text-secondary border"><?php echo $dept_name; ?></small>
                                    </td>
                                    <td data-label="อุปกรณ์">
                                        <span class="text-primary fw-bold"><?php echo $row['device_name']; ?></span>
                                        <div class="text-muted small text-truncate" style="max-width: 150px;">
                                            <?php echo $row['problem_detail']; ?>
                                        </div>
                                    </td>
                                    <td data-label="สถานะ">
                                        <span class="status-badge <?php echo $badge; ?>">
                                            <i class="fas <?php echo $icon; ?>"></i> <?php echo $st_label; ?>
                                        </span>
                                    </td>
                                    <td data-label="จัดการ" class="text-center">
                                        <?php if($st == 'pending') { ?>
                                            <button class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" 
                                                    onclick="assignJob(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-tools"></i> รับงาน
                                            </button>
                                        <?php } elseif($st == 'in_progress') { ?>
                                            <button class="btn btn-sm btn-success rounded-pill px-3 shadow-sm"
                                               onclick="closeJob(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-check-circle me-1"></i> ปิดงาน
                                            </button>
                                        <?php } else { ?>
                                            <button class="btn btn-sm btn-light rounded-circle" disabled><i class="fas fa-check text-success"></i></button>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="stat-card d-block h-100">
                    <h5 class="fw-bold mb-4 text-center">สัดส่วนงานซ่อม</h5>
                    <div style="height: 250px; position: relative;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Assign -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">มอบหมายงานช่าง</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="status_db.php" method="GET">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="job_id">
                        <input type="hidden" name="st" value="in_progress">
                        <div class="mb-3">
                            <label class="form-label">ชื่อช่าง</label>
                            <input type="text" name="tech_name" class="form-control" required placeholder="ระบุชื่อช่าง...">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Close Job -->
    <div class="modal fade" id="closeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">ปิดงานซ่อม</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="status_db.php" method="GET">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="close_job_id">
                        <input type="hidden" name="st" value="completed">
                        <div class="mb-3">
                            <label class="form-label">รายละเอียดการซ่อม / วิธีแก้ปัญหา</label>
                            <textarea name="solution_detail" class="form-control" rows="3" required placeholder="ระบุสิ่งที่ได้ดำเนินการซ่อม..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-success">ยืนยันปิดงาน</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function assignJob(id) {
            document.getElementById('job_id').value = id;
            new bootstrap.Modal(document.getElementById('assignModal')).show();
        }
        function closeJob(id) {
            document.getElementById('close_job_id').value = id;
            new bootstrap.Modal(document.getElementById('closeModal')).show();
        }

        const ctx = document.getElementById('myChart');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['รอซ่อม', 'กำลังซ่อม', 'เสร็จสิ้น'],
                datasets: [{
                    data: [<?php echo $s_wait; ?>, <?php echo $s_doing; ?>, <?php echo $s_done; ?>],
                    backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%' }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>