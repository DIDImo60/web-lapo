<?php
class GPA {
    public static function recompute(int $studentId, int $semId): void {
        $rows = Grade::getAllWithCredits($studentId, $semId);
        $totalPoints  = 0.0;
        $totalCredits = 0;
        foreach ($rows as $row) {
            $totalPoints  += (float)$row['grade'] * (int)$row['credits'];
            $totalCredits += (int)$row['credits'];
        }
        if ($totalCredits > 0) {
            $gpa = round($totalPoints / $totalCredits, 2);
            getPDO()->prepare(
                'INSERT INTO gpa_records (student_id,semester_id,gpa)
                 VALUES (?,?,?)
                 ON DUPLICATE KEY UPDATE gpa=VALUES(gpa)'
            )->execute([$studentId, $semId, $gpa]);
        }
    }

    public static function get(int $studentId, int $semId): ?float {
        $st = getPDO()->prepare('SELECT gpa FROM gpa_records WHERE student_id=? AND semester_id=?');
        $st->execute([$studentId,$semId]);
        $r = $st->fetchColumn();
        return $r !== false ? (float)$r : null;
    }

    public static function deleteByStudent(int $studentId): void {
        getPDO()->prepare('DELETE FROM gpa_records WHERE student_id=?')->execute([$studentId]);
    }

    /** Average GPA per semester across all students — for admin dashboard chart */
    public static function avgPerSemester(): array {
        return getPDO()->query(
            'SELECT s.label, s.academic_year, ROUND(AVG(r.gpa),2) AS avg_gpa
             FROM gpa_records r JOIN semesters s ON s.id=r.semester_id
             GROUP BY r.semester_id
             ORDER BY s.academic_year, s.label'
        )->fetchAll();
    }
}
