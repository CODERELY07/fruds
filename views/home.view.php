<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruds Repair System | Fast & Reliable Gadget Repair</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-1.5 rounded-lg">
                        <i data-lucide="wrench" class="text-white w-5 h-5"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Fruds<span class="text-blue-600">Repair</span></span>
                </div>
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="#features" class="hover:text-blue-600 transition">Features</a>
                    <a href="#how-it-works" class="hover:text-blue-600 transition">How it Works</a>
                    <a href="/login" class="bg-slate-900 text-white px-5 py-2 rounded-full hover:bg-slate-800 transition">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="relative pt-16 pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Fast & Reliable <span class="text-blue-600">Gadget Repair</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto">
                Track your device repair in real-time using QR code or tracking ID. Expert service for phones, laptops, and all your essential electronics.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/track" class="inline-flex items-center justify-center px-8 py-4 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    <i data-lucide="search" class="w-5 h-5 mr-2"></i> Track Repair
                </a>
                <a href="/login" class="inline-flex items-center justify-center px-8 py-4 bg-white text-slate-900 border border-slate-200 font-semibold rounded-xl hover:bg-slate-50 transition">
                    Technician Login
                </a>
            </div>
        </div>
    </header>

    <section class="max-w-3xl mx-auto px-4 -mt-12 relative z-10">
        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-xl border border-slate-100">
            <form action="/track" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="hash" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <input type="text" name="tracking_id" placeholder="Enter Tracking ID (e.g. FRU-12345)" 
                            class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-xl hover:bg-slate-800 transition">
                        Check Status
                    </button>
                </div>
                <div class="flex items-center justify-center gap-2 pt-2 text-sm text-slate-500">
                    <i data-lucide="qr-code" class="w-4 h-4 text-blue-600"></i>
                    <span>Have a QR Code? <a href="#" class="text-blue-600 underline font-medium">Open Scanner</a></span>
                </div>
            </form>
        </div>
    </section>

    <section id="features" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-slate-900">Why choose Fruds?</h2>
            <div class="h-1 w-20 bg-blue-600 mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 flex items-center justify-center rounded-xl mb-6">
                    <i data-lucide="clock"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Real-time Updates</h3>
                <p class="text-slate-600">Know exactly which stage your repair is in, from diagnosis to testing.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-green-50 text-green-600 flex items-center justify-center rounded-xl mb-6">
                    <i data-lucide="shield-check"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Secure System</h3>
                <p class="text-slate-600">Your device data and repair history are protected by modern encryption.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 flex items-center justify-center rounded-xl mb-6">
                    <i data-lucide="qr-code"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">QR Tracking</h3>
                <p class="text-slate-600">Scan the sticker on your device to instantly view the current status.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 flex items-center justify-center rounded-xl mb-6">
                    <i data-lucide="zap"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Fast Service</h3>
                <p class="text-slate-600">Automated notifications help our technicians work more efficiently.</p>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="py-24 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold">How It Works</h2>
                <p class="text-slate-400 mt-4">Simplified repair process for your convenience</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">1</div>
                    <h3 class="text-lg font-bold mb-2">Submit Device</h3>
                    <p class="text-slate-400 text-sm">Bring your device to our center for diagnosis.</p>
                </div>
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">2</div>
                    <h3 class="text-lg font-bold mb-2">Get Your ID</h3>
                    <p class="text-slate-400 text-sm">Receive a unique Tracking ID and a QR code sticker.</p>
                </div>
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">3</div>
                    <h3 class="text-lg font-bold mb-2">Track Online</h3>
                    <p class="text-slate-400 text-sm">Monitor the progress from home or your office.</p>
                </div>
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">4</div>
                    <h3 class="text-lg font-bold mb-2">Pick Up</h3>
                    <p class="text-slate-400 text-sm">Collect your fully repaired and tested gadget.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-blue-600 p-1 rounded">
                            <i data-lucide="wrench" class="text-white w-4 h-4"></i>
                        </div>
                        <span class="text-lg font-bold tracking-tight">Fruds<span class="text-blue-600">Repair</span></span>
                    </div>
                    <p class="text-slate-500 text-sm max-w-xs">Professional electronics repair tracking made simple and transparent for everyone.</p>
                </div>
                <div class="flex flex-col items-center md:items-end gap-4">
                    <div class="flex space-x-6 text-slate-400">
                        <a href="#" class="hover:text-blue-600 transition"><i data-lucide="facebook"></i></a>
                        <a href="#" class="hover:text-blue-600 transition"><i data-lucide="twitter"></i></a>
                        <a href="#" class="hover:text-blue-600 transition"><i data-lucide="mail"></i></a>
                    </div>
                    <p class="text-slate-400 text-sm">&copy; 2026 Fruds Repair System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>