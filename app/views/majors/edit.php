<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Cập nhật Ngành đào tạo</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=major-edit&id=<?= urlencode($major['major_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã ngành (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($major['major_code']) ?>" disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tên ngành đào tạo</label>
                    <input type="text" name="major_name" class="form-control" value="<?= htmlspecialchars($major['major_name']) ?>" maxlength="100" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
                    <a href="index.php?action=majors" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
