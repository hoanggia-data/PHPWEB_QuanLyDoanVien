<?php
// /quanlydoanvien/login.php (ĐÃ CẬP NHẬT)

session_start();

// Nếu đã đăng nhập, không cần ở lại trang login nữa
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    // Kiểm tra vai trò và chuyển hướng cho phù hợp
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'Admin') {
        header("location: admin/admin_dashboard.php");
    } else {
        header("location: user_dashboard.php");
    }
    exit;
}

require_once "db_connect.php";

$username = $password = "";
$username_err = $password_err = $login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty(trim($_POST["username"]))){
        $username_err = "Vui lòng nhập tên đăng nhập.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Vui lòng nhập mật khẩu.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    if(empty($username_err) && empty($password_err)){
        // ======================= BẮT ĐẦU THAY ĐỔI ==========================
        // Sửa câu lệnh SQL để JOIN các bảng và lấy TenVaiTro
        $sql = "SELECT 
                    nd.MaNguoiDung, 
                    nd.TenDangNhap, 
                    nd.MatKhauHash, 
                    nd.HoTen, 
                    vt.TenVaiTro 
                FROM NguoiDung AS nd
                LEFT JOIN NguoiDung_VaiTro AS nvt ON nd.MaNguoiDung = nvt.MaNguoiDung
                LEFT JOIN VaiTro AS vt ON nvt.MaVaiTro = vt.MaVaiTro
                WHERE nd.TenDangNhap = ?";
        // ======================= KẾT THÚC THAY ĐỔI ==========================
        
        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("s", $param_username);
            $param_username = $username;
            
            if($stmt->execute()){
                $stmt->store_result();
                
                if($stmt->num_rows == 1){                    
                    // ======================= BẮT ĐẦU THAY ĐỔI ==========================
                    // Thêm biến $role để nhận kết quả TenVaiTro
                    $stmt->bind_result($id, $username, $hashed_password, $hoten, $role);
                    // ======================= KẾT THÚC THAY ĐỔI ==========================

                    if($stmt->fetch()){
                        if(password_verify($password, $hashed_password)){
                            session_start();
                            
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["hoten"] = $hoten;
                            // ======================= BẮT ĐẦU THAY ĐỔI ==========================
                            // Lưu vai trò vào session
                            $_SESSION["role"] = $role; // Ví dụ: 'Admin', 'BiThuChiDoan', hoặc NULL
                            // ======================= KẾT THÚC THAY ĐỔI ==========================
                            
                            // ======================= BẮT ĐẦU THAY ĐỔI ==========================
                            // Chuyển hướng dựa trên vai trò
                            if($role == 'Admin'){
                                header("location: admin/admin_dashboard.php");
                            } else {
                                // Mặc định cho tất cả các vai trò khác (hoặc không có vai trò)
                                header("location: user_dashboard.php");
                            }
                            // ======================= KẾT THÚC THAY ĐỔI ==========================
                        } else{
                            $login_err = "Tên đăng nhập hoặc mật khẩu không đúng.";
                        }
                    }
                } else{
                    $login_err = "Tên đăng nhập hoặc mật khẩu không đúng.";
                }
            } else{
                echo "Đã có lỗi xảy ra. Vui lòng thử lại sau.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<!-- Phần HTML giữ nguyên như cũ -->
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Quản lý Đoàn viên</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <h2>Đăng nhập</h2>
        <p>Vui lòng điền thông tin để đăng nhập.</p>

        <?php 
        if(!empty($login_err)){
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                <span class="invalid-feedback"><?php echo $username_err; ?></span>
            </div>    
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Đăng nhập">
            </div>
        </form>
    </div>    
</body>
</html>