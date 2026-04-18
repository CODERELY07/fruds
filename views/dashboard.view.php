<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard | Fruds</title>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <nav class="bg-white border-b border-gray-100 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-tight">FRUDS<span class="text-blue-600">.</span></h1>
            <div class="flex items-center gap-6">
                <span class="text-sm text-gray-500">Welcome, <strong class="text-gray-900"><?= $_SESSION['user_name'] ?></strong></span>
                <a href="<?= BASE_URL ?>/logout" class="text-sm font-medium text-red-500 hover:text-red-700 transition">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-8">
        <header class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">Your Dashboard</h2>
            <p class="text-gray-500 mt-1">Manage your empire and track your progress.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Account Type</p>
                <p class="text-2xl font-bold capitalize"><?= $_SESSION['user_role'] ?></p>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">System Status</p>
                <p class="text-2xl font-bold text-green-500">Online</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Database</p>
                <p class="text-2xl font-bold">Connected</p>
            </div>
        </div>
    </main>

</body>
</html>