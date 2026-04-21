<?php
class ProfessorController {
    public function handle(string $page): void {
        $semesters = Semester::getForProfessor((int)$_SESSION['user_id']);
        include __DIR__ . '/../views/professor/grades.php';
    }
}
