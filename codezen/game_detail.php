<?php
require_once __DIR__ . '/common/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$game = $stmt->fetch();

if (!$game) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/common/header.php';
?>

<div class="relative rounded-t-2xl overflow-hidden mb-6 group">
    <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-transparent to-transparent z-10"></div>
    <img src="<?= $game['image'] ? 'uploads/games/'.$game['image'] : 'https://placehold.co/800x400/1a1a2e/ffffff' ?>" class="w-full h-[30vh] md:h-[40vh] object-cover transition-transform duration-700 group-hover:scale-105" alt="<?= $game['name'] ?>">
    <button onclick="history.back()" class="absolute top-4 left-4 z-20 w-10 h-10 bg-black/50 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-primary transition-colors border border-white/10">
        <i class="fas fa-arrow-left"></i>
    </button>
    
    <div class="absolute bottom-4 left-4 md:left-8 z-20">
        <span class="inline-block px-3 py-1 bg-primary/80 backdrop-blur rounded-md text-xs font-bold text-white mb-2 border border-white/20 shadow-lg">
            <?= $game['type'] === 'uid' ? 'UID TOP-UP' : 'VOUCHER' ?>
        </span>
        <h1 class="text-3xl md:text-5xl font-bold text-white text-shadow-lg"><?= sanitize($game['name']) ?></h1>
    </div>
</div>

<form id="topupForm" action="instantpay.php" method="GET" class="space-y-6">
    <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
    <input type="hidden" name="product_id" id="selectedProduct" value="">
    <input type="hidden" name="payment_type" id="paymentType" value="wallet">
    <input type="hidden" name="qty" id="qtyInput" value="1">

    <?php if($game['type'] === 'uid'): ?>
    <section class="glass-card p-5 rounded-2xl">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="fas fa-user-circle text-primary"></i> Player Information</h2>
        <div class="grid grid-cols-1 <?= $game['zone_required'] ? 'md:grid-cols-2' : '' ?> gap-4">
            <div>
                <label class="block text-sm text-gray-400 mb-1">Player ID (UID) *</label>
                <div class="relative">
                    <input type="text" name="player_uid" required placeholder="Enter your Player ID" class="w-full bg-black/20 border border-white/10 rounded-xl p-3 text-white focus:border-primary focus:outline-none transition-colors pr-10">
                    <i class="fas fa-gamepad absolute right-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                </div>
            </div>
            <?php if($game['zone_required']): ?>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Zone ID *</label>
                <input type="text" name="zone_id" required placeholder="Enter Zone ID" class="w-full bg-black/20 border border-white/10 rounded-xl p-3 text-white focus:border-primary focus:outline-none transition-colors">
            </div>
            <?php endif; ?>
        </div>
        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle"></i> Please ensure your ID is correct. We are not responsible for wrong ID top-ups.</p>
    </section>
    <?php endif; ?>

    <section class="glass-card p-5 rounded-2xl">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="fas fa-gem text-primary"></i> Select Recharge</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <?php
            $stmt = $pdo->prepare("SELECT * FROM products WHERE cat_id = ? AND status = 'active' ORDER BY sort_order ASC, price ASC");
            $stmt->execute([$game['id']]);
            $products = $stmt->fetchAll();
            foreach($products as $p):
            ?>
            <div class="product-card cursor-pointer border border-white/10 bg-black/20 rounded-xl p-3 text-center transition-all hover:bg-white/5 relative overflow-hidden" data-id="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>">
                <?php if($p['featured']): ?>
                <div class="absolute top-0 right-0 bg-red-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-bl-lg z-10">HOT</div>
                <?php endif; ?>
                <div class="font-bold text-sm md:text-base mb-1 relative z-10"><?= sanitize($p['name']) ?></div>
                <div class="text-primary font-bold text-lg relative z-10">৳<?= $p['price'] ?></div>
                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-transparent opacity-0 transition-opacity active-bg"></div>
                <div class="absolute -right-2 -bottom-2 text-primary opacity-0 transition-opacity check-icon"><i class="fas fa-check-circle text-2xl"></i></div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <section class="glass-card p-5 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold mb-2 flex items-center gap-2"><i class="fas fa-sort-numeric-up-alt text-primary"></i> Quantity</h2>
            <p class="text-xs text-gray-400">How many times to apply this?</p>
        </div>
        <div class="flex items-center gap-4 bg-black/30 p-2 rounded-xl border border-white/10">
            <button type="button" class="w-10 h-10 rounded-lg bg-white/5 hover:bg-white/10 text-xl flex items-center justify-center transition-colors" onclick="updateQty(-1)">-</button>
            <span id="qtyDisplay" class="font-bold text-xl w-8 text-center">1</span>
            <button type="button" class="w-10 h-10 rounded-lg bg-white/5 hover:bg-white/10 text-xl flex items-center justify-center transition-colors" onclick="updateQty(1)">+</button>
        </div>
    </section>

    <section class="glass-card p-5 rounded-2xl">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="fas fa-wallet text-primary"></i> Payment Method</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="payment-card border border-primary bg-primary/10 rounded-xl p-4 cursor-pointer relative transition-all" data-type="wallet">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary"><i class="fas fa-wallet"></i></div>
                    <div>
                        <div class="font-bold">Wallet Pay</div>
                        <div class="text-xs text-gray-400">Fast & Secure</div>
                    </div>
                </div>
                <div class="absolute top-4 right-4 text-primary"><i class="fas fa-check-circle text-xl"></i></div>
            </div>
            
            <div class="payment-card border border-white/10 bg-black/20 rounded-xl p-4 cursor-pointer relative transition-all" data-type="instant">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-500"><i class="fas fa-bolt"></i></div>
                    <div>
                        <div class="font-bold">Instant Pay</div>
                        <div class="text-xs text-gray-400">bKash, Nagad, etc</div>
                    </div>
                </div>
                <div class="absolute top-4 right-4 text-blue-500 hidden check-icon"><i class="fas fa-check-circle text-xl"></i></div>
            </div>
        </div>
    </section>

    <!-- Bottom Action Bar (Sticky) -->
    <div class="sticky bottom-[70px] md:bottom-4 z-30 glass-card p-4 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-4 border-t border-primary/30 shadow-[0_-10px_40px_rgba(108,99,255,0.1)]">
        <div>
            <div class="text-sm text-gray-400">Total Amount</div>
            <div class="text-2xl font-bold text-primary" id="totalPrice">৳0.00</div>
        </div>
        <button type="submit" id="buyBtn" disabled class="w-full md:w-auto px-8 py-3 bg-gray-600 text-white font-bold rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
            <span>Select Product</span> <i class="fas fa-shopping-cart"></i>
        </button>
    </div>
