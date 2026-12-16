<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container-xl">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?action=students">
            <i class="bi bi-mortarboard-fill"></i>
            <span>QLSV MVC</span>
        </a>
        <div class="d-flex align-items-center gap-2 text-white">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="user-pill d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="bi bi-person-circle"></i>
                    <span><strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
                    <span class="badge bg-light text-dark"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
                </span>
                <a href="index.php?action=logout" class="btn btn-outline-light btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Đăng xuất</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container-xl my-4 flex-grow-1">
    <div class="row g-4">
