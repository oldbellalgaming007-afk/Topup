<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
?>

<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary/20 text-primary rounded-full flex items-center justify-center text-2xl mx-auto mb-4 shadow-[0_0_30px_rgba(108,99,255,0.3)]">
            <i class="fas fa-wallet"></i>
        </div>
        <h1 class="text-3xl font-bold">Add Money</h1>
        <p class="text-gray-400 mt-2">Top up your wallet balance instantly.</p>
    </div>

    <div class="glass-card p-6 md:p-8 rounded-2xl relative overflow-hidden shadow-2xl shadow-primary/10 border border-primary/20">
        <!-- Decoration -->
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-primary/20 rounded-full blur-[50px] pointer-events-none"></div>
        <div class="absolute -left-16 -bottom-16 w-48 h-48 bg-accent/20 rounded-full blur-[50px] pointer-events-none"></div>

        <form action="instantpay.php" method="GET" class="relative z-10" id="addMoneyForm">
            <input type="hidden" name="type" value="wallet">
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wide">Enter Amount</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl font-bold text-gray-400">৳</span>
                    <input type="number" name="amount" id="amountInput" required min="10" placeholder="0.00" class="w-full bg-black/40 border-2 border-white/10 rounded-xl py-4 pl-12 pr-4 text-3xl font-bold text-white focus:border-primary focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all text-left">
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-400 mb-3">Quick Select</label>
                <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                    <?php 
                    $quick_amounts = [50, 100, 200, 500, 1000, 2000];
                    foreach($quick_amounts as $amt):
                    ?>
                    <button type="button" class="quick-amt-btn bg-white/5 hover:bg-primary/20 border border-white/10 hover:border-primary rounded-lg py-2 font-bold text-white transition-colors" data-val="<?= $amt ?>">
                        ৳<?= $amt ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-primary to-purple-500 hover:from-primaryHover hover:to-purple-400 text-white font-bold py-4 rounded-xl transition-all shadow-[0_10px_25px_rgba(108,99,255,0.4)] flex justify-center items-center gap-2 text-lg hover:scale-[1.02] active:scale-[0.98]">
                Proceed to Payment <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>
    
    <div class="mt-8 glass-card p-6 rounded-2xl">
        <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><i class="fab fa-youtube text-red-500"></i> How to Add Money</h3>
        <?php 
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'youtube_tutorial'");
        $stmt->execute();
        $yt = $stmt->fetchColumn();
        if($yt):
        ?>
        <div class="aspect-video rounded-xl overflow-hidden shadow-lg border border-white/10 mb-4">
            <iframe src="<?= sanitize($yt) ?>" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
        </div>
        <?php else: ?>
        <div class="text-sm text-gray-400 p-4 bg-white/5 rounded-lg border border-white/10">
            <ol class="list-decimal pl-4 space-y-2">
                <li>Enter the amount you want to add.</li>
                <li>Click on 'Proceed to Payment'.</li>
                <li>Select your preferred payment method (bKash, Nagad, etc).</li>
                <li>Send the exact amount to the number shown on the screen.</li>
                <li>Enter your number and the Transaction ID (TxnID) from the SMS.</li>
                <li>Submit and wait a few minutes for verification.</li>
            </ol>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.querySelectorAll('.quick-amt-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('amountInput').value = this.dataset.val;
            // Add subtle pulse effect
            this.classList.add('bg-primary/30', 'border-primary');
            setTimeout(() => {
                this.classList.remove('bg-primary/30', 'border-primary');
            }, 200);
        });
    });
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
