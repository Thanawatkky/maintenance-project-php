<?php
session_start();
require '../db.php';

// นับจำนวนสถานะต่างๆ
$s_wait = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='รอการเข้าซ่อม'"))['c'];
$s_doing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='กำลังซ่อม'"))['c'];
$s_done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM repairs WHERE status='ซ่อมเสร็จ'"))['c'];

// 5 อันดับอุปกรณ์ที่เสียบ่อย
$top_device = mysqli_query($conn, "SELECT device_name, COUNT(*) as c FROM repairs GROUP BY device_name ORDER BY c DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานสรุปผล | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../css/style.css">
    <style> body { background: #f3f4f6; } </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark px-4 mb-4">
        <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-chevron-left me-2"></i> กลับหน้าจัดการ</a>
    </nav>

    <div class="container">
        <h3 class="fw-bold mb-4">รายงานสรุปงานซ่อม</h3>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="dashboard-card p-4 border-start border-4 border-warning">
                    <h5 class="text-muted">รอซ่อม</h5>
                    <h2 class="fw-bold text-warning"><?php echo $s_wait; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card p-4 border-start border-4 border-primary">
                    <h5 class="text-muted">กำลังซ่อม</h5>
                    <h2 class="fw-bold text-primary"><?php echo $s_doing; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card p-4 border-start border-4 border-success">
                    <h5 class="text-muted">ซ่อมเสร็จสิ้น</h5>
                    <h2 class="fw-bold text-success"><?php echo $s_done; ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="dashboard-card p-4 h-100">
                    <h5 class="fw-bold mb-3">สัดส่วนสถานะงาน</h5>
                    <canvas id="statusChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dashboard-card p-4 h-100">
                    <h5 class="fw-bold mb-3">อุปกรณ์ที่แจ้งซ่อมบ่อย (Top 5)</h5>
                    <table class="table table-sm">
                        <thead class="table-light"><tr><th>ชื่ออุปกรณ์</th><th class="text-end">จำนวนครั้ง</th></tr></thead>
                        <tbody>
                            <?php while($r = mysqli_fetch_assoc($top_device)) { ?>
                            <tr>
                                <td><?php echo $r['device_name']; ?></td>
                                <td class="text-end fw-bold"><?php echo $r['c']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['รอซ่อม', 'กำลังซ่อม', 'เสร็จสิ้น'],
                datasets: [{
                    data: [<?php echo $s_wait; ?>, <?php echo $s_doing; ?>, <?php echo $s_done; ?>],
                    backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
                    borderWidth: 0
                }]
            }
        });
    </script>

</body>
</html>