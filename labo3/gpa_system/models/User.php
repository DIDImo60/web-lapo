<?php
class User {
    public static function findByEmail(string $email): ?array {
        $st = getPDO()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([trim($email)]);
        return $st->fetch() ?: null;
    }

    public static function findById(int $id): ?array {
        $st = getPDO()->prepare('SELECT id,name,email,role,created_at FROM users WHERE id=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function getAllByRole(string $role): array {
        $st = getPDO()->prepare('SELECT id,name,email,created_at FROM users WHERE role=? ORDER BY name');
        $st->execute([$role]);
        return $st->fetchAll();
    }

    public static function emailExists(string $email, ?int $excludeId = null): bool {
        if ($excludeId) {
            $st = getPDO()->prepare('SELECT id FROM users WHERE email=? AND id!=?');
            $st->execute([$email, $excludeId]);
        } else {
            $st = getPDO()->prepare('SELECT id FROM users WHERE email=?');
            $st->execute([$email]);
        }
        return (bool)$st->fetch();
    }

    public static function create(string $name, string $email, string $hash, string $role): int {
        $st = getPDO()->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $st->execute([$name, $email, $hash, $role]);
        return (int)getPDO()->lastInsertId();
    }

    public static function update(int $id, string $name, string $email): void {
        getPDO()->prepare('UPDATE users SET name=?,email=? WHERE id=?')->execute([$name, $email, $id]);
    }

    public static function updatePassword(int $id, string $hash): void {
        getPDO()->prepare('UPDATE users SET password=? WHERE id=?')->execute([$hash, $id]);
    }

    public static function delete(int $id): void {
        getPDO()->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
    }
}
