<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold flex items-center gap-2"><i class="fas fa-gamepad text-primary"></i> Manage Games</h2>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-primary hover:bg-primaryHover text-white px-4 py-2 rounded-lg font-bold shadow-lg shadow-primary/30 transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Game
    </button>
</div>

<!-- Games Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC, id DESC");
    while($game = $stmt->fetch()):
    ?>
    <div class="glass-panel rounded-xl overflow-hidden border border-white/5 hover:border-primary/50 transition-colors group">
        <div class="aspect-video relative overflow-hidden bg-black/40">
            <?php if($game['image']): ?>
            <img src="../uploads/games/<?= $game['image'] ?>" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all">
            <?php else: ?>
            <div class="w-full h-full flex items-center justify-center text-gray-500"><i class="fas fa-image text-3xl"></i></div>
            <?php endif; ?>
            <div class="absolute top-2 right-2 bg-black/60 backdrop-blur px-2 py-1 rounded text-xs font-bold border border-white/10">
                <?= $game['type'] === 'uid' ? 'UID' : 'Voucher' ?>
            </div>
            <?php if($game['status'] !== 'active'): ?>
            <div class="absolute inset-0 bg-red-900/60 backdrop-blur-sm flex items-center justify-center text-white font-bold">INACTIVE</div>
            <?php endif; ?>
        </div>
        <div class="p-4 relative">
            <h3 class="font-bold text-lg mb-1 truncate" title="<?= sanitize($game['name']) ?>"><?= sanitize($game['name']) ?></h3>
            <div class="text-xs text-gray-400 flex items-center justify-between mb-4">
                <span><i class="fas fa-sort-amount-up"></i> Order: <?= $game['sort_order'] ?></span>
                <?php if($game['zone_required']): ?><span class="text-blue-400"><i class="fas fa-globe"></i> Zone Req</span><?php endif; ?>
            </div>
            
            <div class="flex gap-2">
                <a href="product.php?game_id=<?= $game['id'] ?>" class="flex-1 text-center bg-white/5 hover:bg-white/10 border border-white/10 py-1.5 rounded-lg text-sm font-medium transition-colors">
                    Products
                </a>
                <button onclick="editGame(<?= htmlspecialchars(json_encode($game)) ?>)" class="w-10 bg-blue-500/20 hover:bg-blue-500/40 text-blue-400 border border-blue-500/20 rounded-lg flex items-center justify-center transition-colors">
                    <i class="fas fa-pen"></i>
                </button>
                <form action="api/delete_game.php" method="POST" onsubmit="return confirm('Delete this game completely?')" class="inline">
                    <input type="hidden" name="id" value="<?= $game['id'] ?>">
                    <button type="submit" class="w-10 h-[34px] bg-red-500/20 hover:bg-red-500/40 text-red-400 border border-red-500/20 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Add/Edit Modal -->
<div id="addModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex items-center justify-center overflow-y-auto py-10">
    <div class="glass-panel w-full max-w-2xl rounded-2xl border border-white/10 shadow-2xl m-4 relative overflow-hidden">
        <div class="p-6 border-b border-white/10 flex justify-between items-center bg-black/20">
            <h3 class="text-xl font-bold" id="modalTitle">Add New Game</h3>
            <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-white"><i class="fas fa-times text-xl"></i></button>
        </div>
        
        <form action="api/save_game.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <input type="hidden" name="id" id="game_id" value="">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Game Name *</label>
                    <input type="text" name="name" id="g_name" required class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-primary focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Game Type</label>
                    <select name="type" id="g_type" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-primary focus:outline-none [&>option]:bg-gray-900">
                        <option value="uid">UID Top-Up</option>
                        <option value="voucher">Voucher/Code</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-sm text-gray-400 mb-1">Game Image (Thumbnail) - JPG/PNG/WEBP</label>
                <input type="file" name="image" accept="image/*" class="w-full bg-black/40 border border-white/10 rounded-lg p-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primaryHover">
                <div class="mt-2" id="imgPreview"></div>
            </div>
            
            <div>
                <label class="block text-sm text-gray-400 mb-1">Description (Optional, HTML allowed)</label>
                <textarea name="description" id="g_desc" rows="3" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-primary focus:outline-none"></textarea>
            </div>
            
            <div>
                <label class="block text-sm text-gray-400 mb-1">Rules & Conditions (Optional, HTML allowed)</label>
                <textarea name="rules" id="g_rules" rows="2" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-primary focus:outline-none"></textarea>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-white/10 pt-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="zone_required" id="g_zone" value="1" class="w-5 h-5 accent-primary rounded bg-black border-white/20">
                    <span class="text-sm">Zone ID Required?</span>
                </label>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Sort Order (Lower is first)</label>
                    <input type="number" name="sort_order" id="g_sort" value="0" class="w-full bg-black/40 border border-white/10 rounded-lg p-2 text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Status</label>
                    <select name="status" id="g_status" class="w-full bg-black/40 border border-white/10 rounded-lg p-2 text-white [&>option]:bg-gray-900">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 rounded-lg font-medium transition-colors">Cancel</button>
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white rounded-lg font-bold transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Game
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editGame(data) {
        document.getElementById('modalTitle').innerText = 'Edit Game';
        document.getElementById('game_id').value = data.id;
        document.getElementById('g_name').value = data.name;
        document.getElementById('g_type').value = data.type;
        document.getElementById('g_desc').value = data.description;
        document.getElementById('g_rules').value = data.rules;
        document.getElementById('g_zone').checked = data.zone_required == 1;
        document.getElementById('g_sort').value = data.sort_order;
        document.getElementById('g_status').value = data.status;
        
        const preview = document.getElementById('imgPreview');
        if(data.image) {
            preview.innerHTML = `<img src="../uploads/games/${data.image}" class="h-16 rounded border border-white/20 inline-block"> <span class="text-xs text-gray-400">Current image</span>`;
        } else {
            preview.innerHTML = '';
        }
        
        document.getElementById('addModal').classList.remove('hidden');
    }
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
