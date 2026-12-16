<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-lg-9">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="fw-bold mb-0">DANH SÁCH NGÀNH ĐÀO TẠO</h5>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i>
                <span>Thêm ngành đào tạo</span>
            </a>
        <?php endif; ?>
    </div>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã ngành</th>
                        <th>Tên ngành đào tạo</th>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <th class="text-center">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($majors)): ?>
                        <tr>
                            <td colspan="<?= $_SESSION['user']['role'] === 'admin' ? 3 : 2 ?>" class="text-center text-muted py-4">Không có ngành đào tạo nào trong danh sách.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($majors as $m): ?>
                            <tr>
                                <td class="text-nowrap"><span class="badge badge-soft-primary"><?= htmlspecialchars($m['major_code']) ?></span></td>
                                <td class="fw-medium"><?= htmlspecialchars($m['major_name']) ?></td>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <td class="text-center text-nowrap">
                                        <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-outline-warning btn-action">Sửa</a>
                                        <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Xóa ngành sẽ xóa các lớp và sinh viên thuộc ngành này. Bạn có chắc muốn xóa?')">Xóa</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
