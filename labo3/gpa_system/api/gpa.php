<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

requireRole('student');
$studentId = (int)$_SESSION['user_id'];
$action    = $_GET['action'] ?? 'current';

// ── CSV export ────────────────────────────────────────────────────────────────
if ($action === 'export') {
    $rows = Grade::getAllWithDetailsByStudent($studentId);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="gpa_history.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Semester', 'Academic Year', 'Course', 'Credits', 'Grade', 'Grade Points']);
    foreach ($rows as $row) {
        fputcsv($out, [
            $row['semester_label'],
            $row['academic_year'],
            $row['course_name'],
            $row['credits'],
            $row['grade'],
            (float)$row['grade'] * (int)$row['credits'],
        ]);
    }
    fclose($out);
    exit;
}

// All other actions return JSON
header('Content-Type: application/json');

// ── Current semester ──────────────────────────────────────────────────────────
if ($action === 'current') {
    $semester = Semester::getActive();
    if (!$semester) {
        echo json_encode(['error' => 'No active semester']);
        exit;
    }
    if (!Enrollment::exists($studentId, (int)$semester['id'])) {
        echo json_encode(['error' => 'Not enrolled in active semester']);
        exit;
    }
    $courses = Course::getBySemester((int)$semester['id']);
    foreach ($courses as &$c) {
        $g = Grade::get($studentId, (int)$c['id'], (int)$semester['id']);
        $c['grade']        = $g;
        $c['grade_points'] = $g !== null ? round($g * (int)$c['credits'], 2) : null;
    }
    $gpa = GPA::get($studentId, (int)$semester['id']);
    echo json_encode(['semester' => $semester, 'courses' => $courses, 'gpa' => $gpa]);
    exit;
}

// ── History ───────────────────────────────────────────────────────────────────
if ($action === 'history') {
    $semesters = Enrollment::getSemestersByStudent($studentId);
    foreach ($semesters as &$sem) {
        $sem['courses'] = Course::getBySemester((int)$sem['id']);
        foreach ($sem['courses'] as &$c) {
            $g = Grade::get($studentId, (int)$c['id'], (int)$sem['id']);
            $c['grade']        = $g;
            $c['grade_points'] = $g !== null ? round($g * (int)$c['credits'], 2) : null;
        }
        $sem['gpa'] = GPA::get($studentId, (int)$sem['id']);
    }
    echo json_encode($semesters);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unknown action']);
