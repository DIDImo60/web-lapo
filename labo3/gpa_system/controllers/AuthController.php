<?php
class AuthController {
    public function handle(string $page): void {
        if ($page === 'logout') {
            session_destroy();
            header('Location: index.php?page=login');
            exit;
        }
        // login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user     = User::findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']       = $user['id'];
                $_SESSION['role']          = $user['role'];
                $_SESSION['name']          = $user['name'];
                $_SESSION['last_activity'] = time();

                $dest = match($user['role']) {
                    'admin'     => 'admin.dashboard',
                    'professor' => 'professor.grades',
                    'student'   => 'student.dashboard',
                    default     => 'login',
                };
                header('Location: index.php?page=' . $dest);
                exit;
            }
            flash('danger', 'Invalid email or password.');
            header('Location: index.php?page=login');
            exit;
        }
        include __DIR__ . '/../views/login.php';
    }
}
