<?php
session_start();
require '../db.php';

// Fetch Users with Dept Name
$sql = "SELECT u.*, d.name as dept_name 
        FROM users u 
        LEFT JOIN departments d ON u.department_id = d.id 
        ORDER BY u.role, u.id ASC";
$result = mysqli_query($conn, $sql);

// Fetch Departments for Dropdown
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_res = mysqli_query($conn, $dept_sql);
$departments = [];
while($d = mysqli_fetch_assoc($dept_res)) {
    $departments[] = $d;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการผู้ใช้งาน | Maintenance Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">จัดการผู้ใช้งาน (Users)</h3>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">
                <i class="fas fa-user-plus me-2"></i> <span class="d-none d-md-inline">เพิ่มผู้ใช้งาน</span><span class="d-md-none">เพิ่ม</span>
            </button>
        </div>

        <div class="main-card">
            <div class="table-responsive">
                <table class="table table-hover table-responsive-stack align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Username</th>
                            <th>ชื่อ - นามสกุล</th>
                            <th>แผนก</th>
                            <th>สถานะ</th>
                            <th class="text-end">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td data-label="Username">
                                <div class="fw-bold"><?php echo $row['username']; ?></div>
                                <small class="text-muted">ID: <?php echo $row['id']; ?></small>
                            </td>
                            <td data-label="ชื่อ-สกุล"><?php echo $row['name']; ?></td>
                            <td data-label="แผนก">
                                <?php if($row['dept_name']) { ?>
                                    <span class="badge bg-light text-dark border"><?php echo $row['dept_name']; ?></span>
                                <?php } else { ?>
                                    <span class="text-muted small">-</span>
                                <?php } ?>
                            </td>
                            <td data-label="สถานะ">
                                <?php if($row['role'] == 'admin') { ?>
                                    <span class="badge bg-danger rounded-pill">Admin</span>
                                <?php } else { ?>
                                    <span class="badge bg-success rounded-pill">User</span>
                                <?php } ?>
                            </td>
                            <td data-label="จัดการ" class="text-end">
                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3" 
                                        onclick='editUser(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if($row['username'] != 'admin') { ?>
                                <a href="user_db.php?del=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                   onclick="return confirm('ยืนยันลบผู้ใช้งานนี้?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">เพิ่มผู้ใช้งาน</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="user_db.php" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="user_id">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password <small class="text-muted">(เฉพาะตอนเพิ่ม/เปลี่ยน)</small></label>
                                <input type="password" name="password" id="password" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">ชื่อ - นามสกุล</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">แผนก</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">-- ระบุแผนก --</option>
                                    <?php foreach($departments as $dept) { ?>
                                        <option value="<?php echo $dept['id']; ?>">
                                            <?php echo $dept['name']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">สถานะ (Role)</label>
                                <select name="role" id="role" class="form-select">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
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
        function editUser(data) {
            document.getElementById('modalTitle').innerText = 'แก้ไขผู้ใช้งาน';
            document.getElementById('user_id').value = data.id;
            document.getElementById('username').value = data.username;
            document.getElementById('name').value = data.name;
            document.getElementById('department_id').value = data.department_id || ''; // Handle null
            document.getElementById('role').value = data.role;
            document.getElementById('password').value = ''; // Don't show password
            document.getElementById('password').placeholder = 'เว้นว่างถ้าไม่เปลี่ยน';
            new bootstrap.Modal(document.getElementById('userModal')).show();
        }
        function resetForm() {
            document.getElementById('modalTitle').innerText = 'เพิ่มผู้ใช้งาน';
            document.getElementById('user_id').value = '';
            document.getElementById('username').value = '';
            document.getElementById('name').value = '';
            document.getElementById('department_id').value = '';
            document.getElementById('role').value = 'user';
            document.getElementById('password').placeholder = 'กำหนดรหัสผ่าน';
        }
    </script>
</body>
</html>
