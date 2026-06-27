<?php
require_once __DIR__ . '/../../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) die("Unauthorized");

$id = $_POST['id'] ?? '';
$cat_id = (int)$_POST['cat_id'];
$name = sanitize($_POST['name']);
$price = (float)$_POST['price'];
$sort_order = (int)$_POST['sort_order'];
$featured = isset($_POST['featured']) ? 1 : 0;
$status = $_POST['status'];

if ($id) {
    $pdo->prepare("UPDATE products SET cat_id=?, name=?, price=?, sort_order=?, featured=?, status=? WHERE id=?")
        ->execute([$cat_id, $name, $price, $sort_order, $featured, $status, $id]);
} else {
    $pdo->prepare("INSERT INTO products (cat_id, name, price, sort_order, featured, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())")
        ->execute([$cat_id, $name, $price, $sort_order, $featured, $status]);
}

header("Location: ../product.php" . (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'game_id=') !== false ? '?game_id='.$cat_id : ''));
exit;
?>
