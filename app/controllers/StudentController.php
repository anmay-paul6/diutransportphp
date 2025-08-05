<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Bus.php';
require_once __DIR__ . '/../models/Transport.php';

class StudentController
{
    private $studentModel;
    private $busModel;
    private $transportModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->studentModel = new Student($this->db);
        $this->busModel = new Bus($this->db);
        $this->transportModel = new Transport($this->db);
    }

    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    // Student login
    public function login()
    {
        $this->startSession();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $student = $this->studentModel->findByEmail($email);

            if ($student && password_verify($password, $student['password'])) {
                $_SESSION['student_id'] = $student['id'];
                header('Location: /diu/public/student/index');
                exit;
            }
            $error = 'Invalid email or password';
        }
        require __DIR__ . '/../views/student/login.php';
    }

    // Student signup
    public function signup()
    {
        $this->startSession();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $student_id = trim($_POST['student_id'] ?? '');
            $batch = trim($_POST['batch'] ?? '');

            if ($name && $email && $password && $student_id && $batch) {
                if ($this->studentModel->findByEmail($email)) {
                    $error = 'Email already registered.';
                } else {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    $this->studentModel->create($name, $email, $hashed, $student_id, $batch);
                    header('Location: /diu/public/student/login');
                    exit;
                }
            } else {
                $error = 'All fields are required.';
            }
        }
        require __DIR__ . '/../views/student/signup.php';
    }

    // Student logout
    public function logout()
    {
        $this->startSession();
        session_destroy();
        header('Location: /diu/public/student/login');
        exit;
    }

    // Student index (bus list)
    public function index()
    {
        $this->startSession();
        if (empty($_SESSION['student_id'])) {
            header('Location: /diu/public/student/login');
            exit;
        }
        $buses = $this->busModel->getAll();
        require __DIR__ . '/../views/student/index.php';
    }

    // Student schedule (assigned buses)
    public function schedule()
    {
        $this->startSession();
        if (empty($_SESSION['student_id'])) {
            header('Location: /diu/public/student/login');
            exit;
        }
        $student_id = $_SESSION['student_id'];
        // Use the already loaded transport model!
        $transports = $this->transportModel->getStudentSchedule($student_id);
        require __DIR__ . '/../views/student/schedule.php';
    }
    public function tracking()
{
    $this->startSession();
    if (empty($_SESSION['student_id'])) {
        header('Location: /diu/public/student/login');
        exit;
    }
    $student_id = $_SESSION['student_id'];
    // Find the current assigned bus for this student (if any)
    $assigned = $this->transportModel->getStudentSchedule($student_id);
    // Only show the first/current, or all if you allow multiple
    $currentBus = !empty($assigned) ? $assigned[0] : null;
    require __DIR__ . '/../views/student/tracking.php';
}
public function profile()
{
    $this->startSession();
    if (empty($_SESSION['student_id'])) {
        header('Location: /diu/public/student/login');
        exit;
    }
    $student_id = $_SESSION['student_id'];
    $student = $this->studentModel->findById($student_id);
    require __DIR__ . '/../views/student/profile.php';
}


}
