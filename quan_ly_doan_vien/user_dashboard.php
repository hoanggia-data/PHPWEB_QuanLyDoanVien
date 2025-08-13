<?php
// /quanlydoanvien/user_dashboard.php

session_start();
 
// Bảo vệ trang: Chỉ cần kiểm tra đã đăng nhập là được
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Người Dùng</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{ text-align: center; }
        .user-panel { background-color: #17a2b8; color: white; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="user-panel">
        <h1>TRANG DÀNH CHO ĐOÀN VIÊN</h1>
    </div>
    <h2 class="my-5">Chào mừng, <b><?php echo htmlspecialchars($_SESSION["hoten"]); ?></b>.</h2>
    <p>
        Vai trò của bạn là: <b><?php echo !empty($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Người dùng'; ?></b>
    </p>
    <p>
        Chức năng của bạn:
        <ul>
            <li>Xem thông tin cá nhân</li>
            <li>Đăng ký hoạt động</li>
            <li>Xem lịch sử tham gia</li>
        </ul>
    </p>
    <p>
        <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
    </p>
</body>
</html>