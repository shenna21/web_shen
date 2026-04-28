<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold bg-gradient-to-r from-rose-800 to-gray-900 bg-clip-text text-transparent"></h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Main Dashboard Container -->
            <div class="bg-white dark:bg-gray-800/95 shadow-xl rounded-2xl border border-rose-200/50 dark:border-gray-700/50 overflow-hidden">
                
                <!-- Dashboard Header with Stats and Weather -->
                <div class="border-b border-rose-200 dark:border-gray-700 bg-gradient-to-r from-rose-50/50 to-gray-50/50 dark:from-gray-800 dark:to-gray-800/80 px-8 py-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Welcome back, Administrator!</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage your store, orders, products, and analytics from here</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- Weather Widget -->
                            <div class="flex items-center justify-between bg-white/80 dark:bg-gray-900/40 px-5 py-2.5 rounded-xl shadow-sm border border-rose-200/50 dark:border-gray-700/50">
                                <span class="text-2xl mr-2">
                                    @switch($weather['weather'][0]['icon'] ?? '01d')
                                        @case('01d') ☀️ @break
                                        @case('01n') 🌙 @break
                                        @case('02d') ⛅ @break
                                        @case('02n') ☁️ @break
                                        @case('03d') ☁️ @break
                                        @case('03n') ☁️ @break
                                        @case('04d') ☁️ @break
                                        @case('04n') ☁️ @break
                                        @case('09d') 🌧️ @break
                                        @case('09n') 🌧️ @break
                                        @case('10d') 🌦️ @break
                                        @case('10n') 🌧️ @break
                                        @case('11d') ⛈️ @break
                                        @case('11n') ⛈️ @break
                                        @case('13d') ❄️ @break
                                        @case('13n') ❄️ @break
                                        @case('50d') 🌫️ @break
                                        @case('50n') 🌫️ @break
                                        @default 🌤️
                                    @endswitch
                                </span>
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-700 dark:text-gray-200">
                                        {{ ucfirst($weather['weather'][0]['description'] ?? 'Clear sky') }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $weather['name'] ?? 'Manila' }} | 
                                        <span class="text-rose-700 dark:text-rose-400 font-bold">
                                            {{ round($weather['main']['temp'] ?? 28) }}°C
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Content with Spacing -->
                <div class="p-8">
                    <!-- Stats Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                        <!-- Total Products Card -->
                        <a href="{{ route('admin.products.index') }}" class="block bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl p-6 border border-rose-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300 group hover:scale-105 cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-4.5A2.5 2.5 0 0013 4.5V3m-6 4h4.5A2.5 2.5 0 0114 9.5V11m-6 0h4.5A2.5 2.5 0 0114 13.5V15m-6 0h4.5A2.5 2.5 0 0114 17.5V19"></path>
                                    </svg>
                                </div>
                                <span class="text-4xl font-bold text-gray-800 dark:text-gray-100">{{ $totalProducts ?? 0 }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Total Products</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Active products in catalog</p>
                            <div class="mt-3 inline-flex items-center text-sm text-rose-700 dark:text-rose-400 group-hover:text-rose-800 font-medium">
                                Manage Products →
                            </div>
                        </a>

                        <!-- Total Orders Card -->
                        @php
                            $ordersRoute = Route::has('admin.orders.index') ? route('admin.orders.index') : '#';
                        @endphp
                        <a href="{{ $ordersRoute }}" class="block bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl p-6 border border-rose-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300 group hover:scale-105 cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <span class="text-4xl font-bold text-gray-800 dark:text-gray-100">{{ $totalOrders ?? 0 }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Total Orders</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">All customer orders</p>
                            <div class="mt-3 inline-flex items-center text-sm text-rose-700 dark:text-rose-400 group-hover:text-rose-800 font-medium">
                                View Orders →
                            </div>
                        </a>

                        <!-- Pending Orders Card -->
                        @php
                            $pendingRoute = Route::has('admin.orders.pending') ? route('admin.orders.pending') : '#';
                        @endphp
                        <a href="{{ $pendingRoute }}" class="block bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl p-6 border border-rose-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300 group hover:scale-105 cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-4xl font-bold text-gray-800 dark:text-gray-100">{{ $pendingOrders ?? 0 }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Pending Orders</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Awaiting processing</p>
                            <div class="mt-3 inline-flex items-center text-sm text-rose-700 dark:text-rose-400 group-hover:text-rose-800 font-medium">
                                Process Orders →
                            </div>
                        </a>

                        <!-- Total Revenue Card -->
                        @php
                            $reportsRoute = Route::has('admin.reports') ? route('admin.reports') : '#';
                        @endphp
                        <a href="{{ $reportsRoute }}" class="block bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl p-6 border border-rose-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300 group hover:scale-105 cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-4xl font-bold text-gray-800 dark:text-gray-100">₱{{ number_format($totalRevenue ?? 0, 0) }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Total Revenue</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Lifetime sales</p>
                            <div class="mt-3 inline-flex items-center text-sm text-rose-700 dark:text-rose-400 group-hover:text-rose-800 font-medium">
                                View Reports →
                            </div>
                        </a>
                    </div>

                    <!-- Additional Features Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                        <!-- Recent Orders Section -->
                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-6 border border-rose-100 dark:border-gray-700">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">Recent Orders</h3>
                                <a href="{{ $ordersRoute }}" class="text-sm text-rose-700 dark:text-rose-400 hover:text-rose-800 font-medium">
                                    View All →
                                </a>
                            </div>
                            @if(isset($recentOrders) && count($recentOrders) > 0)
                                <div class="space-y-3">
                                    @foreach($recentOrders as $order)
                                        <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-rose-100 dark:border-gray-600 hover:shadow-md transition-all">
                                            <div class="flex-1">
                                                <p class="font-semibold text-gray-800 dark:text-gray-100">Order #{{ $order->id }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $order->customer_name ?? 'Guest' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-rose-700 dark:text-rose-400">₱{{ number_format($order->total_price, 2) }}</p>
                                                <span class="text-xs px-2 py-1 rounded-full 
                                                    {{ ($order->status ?? 'pending') == 'completed' ? 'bg-rose-100 text-rose-700 border border-rose-200' : (($order->status ?? 'pending') == 'pending' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-gray-100 text-gray-700') }}">
                                                    {{ ucfirst($order->status ?? 'Pending') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <p class="text-gray-500 dark:text-gray-400">No recent orders</p>
                                </div>
                            @endif
                        </div>

                        <!-- Top Selling Products Section -->
                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-6 border border-rose-100 dark:border-gray-700">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">Top Selling Products</h3>
                                <a href="{{ route('admin.products.index') }}" class="text-sm text-rose-700 dark:text-rose-400 hover:text-rose-800 font-medium">
                                    View All →
                                </a>
                            </div>
                            @if(isset($topProducts) && count($topProducts) > 0)
                                <div class="space-y-3">
                                    @foreach($topProducts as $product)
                                        <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-rose-100 dark:border-gray-600 hover:shadow-md transition-all">
                                            <div class="flex-1">
                                                <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $product->name }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Sold: {{ $product->sold_count ?? 0 }} units</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-rose-700 dark:text-rose-400">₱{{ number_format($product->price, 2) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <p class="text-gray-500 dark:text-gray-400">No sales data available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Products Section -->
                    <div class="mt-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Recent Products</h3>
                            <a href="{{ route('admin.products.index') }}" class="text-sm text-rose-700 dark:text-rose-400 hover:text-rose-800 font-medium">
                                View All Products →
                            </a>
                        </div>
                        
                        @if(isset($recentProducts) && count($recentProducts) > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($recentProducts as $product)
                                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-5 border border-rose-100 dark:border-gray-700 hover:shadow-lg transition-all duration-300 hover:scale-105">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-800 dark:text-gray-100 text-lg">{{ $product->name }}</h4>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 line-clamp-2">{{ $product->description ?: 'No description available' }}</p>
                                                <div class="flex items-center gap-3 mt-3">
                                                    <span class="text-xl font-bold text-rose-700 dark:text-rose-400">₱{{ number_format($product->price, 2) }}</span>
                                                    <span class="text-xs px-2.5 py-1 rounded-full font-medium 
                                                        {{ $product->quantity > 10 ? 'bg-emerald-100 text-emerald-700' : ($product->quantity > 0 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                                        Stock: {{ $product->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-rose-700 hover:text-rose-800 bg-white dark:bg-gray-800 p-2 rounded-lg shadow-sm hover:shadow transition-all">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-rose-100 dark:border-gray-700">
                                <div class="h-20 w-20 rounded-full bg-gradient-to-br from-rose-100 to-gray-100 dark:from-gray-600 dark:to-gray-700 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No products found. Start by adding your first product!</p>
                                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center mt-4 px-5 py-2.5 bg-gradient-to-r from-rose-800 to-gray-900 text-white rounded-lg text-sm font-medium hover:from-rose-900 hover:to-black transition-all duration-300 shadow-md">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Product
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Actions Section -->
                    <div class="mt-10 pt-6 border-t border-rose-200 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-5">Quick Actions</h3>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-rose-800 to-gray-900 text-white rounded-xl text-sm font-medium hover:from-rose-900 hover:to-black transition-all duration-300 shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add New Product
                            </a>
                            <a href="{{ $ordersRoute }}" class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-gray-600 rounded-xl text-sm font-medium hover:bg-rose-50 dark:hover:bg-gray-700 transition-all duration-300 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                View All Orders
                            </a>
                            <a href="{{ $reportsRoute }}" class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-gray-600 rounded-xl text-sm font-medium hover:bg-rose-50 dark:hover:bg-gray-700 transition-all duration-300 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Generate Reports
                            </a>
                            @php
                                $customersRoute = Route::has('admin.customers') ? route('admin.customers') : '#';
                            @endphp
                            <a href="{{ $customersRoute }}" class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-800 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-gray-600 rounded-xl text-sm font-medium hover:bg-rose-50 dark:hover:bg-gray-700 transition-all duration-300 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                Manage Customers
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Dark mode transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        
        /* Card hover effects */
        .group:hover .group-hover\:scale-110 {
            transform: scale(1.1);
        }
        
        /* Line clamp for description */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #991b1b;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #7f1a1a;
        }
        
        .dark ::-webkit-scrollbar-track {
            background: #374151;
        }
        
        .dark ::-webkit-scrollbar-thumb {
            background: #9ca3af;
        }
    </style>
    @endpush
</x-app-layout>