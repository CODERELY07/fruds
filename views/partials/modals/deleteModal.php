<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-slate-100 max-w-sm w-full mx-4">
        <div class="text-center">
            <div class="mb-4">
                <i data-lucide="alert-triangle" class="w-12 h-12 text-red-600 mx-auto"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Confirm Delete</h3>
            <p class="text-slate-600 mb-6">Are you sure you want to delete this repair? This action cannot be undone.</p>
            <div class="flex space-x-3">
                <button onclick="closeModal('deleteModal')" class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold py-2 px-4 rounded-lg transition">
                    Cancel
                </button>
                <form action="<?= BASE_URL ?>/repairs/delete" method="POST" class="flex-1">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
