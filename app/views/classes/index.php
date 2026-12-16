<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-page-header">
    <div>
        <h4 class="fw-bold mb-1">Danh sách Lớp học</h4>
        <p class="text-muted small mb-0">Tổng số: <strong><?= count($classes) ?></strong> lớp học</p>
    </div>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="index.php?action=class-create" class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i>
            <span>Thêm lớp học</span>
        </a>
    <?php endif; ?>
</div>
<div class="app-card">
    <div class="table-responsive">
        <table class="table app-table table-hover align-middle">
            <thead>
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Không có lớp học nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= htmlspecialchars($c['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($c['class_name']) ?></td>
                            <td><span class="badge badge-soft-info"><?= htmlspecialchars($c['major_name']) ?></span></td>
                            <td class="text-center text-nowrap">
                                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-info btn-action">Xem SV</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-warning btn-action">Sửa</a>
                                    <a href="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Xóa lớp sẽ xóa toàn bộ sinh viên thuộc lớp này. Bạn có chắc muốn xóa?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
