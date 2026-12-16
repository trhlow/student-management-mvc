<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-journal-plus text-primary me-2"></i>Thêm mới Ngành đào tạo</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3">
                    <label class="form-label">Mã ngành (tối đa 5 ký tự)</label>
                    <input type="text" name="major_code" class="form-control" placeholder="Ví dụ: KTPM" maxlength="5" pattern="[A-Za-z0-9]{1,5}" title="Chỉ gồm chữ cái và số, tối đa 5 ký tự" value="<?= htmlspecialchars($_POST['major_code'] ?? '') ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tên ngành đào tạo</label>
                    <input type="text" name="major_name" class="form-control" placeholder="Ví dụ: Kỹ thuật Phần mềm" maxlength="100" value="<?= htmlspecialchars($_POST['major_name'] ?? '') ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Lưu ngành đào tạo</button>
                    <a href="index.php?action=majors" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
