<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
?>

<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold flex items-center gap-3">
                <i class="fas fa-box text-primary"></i> My Orders
            </h1>
            <p class="text-gray-400 mt-1">Track and manage your recent purchases</p>
        </div>
        <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
            <a href="?status=all" class="px-4 py-2 rounded-full text-sm font-bold whitespace-nowrap <?= (!isset($_GET['status']) || $_GET['status']=='all') ? 'bg-primary text-white' : 'bg-white/10 text-gray-300 hover:bg-white/20' ?>">All Orders</a>
            <a href="?status=pending" class="px-4 py-2 rounded-full text-sm font-bold whitespace-nowrap <?= (isset($_GET['status']) && $_GET['status']=='pending') ? 'bg-amber-500 text-white' : 'bg-white/10 text-gray-300 hover:bg-white/20' ?>">Pending</a>
            <a href="?status=completed" class="px-4 py-2 rounded-full text-sm font-bold whitespace-nowrap <?= (isset($_GET['status']) && $_GET['status']=='completed') ? 'bg-green-500 text-white' : 'bg-white/10 text-gray-300 hover:bg-white/20' ?>">Completed</a>
        </div>
    </div>

    <div class="space-y-4">
        <?php
        $status_filter = $_GET['status'] ?? 'all';
        $sql = "SELECT o.*, c.name as game_name, c.image, c.type as game_type, p.name as product_name FROM orders o JOIN categories c ON o.cat_id = c.id JOIN products p ON o.product_id = p.id WHERE o.user_id = ?";
        $params = [$_SESSION['user_id']];
        if ($status_filter !== 'all') {
            $sql .= " AND o.status = ?";
            $params[] = $status_filter;
        }
        $sql .= " ORDER BY o.id DESC LIMIT 50";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
        
        if(count($orders) === 0):
        ?>
        <div class="glass-card rounded-2xl p-12 text-center border border-white/5">
            <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center text-4xl text-gray-500 mx-auto mb-4"><i class="fas fa-box-open"></i></div>
            <h2 class="text-xl font-bold mb-2">No Orders Found</h2>
            <p class="text-gray-400 mb-6">Looks like you haven't made any purchases yet.</p>
            <a href="index.php" class="bg-primary hover:bg-primaryHover text-white px-6 py-2 rounded-lg font-bold inline-block transition-colors">Start Shopping</a>
        </div>
        <?php else: foreach($orders as $o): 
            $statusColors = [
                'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                'processing' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                'completed' => 'bg-green-500/10 text-green-500 border-green-500/20',
                'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20'
            ];
            $sc = $statusColors[$o['status']];
        ?>
        <div class="glass-card rounded-2xl p-4 md:p-6 border border-white/10 hover:border-white/20 transition-colors">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 border-b border-white/5 pb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-black/30 px-3 py-1.5 rounded-lg border border-white/5 font-mono text-sm">
                        #<?= $o['order_code'] ?>
                    </div>
                    <span class="text-xs text-gray-400"><i class="far fa-clock"></i> <?= timeAgo($o['created_at']) ?></span>
                </div>
                <div class="border <?= $sc ?> px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider inline-flex items-center w-max">
                    <span class="w-2 h-2 rounded-full bg-current mr-2 animate-pulse"></span>
                    <?= $o['status'] ?>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row gap-4 md:gap-6 items-start md:items-center">
                <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-white/10">
                    <img src="<?= $o['image'] ? 'uploads/games/'.$o['image'] : 'https://placehold.co/100' ?>" class="w-full h-full object-cover">
                </div>
                
                <div class="flex-1">
                    <h3 class="font-bold text-lg leading-tight"><?= sanitize($o['game_name']) ?></h3>
                    <div class="text-primary font-bold mb-1"><?= sanitize($o['product_name']) ?> <span class="text-gray-400 text-sm font-normal">x <?= $o['quantity'] ?></span></div>
                    
                    <?php if($o['game_type'] === 'uid'): ?>
                    <div class="text-xs text-gray-400 bg-black/20 p-2 rounded-lg border border-white/5 mt-2 max-w-sm">
                        <span class="font-mono text-gray-200">UID: <?= sanitize($o['player_uid']) ?></span>
                        <?php if($o['zone_id']): ?> | Zone: <?= sanitize($o['zone_id']) ?><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="w-full md:w-auto text-left md:text-right border-t md:border-t-0 border-white/5 pt-4 md:pt-0">
                    <div class="text-sm text-gray-400 mb-1">Total Paid</div>
                    <div class="text-2xl font-bold text-white">৳<?= $o['total_amount'] ?></div>
                    <div class="text-xs text-gray-500 uppercase mt-1">Via <?= $o['payment_method'] ?></div>
                </div>
            </div>
            
            <!-- Complete Action Buttons -->
            <?php if($o['status'] === 'completed' && $o['game_type'] === 'voucher'): ?>
            <div class="mt-4 pt-4 border-t border-white/5 flex justify-end">
                <a href="mycode.php?order=<?= $o['id'] ?>" class="bg-gradient-to-r from-primary to-purple-600 hover:from-primaryHover hover:to-purple-500 text-white px-6 py-2 rounded-lg font-bold text-sm shadow-lg shadow-primary/30 flex items-center gap-2 transition-transform hover:scale-105">
                    <i class="fas fa-gift"></i> View Voucher Code
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/common/footer.php'; ?>
