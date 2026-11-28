<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Укажите имя';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email';
if (mb_strlen($message) < 5) $errors[] = 'Слишком короткое сообщение';

if ($errors) jsonResponse(['errors' => $errors], 422);

$stmt = $pdo->prepare("INSERT INTO feedback (name, email, message) VALUES (?,?,?)");
$stmt->execute([$name, $email, $message]);

jsonResponse(['success' => true]);