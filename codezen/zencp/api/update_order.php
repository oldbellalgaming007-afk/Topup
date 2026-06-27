<?php
require_once __DIR__ . '/../../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) die(json_encode(['success'=>false]));

$id = (int)$_POST['id'];
$status = $_POST['status'];
$note = $_POST['admin_note'] ?? null;

$stmt = $pdo->prepare("UPDATE orders SET status = ?, admin_note = COALESCE(?, admin_note) WHERE id = ?");
if($stmt->execute([$status, $note, $id])) {
    echo json_encode(['success'=>true, 'message'=>'Status updated successfully']);
} else {
    echo json_encode(['success'=>false, 'message'=>'Update failed']);
}
?>
