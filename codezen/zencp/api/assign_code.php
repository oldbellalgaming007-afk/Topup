<?php
require_once __DIR__ . '/../../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) die(json_encode(['success'=>false]));

$order_id = (int)$_POST['order_id'];
$code_id = (int)$_POST['code_id'];

if(!$order_id || !$code_id) {
    echo json_encode(['success'=>false, 'message'=>'Missing parameters']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Get code details
    $stmt = $pdo->prepare("SELECT * FROM redeem_codes WHERE id = ? AND status = 'unused' FOR UPDATE");
    $stmt->execute([$code_id]);
    $code = $stmt->fetch();
    
    if(!$code) {
        $pdo->rollBack();
        echo json_encode(['success'=>false, 'message'=>'Code is not available']);
        exit;
    }
    
    // Mark order as completed
    $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ?")->execute([$order_id]);
    
    // Mark code as assigned
    $pdo->prepare("UPDATE redeem_codes SET status = 'assigned', assigned_order_id = ? WHERE id = ?")->execute([$order_id, $code_id]);
    
    // Insert into expired_codes for user history
    $pdo->prepare("INSERT INTO expired_codes (original_code_id, code, cat_id, product_id, used_by_user_id, order_id, expired_at) 
                   SELECT r.id, r.code, r.cat_id, r.product_id, o.user_id, o.id, NOW()
                   FROM redeem_codes r JOIN orders o ON o.id = ? WHERE r.id = ?")
        ->execute([$order_id, $code_id]);
        
    $pdo->commit();
    echo json_encode(['success'=>true, 'message'=>'Voucher code assigned and order completed.']);
} catch(Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success'=>false, 'message'=>'Error occurred']);
}
?>
