<div class="bg-slate-50 min-h-screen text-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <h2 class="text-xl font-bold text-slate-800">Repair Management</h2>
                <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    + New Repair
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 uppercase text-xs font-bold">
                            <th class="px-6 py-4">Tracking ID</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Device</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Date Created</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($repairs as $repair): ?>
                        <tr class="hover:bg-slate-50 transition duration-150">
                            <td class="px-6 py-4 font-mono text-sm text-blue-600 font-bold">
                                <?= $repair->tracking_id?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-900"><?= htmlspecialchars($repair->customer_name) ?></div>
                                <div class="text-xs text-slate-500"><?= htmlspecialchars($repair->phone_number) ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">
                                <?= htmlspecialchars($repair->device_type) ?> 
                                <span class="text-slate-400 text-xs">(<?= htmlspecialchars($repair->device_model) ?>)</span>
                            </td>
                            <td class="px-6 py-4">
                                <?php 
                                    $status = strtolower($repair->status);
                                    $badgeColor = match($status) {
                                        'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'in progress' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'completed' => 'bg-green-100 text-green-700 border-green-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                ?>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border <?= $badgeColor ?>">
                                    <?= ucfirst($repair->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                <?= date('M d, Y', strtotime($repair->created_at)) ?>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <button onclick="openModal('viewModal', <?= $repair->id ?>)" class="inline-flex items-center p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="View Details">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                                
                                <button onclick="openModal('editModal', <?= $repair->id ?>)" class="inline-flex items-center p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit Repair">
                                    <i data-lucide="edit" class="w-5 h-5"></i>
                                </button>

                                <button onclick="openModal('deleteModal', <?= $repair->id ?>)" class="inline-flex items-center p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete Repair">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/modals/addModal.php'; ?>
<?php require_once __DIR__ . '/../partials/modals/editModal.php'; ?>
<?php require_once __DIR__ . '/../partials/modals/deleteModal.php'; ?>
<?php require_once __DIR__ . '/../partials/modals/viewModal.php'; ?>

