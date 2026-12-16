<?php
$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
?>
<a class="app-sidebar-brand" href="index.php?action=students">
    <i class="bi bi-mortarboard-fill fs-5 text-primary"></i>
    <span>QLSV MVC</span>
</a>
<div class="app-sidebar-section">
    <div class="app-sidebar-label">Quản lý đào tạo</div>
    <nav class="nav flex-column app-sidebar-nav">
        <a href="index.php?action=students"
           class="nav-link <?= (strpos($currentAction, 'student') === 0) ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i>
            <span>Sinh viên</span>
        </a>
        <a href="index.php?action=classes"
           class="nav-link <?= (strpos($currentAction, 'class') === 0) ? 'active' : '' ?>">
            <i class="bi bi-building"></i>
            <span>Lớp học</span>
        </a>
        <a href="index.php?action=majors"
           class="nav-link <?= (strpos($currentAction, 'major') === 0) ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Ngành đào tạo</span>
        </a>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
            <div class="app-sidebar-label mt-3">Hệ thống</div>
            <a href="index.php?action=users"
               class="nav-link <?= (strpos($currentAction, 'user') === 0) ? 'active' : '' ?>">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Người dùng</span>
            </a>
        <?php endif; ?>
    </nav>
</div>
