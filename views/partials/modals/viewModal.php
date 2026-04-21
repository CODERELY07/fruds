<!-- View Modal (placeholder) -->
<div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-slate-100 max-w-lg w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-800">Repair Details</h3>
            <button onclick="closeModal('viewModal')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <div class="space-y-4">
            <div><strong>Tracking ID:</strong> <span id="view_tracking_id"></span></div>
            <div><strong>Customer:</strong> <span id="view_customer"></span></div>
            <div><strong>Phone Number:</strong> <span id="view_phone"></span></div>
            <div><strong>QR Code:</strong> <span id="view_qr_code"></span></div>
            <div><strong>Device:</strong> <span id="view_device"></span></div>
            <div><strong>Status:</strong> <span id="view_status"></span></div>
            <div><strong>Description:</strong> <span id="view_description"></span></div>
            <div><strong>Created At:</strong> <span id="view_created_at"></span></div>
        </div>
    </div>
</div>
