<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="glass-card rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 relative overflow-hidden">
        <!-- Glow -->
        <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-primary/20 rounded-full blur-[80px]"></div>
        
        <div class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-white/10 bg-primary/20 flex items-center justify-center text-4xl md:text-5xl text-primary font-bold shadow-xl shrink-0 overflow-hidden relative group">
            <?php if($user['avatar']): ?>
            <img src="uploads/avatars/<?= $user['avatar'] ?>" class="w-full h-full object-cover">
            <?php else: ?>
            <?= substr($user['name'], 0, 1) ?>
            <?php endif; ?>
            
            <label class="absolute inset-0 bg-black/60 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                <i class="fas fa-camera"></i>
                <input type="file" class="hidden" accept="image/*">
            </label>
        </div>
        
        <div class="text-center md:text-left flex-1 z-10">
            <h1 class="text-2xl md:text-3xl font-bold mb-1"><?= sanitize($user['name']) ?></h1>
            <p class="text-gray-400 mb-4 flex items-center justify-center md:justify-start gap-3">
                <span><i class="fas fa-envelope"></i> <?= sanitize($user['email']) ?></span>
                <span><i class="fas fa-phone"></i> <?= sanitize($user['phone']) ?></span>
            </p>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                <button class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
                <a href="logout.php" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-4 py-2 rounded-lg text-sm font-medium transition-colors border border-red-500/20">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="bg-black/30 p-5 rounded-2xl border border-white/5 text-center min-w-[200px] z-10">
            <p class="text-sm text-gray-400 mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold text-primary">৳<?= $user['balance'] ?></h2>
            <a href="addmoney.php" class="mt-3 block w-full bg-primary/20 text-primary hover:bg-primary/30 py-2 rounded-lg text-sm font-bold transition-colors">
                + Add Money
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Stats -->
        <div class="space-y-6">
            <?php
            $ordersCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE user_id=".$user['id'])->fetchColumn();
            $totalSpent = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='completed' AND user_id=".$user['id'])->fetchColumn();
            ?>
            <div class="glass-card p-5 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <div class="text-xs text-gray-400 uppercase font-bold">Total Orders</div>
                    <div class="text-xl font-bold"><?= $ordersCount ?></div>
                </div>
            </div>
            <div class="glass-card p-5 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-500/20 text-green-400 flex items-center justify-center text-xl"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="text-xs text-gray-400 uppercase font-bold">Total Spent</div>
                    <div class="text-xl font-bold">৳<?= number_format($totalSpent,2) ?></div>
                </div>
            </div>
            
            <div class="glass-card p-5 rounded-2xl">
                <h3 class="font-bold mb-4 border-b border-white/5 pb-2"><i class="fas fa-lock text-gray-400"></i> Change Password</h3>
                <form class="space-y-3">
                    <input type="password" placeholder="Current Password" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-sm text-white focus:border-primary focus:outline-none">
                    <input type="password" placeholder="New Password" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-sm text-white focus:border-primary focus:outline-none">
                    <button type="button" class="w-full bg-white/10 hover:bg-white/20 py-2.5 rounded-lg text-sm font-bold transition-colors">Update Password</button>
                </form>
            </div>
        </div>
        
        <!-- Payment History -->
        <div class="md:col-span-2 glass-card rounded-2xl overflow-hidden flex flex-col">
            <div class="p-5 border-b border-white/10 flex justify-between items-center bg-black/20">
                <h3 class="font-bold flex items-center gap-2"><i class="fas fa-history text-primary"></i> Wallet Top-Up History</h3>
            </div>
            
            <div class="flex-1 overflow-auto p-4 space-y-3">
                <?php
                $topups = $pdo->query("SELECT w.*, p.name as method_name FROM wallet_topup w JOIN payment_methods p ON w.method_id=p.id WHERE w.user_id=".$user['id']." ORDER BY w.id DESC LIMIT 10")->fetchAll();
                if(empty($topups)):
                ?>
                <div class="text-center py-8 text-gray-500">No top-up history found.</div>
                <?php else: foreach($topups as $t): 
                    $sc = ['pending'=>'text-amber-500', 'approved'=>'text-green-500', 'rejected'=>'text-red-500'][$t['status']];
                ?>
                <div class="bg-black/20 border border-white/5 rounded-xl p-4 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-400"><i class="fas fa-exchange-alt"></i></div>
                        <div>
                            <div class="font-bold text-sm">Add Money via <?= $t['method_name'] ?></div>
                            <div class="text-xs text-gray-500 font-mono">TrxID: <?= $t['trx_id'] ?> | <?= date('d M Y, h:i A', strtotime($t['created_at'])) ?></div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-white">৳<?= $t['amount'] ?></div>
                        <div class="text-[10px] font-bold uppercase <?= $sc ?>"><?= $t['status'] ?></div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/common/footer.php'; ?>
