<?php
require_once __DIR__ . '/../../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) die(json_encode(['success'=>false]));

// Update Admin Password if provided
if(!empty($_POST['admin_pass_new']) && !empty($_POST['admin_pass_confirm'])) {
    if($_POST['admin_pass_new'] === $_POST['admin_pass_confirm']) {
        $hash = password_hash($_POST['admin_pass_new'], PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE admin SET password = ? WHERE id = ?")->execute([$hash, $_SESSION['admin_id']]);
    } else {
        echo json_encode(['success'=>false, 'message'=>'Passwords do not match']);
        exit;
    }
}

// Update settings
if(isset($_POST['settings']) && is_array($_POST['settings'])) {
    $stmt = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)");
    foreach($_POST['settings'] as $key => $value) {
        $stmt->execute([$key, $value]);
    }
}

echo json_encode(['success'=>true, 'message'=>'Settings saved successfully']);
?>
