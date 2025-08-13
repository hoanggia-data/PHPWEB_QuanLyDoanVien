<?php
// /quanlydoanvien/db_connect.php

// Thông tin cấu hình CSDL
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Mặc định của XAMPP
define('DB_PASSWORD', '1234');     // Mặc định của XAMPP
define('DB_NAME', 'quan_ly_doan'); // Tên CSDL bạn đã tạo

// Cố gắng kết nối đến CSDL MySQL
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Kiểm tra kết nối
if($conn->connect_error){
    die("LỖI: Không thể kết nối. " . $conn->connect_error);
}

// Thiết lập bộ ký tự thành utf8mb4 để hỗ trợ tiếng Việt
$conn->set_charset("utf8mb4");

?>