<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Cập nhật thông tin Lớp học</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($class['class_code']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" value="<?= htmlspecialchars($class['class_name']) ?>" maxlength="100" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Ngành đào tạo</label>
                    <select name="major_code" class="form-select" required>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= ($class['major_code'] === $m['major_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?> (<?= htmlspecialchars($m['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
                    <a href="index.php?action=classes" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
