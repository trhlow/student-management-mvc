<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="app-form-container">
    <div class="app-card">
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-vcard text-primary me-2"></i>Thông tin chi tiết Sinh viên</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle mb-4">
                <tr>
                    <th class="bg-light" width="35%">Mã số sinh viên</th>
                    <td><strong><?= htmlspecialchars($student->student_id) ?></strong></td>
                </tr>
                <tr>
                    <th class="bg-light">Họ và Tên</th>
                    <td><?= htmlspecialchars($student->fullname) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Email</th>
                    <td><?= htmlspecialchars($student->email) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Số điện thoại</th>
                    <td><?= htmlspecialchars($student->phone) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Lớp học</th>
                    <td><span class="badge badge-soft-info"><?= htmlspecialchars($student->class_name) ?></span> <span class="text-muted small">(<?= htmlspecialchars($student->class_code) ?>)</span></td>
                </tr>
                <tr>
                    <th class="bg-light">Ngành đào tạo</th>
                    <td><?= htmlspecialchars($student->major_name) ?></td>
                </tr>
            </table>
            <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
