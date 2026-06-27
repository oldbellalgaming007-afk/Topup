<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$order_id = $_GET['order'] ?? null;
?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-12 h-12 bg-purple-500/20 text-purple-400 rounded-xl flex items-center justify-center text-xl shadow-[0_0_20px_rgba(168,85,247,0.3)]">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div>
            <h1 class="text-3xl font-bold">My Voucher Codes</h1>
            <p class="text-gray-400 mt-1">Codes assigned to your completed voucher orders.</p>
        </div>
    </div>

    <!-- Redeem Info Box -->
    <div class="glass-card p-6 rounded-2xl mb-8 flex flex-col sm:flex-row items-center gap-6 border border-purple-500/20 bg-gradient-to-r from-purple-900/20 to-transparent">
        <div class="flex-1">
            <h3 class="text-lg font-bold text-white mb-2">How to use vouchers?</h3>
            <p class="text-sm text-gray-300">Copy the code below and redeem it directly on the game publisher's official website.</p>
        </div>
        <a href="https://shop.garena.my/app" target="_blank" class="shrink-0 bg-primary hover:bg-primaryHover text-white px-6 py-3 rounded-xl font-bold shadow-lg flex items-center gap-2 transition-all hover:scale-105">
            Redeem on Garena <i class="fas fa-external-link-alt"></i>
        </a>
    </div>

    <div class="space-y-4">
        <?php
        $sql = "SELECT e.code, e.expired_at as used_at, o.order_code, o.id as order_id, c.name as game_name, c.image, p.name as product_name FROM expired_codes e JOIN orders o ON e.order_id = o.id JOIN categories c ON o.cat_id = c.id JOIN products p ON o.product_id = p.id WHERE o.user_id = ? ORDER BY e.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $codes = $stmt->fetchAll();
        
        if (count($codes) === 0):
        ?>
        <div class="text-center py-12 glass-card rounded-2xl border border-white/5">
            <i class="fas fa-box-open text-5xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-bold">No Codes Yet</h3>
            <p class="text-gray-400">You haven't purchased any voucher codes.</p>
        </div>
        <?php else: foreach($codes as $c): 
            $is_highlight = ($order_id && $order_id == $c['order_id']);
        ?>
        <div class="glass-card rounded-2xl p-5 md:p-6 border <?= $is_highlight ? 'border-primary shadow-[0_0_20px_rgba(108,99,255,0.2)]' : 'border-white/10 hover:border-white/20' ?> transition-all flex flex-col md:flex-row gap-6 items-center">
            
            <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden border border-white/10">
                <img src="<?= $c['image'] ? 'uploads/games/'.$c['image'] : 'https://placehold.co/100' ?>" class="w-full h-full object-cover">
            </div>
            
            <div class="flex-1 text-center md:text-left w-full">
                <div class="text-xs text-gray-400 font-mono mb-1">Order #<?= $c['order_code'] ?> | <?= date('d M Y, h:i A', strtotime($c['used_at'])) ?></div>
                <h3 class="font-bold text-lg leading-tight"><?= sanitize($c['game_name']) ?></h3>
                <div class="text-primary font-medium"><?= sanitize($c['product_name']) ?></div>
            </div>
            
            <div class="w-full md:w-auto bg-black/40 border border-white/10 rounded-xl p-3 flex flex-col sm:flex-row items-center gap-3">
                <div class="font-mono text-xl md:text-2xl font-bold text-white tracking-widest px-4 py-2 bg-black/50 rounded-lg border border-white/5 code-display w-full text-center" data-code="<?= $c['code'] ?>">
                    ••••••••••••
                </div>
                
                <div class="flex gap-2 w-full sm:w-auto">
                    <button class="reveal-btn flex-1 sm:flex-none bg-blue-500/20 text-blue-400 hover:bg-blue-500/40 p-3 rounded-lg transition-colors tooltip" title="Reveal Code">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="copy-btn flex-1 sm:flex-none bg-green-500/20 text-green-400 hover:bg-green-500/40 p-3 rounded-lg transition-colors tooltip" title="Copy Code">
                        <i class="far fa-copy"></i>
                    </button>
                </div>
            </div>
            
        </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<script>
    document.querySelectorAll('.reveal-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const display = this.parentElement.previousElementSibling;
            const code = display.dataset.code;
            
            if(display.innerText.includes('•')) {
                // Typewriter effect
                display.innerText = '';
                let i = 0;
                const typing = setInterval(() => {
                    if (i < code.length) {
                        display.innerText += code.charAt(i);
                        i++;
                    } else {
                        clearInterval(typing);
                    }
                }, 30);
                
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                this.title = "Hide Code";
            } else {
                display.innerText = '••••••••••••';
                this.innerHTML = '<i class="fas fa-eye"></i>';
                this.title = "Reveal Code";
            }
        });
    });

    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const display = this.parentElement.previousElementSibling;
            const code = display.dataset.code;
            
            navigator.clipboard.writeText(code).then(() => {
                showModal('Copied!', 'Voucher code copied to clipboard.', 'success');
            });
        });
    });
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
