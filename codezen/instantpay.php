<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

// Check type of flow: Topup vs Add Money
$type = $_GET['type'] ?? ($_GET['game_id'] ? 'topup' : 'wallet');

$amount = 0;
$title = "";
$summary = [];

if ($type === 'topup') {
    $game_id = (int)$_GET['game_id'];
    $product_id = (int)$_GET['product_id'];
    $qty = (int)$_GET['qty'];
    $payment_type = $_GET['payment_type'] ?? 'instant';
    
    // Fetch product details
    $stmt = $pdo->prepare("SELECT p.*, c.name as game_name, c.image, c.type as game_type FROM products p JOIN categories c ON p.cat_id = c.id WHERE p.id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if(!$product) die("<script>alert('Invalid product'); history.back();</script>");
    
    $amount = $product['price'] * $qty;
    $title = "Complete Your Order";
    $summary = [
        'Game' => $product['game_name'],
        'Item' => $product['name'],
        'Qty' => $qty,
        'UID' => $_GET['player_uid'] ?? 'N/A'
    ];
    
    if($payment_type === 'wallet') {
        // Handle Wallet Payment directly here
        $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $balance = $stmt->fetchColumn();
        
        if ($balance < $amount) {
            echo "<div class='text-center mt-20'><h2 class='text-red-500 text-2xl font-bold mb-4'>Insufficient Wallet Balance</h2><p>You need ৳{$amount} but have ৳{$balance}.</p><a href='addmoney.php' class='mt-4 inline-block bg-primary px-6 py-2 rounded-lg text-white'>Add Money</a></div>";
            require_once __DIR__ . '/common/footer.php';
            exit;
        }
        
        // Process order via wallet
        try {
            $pdo->beginTransaction();
            // Deduct
            $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?")->execute([$amount, $_SESSION['user_id']]);
            // Order
            $order_code = generateTxnID();
            $pdo->prepare("INSERT INTO orders (order_code, user_id, cat_id, product_id, quantity, total_amount, player_uid, zone_id, payment_method, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'wallet', 'pending', NOW())")
                ->execute([$order_code, $_SESSION['user_id'], $game_id, $product_id, $qty, $amount, $_GET['player_uid']??null, $_GET['zone_id']??null]);
            
            $pdo->commit();
            echo "<script>window.location.href='order.php?success=1';</script>";
            exit;
        } catch(Exception $e) {
            $pdo->rollBack();
            die("Error processing order.");
        }
    }
} else {
    $amount = (float)($_GET['amount'] ?? 0);
    $title = "Add Money to Wallet";
    if($amount < 10) die("<script>alert('Minimum amount is 10'); history.back();</script>");
}
?>

<div class="max-w-3xl mx-auto">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-500/20 text-blue-500 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border border-blue-500/30 shadow-[0_0_30px_rgba(59,130,246,0.3)]">
            <i class="fas fa-bolt"></i>
        </div>
        <h1 class="text-3xl font-bold"><?= $title ?></h1>
        <p class="text-gray-400 mt-2">Select a payment method and follow the instructions below.</p>
    </div>

    <!-- Summary Card -->
    <div class="glass-card rounded-2xl p-6 mb-8 border-t-4 border-primary shadow-xl">
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-white/5 pb-2">Order Summary</h3>
        <div class="grid grid-cols-2 gap-y-3 text-sm">
            <?php foreach($summary as $k => $v): ?>
            <div class="text-gray-400"><?= $k ?>:</div>
            <div class="font-bold text-right"><?= sanitize($v) ?></div>
            <?php endforeach; ?>
            <div class="col-span-2 my-2 border-b border-white/5"></div>
            <div class="text-gray-300 text-lg">Total Amount:</div>
            <div class="font-bold text-2xl text-primary text-right">৳<?= number_format($amount, 2) ?></div>
        </div>
    </div>

    <!-- Select Payment Method -->
    <h2 class="font-bold text-lg mb-4 flex items-center gap-2"><i class="fas fa-money-check-alt text-primary"></i> Select Method</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <?php
        $methods = $pdo->query("SELECT * FROM payment_methods WHERE status='active' ORDER BY sort_order")->fetchAll();
        foreach($methods as $m):
        ?>
        <div class="method-card glass-card rounded-xl p-4 text-center cursor-pointer border border-white/10 hover:border-primary transition-all relative overflow-hidden group" data-id="<?= $m['id'] ?>">
            <?php if($m['logo']): ?>
                <img src="uploads/payments/<?= $m['logo'] ?>" class="h-8 mx-auto mb-2 object-contain filter group-hover:brightness-110">
            <?php else: ?>
                <div class="text-lg font-bold mb-1"><?= sanitize($m['name']) ?></div>
            <?php endif; ?>
            <div class="absolute inset-0 border-2 border-primary rounded-xl opacity-0 transition-opacity active-border"></div>
            <div class="absolute top-2 right-2 text-primary opacity-0 transition-opacity check-icon"><i class="fas fa-check-circle"></i></div>
            
            <!-- Hidden Data for JS -->
            <div class="hidden method-data">
                <span class="m-number"><?= $m['number'] ?></span>
                <span class="m-desc"><?= htmlspecialchars($m['description']) ?></span>
                <span class="m-name"><?= $m['name'] ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Payment Instruction Box (Hidden initially) -->
    <div id="paymentInstructions" class="hidden">
        <form id="paymentForm" class="glass-card rounded-2xl p-6 border border-white/10 relative overflow-hidden" onsubmit="submitPayment(event)">
            <!-- Decorative corner -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>
            
            <h3 class="text-xl font-bold mb-4 border-b border-white/10 pb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-primary"></i> Payment Instructions
            </h3>
            
            <div class="bg-black/30 p-4 rounded-xl mb-6">
                <p id="mDesc" class="text-sm text-gray-300 mb-4 whitespace-pre-line"></p>
                <div class="flex items-center justify-between bg-black/40 p-3 rounded-lg border border-white/5">
                    <div>
                        <div class="text-xs text-gray-500 uppercase font-bold mb-1" id="mNameLabel">Send Money To</div>
                        <div class="text-xl font-bold tracking-wider text-white" id="mNumberDisplay"></div>
                    </div>
                    <button type="button" onclick="copyNumber()" class="bg-primary/20 hover:bg-primary/40 text-primary p-2 rounded-lg transition-colors tooltip" title="Copy Number">
                        <i class="far fa-copy text-xl"></i>
                    </button>
                </div>
                <div class="text-center mt-3 text-xs text-red-400 font-medium">
                    <i class="fas fa-exclamation-triangle"></i> Exact amount to send: ৳<?= number_format($amount, 2) ?>
                </div>
            </div>

            <!-- Form fields to submit -->
            <input type="hidden" name="method_id" id="selectedMethodId">
            <input type="hidden" name="amount" value="<?= $amount ?>">
            <input type="hidden" name="type" value="<?= $type ?>">
            <?php if($type==='topup'): ?>
                <input type="hidden" name="game_id" value="<?= $game_id ?>">
                <input type="hidden" name="product_id" value="<?= $product_id ?>">
                <input type="hidden" name="qty" value="<?= $qty ?>">
                <input type="hidden" name="player_uid" value="<?= $_GET['player_uid'] ?? '' ?>">
                <input type="hidden" name="zone_id" value="<?= $_GET['zone_id'] ?? '' ?>">
            <?php endif; ?>
            
            <div class="space-y-4 mb-6 relative z-10">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Your Sender Number *</label>
                    <div class="relative">
                        <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="sender_number" required placeholder="e.g. 01XXXXXXXXX" class="w-full bg-black/40 border border-white/10 rounded-lg py-3 pl-10 pr-4 text-white focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Transaction ID (TxnID) *</label>
                    <div class="relative">
                        <i class="fas fa-hashtag absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="trx_id" required placeholder="Enter Transaction ID from SMS" class="w-full bg-black/40 border border-white/10 rounded-lg py-3 pl-10 pr-4 text-white focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary transition-all uppercase">
                    </div>
                </div>
            </div>
            
            <button type="submit" id="submitBtn" class="w-full bg-gradient-to-r from-primary to-blue-600 hover:from-primaryHover hover:to-blue-500 text-white font-bold py-3.5 rounded-xl transition-all shadow-[0_0_20px_rgba(108,99,255,0.4)] flex justify-center items-center gap-2 hover:scale-[1.02] active:scale-[0.98]">
                <span>Confirm Payment</span> <i class="fas fa-check"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.method-card').forEach(card => {
        card.addEventListener('click', function() {
            // Reset others
            document.querySelectorAll('.method-card').forEach(c => {
                c.querySelector('.active-border').classList.remove('opacity-100');
                c.querySelector('.check-icon').classList.remove('opacity-100');
            });
            
            // Set active
            this.querySelector('.active-border').classList.add('opacity-100');
            this.querySelector('.check-icon').classList.add('opacity-100');
            
            // Populate data
            const data = this.querySelector('.method-data');
            document.getElementById('mNumberDisplay').innerText = data.querySelector('.m-number').innerText;
            document.getElementById('mDesc').innerText = data.querySelector('.m-desc').innerText;
            document.getElementById('mNameLabel').innerText = "Send Money To " + data.querySelector('.m-name').innerText;
            document.getElementById('selectedMethodId').value = this.dataset.id;
            
            // Show form with animation
            const formBox = document.getElementById('paymentInstructions');
            formBox.classList.remove('hidden');
            formBox.animate([
                { opacity: 0, transform: 'translateY(20px)' },
                { opacity: 1, transform: 'translateY(0)' }
            ], { duration: 400, easing: 'ease-out' });
            
            // Scroll to form smoothly
            setTimeout(() => {
                formBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 100);
        });
    });

    function copyNumber() {
        const num = document.getElementById('mNumberDisplay').innerText;
        navigator.clipboard.writeText(num).then(() => {
            showModal('Copied!', 'Number copied to clipboard.', 'success');
        });
    }

    async function submitPayment(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('submitBtn');
        const originalHtml = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
        btn.disabled = true;
        
        try {
            const formData = new FormData(form);
            const res = await fetch('api/process_payment.php', {
                method: 'POST', body: formData
            });
            
            const data = await res.json();
            if (data.success) {
                showModal('Success!', data.message, 'success');
                setTimeout(() => {
                    window.location.href = data.redirect || 'order.php';
                }, 2000);
            } else {
                showModal('Error', data.message, 'error');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        } catch(err) {
            showModal('Connection Error', 'Failed to connect to server.', 'error');
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    }
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
