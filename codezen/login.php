<?php
require_once __DIR__ . '/common/config.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Code Zen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { primary: '#6C63FF', darkBg: '#0F0F1A' }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass-card {
            background: rgba(26, 26, 46, 0.6); backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        }
        .bg-orbs { position: fixed; inset: 0; z-index: -1; background: #0F0F1A; overflow: hidden;}
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); animation: drift 15s infinite alternate; opacity: 0.5;}
        .orb-1 { width: 400px; height: 400px; background: #6C63FF; top: -100px; left: -100px; }
        .orb-2 { width: 500px; height: 500px; background: #A855F7; bottom: -100px; right: -100px; animation-delay:-5s;}
        @keyframes drift { 100% { transform: translate(50px, 50px); } }
        .input-field { background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); color: white; transition: all 0.3s; }
        .input-field:focus { border-color: #6C63FF; box-shadow: 0 0 10px rgba(108,99,255,0.2); outline: none; }
    </style>
</head>
<body class="text-white min-h-screen flex items-center justify-center p-4 relative font-sans">
    <div class="bg-orbs"><div class="orb orb-1"></div><div class="orb orb-2"></div></div>
    
    <div class="glass-card w-full max-w-md rounded-2xl p-8 transform transition-all">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-primary to-purple-400 bg-clip-text text-transparent">Code Zen</h1>
            <p class="text-gray-400 mt-2 text-sm">Welcome back, gamer!</p>
        </div>
        
        <!-- Tabs -->
        <div class="flex bg-black/30 rounded-lg p-1 mb-6 relative">
            <div id="tabIndicator" class="absolute h-[calc(100%-8px)] w-[calc(50%-4px)] bg-primary rounded-md transition-transform duration-300 top-1 left-1"></div>
            <button onclick="switchTab('login')" class="flex-1 py-2 text-sm font-medium z-10 relative">Login</button>
            <button onclick="switchTab('register')" class="flex-1 py-2 text-sm font-medium z-10 relative">Register</button>
        </div>
        
        <!-- Login Form -->
        <form id="loginForm" class="space-y-4" onsubmit="handleAuth(event, 'login')">
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="email" placeholder="Email or Phone" required class="input-field w-full rounded-xl py-3 pl-10 pr-4">
            </div>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password" name="password" placeholder="Password" required class="input-field w-full rounded-xl py-3 pl-10 pr-10">
                <i class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer" onclick="togglePass(this)"></i>
            </div>
            <div class="text-right"><a href="#" class="text-xs text-primary hover:underline">Forgot Password?</a></div>
            <button type="submit" class="w-full bg-primary hover:bg-purple-600 text-white font-bold py-3 rounded-xl transition-all hover:scale-[1.02] hover:shadow-lg shadow-primary/30 flex justify-center items-center gap-2">
                <span>Login</span>
            </button>
        </form>
        
        <!-- Register Form (Hidden) -->
        <form id="registerForm" class="space-y-4 hidden" onsubmit="handleAuth(event, 'register')">
            <div class="relative">
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="name" placeholder="Full Name" required class="input-field w-full rounded-xl py-3 pl-10 pr-4">
            </div>
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="email" name="email" placeholder="Email Address" required class="input-field w-full rounded-xl py-3 pl-10 pr-4">
            </div>
            <div class="relative">
                <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="phone" placeholder="Phone Number" required class="input-field w-full rounded-xl py-3 pl-10 pr-4">
            </div>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password" name="password" placeholder="Password" required class="input-field w-full rounded-xl py-3 pl-10 pr-10">
            </div>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required class="input-field w-full rounded-xl py-3 pl-10 pr-10">
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-purple-600 text-white font-bold py-3 rounded-xl transition-all hover:scale-[1.02] hover:shadow-lg shadow-primary/30">
                Create Account
            </button>
        </form>
        
        <p id="authMsg" class="mt-4 text-center text-sm text-red-400 hidden"></p>
    </div>

    <script>
        function switchTab(tab) {
            const ind = document.getElementById('tabIndicator');
            const login = document.getElementById('loginForm');
            const reg = document.getElementById('registerForm');
            
            if (tab === 'login') {
                ind.style.transform = 'translateX(0)';
                login.classList.remove('hidden'); reg.classList.add('hidden');
            } else {
                ind.style.transform = 'translateX(100%)';
                login.classList.add('hidden'); reg.classList.remove('hidden');
            }
        }
        
        function togglePass(icon) {
            const inp = icon.previousElementSibling;
            if (inp.type === 'password') { inp.type = 'text'; icon.classList.replace('fa-eye', 'fa-eye-slash'); }
            else { inp.type = 'password'; icon.classList.replace('fa-eye-slash', 'fa-eye'); }
        }
        
        async function handleAuth(e, action) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            const msg = document.getElementById('authMsg');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            
            const formData = new FormData(form);
            formData.append('action', action);
            
            try {
                const res = await fetch('api/auth.php', { method: 'POST', body: formData });
                const data = await res.json();
                
                if (data.success) {
                    msg.className = "mt-4 text-center text-sm text-green-400";
                    msg.innerText = "Success! Redirecting...";
                    msg.classList.remove('hidden');
                    setTimeout(() => window.location.href = 'index.php', 1000);
                } else {
                    msg.className = "mt-4 text-center text-sm text-red-400";
                    msg.innerText = data.message;
                    msg.classList.remove('hidden');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (err) {
                msg.innerText = "Network error. Try again.";
                msg.classList.remove('hidden');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
