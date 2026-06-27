<?php
require_once __DIR__ . '/../../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) die(json_encode(['success'=>false, 'message'=>'Unauthorized']));

$id = $_POST['id'] ?? '';
$name = sanitize($_POST['name']);
$type = $_POST['type'];
$desc = $_POST['description']; // Allow HTML per prompt, though sanitize() could strip it. We will leave HTML.
$rules = $_POST['rules'];
$zone = isset($_POST['zone_required']) ? 1 : 0;
$sort = (int)$_POST['sort_order'];
$status = $_POST['status'];

$image = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    if(in_array(strtolower($ext), ['jpg','jpeg','png','webp'])) {
        $image = uniqid('g_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../../uploads/games/' . $image);
    }
}

if ($id) {
    // Update
    $q = "UPDATE categories SET name=?, type=?, description=?, rules=?, zone_required=?, sort_order=?, status=?";
    $params = [$name, $type, $desc, $rules, $zone, $sort, $status];
    if ($image) {
        $q .= ", image=?";
        $params[] = $image;
    }
    $q .= " WHERE id=?";
    $params[] = $id;
    $pdo->prepare($q)->execute($params);
} else {
    // Insert
    $pdo->prepare("INSERT INTO categories (name, type, description, rules, image, zone_required, status, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())")
        ->execute([$name, $type, $desc, $rules, $image, $zone, $status, $sort]);
}

header("Location: ../game.php");
exit;
?>
