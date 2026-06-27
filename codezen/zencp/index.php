<?php
require_once __DIR__ . '/common/header.php';

// Quick stats queries
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'pending_orders' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(),
    'revenue' => $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status='completed'")->fetchColumn(),
    'games' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
];
?>

<div class="mb-6 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="text-gray-400 text-sm">Welcome back, here's what's happening today.</p>
    </div>
    <div class="text-sm font-medium text-gray-400 bg-white/5 px-3 py-1.5 rounded-lg border border-white/10">
        <i class="far fa-clock"></i> <?= date('D, d M Y') ?>
    </div>
</div>

<!-- KPI Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <!-- Card 1 -->
    <div class="glass-panel p-4 rounded-xl border-l-4 border-primary relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Total Users</p>
                <h3 class="text-2xl font-bold"><?= number_format($stats['users']) ?></h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="glass-panel p-4 rounded-xl border-l-4 border-amber-500 relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Pending Orders</p>
                <h3 class="text-2xl font-bold"><?= number_format($stats['pending_orders']) ?></h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                <i class="fas fa-clock text-xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="glass-panel p-4 rounded-xl border-l-4 border-green-500 relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Total Revenue</p>
                <h3 class="text-2xl font-bold">৳<?= number_format($stats['revenue'], 2) ?></h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center text-green-500 group-hover:scale-110 transition-transform">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card 4 -->
    <div class="glass-panel p-4 rounded-xl border-l-4 border-blue-500 relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Active Games</p>
                <h3 class="text-2xl font-bold"><?= number_format($stats['games']) ?></h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                <i class="fas fa-gamepad text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Orders (Spans 2 cols) -->
    <div class="lg:col-span-2 glass-panel rounded-xl border border-white/5 overflow-hidden flex flex-col h-[400px]">
        <div class="p-4 border-b border-white/5 flex justify-between items-center bg-black/20">
            <h3 class="font-bold">Recent Orders</h3>
            <a href="order.php" class="text-xs text-primary hover:underline">View All</a>
        </div>
        <div class="flex-1 overflow-auto p-0">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-black/40 text-gray-400 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 font-medium">Order ID</th>
                        <th class="px-4 py-3 font-medium">User</th>
                        <th class="px-4 py-3 font-medium">Amount</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php
                    $orders = $pdo->query("
                        SELECT o.*, u.name as user_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.id DESC LIMIT 5
                    ")->fetchAll();
                    
                    if(empty($orders)):
                    ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No recent orders</td></tr>
                    <?php else: foreach($orders as $o): 
                        $statusColors = [
                            'pending' => 'text-amber-500 bg-amber-500/10 border-amber-500/20',
                            'processing' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                            'completed' => 'text-green-500 bg-green-500/10 border-green-500/20',
                            'cancelled' => 'text-red-500 bg-red-500/10 border-red-500/20'
                        ];
                        $badgeClass = $statusColors[$o['status']] ?? 'text-gray-400 bg-gray-500/10';
                    ?>
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-300">#<?= $o['order_code'] ?></td>
                        <td class="px-4 py-3"><?= sanitize($o['user_name']) ?></td>
                        <td class="px-4 py-3 font-medium">৳<?= $o['total_amount'] ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-[10px] uppercase font-bold border <?= $badgeClass ?>">
                                <?= $o['status'] ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="order_detail.php?id=<?= $o['id'] ?>" class="text-primary hover:text-primaryHover bg-primary/10 p-1.5 rounded">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Quick Actions (1 col) -->
    <div class="glass-panel rounded-xl border border-white/5 p-4 flex flex-col h-[400px]">
        <h3 class="font-bold mb-4 flex items-center gap-2"><i class="fas fa-bolt text-yellow-500"></i> Quick Actions</h3>
        <div class="grid grid-cols-2 gap-3">
            <a href="game.php" class="bg-black/30 hover:bg-primary/20 border border-white/5 rounded-lg p-3 text-center transition-all group">
                <i class="fas fa-plus-circle text-primary text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                <div class="text-xs font-medium text-gray-300">Add Game</div>
            </a>
            <a href="product.php" class="bg-black/30 hover:bg-blue-500/20 border border-white/5 rounded-lg p-3 text-center transition-all group">
                <i class="fas fa-box-open text-blue-500 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                <div class="text-xs font-medium text-gray-300">Add Product</div>
            </a>
            <a href="order.php" class="bg-black/30 hover:bg-amber-500/20 border border-white/5 rounded-lg p-3 text-center transition-all group">
                <i class="fas fa-clipboard-list text-amber-500 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                <div class="text-xs font-medium text-gray-300">Manage Orders</div>
            </a>
            <a href="setting.php" class="bg-black/30 hover:bg-gray-500/20 border border-white/5 rounded-lg p-3 text-center transition-all group">
                <i class="fas fa-cogs text-gray-400 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                <div class="text-xs font-medium text-gray-300">Settings</div>
            </a>
        </div>
        
        <div class="mt-auto">
            <div class="bg-gradient-to-r from-primary/20 to-purple-500/20 rounded-lg p-4 border border-primary/30">
                <h4 class="text-sm font-bold text-white mb-1">Code Zen Pro</h4>
                <p class="text-[10px] text-gray-300 mb-2">You are running the latest stable version of Code Zen CMS.</p>
                <div class="w-full bg-black/50 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-primary w-full h-full"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/common/footer.php'; ?>
