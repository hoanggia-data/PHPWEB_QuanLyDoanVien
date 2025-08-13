<?php
// /quanlydoanvien/register_user.php

require_once "db_connect.php";

// Thông tin người dùng bạn muốn tạo
$ten_dang_nhap = 'admin';
$mat_khau_chua_ma_hoa = 'admin123'; // Đặt mật khẩu tạm thời, nên đổi sau khi đăng nhập
$ho_ten = 'Quản Trị Viên';

// Mã hóa mật khẩu - RẤT QUAN TRỌNG
$mat_khau_hash = password_hash($mat_khau_chua_ma_hoa, PASSWORD_DEFAULT);

// Chuẩn bị câu lệnh SQL để tránh SQL Injection
$sql = "INSERT INTO NguoiDung (TenDangNhap, MatKhauHash, HoTen) VALUES (?, ?, ?)";

if($stmt = $conn->prepare($sql)){
    // Gán các biến vào câu lệnh đã chuẩn bị
    $stmt->bind_param("sss", $ten_dang_nhap, $mat_khau_hash, $ho_ten);
    
    // Thực thi câu lệnh
    if($stmt->execute()){
        echo "Tạo người dùng '" . $ten_dang_nhap . "' thành công! Mật khẩu là: " . $mat_khau_chua_ma_hoa;
    } else{
        echo "Lỗi: Không thể thực thi câu lệnh. " . $stmt->error;
    }
    
    // Đóng statement
    $stmt->close();
} else {
    echo "Lỗi: Không thể chuẩn bị câu lệnh. " . $conn->error;
}

// Đóng kết nối
$conn->close();
?>