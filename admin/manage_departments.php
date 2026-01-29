<?php
session_start();
require '../db.php';

// Fetch Departments
$sql = "SELECT * FROM departments ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการแผนก | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">จัดการแผนก (Departments)</h3>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i> <span class="d-none d-md-inline">เพิ่มแผนกใหม่</span><span class="d-md-none">เพิ่ม</span>
            </button>
        </div>

        <div class="main-card">
            <div class="table-responsive">
                <table class="table table-hover table-responsive-stack align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th>ชื่อแผนก</th>
                            <th class="text-end" style="width: 20%;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td data-label="ID"><?php echo $row['id']; ?></td>
                            <td data-label="ชื่อแผนก" class="fw-bold"><?php echo $row['name']; ?></td>
                            <td data-label="จัดการ" class="text-end">
                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3" 
                                        onclick="editDept(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="department_db.php?del=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                   onclick="return confirm('ยืนยันการลบแผนกนี้? users ในแผนกนี้จะไม่มีสังกัด')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="deptModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">เพิ่มแผนก</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="department_db.php" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="dept_id">
                        <div class="mb-3">
                            <label class="form-label">ชื่อแผนก</label>
                            <input type="text" name="name" id="dept_name" class="form-control" required placeholder="เช่น ฝ่ายบุคคล, ฝ่ายขาย...">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="save" class="btn btn-primary rounded-pill px-4 shadow">บันทึกข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editDept(id, name) {
            document.getElementById('modalTitle').innerText = 'แก้ไขแผนก';
            document.getElementById('dept_id').value = id;
            document.getElementById('dept_name').value = name;
            new bootstrap.Modal(document.getElementById('deptModal')).show();
        }
        function resetForm() {
            document.getElementById('modalTitle').innerText = 'เพิ่มแผนก';
            document.getElementById('dept_id').value = '';
            document.getElementById('dept_name').value = '';
        }
    </script>
</body>
</html>
