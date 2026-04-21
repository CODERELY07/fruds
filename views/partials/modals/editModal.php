
<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-slate-100 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-800">Edit Repair</h3>
            <button onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>/repairs/update" method="POST">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="id" value="">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="space-y-5">
                <div>
                    <label for="edit_customer_name" class="block text-sm font-semibold text-slate-700 mb-1">Customer Name</label>
                    <input type="text" id="edit_customer_name" name="customer_name" required
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="edit_phone_number" class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
                    <input type="text" id="edit_phone_number" name="phone_number" required
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="edit_device_type" class="block text-sm font-semibold text-slate-700 mb-1">Device Type</label>
                    <input type="text" id="edit_device_type" name="device_type" required
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="edit_device_model" class="block text-sm font-semibold text-slate-700 mb-1">Device Model</label>
                    <input type="text" id="edit_device_model" name="device_model" required
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="edit_prob_description" class="block text-sm font-semibold text-slate-700 mb-1">Problem Description</label>
                    <textarea id="edit_prob_description" name="prob_description" required rows="3"
                              class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></textarea>
                </div>
                <div>
                    <label for="edit_status" class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                    <select id="edit_status" name="status" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="complete">Completed</option>
                    </select>
                </div>
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform active:scale-95 shadow-md">
                    Update Repair
                </button>
            </div>
        </form>
    </div>
</div>
