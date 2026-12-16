<?php
// app/controllers/StudentController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/ClassModel.php';

class StudentController {
    private $db;
    private $studentModel;
    private $classModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->studentModel = new StudentModel($this->db);
        $this->classModel = new ClassModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    private function validateStudentData($fullname, $email, $phone, $class_code) {
        if ($fullname === '' || $email === '' || $phone === '' || $class_code === '') {
            return "Vui lòng nhập đầy đủ thông tin sinh viên!";
        }
        if (mb_strlen($fullname, 'UTF-8') > 100) {
            return "Họ và tên tối đa 100 ký tự!";
        }
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Email không hợp lệ hoặc vượt quá 100 ký tự!";
        }
        if (!preg_match('/^0[0-9]{9,10}$/', $phone)) {
            return "Số điện thoại phải bắt đầu bằng số 0 và gồm 10 đến 11 chữ số!";
        }
        if (!$this->classModel->findById($class_code)) {
            return "Lớp học được chọn không tồn tại!";
        }
        return '';
    }

    public function index() {
        $selected_class = isset($_GET['class_code']) ? $_GET['class_code'] : null;
        $students = $this->studentModel->all($selected_class);
        $classes  = $this->classModel->all();
        require_once __DIR__ . '/../views/students/index.php';
    }

    public function detail($id) {
        $student = $this->studentModel->findById($id);
        if (!$student) {
            header("Location: index.php?action=students");
            exit();
        }
        require_once __DIR__ . '/../views/students/detail.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = trim($_POST['student_id'] ?? '');
            $fullname   = trim($_POST['fullname'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $phone      = trim($_POST['phone'] ?? '');
            $class_code = trim($_POST['class_code'] ?? '');

            if ($student_id === '' || !preg_match('/^[A-Za-z0-9]{1,9}$/', $student_id)) {
                $error = "Mã số sinh viên chỉ gồm chữ hoặc số (1–9 ký tự)!";
            } elseif ($this->studentModel->findById($student_id)) {
                $error = "Mã số sinh viên này đã tồn tại!";
            } else {
                $error = $this->validateStudentData($fullname, $email, $phone, $class_code);
                if ($error === '') {
                    $newStudent = new StudentModel($this->db, $student_id, $fullname, $email, $phone, $class_code);
                    if ($newStudent->save(false)) {
                        header("Location: index.php?action=students&class_code=" . urlencode($class_code));
                        exit();
                    }
                    $error = "Thêm mới sinh viên thất bại!";
                }
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/create.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $student = $this->studentModel->findById($id);
        if (!$student) {
            header("Location: index.php?action=students");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname   = trim($_POST['fullname'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $phone      = trim($_POST['phone'] ?? '');
            $class_code = trim($_POST['class_code'] ?? '');

            $error = $this->validateStudentData($fullname, $email, $phone, $class_code);
            $student->fullname   = $fullname;
            $student->email      = $email;
            $student->phone      = $phone;
            $student->class_code = $class_code;

            if ($error === '') {
                if ($student->save(true)) {
                    header("Location: index.php?action=students&class_code=" . urlencode($student->class_code));
                    exit();
                }
                $error = "Cập nhật sinh viên thất bại!";
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/edit.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        $student = $this->studentModel->findById($id);
        if ($student) {
            $class_code = $student->class_code;
            $student->delete();
            header("Location: index.php?action=students&class_code=" . urlencode($class_code));
            exit();
        }
        header("Location: index.php?action=students");
        exit();
    }
}
