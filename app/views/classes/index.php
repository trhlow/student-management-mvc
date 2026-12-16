<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp học</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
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
                        <td colspan="4" class="text-center text-muted">Không có lớp học nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($c['class_name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($c['major_name']) ?></span></td>
                            <td class="text-center">
                                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-info btn-sm">Xem SV</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa lớp sẽ xóa toàn bộ sinh viên thuộc lớp này. Bạn có chắc muốn xóa?')">Xóa</a>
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
