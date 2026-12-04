<?php
session_start();
require __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$userId = $_SESSION['user_id'] ?? null;
$sectionId = (int)($data['section_id'] ?? 0);
$phone = trim($data['phone'] ?? '');
$comment = trim($data['comment'] ?? '');

if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'Чтобы оставить заявку, войдите в личный кабинет!']);
    exit;
}

if (!$sectionId || empty($phone)) {
    echo json_encode(['success' => false, 'error' => 'Выберите секцию и укажите телефон.']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO applications (user_id, section_id, phone, comment) VALUES (?,?,?,?)");
$stmt->execute([$userId, $sectionId, $phone, $comment]);

echo json_encode(['success' => true]);
exit;