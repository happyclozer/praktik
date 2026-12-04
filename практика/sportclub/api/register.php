<?php
// api/register.php
require __DIR__ . '/../config/db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$name = trim($data['full_name'] ?? '');
$email = trim($data['email'] ?? '');
$pass = $data['password'] ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    jsonResponse(['errors' => ['Проверьте поля (пароль мин. 6 символов)']], 422);
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) jsonResponse(['error' => 'Email занят'], 409);

$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?,?,?)")
    ->execute([$name, $email, $hash]);

jsonResponse(['success' => true]);