<?php
// /quanlydoanvien/admin/index.php

session_start();
 
// Bảo vệ trang
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION['role'] !== 'Admin'){
    header("location: ../login.php");
    exit;
}

// Lấy dữ liệu từ CSDL
require_once "../db_connect.php";
$total_users = $conn->query("SELECT COUNT(*) as total FROM NguoiDung")->fetch_assoc()['total'];
$total_doanvien = $conn->query("SELECT COUNT(*) as total FROM DoanVien")->fetch_assoc()['total'];
$total_hoatdong = $conn->query("SELECT COUNT(*) as total FROM HoatDong")->fetch_assoc()['total'];
$conn->close();

// Thiết lập các biến cho template
$pageTitle = "Bảng điều khiển";
$currentPage = "dashboard";

// Bắt đầu "in" ra trang web
include 'templates/header.php';
include 'templates/sidebar.php';
?>

<!-- Bắt đầu nội dung trang -->
<div id="page-content-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-align-left text-secondary fs-4 me-3" id="menu-toggle"></i>
            <h2 class="fs-2 m-0">Bảng điều khiển</h2>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle second-text fw-bold" href="#" id="navbarDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($_SESSION["hoten"]); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">Thông tin cá nhân</a></li>
                        <li><a class="dropdown-item" href="#">Cài đặt</a></li>
                        <li><a class="dropdown-item" href="../logout.php">Đăng xuất</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <div class="col-md-4">
                <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
                    <div>
                        <h3 class="fs-2"><?php echo $total_doanvien; ?></h3>
                        <p class="fs-5">Đoàn viên</p>
                    </div>
                    <i class="fas fa-users fs-1 text-primary border rounded-full bg-light p-3"></i>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
                    <div>
                        <h3 class="fs-2"><?php echo $total_hoatdong; ?></h3>
                        <p class="fs-5">Hoạt động</p>
                    </div>
                    <i class="fas fa-flag fs-1 text-success border rounded-full bg-light p-3"></i>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
                    <div>
                        <h3 class="fs-2"><?php echo $total_users; ?></h3>
                        <p class="fs-5">Tài khoản</p>
                    </div>
                    <i class="fas fa-user-shield fs-1 text-warning border rounded-full bg-light p-3"></i>
                </div>
            </div>
        </div>

        <div class="row my-5">
            <h3 class="fs-4 mb-3">Các hoạt động gần đây</h3>
            <div class="col">
                <div class="table-responsive">
                    <table class="table bg-white rounded shadow-sm  table-hover">
                        <thead>
                            <tr>
                                <th scope="col" width="50">#</th>
                                <th scope="col">Tên hoạt động</th>
                                <th scope="col">Ngày bắt đầu</th>
                                <th scope="col">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dữ liệu mẫu, bạn sẽ lặp qua dữ liệu thật từ CSDL ở đây -->
                            <tr>
                                <th scope="row">1</th>
                                <td>Chiến dịch Mùa Hè Xanh 2024</td>
                                <td>01-06-2024</td>
                                <td><span class="badge bg-warning">Sắp diễn ra</span></td>
                            </tr>
                            <tr>
                                <th scope="row">2</th>
                                <td>Hiến máu nhân đạo "Giọt hồng tri ân"</td>
                                <td>27-04-2024</td>
                                <td><span class="badge bg-success">Đã hoàn thành</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Kết thúc nội dung trang -->

<?php
include 'templates/footer.php';
?>