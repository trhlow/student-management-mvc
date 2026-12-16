<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Thêm mới Sinh viên</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-create">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (MSSV)</label>
                    <input type="text" name="student_id" class="form-control" placeholder="Ví dụ: 210000004" maxlength="9" pattern="[A-Za-z0-9]{1,9}" title="Chỉ gồm chữ hoặc số, tối đa 9 ký tự" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" maxlength="100" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="tel" name="phone" class="form-control" placeholder="Ví dụ: 0901234567" maxlength="15" pattern="0[0-9]{9,10}" title="Bắt đầu bằng số 0 và gồm 10–11 chữ số" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Chọn Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <option value="">-- Chọn Lớp --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['class_code']) ?>" <?= (($_POST['class_code'] ?? '') === $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Lưu sinh viên</button>
                    <a href="index.php?action=students" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
