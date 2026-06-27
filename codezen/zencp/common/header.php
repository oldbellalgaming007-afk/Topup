<?php
require_once __DIR__ . '/../../common/config.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZenCP - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6C63FF', darkBg: '#0F0F1A', darkCard: '#1A1A2E'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0F0F1A; color: white; overflow-x: hidden; }
        .glass-panel { background: rgba(26,26,46,0.9); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); }
        .sidebar { transition: transform 0.3s ease; }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .sidebar.open { transform: translateX(0); } }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #6C63FF; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen">

<!-- Sidebar -->
<aside id="sidebar" class="sidebar fixed md:relative z-50 w-64 h-full glass-panel flex flex-col border-r border-white/10 shadow-2xl">
    <div class="h-16 flex items-center justify-between px-6 border-b border-white/5">
        <div class="font-bold text-xl text-primary flex items-center gap-2">
            <i class="fas fa-shield-alt"></i> ZenCP
        </div>
        <button class="md:hidden text-gray-400 hover:text-white" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
    </div>
    
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <?php
        $nav = [
            ['index.php', 'fas fa-home', 'Dashboard'],
            ['game.php', 'fas fa-gamepad', 'Games'],
            ['product.php', 'fas fa-box', 'Products'],
            ['order.php', 'fas fa-shopping-cart', 'Orders'],
            ['user.php', 'fas fa-users', 'Users'],
            ['sliders.php', 'fas fa-images', 'Sliders'],
            ['paymentmethod.php', 'fas fa-credit-card', 'Payments'],
            ['redeemcode.php', 'fas fa-ticket-alt', 'Redeem Codes'],
            ['coupon.php', 'fas fa-tags', 'Coupons'],
            ['analytics.php', 'fas fa-chart-line', 'Analytics'],
            ['notifications.php', 'fas fa-bell', 'Notifications'],
            ['activitylog.php', 'fas fa-history', 'Activity Log'],
            ['appearance.php', 'fas fa-paint-brush', 'Appearance'],
            ['backup.php', 'fas fa-database', 'Backup DB'],
            ['setting.php', 'fas fa-cog', 'Settings'],
        ];
        $current = basename($_SERVER['PHP_SELF']);
        foreach ($nav as $item):
            $active = $current === $item[0] ? 'bg-primary/20 text-primary border-l-4 border-primary' : 'text-gray-400 hover:bg-white/5 hover:text-white';
        ?>
        <a href="<?= $item[0] ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $active ?>">
            <i class="<?= $item[1] ?> w-5 text-center"></i>
            <span class="font-medium text-sm"><?= $item[2] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    
    <div class="p-4 border-t border-white/5">
        <a href="logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 px-3 py-2 text-sm font-medium transition-colors">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- Main Content wrapper -->
<div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden relative">
    
    <!-- Topbar -->
    <header class="h-16 glass-panel border-b border-white/10 flex items-center justify-between px-4 z-40">
        <button class="md:hidden text-gray-400 hover:text-white p-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        
        <div class="flex items-center gap-4 ml-auto">
            <a href="../index.php" target="_blank" class="text-sm text-gray-400 hover:text-white flex items-center gap-1">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
            
            <button class="relative p-2 text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-bell"></i>
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>
            
            <div class="flex items-center gap-2 pl-4 border-l border-white/10">
                <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center text-primary border border-primary/30">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="hidden md:block">
                    <p class="text-xs font-bold leading-none">Admin</p>
                    <p class="text-[10px] text-green-400 leading-none mt-1">● Online</p>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Page Content Scrollable Area -->
    <main class="flex-1 overflow-y-auto p-4 md:p-6 pb-20 relative" id="mainContent">
        <!-- Floating Animated background specific for main content area -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none opacity-30">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary/20 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-500/20 rounded-full blur-[100px]"></div>
        </div>
        <div class="relative z-10 h-full">
