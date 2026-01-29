<?php
session_start();
require '../db.php';

// รับค่า Filter Status
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// สร้าง Query หลัก ดึงเฉพาะตาราง repairs
// หมายเหตุ: ตรง r.solution_detail ต้องมั่นใจว่าในตาราง repairs มีคอลัมน์นี้แล้ว
// ถ้ายังไม่มี ให้แก้เป็น '' as solution_detail ไปก่อนครับ
$sql = "SELECT 
            r.id, 
            r.reporter_id, 
            r.device_name, 
            r.device_id, 
            r.problem_detail, 
            r.status, 
            r.technician_name, 
            r.created_at, 
            r.complete_date, 
            r.solution_detail,
            u.name as reporter_name, 
            d.name as department_name 
        FROM repairs r 
        LEFT JOIN users u ON r.reporter_id = u.id 
        LEFT JOIN departments d ON u.department_id = d.id";

// ตรวจสอบเงื่อนไข Filter
if ($status_filter != 'all') {
    // ถ้ามีการเลือกสถานะ ให้เพิ่ม WHERE เข้าไป
    $sql .= " WHERE r.status = '$status_filter'";
}

// เรียงลำดับล่าสุดขึ้นก่อน
$sql .= " ORDER BY r.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการแจ้งซ่อมทั้งหมด | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <h3 class="fw-bold text-dark m-0">รายการแจ้งซ่อมทั้งหมด</h3>
            
            <div class="btn-group shadow-sm rounded-pill overflow-auto" style="max-width: 100%;">
                <a href="manage_repairs.php?status=all" class="btn btn-outline-primary <?php echo $status_filter=='all'?'active':''; ?> text-nowrap">ทั้งหมด</a>
                <a href="manage_repairs.php?status=pending" class="btn btn-outline-warning <?php echo $status_filter=='pending'?'active':''; ?> text-nowrap">รอซ่อม</a>
                <a href="manage_repairs.php?status=in_progress" class="btn btn-outline-info <?php echo $status_filter=='in_progress'?'active':''; ?> text-nowrap">กำลังซ่อม</a>
                <a href="manage_repairs.php?status=completed" class="btn btn-outline-success <?php echo $status_filter=='completed'?'active':''; ?> text-nowrap">เสร็จสิ้น</a>
            </div>
        </div>

        <div class="main-card h-100 container">
            <!-- <div class="table-responsive"> -->
                <table class="table table-hover table-responsive-stack align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>วันที่แจ้ง</th>
                            <th>ผู้แจ้ง</th>
                            <th>อุปกรณ์</th>
                            <th>รายละเอียด</th>
                            <th>ช่างผู้รับผิดชอบ</th>
                            <th>สถานะ</th>
                            <th class="text-end">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { 
                            $st = $row['status'];
                            $badge = 'st-'.$st;
                            $st_label = $st;
                            if($st=='pending') $st_label='รอซ่อม';
                            if($st=='in_progress') $st_label='กำลังซ่อม';
                            if($st=='completed') $st_label='เสร็จสิ้น';
                            if($st=='cancelled') $st_label='ยกเลิก';
                        ?>
                        <tr>
                            <td data-label="วันที่แจ้ง">
                                <div class="fw-bold"><?php echo date('d/m/y', strtotime($row['created_at'])); ?></div>
                                <small class="text-muted"><?php echo date('H:i', strtotime($row['created_at'])); ?></small>
                            </td>
                            <td data-label="ผู้แจ้ง">
                                <div><?php echo $row['reporter_name']?$row['reporter_name']:'-'; ?></div>
                                <span class="badge bg-light text-secondary border"><?php echo $row['department_name']?$row['department_name']:'-'; ?></span>
                            </td>
                            <td data-label="อุปกรณ์" class="fw-bold text-primary"><?php echo $row['device_name']; ?></td>
                            <td data-label="รายละเอียด">
                                <div class="text-truncate" style="max-width: 200px;" title="<?php echo $row['problem_detail']; ?>">
                                    <?php echo $row['problem_detail']; ?>
                                </div>
                            </td>
                   
                            <td data-label="ช่าง"><?php echo $row['technician_name'] ? $row['technician_name'] : '-'; ?></td>
                            <td data-label="สถานะ"><span class="status-badge <?php echo $badge; ?>"><?php echo $st_label; ?></span></td>
                            <td data-label="จัดการ" class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><h6 class="dropdown-header">อัปเดตสถานะ</h6></li>
                                        <?php if($st == 'pending') { ?>
                                            <li><a class="dropdown-item" href="#" onclick="assignJob(<?php echo $row['id']; ?>)">รับงาน (กำลังซ่อม)</a></li>
                                        <?php } ?>
                                        <?php if($st == 'in_progress') { ?>
                                            <li><a class="dropdown-item text-success" href="#" onclick="closeJob(<?php echo $row['id']; ?>)">ปิดงาน (เสร็จสิ้น)</a></li>
                                        <?php } ?>
                                        <?php if(!empty($row['solution_detail'])) { ?>
                                            <li><a class="dropdown-item text-info" href="#" onclick="alert('วิธีแก้ปัญหา: <?php echo htmlspecialchars(str_replace(array("\r", "\n"), ' ', $row['solution_detail'])); ?>')">ดูวิธีแก้ปัญหา</a></li>
                                        <?php } ?>
                                        <li><a class="dropdown-item text-secondary <?php echo ($st=='completed' || $st=='cancelled') ?'disabled':''; ?>" href="status_db.php?id=<?php echo $row['id']; ?>&st=cancelled&ref=manage"  onclick="return confirm('ยกเลิกรายการนี้?')">ยกเลิกรายการ</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if(mysqli_num_rows($result) == 0) { ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">ไม่พบข้อมูล</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            <!-- </div> -->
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
                        <input type="hidden" name="ref" value="manage">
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

    <!-- Modal Close -->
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
                        <input type="hidden" name="ref" value="manage">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function assignJob(id) {
            document.getElementById('job_id').value = id;
            new bootstrap.Modal(document.getElementById('assignModal')).show();
        }
        function closeJob(id) {
            document.getElementById('close_job_id').value = id;
            new bootstrap.Modal(document.getElementById('closeModal')).show();
        }
    </script>
</body>
</html>
