<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Cập nhật Người dùng</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&id=<?= urlencode($user['username']) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (Tối thiểu 6 ký tự, để trống nếu không đổi)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Nhập mật khẩu mới nếu muốn thay đổi">
                </div>
                <div class="mb-4">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= ($user['role'] === 'user') ? 'selected' : '' ?>>user</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
                    <a href="index.php?action=users" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
