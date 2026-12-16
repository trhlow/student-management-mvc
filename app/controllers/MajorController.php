<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $db;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code'] ?? ''));
            $major_name = trim($_POST['major_name'] ?? '');

            if ($major_code === '' || !preg_match('/^[A-Z0-9]{1,5}$/', $major_code)) {
                $error = "Mã ngành chỉ gồm chữ cái và số (1–5 ký tự)!";
            } elseif ($major_name === '' || mb_strlen($major_name, 'UTF-8') > 100) {
                $error = "Tên ngành không được để trống và tối đa 100 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã ngành này đã tồn tại!";
            } else {
                if ($this->majorModel->create($major_code, $major_name)) {
                    header("Location: index.php?action=majors");
                    exit();
                }
                $error = "Thêm mới ngành đào tạo thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name = trim($_POST['major_name'] ?? '');
            $major['major_name'] = $major_name;
            if ($major_name === '' || mb_strlen($major_name, 'UTF-8') > 100) {
                $error = "Tên ngành không được để trống và tối đa 100 ký tự!";
            } elseif ($this->majorModel->update($id, $major_name)) {
                header("Location: index.php?action=majors");
                exit();
            } else {
                $error = "Cập nhật ngành đào tạo thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if ($major) {
            $this->majorModel->delete($id);
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
