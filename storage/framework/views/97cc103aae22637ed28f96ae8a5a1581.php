<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Platform Control & Revenue Management System')); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">
                            Best Link College Platform
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('dashboard')); ?>" class="text-sm text-gray-700 hover:text-gray-900 underline">Dashboard</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-700 hover:text-gray-900 underline">Log in</a>
                            <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                    <div class="text-center">
                        <h1 class="text-4xl md:text-6xl font-bold mb-6">
                            Platform Control & Revenue Management System
                        </h1>
                        <p class="text-xl md:text-2xl mb-8 text-blue-100">
                            Comprehensive multi-role platform for Best Link College of the Philippines
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('register')); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                                    Get Started
                                </a>
                                <a href="<?php echo e(route('login')); ?>" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                                    Sign In
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('dashboard')); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                                    Go to Dashboard
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="py-24 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Multi-Role Platform Features
                        </h2>
                        <p class="text-xl text-gray-600">
                            Designed for Admins, Vendors, Logistics Partners, and Finance Teams
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <!-- Admin Features -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Admin Control</h3>
                            <p class="text-gray-600">Complete platform management, user oversight, and system analytics.</p>
                        </div>

                        <!-- Vendor Features -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Vendor Portal</h3>
                            <p class="text-gray-600">Product management, earnings tracking, and subscription handling.</p>
                        </div>

                        <!-- Logistics Features -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Logistics Hub</h3>
                            <p class="text-gray-600">Delivery management, order tracking, and real-time updates.</p>
                        </div>

                        <!-- Finance Features -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <div class="w-12 h-12 bg-yellow-600 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Finance Center</h3>
                            <p class="text-gray-600">Financial reporting, payout processing, and transaction monitoring.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technology Stack -->
            <div class="py-24 bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Built with Modern Technology
                        </h2>
                        <p class="text-xl text-gray-600">
                            Laravel, Stripe, Pusher, and more for a robust platform experience
                        </p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-red-600 rounded-lg flex items-center justify-center mb-4">
                                <span class="text-white font-bold text-lg">L</span>
                            </div>
                            <h3 class="font-semibold text-gray-900">Laravel</h3>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                                <span class="text-white font-bold text-lg">S</span>
                            </div>
                            <h3 class="font-semibold text-gray-900">Stripe</h3>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-purple-600 rounded-lg flex items-center justify-center mb-4">
                                <span class="text-white font-bold text-lg">P</span>
                            </div>
                            <h3 class="font-semibold text-gray-900">Pusher</h3>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-green-600 rounded-lg flex items-center justify-center mb-4">
                                <span class="text-white font-bold text-lg">R</span>
                            </div>
                            <h3 class="font-semibold text-gray-900">Resend</h3>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Best Link College of the Philippines</h3>
                    <p class="text-gray-400 mb-4">Platform Control & Revenue Management System</p>
                    <p class="text-gray-500 text-sm">
                        © <?php echo e(date('Y')); ?> Best Link College. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/welcome.blade.php ENDPATH**/ ?>