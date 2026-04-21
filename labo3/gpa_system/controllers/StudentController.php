<?php
class StudentController {
    public function handle(string $page): void {
        match($page) {
            'student.dashboard' => include __DIR__ . '/../views/student/dashboard.php',
            'student.history'   => include __DIR__ . '/../views/student/history.php',
            default             => include __DIR__ . '/../views/student/dashboard.php',
        };
    }
}
