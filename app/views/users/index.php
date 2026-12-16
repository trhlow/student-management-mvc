<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-page-header">
    <div>
        <h4 class="fw-bold mb-1">Danh sách Người dùng</h4>
        <p class="text-muted small mb-0">Tổng số: <strong><?= count($users) ?></strong> tài khoản</p>
    </div>
    <a href="index.php?action=user-create" class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Thêm người dùng</span>
    </a>
</div>
<?php if (isset($_GET['error']) && $_GET['error'] === 'self_delete'): ?>
    <div class="alert alert-warning">Không thể xóa tài khoản đang đăng nhập!</div>
<?php endif; ?>
<div class="app-card">
    <div class="table-responsive">
        <table class="table app-table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Không có người dùng nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($u['username']) ?></strong>
                                <?php if ($u['username'] === $_SESSION['user']['username']): ?>
                                    <span class="badge badge-soft-secondary ms-1">Bạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge badge-soft-danger">admin</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-primary">user</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-outline-warning btn-action">Sửa</a>
                                <?php if ($u['username'] !== $_SESSION['user']['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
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
