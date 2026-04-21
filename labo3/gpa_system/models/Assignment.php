<?php
class Assignment {
    public static function getAll(): array {
        return getPDO()->query(
            'SELECT a.*,
                    u.name AS professor_name,
                    c.name AS course_name, c.credits,
                    s.label AS sem_label, s.academic_year
             FROM assignments a
             JOIN users     u ON u.id=a.professor_id
             JOIN courses   c ON c.id=a.course_id
             JOIN semesters s ON s.id=a.semester_id
             ORDER BY s.academic_year, s.label, c.name'
        )->fetchAll();
    }

    public static function exists(int $profId, int $courseId, int $semId): bool {
        $st = getPDO()->prepare(
            'SELECT id FROM assignments WHERE professor_id=? AND course_id=? AND semester_id=?'
        );
        $st->execute([$profId,$courseId,$semId]);
        return (bool)$st->fetch();
    }

    public static function courseAlreadyAssigned(int $courseId, int $semId): bool {
        $st = getPDO()->prepare('SELECT id FROM assignments WHERE course_id=? AND semester_id=?');
        $st->execute([$courseId,$semId]);
        return (bool)$st->fetch();
    }

    public static function create(int $profId, int $courseId, int $semId): void {
        getPDO()->prepare(
            'INSERT IGNORE INTO assignments (professor_id,course_id,semester_id) VALUES (?,?,?)'
        )->execute([$profId,$courseId,$semId]);
    }

    public static function delete(int $id): void {
        getPDO()->prepare('DELETE FROM assignments WHERE id=?')->execute([$id]);
    }
}
