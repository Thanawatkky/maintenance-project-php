<!-- Mobile Topbar -->
<div class="d-md-none bg-white shadow-sm p-3 d-flex justify-content-between align-items-center fixed-top" style="z-index: 1050;">
    <span class="fs-5 fw-bold text-primary"><i class="fas fa-tools me-2"></i>Maintenance Pro</span>
    <button class="btn btn-light shadow-sm text-primary" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
</div>

<!-- Spacer for Topbar -->
<div class="d-md-none" style="height: 70px;"></div>

<!-- Sidebar -->
<div class="d-flex flex-column flex-shrink-0 p-3 bg-white shadow vh-100 sidebar-menu" id="sidebar">
    <div class="d-flex align-items-center justify-content-between mb-3 mb-md-0 me-md-auto">
        <a href="index.php" class="d-flex align-items-center link-dark text-decoration-none">
            <i class="fas fa-tools fs-4 me-2 text-primary d-none d-md-block"></i>
            <span class="fs-4 fw-bold text-primary d-none d-md-block">Maintenance Pro</span>
            <span class="fs-5 fw-bold text-primary d-md-none">Menu</span>
        </a>
        <button class="btn btn-sm btn-light d-md-none" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto gap-2">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : 'link-dark'; ?>">
                <i class="fas fa-chart-pie me-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="manage_departments.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_departments.php' ? 'active' : 'link-dark'; ?>">
                <i class="fas fa-building me-2"></i>
                จัดการแผนก (Departments)
            </a>
        </li>
        <li>
            <a href="manage_users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : 'link-dark'; ?>">
                <i class="fas fa-users me-2"></i>
                จัดการผู้ใช้งาน (Users)
            </a>
        </li>
        <li>
            <a href="manage_repairs.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_repairs.php' ? 'active' : 'link-dark'; ?>">
                <i class="fas fa-clipboard-list me-2"></i>
                รายการแจ้งซ่อม (Repairs)
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle" id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                <i class="fas fa-user-cog"></i>
            </div>
            <strong class="text-truncate" style="max-width: 150px;">Admin</strong>
        </a>
        <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser2">
            <li><a class="dropdown-item" href="../index.php">ไปหน้าบ้าน (User View)</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">ออกจากระบบ</a></li>
        </ul>
    </div>
</div>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<style>
    /* Custom Sidebar Styles */
    .sidebar-menu {
        width: 280px; position: fixed; left: 0; top: 0; z-index: 1060;
        transition: transform 0.3s ease-in-out;
    }
    .sidebar-menu .nav-link {
        font-weight: 500; border-radius: 10px; transition: 0.2s;
    }
    .sidebar-menu .nav-link:hover:not(.active) {
        background-color: #f8f9fa; color: #0d6efd;
    }
    .sidebar-menu .nav-link.active {
        background-color: #0d6efd; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
        .sidebar-menu { transform: translateX(-100%); }
        .sidebar-menu.show { transform: translateX(0); }
        
        .sidebar-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1055;
            display: none; opacity: 0; transition: opacity 0.3s;
        }
        .sidebar-overlay.show { display: block; opacity: 1; }
    }
</style>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        const overlay = document.getElementById('sidebarOverlay');
        if (overlay.style.display === 'block') {
            overlay.style.opacity = '0';
            setTimeout(() => { overlay.style.display = 'none'; }, 300);
        } else {
            overlay.style.display = 'block';
            setTimeout(() => { overlay.style.opacity = '1'; }, 10);
        }
    }
</script>
