<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';

$stmt = $pdo->query("SELECT * FROM settings");
$raw_settings = $stmt->fetchAll();
$settings = [];
foreach($raw_settings as $s) {
    $settings[$s['key']] = $s['value'];
}
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold flex items-center gap-2"><i class="fas fa-cogs text-gray-400"></i> Global Settings</h2>
</div>

<div class="glass-panel rounded-2xl border border-white/5 overflow-hidden">
    <!-- Tabs -->
    <div class="flex border-b border-white/5 overflow-x-auto">
        <button class="tab-btn active px-6 py-4 font-bold text-sm border-b-2 border-primary text-primary whitespace-nowrap" data-target="general">General</button>
        <button class="tab-btn px-6 py-4 font-bold text-sm border-b-2 border-transparent text-gray-400 hover:text-white whitespace-nowrap" data-target="theme">Appearance</button>
        <button class="tab-btn px-6 py-4 font-bold text-sm border-b-2 border-transparent text-gray-400 hover:text-white whitespace-nowrap" data-target="social">Social & Footer</button>
        <button class="tab-btn px-6 py-4 font-bold text-sm border-b-2 border-transparent text-gray-400 hover:text-white whitespace-nowrap" data-target="admin">Admin Auth</button>
    </div>
    
    <div class="p-6">
        <form onsubmit="submitAjaxForm(event, 'api/save_settings.php')" class="space-y-6">
            
            <!-- General Tab -->
            <div id="general" class="tab-content block space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2">Site Name</label>
                        <input type="text" name="settings[site_name]" value="<?= sanitize($settings['site_name'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2">Currency Symbol</label>
                        <input type="text" name="settings[currency_symbol]" value="<?= sanitize($settings['currency_symbol'] ?? '৳') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-400 mb-2">Marquee / Notice Text</label>
                        <textarea name="settings[marquee_text]" rows="2" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none"><?= sanitize($settings['marquee_text'] ?? '') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-400 mb-2">Add Money Tutorial (YouTube Link)</label>
                        <input type="url" name="settings[youtube_tutorial]" value="<?= sanitize($settings['youtube_tutorial'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary focus:outline-none" placeholder="https://youtube.com/embed/...">
                    </div>
                </div>
            </div>
            
            <!-- Appearance Tab -->
            <div id="theme" class="tab-content hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2">Primary Theme Color</label>
                        <div class="flex items-center gap-4">
                            <input type="color" name="settings[theme_primary]" value="<?= sanitize($settings['theme_primary'] ?? '#6C63FF') ?>" class="w-12 h-12 rounded cursor-pointer bg-transparent border-0 p-0">
                            <input type="text" value="<?= sanitize($settings['theme_primary'] ?? '#6C63FF') ?>" readonly class="bg-black/40 border border-white/10 rounded-lg p-3 text-white font-mono flex-1">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2">Background Animation</label>
                        <select name="settings[bg_animation]" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:outline-none [&>option]:bg-gray-900">
                            <option value="orbs" <?= ($settings['bg_animation']??'orbs')=='orbs'?'selected':'' ?>>Floating Orbs</option>
                            <option value="none" <?= ($settings['bg_animation']??'orbs')=='none'?'selected':'' ?>>None (Solid Dark)</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Social Tab -->
            <div id="social" class="tab-content hidden space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2"><i class="fab fa-telegram text-blue-400"></i> Telegram Link</label>
                        <input type="url" name="settings[social_telegram]" value="<?= sanitize($settings['social_telegram'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2"><i class="fab fa-whatsapp text-green-500"></i> WhatsApp Link</label>
                        <input type="url" name="settings[social_whatsapp]" value="<?= sanitize($settings['social_whatsapp'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2"><i class="fab fa-facebook text-blue-600"></i> Facebook Page</label>
                        <input type="url" name="settings[social_facebook]" value="<?= sanitize($settings['social_facebook'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2">Floating Action Button (FAB) Link</label>
                        <input type="url" name="settings[fab_link]" value="<?= sanitize($settings['fab_link'] ?? '') ?>" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white focus:border-primary">
                        <p class="text-xs text-gray-500 mt-1">This link opens when user clicks the bottom right chat icon.</p>
                    </div>
                </div>
            </div>
            
            <!-- Admin Auth -->
            <div id="admin" class="tab-content hidden space-y-4">
                <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-6">
                    <h3 class="text-red-400 font-bold mb-4 flex items-center gap-2"><i class="fas fa-shield-alt"></i> Change Admin Password</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="password" name="admin_pass_new" placeholder="New Password" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white">
                        <input type="password" name="admin_pass_confirm" placeholder="Confirm New Password" class="w-full bg-black/40 border border-white/10 rounded-lg p-3 text-white">
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Leave blank if you do not want to change the password.</p>
                </div>
            </div>
            
            <div class="border-t border-white/5 pt-6 flex justify-end">
                <button type="submit" class="bg-primary hover:bg-primaryHover text-white px-8 py-3 rounded-lg font-bold shadow-lg shadow-primary/30 flex items-center gap-2 transition-all hover:scale-105">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update tabs
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('active', 'border-primary', 'text-primary');
                b.classList.add('border-transparent', 'text-gray-400');
            });
            this.classList.add('active', 'border-primary', 'text-primary');
            this.classList.remove('border-transparent', 'text-gray-400');
            
            // Update content
            const target = this.dataset.target;
            document.querySelectorAll('.tab-content').forEach(c => {
                if(c.id === target) {
                    c.classList.remove('hidden');
                    c.classList.add('block', 'animate-fadeIn');
                } else {
                    c.classList.add('hidden');
                    c.classList.remove('block', 'animate-fadeIn');
                }
            });
        });
    });
</script>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }
</style>

<?php require_once __DIR__ . '/common/footer.php'; ?>
