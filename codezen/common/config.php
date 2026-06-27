<?php
session_start();
// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'codezen_db');

date_default_timezone_set('Asia/Dhaka');

// Connect to DB
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
        die("Database connection failed. Please run install.php");
    }
}

// Security: Prevent typical JS errors by setting basic headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');

// Helper Functions
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatCurrency($amount) {
    global $pdo;
    $symbol = '৳'; // Default
    try {
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'currency_symbol'");
        $stmt->execute();
        $res = $stmt->fetch();
        if ($res) $symbol = $res['value'];
    } catch(Exception $e) {}
    return $symbol . number_format((float)$amount, 2);
}

function timeAgo($datetime, $full = false) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;
    
    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }
    
    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

function generateTxnID() {
    return 'CZ' . strtoupper(uniqid());
}

function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function checkCSRF($token) {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die(json_encode(['success' => false, 'message' => 'CSRF Token Validation Failed']));
    }
}

function logError($message) {
    file_put_contents(__DIR__ . '/../errors.log', date('[Y-m-d H:i:s] ') . $message . PHP_EOL, FILE_APPEND);
}
?>
