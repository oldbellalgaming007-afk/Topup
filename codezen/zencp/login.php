<?php
require_once __DIR__ . '/../common/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        
        // Update last login
        $pdo->prepare("UPDATE admin SET last_login = NOW(), ip = ? WHERE id = ?")
            ->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $admin['id']]);
            
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Code Zen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#6C63FF' } } } }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass-card { background: rgba(26,26,46,0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .bg-orbs { position: fixed; inset: 0; z-index: -1; background: #0F0F1A; overflow: hidden;}
        .orb { position: absolute; border-radius: 50%; filter: blur(100px); animation: drift 15s infinite alternate; opacity: 0.6;}
        .orb-1 { width: 500px; height: 500px; background: #6C63FF; top: -200px; right: -200px; }
        .orb-2 { width: 600px; height: 600px; background: #F59E0B; bottom: -200px; left: -200px; }
        @keyframes drift { 100% { transform: translate(100px, 100px); } }
    </style>
</head>
<body class="text-white min-h-screen flex items-center justify-center p-4">
    <div class="bg-orbs"><div class="orb orb-1"></div><div class="orb orb-2"></div></div>
    
    <div class="glass-card w-full max-w-sm rounded-2xl p-8 text-center shadow-2xl relative overflow-hidden" id="loginCard">
        <div class="w-16 h-16 bg-primary rounded-xl mx-auto flex items-center justify-center text-2xl font-bold mb-4 rotate-3 shadow-lg shadow-primary/50">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h1 class="text-2xl font-bold mb-6">Admin Panel</h1>
        
        <form id="adminLogin" class="space-y-4 text-left">
            <div>
                <label class="block text-sm text-gray-400 mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none transition-colors">
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none transition-colors">
            </div>
            
            <button type="submit" class="w-full bg-primary hover:bg-purple-600 text-white font-bold py-3 rounded-lg transition-all mt-4 flex justify-center items-center gap-2">
                <span>Secure Login</span> <i class="fas fa-arrow-right text-sm"></i>
            </button>
        </form>
        <p id="errMsg" class="mt-4 text-red-400 text-sm hidden"></p>
    </div>

    <script>
        document.getElementById('adminLogin').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const msg = document.getElementById('errMsg');
            const card = document.getElementById('loginCard');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';
            
            try {
                const res = await fetch('login.php', { method: 'POST', body: new FormData(e.target) });
                const data = await res.json();
                
                if(data.success) {
                    btn.innerHTML = '<i class="fas fa-check"></i> Success';
                    btn.classList.replace('bg-primary', 'bg-green-500');
                    setTimeout(() => window.location.href = 'index.php', 500);
                } else {
                    msg.innerText = data.message;
                    msg.classList.remove('hidden');
                    btn.innerHTML = 'Secure Login <i class="fas fa-arrow-right"></i>';
                    
                    // Error Shake Animation
                    card.animate([
                        { transform: 'translateX(0)' },
                        { transform: 'translateX(-10px)' },
                        { transform: 'translateX(10px)' },
                        { transform: 'translateX(-10px)' },
                        { transform: 'translateX(0)' }
                    ], { duration: 400, easing: 'ease-in-out' });
                }
            } catch(e) {
                msg.innerText = "Connection error"; msg.classList.remove('hidden');
                btn.innerHTML = 'Secure Login';
            }
        });
    </script>
</body>
</html>
