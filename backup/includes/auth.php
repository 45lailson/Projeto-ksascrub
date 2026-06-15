<?php
declare(strict_types=1);

function auth_admin(): ?array
{
    return isset($_SESSION['admin']) && is_array($_SESSION['admin']) ? $_SESSION['admin'] : null;
}

function auth_login(PDO $pdo, string $email, string $password): bool
{
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, active FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => text_lower(trim($email))]);
    $admin = $stmt->fetch();

    if (!$admin || (int) $admin['active'] !== 1 || !password_verify($password, (string) $admin['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id' => (int) $admin['id'],
        'name' => (string) $admin['name'],
        'email' => (string) $admin['email'],
    ];
    return true;
}

function auth_logout(): void
{
    unset($_SESSION['admin']);
    session_regenerate_id(true);
}

function require_admin(PDO $pdo): void
{
    $admin = auth_admin();
    if ($admin === null) {
        redirect(base_url('login.php'));
    }

    $stmt = $pdo->prepare('SELECT active FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $admin['id']]);
    if ((int) $stmt->fetchColumn() !== 1) {
        auth_logout();
        redirect(base_url('login.php'));
    }
}
