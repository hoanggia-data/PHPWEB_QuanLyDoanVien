<?php
// admin/templates/topbar.php
?>
<!-- Page Content -->
<div id="content">
    <nav class="navbar">
        <button type="button" id="sidebarCollapse">
            <i class="fas fa-bars"></i>
        </button>
        <div class="user-profile">
            <i class="fas fa-user-circle"></i>
            Chào, <b><?php echo htmlspecialchars($_SESSION["hoten"]); ?></b>
            (<a href="../logout.php">Đăng xuất</a>)
        </div>
    </nav>