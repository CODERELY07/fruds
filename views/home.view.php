<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Track Your Repair | Fruds</title>
</head>
<body class="bg-white text-gray-900">
    <div class="max-w-2xl mx-auto px-6 py-20 text-center">
        <h1 class="text-4xl font-black mb-4 tracking-tighter">FRUDS REPAIR</h1>
        <p class="text-gray-500 mb-10">Enter your tracking number to see your gadget status.</p>

        <form action="/track" method="GET" class="flex gap-2 mb-12">
            <input type="text" name="id" placeholder="e.g. TRK-9921" required
                class="flex-1 p-4 bg-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-black transition">
            <button class="bg-black text-white px-8 rounded-2xl font-bold hover:opacity-80 transition">
                Track
            </button>
        </form>

        <?php if (isset($repair)): ?>
            <?php if ($repair): ?>
                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 text-left">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-sm font-bold text-gray-400">STATUS</span>
                        <span class="px-4 py-1 rounded-full text-xs font-black uppercase 
                            <?= $repair->status === 'complete' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' ?>">
                            <?= $repair->status ?>
                        </span>
                    </div>
                    <h3 class="text-xl font-bold"><?= $repair->gadget_name ?></h3>
                    <p class="text-gray-500 text-sm mt-1">Owner: <?= $repair->customer_name ?></p>
                </div>
            <?php else: ?>
                <p class="text-red-500 font-medium italic">No gadget found with that tracking ID.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
