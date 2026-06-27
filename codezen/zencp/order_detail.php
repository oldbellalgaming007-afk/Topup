<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.phone, u.email, u.balance, c.name as game_name, c.type as game_type, c.image, p.name as product_name, p.price, pm.name as pm_name FROM orders o JOIN users u ON o.user_id = u.id JOIN categories c ON o.cat_id = c.id JOIN products p ON o.product_id = p.id LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if(!$order) die("Order not found");

$sc = [
    'pending' => 'text-amber-500 bg-amber-500/10 border-amber-500/20',
    'processing' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
    'completed' => 'text-green-500 bg-green-500/10 border-green-500/20',
    'cancelled' => 'text-red-500 bg-red-500/10 border-red-500/20'
][$order['status']];
?>

<div class="flex justify-between items-center mb-6">
    <div class="flex items-center gap-4">
        <a href="order.php" class="w-10 h-10 bg-white/5 hover:bg-white/10 rounded-full flex items-center justify-center transition-colors"><i class="fas fa-arrow-left"></i></a>
        <div>
            <h2 class="text-2xl font-bold">Order #<?= $order['order_code'] ?></h2>
            <p class="text-sm text-gray-400"><?= date('l, d M Y - h:i A', strtotime($order['created_at'])) ?></p>
        </div>
    </div>
    
    <div class="border <?= $sc ?> px-4 py-1.5 rounded-full font-bold uppercase tracking-widest text-sm inline-flex items-center">
        <span class="w-2 h-2 rounded-full bg-current mr-2 animate-pulse"></span>
        <?= $order['status'] ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Detail Col -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Game & Product -->
        <div class="glass-panel p-6 rounded-2xl border border-white/5">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i class="fas fa-shopping-cart text-primary"></i> Purchase Details</h3>
            <div class="flex items-start gap-4 p-4 bg-black/20 rounded-xl border border-white/5">
                <img src="../uploads/games/<?= $order['image'] ?>" class="w-20 h-20 rounded-lg object-cover">
                <div class="flex-1">
                    <h4 class="font-bold text-lg"><?= sanitize($order['game_name']) ?></h4>
                    <p class="text-primary font-medium"><?= sanitize($order['product_name']) ?></p>
                    <div class="mt-2 text-sm text-gray-400">Qty: <span class="text-white font-bold"><?= $order['quantity'] ?></span> &times; ৳<?= $order['price'] ?></div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-400 mb-1">Total Amount</div>
                    <div class="text-2xl font-bold text-white">৳<?= $order['total_amount'] ?></div>
                </div>
            </div>
            
            <?php if($order['game_type'] === 'uid'): ?>
            <div class="mt-6 border-t border-white/5 pt-6">
                <h4 class="font-bold text-sm text-gray-400 uppercase tracking-widest mb-3">Player Information</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-black/30 p-3 rounded-lg border border-white/5">
                        <div class="text-xs text-gray-500 mb-1">Player UID</div>
                        <div class="font-mono text-lg font-bold text-white flex justify-between items-center">
                            <?= sanitize($order['player_uid']) ?>
                            <button onclick="navigator.clipboard.writeText('<?= $order['player_uid'] ?>');showToast('UID Copied')" class="text-gray-400 hover:text-white"><i class="far fa-copy"></i></button>
                        </div>
                    </div>
                    <?php if($order['zone_id']): ?>
                    <div class="bg-black/30 p-3 rounded-lg border border-white/5">
                        <div class="text-xs text-gray-500 mb-1">Zone ID</div>
                        <div class="font-mono text-lg font-bold text-white flex justify-between items-center">
                            <?= sanitize($order['zone_id']) ?>
                            <button onclick="navigator.clipboard.writeText('<?= $order['zone_id'] ?>');showToast('Zone Copied')" class="text-gray-400 hover:text-white"><i class="far fa-copy"></i></button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Voucher Assign Section -->
        <?php if($order['game_type'] === 'voucher' && $order['status'] !== 'completed'): ?>
        <div class="glass-panel p-6 rounded-2xl border border-primary/50 shadow-[0_0_30px_rgba(108,99,255,0.1)] relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/20 rounded-full blur-[40px]"></div>
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 relative z-10"><i class="fas fa-gift text-primary"></i> Assign Voucher Code</h3>
            
            <?php
            $stmt = $pdo->prepare("SELECT id, code FROM redeem_codes WHERE product_id = ? AND status = 'unused'");
            $stmt->execute([$order['product_id']]);
            $available_codes = $stmt->fetchAll();
            
            if(count($available_codes) > 0):
            ?>
            <form onsubmit="submitAjaxForm(event, 'api/assign_code.php', () => window.location.reload())" class="relative z-10">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <div class="flex gap-4">
                    <select name="code_id" required class="flex-1 bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none font-mono text-sm [&>option]:bg-gray-900">
                        <option value="">-- Select an unused code --</option>
                        <?php foreach($available_codes as $ac): ?>
                        <option value="<?= $ac['id'] ?>"><?= substr($ac['code'], 0, 4) ?>...<?= substr($ac['code'], -4) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-primary hover:bg-primaryHover px-6 py-3 rounded-lg font-bold shadow-lg shadow-primary/30 flex items-center gap-2">
                        Assign & Complete <i class="fas fa-check"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-2"><i class="fas fa-info-circle"></i> This will automatically mark the order as Completed and assign the code to the user.</p>
            </form>
            <?php else: ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg flex items-center gap-3 relative z-10">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
                <div>
                    <h4 class="font-bold">Out of Stock</h4>
                    <p class="text-sm">There are no unused codes available for this product. Please add codes first.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
    </div>
    
    <!-- Sidebar Col -->
    <div class="space-y-6">
        
        <!-- Payment Info -->
        <div class="glass-panel p-6 rounded-2xl border border-white/5">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i class="fas fa-money-bill-wave text-green-500"></i> Payment Details</h3>
            
            <?php if($order['payment_method'] === 'wallet'): ?>
            <div class="bg-black/30 p-4 rounded-xl border border-primary/30 flex items-center gap-4">
                <div class="w-12 h-12 bg-primary/20 text-primary rounded-full flex items-center justify-center text-xl"><i class="fas fa-wallet"></i></div>
                <div>
                    <div class="font-bold text-lg">Wallet Pay</div>
                    <div class="text-sm text-green-400">Paid automatically</div>
                </div>
            </div>
            <?php else: ?>
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-white/5">
                    <span class="text-gray-400 text-sm">Method</span>
                    <span class="font-bold"><?= sanitize($order['pm_name']) ?></span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-white/5">
                    <span class="text-gray-400 text-sm">Sender Number</span>
                    <span class="font-mono bg-white/5 px-2 py-1 rounded text-sm"><?= sanitize($order['sender_number']) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-sm">Transaction ID</span>
                    <span class="font-mono bg-blue-500/10 text-blue-400 px-2 py-1 rounded text-sm border border-blue-500/20"><?= sanitize($order['trx_id']) ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- User Info -->
        <div class="glass-panel p-6 rounded-2xl border border-white/5">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i class="fas fa-user text-blue-500"></i> Customer</h3>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl font-bold">
                    <?= substr($order['user_name'], 0, 1) ?>
                </div>
                <div>
                    <h4 class="font-bold"><?= sanitize($order['user_name']) ?></h4>
                    <p class="text-xs text-gray-400">Balance: ৳<?= $order['balance'] ?></p>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex items-center gap-3 text-gray-300"><i class="fas fa-phone w-4 text-center"></i> <?= sanitize($order['phone']) ?></div>
                <div class="flex items-center gap-3 text-gray-300"><i class="fas fa-envelope w-4 text-center"></i> <?= sanitize($order['email']) ?></div>
            </div>
        </div>
        
        <!-- Status Update -->
        <div class="glass-panel p-6 rounded-2xl border border-white/5">
            <h3 class="font-bold mb-4">Update Status</h3>
            <form onsubmit="submitAjaxForm(event, 'api/update_order.php', () => window.location.reload())" class="space-y-3">
                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                <select name="status" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:outline-none font-bold uppercase [&>option]:bg-gray-900 text-sm">
                    <option value="pending" class="text-amber-500" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
                    <option value="processing" class="text-blue-500" <?= $order['status']=='processing'?'selected':'' ?>>Processing</option>
                    <option value="completed" class="text-green-500" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
                    <option value="cancelled" class="text-red-500" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                </select>
                <textarea name="admin_note" placeholder="Admin Note (Optional)" rows="2" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:outline-none text-sm"><?= sanitize($order['admin_note']) ?></textarea>
                <button type="submit" class="w-full bg-white/10 hover:bg-white/20 py-2.5 rounded-lg font-bold transition-colors text-sm">Save Changes</button>
            </form>
        </div>
        
    </div>
</div>

<?php require_once __DIR__ . '/common/footer.php'; ?>
