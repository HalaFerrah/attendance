<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/db.php';

session_start();

function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: '.BASE_URL.'/index.php?err=login_required');
        exit;
    }
}

function user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_role(string $role): void {
    require_login();
    if (user()['role'] !== $role) {
        header('Location: '.BASE_URL.'/dashboard.php?err=forbidden');
        exit;
    }
}

function login(string $username, string $password): bool {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role, full_name FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'username' => $u['username'],
            'role' => $u['role'],
            'full_name' => $u['full_name'],
        ];
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    session_destroy();
}
