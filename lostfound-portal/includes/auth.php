<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function lf_login_user(array $userRow): void {
  $_SESSION['user'] = [
    'id' => (int)$userRow['id'],
    'name' => (string)$userRow['name'],
    'email' => (string)$userRow['email'],
    'role' => (string)$userRow['role'],
  ];
}

function lf_logout_user(): void {
  unset($_SESSION['user']);
  session_regenerate_id(true);
}

function lf_auth_register(string $name, string $email, string $password): void {
  $name = trim($name);
  $email = trim($email);
  if ($name === '' || $email === '' || $password === '') {
    throw new RuntimeException('All fields are required.');
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    throw new RuntimeException('Invalid email address.');
  }
  if (strlen($password) < 6) {
    throw new RuntimeException('Password must be at least 6 characters.');
  }

  $pdo = lf_db();
  $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  if ($stmt->fetch()) {
    throw new RuntimeException('Email is already registered.');
  }

  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
  $stmt->execute([$name, $email, $hash, 'student']);
}

function lf_auth_login(string $email, string $password): array {
  $email = trim($email);
  if ($email === '' || $password === '') {
    throw new RuntimeException('Email and password are required.');
  }

  $pdo = lf_db();
  $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role, status FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if (!$user) {
    throw new RuntimeException('Invalid credentials.');
  }
  if (($user['status'] ?? 'active') !== 'active') {
    throw new RuntimeException('Your account is disabled. Contact admin.');
  }
  if (!password_verify($password, (string)$user['password_hash'])) {
    throw new RuntimeException('Invalid credentials.');
  }

  return $user;
}

