<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';

$status = $_GET['status'] ?? 'all';
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
    <h2 class="text-2xl font-bold flex items-center gap-2"><i class="fas fa-clipboard-list text-amber-500"></i> Manage Orders</h2>
    
    <div class="flex gap-2 overflow-x-auto pb-2 w-full md:w-auto">
        <a href="?status=all" class="px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap <?= $status=='all' ? 'bg-amber-500 text-white' : 'bg-white/10 hover:bg-white/20' ?>">All</a>
        <a href="?status=pending" class="px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap <?= $status=='pending' ? 'bg-amber-500 text-white' : 'bg-white/10 hover:bg-white/20' ?>">Pending</a>
        <a href="?status=processing" class="px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap <?= $status=='processing' ? 'bg-blue-500 text-white' : 'bg-white/10 hover:bg-white/20' ?>">Processing</a>
        <a href="?status=completed" class="px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap <?= $status=='completed' ? 'bg-green-500 text-white' : 'bg-white/10 hover:bg-white/20' ?>">Completed</a>
    </div>
</div>

<div class="glass-panel rounded-xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-black/40 text-gray-400">
                <tr>
                    <th class="px-4 py-3 font-medium">Order ID</th>
                    <th class="px-4 py-3 font-medium">Customer</th>
                    <th class="px-4 py-3 font-medium">Game & Product</th>
                    <th class="px-4 py-3 font-medium">Payment</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Date</th>
                    <th class="px-4 py-3 font-medium text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php
                $sql = "SELECT o.*, u.name as user_name, c.name as game_name, c.type as game_type, p.name as product_name FROM orders o JOIN users u ON o.user_id = u.id JOIN categories c ON o.cat_id = c.id JOIN products p ON o.product_id = p.id";
                $params = [];
                if($status !== 'all') {
                    $sql .= " WHERE o.status = ?";
                    $params[] = $status;
                }
                $sql .= " ORDER BY o.id DESC LIMIT 100";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                while($o = $stmt->fetch()):
                    $sc = [
                        'pending' => 'text-amber-500 bg-amber-500/10 border-amber-500/20',
                        'processing' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                        'completed' => 'text-green-500 bg-green-500/10 border-green-500/20',
                        'cancelled' => 'text-red-500 bg-red-500/10 border-red-500/20'
                    ][$o['status']];
                ?>
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-4 py-3 font-mono text-gray-300">#<?= $o['order_code'] ?></td>
                    <td class="px-4 py-3 font-medium">
                        <?= sanitize($o['user_name']) ?>
                        <?php if($o['game_type']=='uid'): ?><div class="text-[10px] text-gray-500">UID: <?= sanitize($o['player_uid']) ?></div><?php endif; ?>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-bold text-white"><?= sanitize($o['game_name']) ?></div>
                        <div class="text-primary text-xs"><?= sanitize($o['product_name']) ?> (x<?= $o['quantity'] ?>)</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-bold">৳<?= $o['total_amount'] ?></div>
                        <div class="text-[10px] uppercase text-gray-500 px-1.5 py-0.5 bg-black/40 rounded inline-block mt-1"><?= $o['payment_method'] ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <select onchange="updateStatus(<?= $o['id'] ?>, this.value)" class="text-xs font-bold uppercase rounded-md px-2 py-1 border <?= $sc ?> focus:outline-none focus:ring-1 focus:ring-white/30 cursor-pointer appearance-none text-center">
                            <option value="pending" class="bg-gray-900 text-amber-500" <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="processing" class="bg-gray-900 text-blue-500" <?= $o['status']=='processing'?'selected':'' ?>>Processing</option>
                            <option value="completed" class="bg-gray-900 text-green-500" <?= $o['status']=='completed'?'selected':'' ?>>Completed</option>
                            <option value="cancelled" class="bg-gray-900 text-red-500" <?= $o['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                        </select>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400"><?= date('d M Y h:iA', strtotime($o['created_at'])) ?></td>
                    <td class="px-4 py-3 text-right">
                        <a href="order_detail.php?id=<?= $o['id'] ?>" class="text-primary hover:text-white bg-primary/10 hover:bg-primary p-2 rounded-lg transition-colors inline-block">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    async function updateStatus(id, status) {
        if(confirm(`Change order status to ${status.toUpperCase()}?`)) {
            try {
                const fd = new FormData();
                fd.append('id', id); fd.append('status', status);
                const res = await fetch('api/update_order.php', { method: 'POST', body: fd });
                const data = await res.json();
                if(data.success) {
                    showToast('Order status updated');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message, 'error');
                }
            } catch(e) { showToast('Error', 'error'); }
        } else {
            window.location.reload();
        }
    }
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
