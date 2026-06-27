<?php
require_once __DIR__ . '/common/config.php';

$message = '';
$installed = file_exists(__DIR__ . '/install.lock');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create DB
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
        $pdo->exec("USE `" . DB_NAME . "`");
        
        // SQL Schema
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), phone VARCHAR(20), email VARCHAR(100),
            password VARCHAR(255), balance DECIMAL(10,2) DEFAULT 0, avatar VARCHAR(255),
            status ENUM('active', 'blocked') DEFAULT 'active', support_pin VARCHAR(10), created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(255),
            last_login DATETIME, ip VARCHAR(50), created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS admin_logs (
            id INT AUTO_INCREMENT PRIMARY KEY, admin_id INT, action VARCHAR(100), detail TEXT,
            ip VARCHAR(50), created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), type ENUM('uid', 'voucher') DEFAULT 'uid',
            description TEXT, rules TEXT, image VARCHAR(255), zone_required TINYINT(1) DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active', sort_order INT DEFAULT 0, created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY, cat_id INT, name VARCHAR(100), price DECIMAL(10,2),
            stock INT DEFAULT -1, sort_order INT DEFAULT 0, featured TINYINT(1) DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active', created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS sliders (
            id INT AUTO_INCREMENT PRIMARY KEY, image VARCHAR(255), link VARCHAR(255),
            sort_order INT DEFAULT 0, status ENUM('active', 'inactive') DEFAULT 'active', created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY, `key` VARCHAR(100) UNIQUE, `value` TEXT
        );
        CREATE TABLE IF NOT EXISTS payment_methods (
            id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), logo VARCHAR(255), qr_image VARCHAR(255),
            number VARCHAR(50), description TEXT, status ENUM('active', 'inactive') DEFAULT 'active',
            sort_order INT DEFAULT 0, created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS wallet_topup (
            id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, amount DECIMAL(10,2), method_id INT,
            sender_number VARCHAR(50), trx_id VARCHAR(100), status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            note TEXT, created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY, order_code VARCHAR(50), user_id INT, cat_id INT, product_id INT,
            quantity INT, total_amount DECIMAL(10,2), player_uid VARCHAR(100), zone_id VARCHAR(50),
            payment_method ENUM('wallet', 'instant'), payment_method_id INT, trx_id VARCHAR(100),
            sender_number VARCHAR(50), status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
            admin_note TEXT, created_at DATETIME
        );
        CREATE TABLE IF NOT EXISTS redeem_codes (
            id INT AUTO_INCREMENT PRIMARY KEY, cat_id INT, product_id INT, code VARCHAR(255),
            status ENUM('unused', 'assigned', 'used') DEFAULT 'unused', assigned_order_id INT,
            created_at DATETIME, used_at DATETIME
        );
        ";
        $pdo->exec($sql);
        
        // Default Admin
        $hash = password_hash('codezen@2025', PASSWORD_BCRYPT);
        $pdo->exec("INSERT INTO admin (username, password, created_at) VALUES ('admin', '$hash', NOW())");
        
        // Default Settings
        $settings = [
            'site_name' => 'Code Zen Topup', 'currency_symbol' => '৳',
            'fab_link' => 'https://t.me/codezen', 'theme_primary' => '#6C63FF'
        ];
        $stmt = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)");
        foreach ($settings as $k => $v) { $stmt->execute([$k, $v]); }
        
        // Create Dirs
        @mkdir(__DIR__ . '/uploads/games', 0777, true);
        @mkdir(__DIR__ . '/uploads/sliders', 0777, true);
        @mkdir(__DIR__ . '/uploads/payments', 0777, true);
        @mkdir(__DIR__ . '/uploads/avatars', 0777, true);
        
        file_put_contents(__DIR__ . '/install.lock', 'installed');
        $message = "Installation Successful!";
        $installed = true;
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Install Code Zen Topup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen">
    <div class="bg-gray-800 p-8 rounded-xl shadow-2xl max-w-md w-full text-center border border-gray-700">
        <h1 class="text-3xl font-bold mb-6 text-purple-500">Code Zen Installer</h1>
        <?php if ($message): ?>
            <div class="p-4 mb-6 rounded bg-gray-700 text-green-400 font-medium"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if ($installed): ?>
            <p class="mb-6">The system is already installed.</p>
            <a href="zencp/login.php" class="block w-full py-3 bg-purple-600 hover:bg-purple-700 rounded-lg font-bold">Go to Admin Panel</a>
        <?php else: ?>
            <form method="POST">
                <p class="mb-6 text-gray-400">Click below to install database tables, default data, and folders.</p>
                <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 rounded-lg font-bold shadow-lg shadow-purple-500/30">Install Now</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
