<?php
require __DIR__ . '/../config/db.php';

$category = $_GET['category'] ?? 'all';
$sort     = $_GET['sort'] ?? 'default';

$sql = "SELECT p.*, c.slug AS category_slug
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1";
$params = [];

if ($category !== 'all') {
    $sql .= " AND c.slug = :cat";
    $params[':cat'] = $category;
}

switch ($sort) {
    case 'price-asc':  $sql .= " ORDER BY p.price ASC"; break;
    case 'price-desc': $sql .= " ORDER BY p.price DESC"; break;
    case 'name':       $sql .= " ORDER BY p.name ASC"; break;
    default:           $sql .= " ORDER BY p.id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
jsonResponse($stmt->fetchAll());