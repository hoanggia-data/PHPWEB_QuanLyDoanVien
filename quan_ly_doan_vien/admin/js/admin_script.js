
        document.addEventListener('DOMContentLoaded', function () {
            // Lắng nghe sự kiện click trên nút có id 'sidebarCollapse'
            document.getElementById('sidebarCollapse').addEventListener('click', function () {
                // Thêm/xóa class 'active' cho sidebar
                document.getElementById('sidebar').classList.toggle('active');
            });
        });
   