<?php
// admin/templates/sidebar.php
?>
<!-- Sidebar-->
<div class="bg-dark border-right" id="sidebar-wrapper">
    <div class="sidebar-heading text-light text-center py-4 fs-4 fw-bold text-uppercase border-bottom">
        <i class="fas fa-user-graduate me-2"></i>QL Đoàn Viên
    </div>
    <div class="list-group list-group-flush my-3">
        <a href="index.php" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt me-2"></i>Bảng điều khiển
        </a>
        <a href="manage_doanvien.php" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'doanvien') ? 'active' : ''; ?>">
            <i class="fas fa-users me-2"></i>Quản lý Đoàn viên
        </a>
        <a href="#" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'tochuc') ? 'active' : ''; ?>">
            <i class="fas fa-sitemap me-2"></i>Quản lý Tổ chức
        </a>
        <a href="#" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'hoatdong') ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt me-2"></i>Quản lý Hoạt động
        </a>
        <a href="#" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'baocao') ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar me-2"></i>Báo cáo & Thống kê
        </a>
        <a href="manage_users.php" class="list-group-item list-group-item-action bg-dark text-light <?php echo ($currentPage == 'nguoidung') ? 'active' : ''; ?>">
            <i class="fas fa-user-cog me-2"></i>Quản lý Người dùng
        </a>
    </div>
</div>