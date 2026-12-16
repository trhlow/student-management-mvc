<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-page-header">
    <div>
        <h4 class="fw-bold mb-1">
            Danh sách Sinh viên
            <?php if (!empty($_GET['class_code'])): ?>
                <span class="badge badge-soft-primary ms-2">Lớp <?= htmlspecialchars($_GET['class_code']) ?></span>
            <?php endif; ?>
        </h4>
        <p class="text-muted small mb-0">Tổng số: <strong><?= count($students) ?></strong> sinh viên</p>
    </div>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="index.php?action=student-create" class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i>
            <span>Thêm sinh viên</span>
        </a>
    <?php endif; ?>
</div>

<div class="app-toolbar">
    <form method="GET" action="index.php" class="d-flex flex-wrap align-items-center gap-2">
        <input type="hidden" name="action" value="students">
        <label for="classFilter" class="form-label mb-0 text-muted small fw-semibold">
            <i class="bi bi-funnel me-1"></i>Lọc theo lớp:
        </label>
        <select id="classFilter" name="class_code" class="form-select form-select-sm" style="width: auto; min-width: 240px;" onchange="this.form.submit()">
            <option value="">-- Tất cả các lớp --</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= htmlspecialchars($c['class_code']) ?>" <?= (isset($_GET['class_code']) && $_GET['class_code'] === $c['class_code']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['class_code']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($_GET['class_code'])): ?>
            <a href="index.php?action=students" class="btn btn-outline-secondary btn-sm">Bỏ lọc</a>
        <?php endif; ?>
    </form>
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
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
