<?php
require __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && mb_strlen($message) >= 5) {
    $stmt = $pdo->prepare("INSERT INTO feedback (name, email, message) VALUES (?,?,?)");
    $stmt->execute([$name, $email, $message]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Заполните все поля корректно.']);
}
exit;