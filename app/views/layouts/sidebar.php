<?php
$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
?>
<div class="col-lg-3">
    <div class="app-card p-2 mb-4">
        <div class="list-group sidebar-nav">
            <a href="index.php?action=students"
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (strpos($currentAction, 'student') === 0 && !isset($_GET['class_code'])) ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i>
                <span>Tất cả Sinh viên</span>
            </a>
            <a href="index.php?action=classes"
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (strpos($currentAction, 'class') === 0) ? 'active' : '' ?>">
                <i class="bi bi-building"></i>
                <span>Quản lý Lớp học</span>
            </a>
            <a href="index.php?action=majors"
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (strpos($currentAction, 'major') === 0) ? 'active' : '' ?>">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Quản lý Ngành đào tạo</span>
            </a>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?action=users"
                   class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (strpos($currentAction, 'user') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Quản lý Người dùng</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php if (isset($classes) && is_array($classes)): ?>
    <div class="app-card">
        <div class="card-header bg-white d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span>Lọc theo Lớp</span>
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($classes as $c): ?>
                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" 
                   class="list-group-item list-group-item-action class-filter-item d-flex justify-content-between align-items-center gap-2 <?= (isset($_GET['class_code']) && $_GET['class_code'] == $c['class_code']) ? 'active-filter' : '' ?>">
                    <span class="text-truncate"><?= htmlspecialchars($c['class_name']) ?></span>
                    <span class="badge badge-soft-secondary rounded-pill"><?= htmlspecialchars($c['class_code']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
