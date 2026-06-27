<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Code Zen Topup</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6C63FF',
                        primaryHover: '#A855F7',
                        accent: '#F59E0B',
                        darkBg: '#0F0F1A',
                        darkCard: 'rgba(26, 26, 46, 0.6)',
                        lightBg: '#F0F4FF',
                        lightCard: 'rgba(255, 255, 255, 0.7)'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; transition: background-color 0.3s, color 0.3s; }
        
        /* Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .dark .glass-card {
            background: rgba(26, 26, 46, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
        }

        /* Animated Background Orbs */
        .bg-orbs {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1; pointer-events: none; overflow: hidden;
            background-color: #F0F4FF;
        }
        .dark .bg-orbs { background-color: #0F0F1A; }
        
        .orb {
            position: absolute; border-radius: 50%; filter: blur(80px);
            animation: drift 15s infinite alternate ease-in-out;
            opacity: 0.6;
        }
        .orb-1 { width: 400px; height: 400px; background: #6C63FF; top: -100px; left: -100px; }
        .orb-2 { width: 500px; height: 500px; background: #A855F7; bottom: -150px; right: -150px; animation-delay: -5s; }
        .orb-3 { width: 300px; height: 300px; background: #F59E0B; top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: -10s; opacity: 0.3; }

        @keyframes drift {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 50px) scale(1.1); }
        }

        /* Utils */
        .no-select { user-select: none; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #6C63FF; border-radius: 10px; }
        
        /* Marquee */
        .marquee-container { overflow: hidden; white-space: nowrap; }
        .marquee-text { display: inline-block; animation: marquee 15s linear infinite; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

        /* Loader */
        .loader-dots div { animation-timing-function: cubic-bezier(0, 1, 1, 0); }
        .loader-dots div:nth-child(1) { left: 8px; animation: loader-dots1 0.6s infinite; }
        .loader-dots div:nth-child(2) { left: 8px; animation: loader-dots2 0.6s infinite; }
        .loader-dots div:nth-child(3) { left: 32px; animation: loader-dots2 0.6s infinite; }
        .loader-dots div:nth-child(4) { left: 56px; animation: loader-dots3 0.6s infinite; }
        @keyframes loader-dots1 { 0% { transform: scale(0); } 100% { transform: scale(1); } }
        @keyframes loader-dots3 { 0% { transform: scale(1); } 100% { transform: scale(0); } }
        @keyframes loader-dots2 { 0% { transform: translate(0, 0); } 100% { transform: translate(24px, 0); } }
    </style>
</head>
<body class="text-gray-800 dark:text-gray-100 min-h-screen flex flex-col no-select transition-colors duration-300">
    <!-- Animated BG -->
    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    
    <!-- Top Header -->
    <header class="fixed top-0 w-full z-40 glass-card">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button id="sidebarToggle" class="text-xl p-2 md:hidden"><i class="fas fa-bars"></i></button>
                <a href="index.php" class="font-bold text-xl bg-gradient-to-r from-primary to-primaryHover text-transparent bg-clip-text">Code Zen</a>
            </div>
            
            <div class="hidden md:block flex-1 max-w-md mx-8 marquee-container text-sm font-medium">
                <span class="marquee-text">🚀 Welcome to Code Zen Topup! Get instant gaming top-ups and vouchers 24/7. 🎮</span>
            </div>
            
            <div class="flex items-center gap-4">
                <button id="themeToggle" class="text-xl p-2 hover:text-primary transition-colors">
                    <i class="fas fa-moon"></i>
                </button>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="addmoney.php" class="flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
                        <i class="fas fa-wallet text-primary"></i>
                        <span class="font-bold">৳0.00</span> <!-- Will update via JS -->
                    </a>
                    <a href="profile.php" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white font-bold">
                        <?= substr($_SESSION['user_name'] ?? 'U', 0, 1) ?>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="bg-primary hover:bg-primaryHover text-white px-4 py-1.5 rounded-full font-medium transition-all transform hover:scale-105">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <!-- Main Content Padding -->
    <main class="pt-20 pb-24 flex-grow w-full max-w-7xl mx-auto px-4">
