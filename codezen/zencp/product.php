<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold flex items-center gap-2"><i class="fas fa-box text-blue-500"></i> Manage Products</h2>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold shadow-lg shadow-blue-500/30 transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Product
    </button>
</div>

<!-- Filters -->
<div class="glass-panel p-4 rounded-xl mb-6 flex gap-4 border border-white/5">
    <form method="GET" class="flex gap-4 w-full">
        <select name="game_id" class="bg-black/40 border border-white/10 rounded-lg p-2 text-white focus:outline-none flex-1 max-w-xs [&>option]:bg-gray-900" onchange="this.form.submit()">
            <option value="">-- Filter by Game --</option>
            <?php
            $games = $pdo->query("SELECT id, name FROM categories")->fetchAll();
            foreach($games as $g):
            ?>
            <option value="<?= $g['id'] ?>" <?= (isset($_GET['game_id']) && $_GET['game_id'] == $g['id']) ? 'selected' : '' ?>><?= sanitize($g['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- Products Table -->
<div class="glass-panel rounded-xl overflow-hidden border border-white/5">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-black/40 text-gray-400">
                <tr>
                    <th class="px-4 py-3 font-medium">Game</th>
                    <th class="px-4 py-3 font-medium">Product Name</th>
                    <th class="px-4 py-3 font-medium">Price</th>
                    <th class="px-4 py-3 font-medium">Order</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php
                $sql = "SELECT p.*, c.name as game_name FROM products p JOIN categories c ON p.cat_id = c.id";
                $params = [];
                if(isset($_GET['game_id']) && $_GET['game_id'] != '') {
                    $sql .= " WHERE p.cat_id = ?";
                    $params[] = $_GET['game_id'];
                }
                $sql .= " ORDER BY c.name ASC, p.sort_order ASC";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                while($p = $stmt->fetch()):
                ?>
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-4 py-3 text-gray-300"><?= sanitize($p['game_name']) ?></td>
                    <td class="px-4 py-3 font-medium text-white">
                        <?= sanitize($p['name']) ?>
                        <?php if($p['featured']): ?><span class="ml-2 bg-red-500/20 text-red-500 px-2 py-0.5 rounded text-[10px] font-bold border border-red-500/20">HOT</span><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-primary font-bold">৳<?= $p['price'] ?></td>
                    <td class="px-4 py-3"><?= $p['sort_order'] ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase border <?= $p['status']==='active' ? 'text-green-500 bg-green-500/10 border-green-500/20' : 'text-gray-400 bg-gray-500/10 border-gray-500/20' ?>">
                            <?= $p['status'] ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <button onclick="editProduct(<?= htmlspecialchars(json_encode($p)) ?>)" class="text-blue-400 hover:text-blue-300 bg-blue-500/10 hover:bg-blue-500/20 p-2 rounded transition-colors mr-1">
                            <i class="fas fa-pen"></i>
                        </button>
                        <form action="api/delete_product.php" method="POST" onsubmit="return confirm('Delete this product?')" class="inline">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 p-2 rounded transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="addModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex items-center justify-center overflow-y-auto py-10">
    <div class="glass-panel w-full max-w-md rounded-2xl border border-white/10 shadow-2xl m-4 relative overflow-hidden">
        <div class="p-5 border-b border-white/10 flex justify-between items-center bg-black/20">
            <h3 class="text-xl font-bold" id="modalTitle">Add Product</h3>
            <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        
        <form action="api/save_product.php" method="POST" class="p-5 space-y-4">
            <input type="hidden" name="id" id="p_id" value="">
            
            <div>
                <label class="block text-sm text-gray-400 mb-1">Select Game *</label>
                <select name="cat_id" id="p_cat" required class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-blue-500 focus:outline-none [&>option]:bg-gray-900">
                    <option value="">-- Choose Game --</option>
                    <?php foreach($games as $g): ?>
                    <option value="<?= $g['id'] ?>"><?= sanitize($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm text-gray-400 mb-1">Product Name (e.g. 100 Diamonds) *</label>
                <input type="text" name="name" id="p_name" required class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-blue-500 focus:outline-none">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Price (৳) *</label>
                    <input type="number" step="0.01" name="price" id="p_price" required class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" id="p_sort" value="0" class="w-full bg-black/40 border border-white/10 rounded-lg p-2.5 text-white focus:border-blue-500 focus:outline-none">
                </div>
            </div>
            
            <div class="flex items-center gap-6 border-t border-white/10 pt-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="featured" id="p_feat" value="1" class="w-4 h-4 accent-red-500 rounded bg-black border-white/20">
                    <span class="text-sm font-medium text-red-400">Mark as HOT</span>
                </label>
                
                <div class="flex-1">
                    <label class="block text-xs text-gray-400 mb-1">Status</label>
                    <select name="status" id="p_status" class="w-full bg-black/40 border border-white/10 rounded-lg p-2 text-white [&>option]:bg-gray-900">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg font-medium transition-colors">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold transition-colors">
                    Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editProduct(data) {
        document.getElementById('modalTitle').innerText = 'Edit Product';
        document.getElementById('p_id').value = data.id;
        document.getElementById('p_cat').value = data.cat_id;
        document.getElementById('p_name').value = data.name;
        document.getElementById('p_price').value = data.price;
        document.getElementById('p_sort').value = data.sort_order;
        document.getElementById('p_feat').checked = data.featured == 1;
        document.getElementById('p_status').value = data.status;
        
        document.getElementById('addModal').classList.remove('hidden');
    }
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
