<?php
require_once __DIR__ . '/../common/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $method_id = (int)$_POST['method_id'];
    $amount = (float)$_POST['amount'];
    $sender = sanitize($_POST['sender_number']);
    $trx_id = sanitize($_POST['trx_id']);
    
    // Basic validation
    if (empty($sender) || empty($trx_id) || !$method_id) {
        echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
        exit;
    }
    
    // Check if TrxID already used
    $stmt = $pdo->prepare("SELECT id FROM orders WHERE trx_id = ? AND payment_method='instant' UNION SELECT id FROM wallet_topup WHERE trx_id = ?");
    $stmt->execute([$trx_id, $trx_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This Transaction ID has already been used.']);
        exit;
    }
    
    try {
        $pdo->beginTransaction();
        
        if ($type === 'wallet') {
            $stmt = $pdo->prepare("INSERT INTO wallet_topup (user_id, amount, method_id, sender_number, trx_id, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$_SESSION['user_id'], $amount, $method_id, $sender, $trx_id]);
            $redirect = 'profile.php';
            $msg = 'Top-up request submitted. It will be verified shortly.';
        } else {
            $game_id = (int)$_POST['game_id'];
            $product_id = (int)$_POST['product_id'];
            $qty = (int)$_POST['qty'];
            $player_uid = $_POST['player_uid'] ?? null;
            $zone_id = $_POST['zone_id'] ?? null;
            
            $order_code = generateTxnID();
            
            $stmt = $pdo->prepare("INSERT INTO orders (order_code, user_id, cat_id, product_id, quantity, total_amount, player_uid, zone_id, payment_method, payment_method_id, trx_id, sender_number, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'instant', ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$order_code, $_SESSION['user_id'], $game_id, $product_id, $qty, $amount, $player_uid, $zone_id, $method_id, $trx_id, $sender]);
            $redirect = 'order.php';
            $msg = 'Order placed successfully and is pending verification.';
        }
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => $msg, 'redirect' => $redirect]);
        
    } catch(Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Server error occurred.']);
    }
}
?>
