<?php
// /quanlydoanvien/admin/manage_doanvien.php

session_start();

// 1. BẢO VỆ TRANG
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION['role'] !== 'Admin') {
    header("location: ../login.php");
    exit;
}

// 2. KẾT NỐI CSDL
require_once "../db_connect.php";

// 3. LOGIC XỬ LÝ
// Cấu hình phân trang
$records_per_page = 10; // Số đoàn viên trên mỗi trang
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Xử lý tìm kiếm
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql_search_condition = '';
$params = [];
$param_types = '';

if (!empty($search_term)) {
    $sql_search_condition = " WHERE dv.HoTen LIKE ? OR dv.SoDienThoai LIKE ? OR tc.TenToChuc LIKE ?";
    $like_search_term = "%{$search_term}%";
    $params = [$like_search_term, $like_search_term, $like_search_term];
    $param_types = 'sss';
}

// Lấy tổng số bản ghi (cho phân trang)
$total_records_sql = "SELECT COUNT(*) FROM DoanVien dv LEFT JOIN ToChucDoan tc ON dv.MaChiDoan = tc.MaToChuc" . $sql_search_condition;
$stmt_total = $conn->prepare($total_records_sql);
if (!empty($params)) {
    $stmt_total->bind_param($param_types, ...$params);
}
$stmt_total->execute();
$total_records = $stmt_total->get_result()->fetch_row()[0];
$total_pages = ceil($total_records / $records_per_page);
$stmt_total->close();


// Truy vấn chính để lấy danh sách đoàn viên
$sql = "SELECT dv.MaDoanVien, dv.HoTen, dv.NgaySinh, dv.SoDienThoai, dv.TrangThaiDoanVien, tc.TenToChuc 
        FROM DoanVien AS dv
        LEFT JOIN ToChucDoan AS tc ON dv.MaChiDoan = tc.MaToChuc" 
        . $sql_search_condition . 
        " ORDER BY dv.MaDoanVien DESC
        LIMIT ?, ?";

$params[] = $offset;
$param_types .= 'i';
$params[] = $records_per_page;
$param_types .= 'i';

$stmt = $conn->prepare($sql);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$doanvien_list = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

// 4. THIẾT LẬP BIẾN CHO TEMPLATE
$pageTitle = "Quản lý Đoàn viên";
$currentPage = "doanvien"; // Để highlight mục sidebar

// 5. HIỂN THỊ GIAO DIỆN
include 'templates/header.php';
include 'templates/sidebar.php';
?>

<!-- Bắt đầu nội dung trang -->
<div id="page-content-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-align-left text-secondary fs-4 me-3" id="menu-toggle" data-bs-toggle="tooltip" data-bs-placement="right" title="Ẩn/Hiện Menu"></i>
            <h2 class="fs-2 m-0">Quản lý Đoàn viên</h2>
        </div>
        <!-- (Phần user dropdown có thể giữ nguyên hoặc bỏ đi tùy ý) -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle second-text fw-bold" href="#" id="navbarDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($_SESSION["hoten"]); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">Thông tin cá nhân</a></li>
                        <li><a class="dropdown-item" href="../logout.php">Đăng xuất</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Danh sách Đoàn viên</h5>
                        <a href="add_doanvien.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Thêm mới</a>
                    </div>
                    <div class="card-body">
                        <!-- Form tìm kiếm -->
                        <form action="manage_doanvien.php" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Nhập họ tên, SĐT hoặc chi đoàn..." name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search me-2"></i>Tìm kiếm</button>
                                <?php if (!empty($search_term)): ?>
                                    <a href="manage_doanvien.php" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <!-- Bảng dữ liệu -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Họ Tên</th>
                                        <th scope="col">Ngày Sinh</th>
                                        <th scope="col">SĐT</th>
                                        <th scope="col">Chi đoàn</th>
                                        <th scope="col">Trạng thái</th>
                                        <th scope="col" style="width: 120px;">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($doanvien_list) > 0): ?>
                                        <?php $stt = $offset + 1; ?>
                                        <?php foreach ($doanvien_list as $dv): ?>
                                            <tr>
                                                <th scope="row"><?php echo $stt++; ?></th>
                                                <td><?php echo htmlspecialchars($dv['HoTen']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($dv['NgaySinh'])); ?></td>
                                                <td><?php echo htmlspecialchars($dv['SoDienThoai']); ?></td>
                                                <td><?php echo htmlspecialchars($dv['TenToChuc'] ?? 'Chưa phân công'); ?></td>
                                                <td>
                                                    <?php
                                                        $status = htmlspecialchars($dv['TrangThaiDoanVien']);
                                                        $badge_class = 'bg-secondary';
                                                        if ($status == 'Đang sinh hoạt') $badge_class = 'bg-success';
                                                        if ($status == 'Đã chuyển đi') $badge_class = 'bg-warning text-dark';
                                                        if ($status == 'Trưởng thành') $badge_class = 'bg-info text-dark';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                                </td>
                                                <td>
                                                    <a href="edit_doanvien.php?id=<?php echo $dv['MaDoanVien']; ?>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Sửa"><i class="fas fa-edit"></i></a>
                                                    <a href="delete_doanvien.php?id=<?php echo $dv['MaDoanVien']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa đoàn viên này? Hành động này không thể hoàn tác.');" data-bs-toggle="tooltip" title="Xóa"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Không tìm thấy đoàn viên nào.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Phân trang -->
                        <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                <!-- Nút Previous -->
                                <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&search=<?php echo urlencode($search_term); ?>">Trước</a>
                                </li>
                                <!-- Các nút số trang -->
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_term); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <!-- Nút Next -->
                                <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&search=<?php echo urlencode($search_term); ?>">Sau</a>
                                </li>
                            </ul>
                        </nav>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Kết thúc nội dung trang -->

<?php
include 'templates/footer.php';
?>