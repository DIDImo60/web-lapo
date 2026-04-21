<?php
// ─── Database connection ──────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');
define('DB_PASS', '');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ─── Session guard ────────────────────────────────────────────────────────────
function requireRole(string $expected): void {
    if (session_status() === PHP_SESSION_NONE) session_start();

    $timeout = 1800; // 30 minutes
    if (empty($_SESSION['role']) || (time() - ($_SESSION['last_activity'] ?? 0)) > $timeout) {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
    if ($_SESSION['role'] !== $expected) {
        http_response_code(403);
        echo '<h1>403 — Access Denied</h1>';
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// ─── Flash messages ───────────────────────────────────────────────────────────
function flash(string $type, string $msg): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ─── Sanitize helper ──────────────────────────────────────────────────────────
function s(string $v): string {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

function h(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
