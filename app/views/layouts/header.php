<?php
$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
$pageTitles = [
    'students'       => 'Quản lý Sinh viên',
    'student-detail' => 'Chi tiết Sinh viên',
    'student-create' => 'Thêm Sinh viên',
    'student-edit'   => 'Cập nhật Sinh viên',
    'classes'        => 'Quản lý Lớp học',
    'class-create'   => 'Thêm Lớp học',
    'class-edit'     => 'Cập nhật Lớp học',
    'majors'         => 'Quản lý Ngành đào tạo',
    'major-create'   => 'Thêm Ngành đào tạo',
    'major-edit'     => 'Cập nhật Ngành đào tạo',
    'users'          => 'Quản lý Người dùng',
    'user-create'    => 'Thêm Người dùng',
    'user-edit'      => 'Cập nhật Người dùng',
];
$topbarTitle = isset($pageTitles[$currentAction]) ? $pageTitles[$currentAction] : 'Hệ thống Quản lý Sinh viên';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($topbarTitle) ?> - QLSV MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <!-- Desktop Sidebar -->
    <aside class="app-sidebar d-none d-lg-flex">
        <?php require __DIR__ . '/sidebar.php'; ?>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start app-sidebar d-lg-none" tabindex="-1" id="mobileSidebar">
        <?php require __DIR__ . '/sidebar.php'; ?>
    </div>

    <div class="app-main-wrapper">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Mở menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="fw-semibold text-dark"><?= htmlspecialchars($topbarTitle) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['user'])): ?>
                    <span class="user-pill d-none d-sm-inline-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-muted"></i>
                        <span><strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
                        <span class="badge badge-soft-secondary"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
                    </span>
                    <a href="index.php?action=logout" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Đăng xuất</span>
                    </a>
                <?php endif; ?>
            </div>
        </header>
        <main class="app-content">
