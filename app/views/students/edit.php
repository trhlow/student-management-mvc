<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Cập nhật thông tin Sinh viên</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-edit&id=<?= urlencode($student->student_id) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($student->student_id) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" maxlength="100" value="<?= htmlspecialchars($student->fullname) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($student->email) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="tel" name="phone" class="form-control" maxlength="15" pattern="0[0-9]{9,10}" title="Bắt đầu bằng số 0 và gồm 10–11 chữ số" value="<?= htmlspecialchars($student->phone) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Chuyển sang Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['class_code']) ?>" <?= ($student->class_code == $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
                    <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
