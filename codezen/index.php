<?php
require_once __DIR__ . '/common/config.php';
require_once __DIR__ . '/common/header.php';
?>

<!-- Slider Section -->
<section class="mb-8 relative rounded-2xl overflow-hidden glass-card group">
    <div class="flex transition-transform duration-500 ease-out" id="sliderContainer">
        <?php
        $stmt = $pdo->query("SELECT * FROM sliders WHERE status = 'active' ORDER BY sort_order ASC");
        $sliders = $stmt->fetchAll();
        if (count($sliders) === 0): ?>
            <div class="w-full flex-shrink-0 relative aspect-[21/9] md:aspect-[3/1] bg-gray-800">
                <img src="https://placehold.co/1200x400/1a1a2e/ffffff?text=Code+Zen+Topup" class="w-full h-full object-cover">
            </div>
        <?php else:
            foreach ($sliders as $slider): ?>
            <div class="w-full flex-shrink-0 relative aspect-[21/9] md:aspect-[3/1]">
                <a href="<?= $slider['link'] ?: '#' ?>">
                    <img src="uploads/sliders/<?= $slider['image'] ?>" class="w-full h-full object-cover" loading="lazy">
                </a>
            </div>
        <?php endforeach; endif; ?>
    </div>
    
    <!-- Dots -->
    <div class="absolute bottom-4 w-full flex justify-center gap-2 z-10" id="sliderDots"></div>
</section>

<!-- Game Shop Section -->
<section class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold flex items-center gap-2">
            <i class="fas fa-gamepad text-primary"></i> Game Shop
        </h2>
        <a href="#" class="text-sm font-medium text-primary hover:text-primaryHover">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
        <?php
        $stmt = $pdo->query("SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order ASC");
        while ($game = $stmt->fetch()):
        ?>
        <a href="game_detail.php?id=<?= $game['id'] ?>" class="glass-card rounded-2xl overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-primary/20 hover:shadow-xl relative block">
            <div class="aspect-square relative overflow-hidden">
                <img src="<?= $game['image'] ? 'uploads/games/'.$game['image'] : 'https://placehold.co/400x400/2a2a4a/ffffff?text='.$game['name'] ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" alt="<?= $game['name'] ?>">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <span class="absolute top-2 right-2 bg-black/50 backdrop-blur px-2 py-1 rounded text-xs font-bold border border-white/10">
                    <?= $game['type'] === 'uid' ? 'UID Topup' : 'Voucher' ?>
                </span>
            </div>
            <div class="p-3 absolute bottom-0 w-full">
                <h3 class="font-bold text-white truncate text-shadow"><?= sanitize($game['name']) ?></h3>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</section>

<!-- Floating Action Button -->
<a href="#" class="fixed bottom-24 right-6 w-14 h-14 bg-gradient-to-tr from-accent to-yellow-500 rounded-full flex items-center justify-center text-white text-2xl shadow-lg shadow-accent/40 animate-bounce hover:scale-110 transition-transform z-50">
    <i class="fab fa-telegram-plane"></i>
</a>

<script>
    // Simple Slider Logic
    const container = document.getElementById('sliderContainer');
    const slides = container.children;
    const dotsContainer = document.getElementById('sliderDots');
    let currentIndex = 0;
    
    if (slides.length > 1) {
        for (let i = 0; i < slides.length; i++) {
            const dot = document.createElement('button');
            dot.className = `w-2 h-2 rounded-full transition-all ${i===0 ? 'bg-primary w-4' : 'bg-white/50'}`;
            dotsContainer.appendChild(dot);
        }
        
        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            container.style.transform = `translateX(-${currentIndex * 100}%)`;
            
            Array.from(dotsContainer.children).forEach((dot, idx) => {
                dot.className = `w-2 h-2 rounded-full transition-all ${idx === currentIndex ? 'bg-primary w-4' : 'bg-white/50'}`;
            });
        }, 3000);
    }
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
