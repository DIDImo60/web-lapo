<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Semester.php';
require_once __DIR__ . '/models/Course.php';
require_once __DIR__ . '/models/Enrollment.php';
require_once __DIR__ . '/models/Assignment.php';
require_once __DIR__ . '/models/Grade.php';
require_once __DIR__ . '/models/GPA.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/ProfessorController.php';
require_once __DIR__ . '/controllers/StudentController.php';

$page = $_GET['page'] ?? 'login';

if ($page === 'login' || $page === 'logout') {
    (new AuthController())->handle($page);
} elseif (str_starts_with($page, 'admin.')) {
    requireRole('admin');
    (new AdminController())->handle($page);
} elseif (str_starts_with($page, 'professor.')) {
    requireRole('professor');
    (new ProfessorController())->handle($page);
} elseif (str_starts_with($page, 'student.')) {
    requireRole('student');
    (new StudentController())->handle($page);
} else {
    header('Location: index.php?page=login');
    exit;
}