</form>

<?php if($game['description'] || $game['rules']): ?>
<section class="mt-8 glass-card rounded-2xl overflow-hidden">
    <?php if($game['description']): ?>
    <div class="p-5 border-b border-white/10">
        <h3 class="font-bold mb-2 flex items-center gap-2"><i class="fas fa-align-left text-primary"></i> Description</h3>
        <div class="text-sm text-gray-300 leading-relaxed"><?= nl2br(sanitize($game['description'])) ?></div>
    </div>
    <?php endif; ?>
    <?php if($game['rules']): ?>
    <div class="p-5 bg-red-500/5">
        <h3 class="font-bold text-red-400 mb-2 flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i> Rules & Conditions</h3>
        <div class="text-sm text-gray-300 leading-relaxed"><?= nl2br(sanitize($game['rules'])) ?></div>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<script>
    let currentPrice = 0;
    let qty = 1;
    
    // Product Selection
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.product-card').forEach(c => {
                c.classList.remove('border-primary', 'scale-[1.02]');
                c.classList.add('border-white/10');
                c.querySelector('.active-bg').classList.remove('opacity-100');
                c.querySelector('.check-icon').classList.remove('opacity-100');
            });
            
            this.classList.remove('border-white/10');
            this.classList.add('border-primary', 'scale-[1.02]');
            this.querySelector('.active-bg').classList.add('opacity-100');
            this.querySelector('.check-icon').classList.add('opacity-100');
            
            currentPrice = parseFloat(this.dataset.price);
            document.getElementById('selectedProduct').value = this.dataset.id;
            
            updateTotal();
            
            const btn = document.getElementById('buyBtn');
            btn.disabled = false;
            btn.className = "w-full md:w-auto px-8 py-3 bg-gradient-to-r from-primary to-purple-600 hover:scale-105 text-white font-bold rounded-xl transition-all shadow-lg shadow-primary/40 flex items-center justify-center gap-2";
            btn.innerHTML = '<span>Buy Now</span> <i class="fas fa-arrow-right"></i>';
        });
    });
    
    // Payment Method Selection
    document.querySelectorAll('.payment-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.payment-card').forEach(c => {
                c.classList.remove('border-primary', 'bg-primary/10', 'border-blue-500', 'bg-blue-500/10');
                c.classList.add('border-white/10', 'bg-black/20');
                const i = c.querySelector('.check-icon, .fa-check-circle').parentElement;
                i.classList.add('hidden');
            });
            
            const type = this.dataset.type;
            document.getElementById('paymentType').value = type;
            
            this.classList.remove('border-white/10', 'bg-black/20');
            
            if(type === 'wallet') {
                this.classList.add('border-primary', 'bg-primary/10');
                this.querySelector('.fa-check-circle').parentElement.classList.remove('hidden');
                this.querySelector('.fa-check-circle').parentElement.classList.add('text-primary');
            } else {
                this.classList.add('border-blue-500', 'bg-blue-500/10');
                this.querySelector('.fa-check-circle').parentElement.classList.remove('hidden', 'text-primary');
                this.querySelector('.fa-check-circle').parentElement.classList.add('text-blue-500');
            }
        });
    });
    
    function updateQty(change) {
        let newQty = qty + change;
        if(newQty >= 1 && newQty <= 99) {
            qty = newQty;
            document.getElementById('qtyDisplay').innerText = qty;
            document.getElementById('qtyInput').value = qty;
            updateTotal();
        }
    }
    
    function updateTotal() {
        if(currentPrice > 0) {
            document.getElementById('totalPrice').innerText = '৳' + (currentPrice * qty).toFixed(2);
        }
    }
    
    document.getElementById('topupForm').addEventListener('submit', function(e) {
        if(!document.getElementById('selectedProduct').value) {
            e.preventDefault();
            showModal('Hold On!', 'Please select a product to recharge.', 'warning');
        }
    });
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
