<?php
// /quanlydoanvien/dashboard.php

// Khởi động session
session_start();
 
// Kiểm tra xem người dùng đã đăng nhập chưa, nếu chưa thì chuyển hướng về trang đăng nhập
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Quản lý Đoàn viên</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{ text-align: center; }
    </style>
</head>
<body>
    <h1 class="my-5">Chào mừng, <b><?php echo htmlspecialchars($_SESSION["hoten"]); ?></b>.</h1>
    <p>
        Đây là trang quản lý của bạn.
    </p>
    <p>
        <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
    </p>
</body>
</html>