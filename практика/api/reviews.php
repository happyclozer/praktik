<?php
require __DIR__ . '/../config/db.php';

$stmt = $pdo->query("SELECT user_name, avatar, rating, text FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6");
jsonResponse($stmt->fetchAll());