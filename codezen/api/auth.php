<?php
require_once __DIR__ . '/../common/config.php';
// Helper function to return JSON response
function jsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                jsonResponse(false, 'Your account is blocked.');
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            jsonResponse(true, 'Login successful');
        } else {
            jsonResponse(false, 'Invalid credentials');
        }
    } else if ($action === 'register') {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];
        
        if ($password !== $confirm) jsonResponse(false, 'Passwords do not match');
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);
        if ($stmt->fetch()) jsonResponse(false, 'Email or Phone already exists');
        
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, phone, email, password, balance, status, created_at) VALUES (?, ?, ?, ?, 0, 'active', NOW())");
        if ($stmt->execute([$name, $phone, $email, $hash])) {
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            jsonResponse(true, 'Registration successful');
        } else {
            jsonResponse(false, 'Registration failed');
        }
    }
}
jsonResponse(false, 'Invalid request');
?>
