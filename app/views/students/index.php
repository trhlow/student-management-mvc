<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-lg-9">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0">
                DANH SÁCH SINH VIÊN
                <?php if (isset($_GET['class_code'])): ?>
                    <span class="badge badge-soft-primary ms-2">Lớp <?= htmlspecialchars($_GET['class_code']) ?></span>
                <?php endif; ?>
            </h5>
        </div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=student-create" class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i>
                <span>Thêm sinh viên</span>
            </a>
        <?php endif; ?>
    </div>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>MSSV</th>
                        <th>Họ và Tên</th>
                        <th>Email</th>
                        <th>Lớp</th>
                        <th>Ngành</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Không có sinh viên nào trong danh sách.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $st): ?>
                            <tr>
                                <td class="text-nowrap"><strong><?= htmlspecialchars($st->student_id) ?></strong></td>
                                <td><?= htmlspecialchars($st->fullname) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($st->email) ?></td>
                                <td><span class="badge badge-soft-info"><?= htmlspecialchars($st->class_name) ?></span></td>
                                <td><?= htmlspecialchars($st->major_name) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=student-detail&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-info btn-action">Xem</a>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=student-edit&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-warning btn-action">Sửa</a>
                                        <a href="index.php?action=student-delete&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')">Xóa</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
