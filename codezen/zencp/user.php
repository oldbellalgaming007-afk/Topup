<?php
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/common/header.php';
?>
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Manage Users</h2>
</div>
<div class="glass-panel rounded-xl overflow-hidden border border-white/5">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead class="bg-black/40 text-gray-400">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Balance</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            <?php
            $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC LIMIT 50");
            while($u = $stmt->fetch()):
            ?>
            <tr class="hover:bg-white/5">
                <td class="px-4 py-3">#<?= $u['id'] ?></td>
                <td class="px-4 py-3 font-bold"><?= sanitize($u['name']) ?></td>
                <td class="px-4 py-3"><?= sanitize($u['email']) ?></td>
                <td class="px-4 py-3"><?= sanitize($u['phone']) ?></td>
                <td class="px-4 py-3 text-primary font-bold">৳<?= $u['balance'] ?></td>
                <td class="px-4 py-3 uppercase text-xs <?= $u['status']=='active'?'text-green-500':'text-red-500' ?>"><?= $u['status'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
