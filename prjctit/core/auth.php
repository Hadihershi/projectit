<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/security.php';

function password_hash_strong(string $password): string {
  return password_hash($password, PASSWORD_ARGON2ID);
}

function password_verify_strong(string $password, string $hash): bool {
  return password_verify($password, $hash);
}

function find_user_by_email(string $email): ?array {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  return $user ?: null;
}

function create_user(string $name, string $email, string $password): int {
  $pdo = get_db_connection();
  $hash = password_hash_strong($password);
  $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
  $stmt->execute([$name, $email, $hash]);
  return (int)$pdo->lastInsertId();
}

function login_user(array $user): void {
  ensure_session_started();
  $_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'role' => $user['role'] ?? 'user'
  ];
}

function logout_user(): void {
  ensure_session_started();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
  }
  session_destroy();
}

function current_user(): ?array {
  ensure_session_started();
  return $_SESSION['user'] ?? null;
}

function require_admin(): void {
  $user = current_user();
  if (!$user || ($user['role'] ?? 'user') !== 'admin') {
    http_response_code(403);
    die('Forbidden');
  }
}


