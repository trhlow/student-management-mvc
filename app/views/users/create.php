<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Thêm mới Người dùng</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-create">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" minlength="3" maxlength="50" pattern="[A-Za-z0-9_.-]{3,50}" title="Từ 3–50 ký tự (chữ, số, _, ., -)" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu (tối thiểu 6 ký tự)</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user">user</option>
                        <option value="admin">admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Lưu người dùng</button>
                    <a href="index.php?action=users" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
