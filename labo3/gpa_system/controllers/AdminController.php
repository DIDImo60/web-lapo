<?php
class AdminController {
    public function handle(string $page): void {
        $action = $_GET['action'] ?? '';

        // POST handlers
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            match($action) {
                'save_semester'    => $this->saveSemester(),
                'delete_semester'  => $this->deleteSemester(),
                'toggle_semester'  => $this->toggleSemester(),
                'save_course'      => $this->saveCourse(),
                'delete_course'    => $this->deleteCourse(),
                'save_professor'   => $this->saveProfessor(),
                'delete_professor' => $this->deleteProfessor(),
                'save_assignment'  => $this->saveAssignment(),
                'delete_assignment'=> $this->deleteAssignment(),
                'save_student'     => $this->saveStudent(),
                'delete_student'   => $this->deleteStudent(),
                'save_enrollments' => $this->saveEnrollments(),
                default            => $this->redirect($page),
            };
            return;
        }

        // GET — render view
        match($page) {
            'admin.dashboard'   => $this->dashboard(),
            'admin.semesters'   => $this->semesters(),
            'admin.courses'     => $this->courses(),
            'admin.professors'  => $this->professors(),
            'admin.students'    => $this->students(),
            'admin.enrollments' => $this->enrollments(),
            'admin.assignments' => $this->assignments(),
            default             => $this->dashboard(),
        };
    }

    // ── VIEWS ──────────────────────────────────────────────────────────────────

    private function dashboard(): void {
        $totalStudents    = count(User::getAllByRole('student'));
        $totalProfessors  = count(User::getAllByRole('professor'));
        $totalSemesters   = count(Semester::getAll());
        $avgPerSemester   = GPA::avgPerSemester();
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    private function semesters(): void {
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/semesters.php';
    }

    private function courses(): void {
        $courses   = Course::getAll();
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/courses.php';
    }

    private function professors(): void {
        $professors = User::getAllByRole('professor');
        include __DIR__ . '/../views/admin/professors.php';
    }

    private function students(): void {
        $students = User::getAllByRole('student');
        include __DIR__ . '/../views/admin/students.php';
    }

    private function enrollments(): void {
        $students  = User::getAllByRole('student');
        $semesters = Semester::getAll();
        $studentId = (int)($_GET['student_id'] ?? 0);
        $enrolled  = $studentId ? Enrollment::getSemesterIds($studentId) : [];
        include __DIR__ . '/../views/admin/enrollments.php';
    }

    private function assignments(): void {
        $assignments = Assignment::getAll();
        $professors  = User::getAllByRole('professor');
        $courses     = Course::getAll();
        $semesters   = Semester::getAll();
        include __DIR__ . '/../views/admin/assignments.php';
    }

    // ── SEMESTER ACTIONS ──────────────────────────────────────────────────────

    private function saveSemester(): void {
        $label = trim($_POST['label'] ?? '');
        $year  = trim($_POST['academic_year'] ?? '');
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if ($label === '' || $year === '') {
            flash('danger', 'Label and academic year are required.');
            $this->redirect('admin.semesters');
        }
        $id ? Semester::update($id, $label, $year) : Semester::create($label, $year);
        flash('success', 'Semester saved.');
        $this->redirect('admin.semesters');
    }

    private function toggleSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        Semester::setAllInactive();
        Semester::setActive($id);
        flash('success', 'Active semester updated.');
        $this->redirect('admin.semesters');
    }

    private function deleteSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Course::countBySemester($id) > 0) {
            flash('danger', 'Cannot delete: semester has linked courses.');
            $this->redirect('admin.semesters');
        }
        Semester::delete($id);
        flash('success', 'Semester deleted.');
        $this->redirect('admin.semesters');
    }

    // ── COURSE ACTIONS ────────────────────────────────────────────────────────

    private function saveCourse(): void {
        $name    = trim($_POST['name'] ?? '');
        $credits = (int)($_POST['credits'] ?? 0);
        $semId   = (int)($_POST['semester_id'] ?? 0);
        $id      = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if ($credits <= 0) {
            flash('danger', 'Credits must be a positive integer.');
            $this->redirect('admin.courses');
        }
        $id ? Course::update($id, $name, $credits, $semId) : Course::create($name, $credits, $semId);
        flash('success', 'Course saved.');
        $this->redirect('admin.courses');
    }

    private function deleteCourse(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Grade::countByCourse($id) > 0) {
            flash('danger', 'Cannot delete: grades exist for this course.');
            $this->redirect('admin.courses');
        }
        Course::delete($id);
        flash('success', 'Course deleted.');
        $this->redirect('admin.courses');
    }

    // ── PROFESSOR ACTIONS ─────────────────────────────────────────────────────

    private function saveProfessor(): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if (User::emailExists($email, $id)) {
            flash('danger', 'Email already in use.');
            $this->redirect('admin.professors');
        }
        if ($id) {
            User::update($id, $name, $email);
            if ($pass !== '') User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if ($pass === '') { flash('danger', 'Password is required.'); $this->redirect('admin.professors'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'professor');
        }
        flash('success', 'Professor saved.');
        $this->redirect('admin.professors');
    }

    private function deleteProfessor(): void {
        $id = (int)($_POST['id'] ?? 0);
        User::delete($id);
        flash('success', 'Professor deleted.');
        $this->redirect('admin.professors');
    }

    // ── ASSIGNMENT ACTIONS ────────────────────────────────────────────────────

    private function saveAssignment(): void {
        $profId   = (int)($_POST['professor_id'] ?? 0);
        $courseId = (int)($_POST['course_id'] ?? 0);
        $semId    = (int)($_POST['semester_id'] ?? 0);

        if (Assignment::courseAlreadyAssigned($courseId, $semId)) {
            flash('danger', 'This course already has a professor for this semester.');
            $this->redirect('admin.assignments');
        }
        Assignment::create($profId, $courseId, $semId);
        flash('success', 'Assignment created.');
        $this->redirect('admin.assignments');
    }

    private function deleteAssignment(): void {
        $id = (int)($_POST['id'] ?? 0);
        Assignment::delete($id);
        flash('success', 'Assignment removed.');
        $this->redirect('admin.assignments');
    }

    // ── STUDENT ACTIONS ───────────────────────────────────────────────────────

    private function saveStudent(): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if (User::emailExists($email, $id)) {
            flash('danger', 'Email already in use.');
            $this->redirect('admin.students');
        }
        if ($id) {
            User::update($id, $name, $email);
            if ($pass !== '') User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if ($pass === '') { flash('danger', 'Password is required.'); $this->redirect('admin.students'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'student');
        }
        flash('success', 'Student saved.');
        $this->redirect('admin.students');
    }

    private function deleteStudent(): void {
        $id = (int)($_POST['id'] ?? 0);
        // Remove dependent records first
        Grade::deleteByStudent($id);
        GPA::deleteByStudent($id);
        Enrollment::deleteAllForStudent($id);
        User::delete($id);
        flash('success', 'Student deleted.');
        $this->redirect('admin.students');
    }

    // ── ENROLLMENT ACTIONS ────────────────────────────────────────────────────

    private function saveEnrollments(): void {
        $studentId = (int)($_POST['student_id'] ?? 0);
        $newIds    = array_map('intval', $_POST['semester_ids'] ?? []);
        $currentIds= array_map('intval', Enrollment::getSemesterIds($studentId));

        $toAdd    = array_diff($newIds, $currentIds);
        $toRemove = array_diff($currentIds, $newIds);
        $skipped  = 0;

        foreach ($toAdd as $semId) {
            Enrollment::create($studentId, $semId);
        }
        foreach ($toRemove as $semId) {
            if (Grade::countByStudentSemester($studentId, $semId) > 0) {
                $skipped++;
            } else {
                Enrollment::delete($studentId, $semId);
            }
        }

        $msg = 'Enrollments updated.';
        if ($skipped > 0) $msg .= " $skipped semester(s) kept because grades already exist.";
        flash($skipped ? 'warning' : 'success', $msg);
        $this->redirect('admin.enrollments');
    }

    // ── HELPER ────────────────────────────────────────────────────────────────

    private function redirect(string $page): never {
        header('Location: index.php?page=' . $page);
        exit;
    }
}
