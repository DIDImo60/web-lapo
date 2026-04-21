<?php
class Semester {
    public static function getAll(): array {
        return getPDO()->query('SELECT * FROM semesters ORDER BY academic_year, label')->fetchAll();
    }

    public static function getActive(): ?array {
        $st = getPDO()->prepare('SELECT * FROM semesters WHERE is_active=1 LIMIT 1');
        $st->execute();
        return $st->fetch() ?: null;
    }

    public static function findById(int $id): ?array {
        $st = getPDO()->prepare('SELECT * FROM semesters WHERE id=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function create(string $label, string $year): void {
        getPDO()->prepare('INSERT INTO semesters (label,academic_year) VALUES (?,?)')->execute([$label, $year]);
    }

    public static function update(int $id, string $label, string $year): void {
        getPDO()->prepare('UPDATE semesters SET label=?,academic_year=? WHERE id=?')->execute([$label, $year, $id]);
    }

    public static function setAllInactive(): void {
        getPDO()->exec('UPDATE semesters SET is_active=0');
    }

    public static function setActive(int $id): void {
        getPDO()->prepare('UPDATE semesters SET is_active=1 WHERE id=?')->execute([$id]);
    }

    public static function delete(int $id): void {
        getPDO()->prepare('DELETE FROM semesters WHERE id=?')->execute([$id]);
    }

    /** Semesters that have at least one assignment for this professor */
    public static function getForProfessor(int $profId): array {
        $st = getPDO()->prepare(
            'SELECT DISTINCT s.* FROM semesters s
             JOIN assignments a ON a.semester_id=s.id
             WHERE a.professor_id=?
             ORDER BY s.academic_year, s.label'
        );
        $st->execute([$profId]);
        return $st->fetchAll();
    }
}
