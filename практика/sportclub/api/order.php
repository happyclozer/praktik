<?php
// api/order.php
require __DIR__ . '/../config/db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$items = $data['items'] ?? [];
$customer = $data['customer'] ?? [];

if (!$items) jsonResponse(['errors' => ['Корзина пуста']], 422);
foreach (['name','phone','email'] as $f) {
    if (empty($customer[$f])) jsonResponse(['errors' => ["Поле $f обязательно"]], 422);
}

$pdo->beginTransaction();
$total = 0;
$ids = array_column($items, 'id');
$in = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($in)");
$stmt->execute($ids);
$prices = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

foreach ($items as $it) $total += $prices[$it['id']] * $it['quantity'];

$stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, email, address, total) VALUES (?,?,?,?,?,?)");
$stmt->execute([$_SESSION['user_id'] ?? null, $customer['name'], $customer['phone'], $customer['email'], $customer['address'] ?? '', $total]);
$orderId = $pdo->lastInsertId();

$ins = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
foreach ($items as $it) $ins->execute([$orderId, $it['id'], $it['quantity'], $prices[$it['id']]]);

$pdo->commit();
jsonResponse(['success' => true, 'order_id' => $orderId]);
