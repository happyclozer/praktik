<?php
// api/products.php
require __DIR__ . '/../config/db.php';
$stmt = $pdo->query("SELECT * FROM products WHERE is_active = 1 ORDER BY id");
jsonResponse($stmt->fetchAll());