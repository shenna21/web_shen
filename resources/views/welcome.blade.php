<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ShopStyle') }} - Shop Now</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0b1220 0%, #1a2032 100%);
            color: #121722;
            min-height: 100vh;
        }

        .navbar {
            background: #111827;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        }

        .navbar .text-xl,
        .navbar a,
        .navbar p,
        .navbar h1 {
            color: #1f2124;
        }

        /* Navigation */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Buttons */
        .btn-primary {
            background: #c41e3a;
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #a01830;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(196, 30, 58, 0.3);
        }

        /* Product Cards */
        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 220px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #c41e3a 0%, #a01830 100%);
            padding: 60px 0;
            margin-bottom: 40px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-black/80 border border-gray-700 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-800">ShopStyle</span>
            </div>

        <!-- Auth Buttons - Only in navigation -->
<div class="flex items-center space-x-4">
    @auth
        @if(Auth::user()->is_admin ?? false)
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 btn-primary rounded-lg text-sm font-semibold">
                Dashboard
            </a>
        @else
            <a href="{{ route('user.dashboard') }}"
               class="px-4 py-2 btn-primary rounded-lg text-sm font-semibold">
                Dashboard
            </a>
        @endif
    @else
        <a href="{{ route('login') }}"
           class="px-4 py-2 btn-primary rounded-lg text-sm font-semibold">
            Log in
        </a>
    @endauth
</div>
        </div>
    </div>
</nav>

</div>

<!-- Products Section -->
<div id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Products</h2>
        <p class="text-white-600">Shop our best sellers</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products ?? collect() as $product)
            @php
                $imageUrl = $product->image ? asset('storage/' . $product->image) : 'https://source.unsplash.com/featured/400x300?'.urlencode($product->name);
            @endphp
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ $product->description ?? 'Product details coming soon.' }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-[#c41e3a]">₱{{ number_format($product->price, 2) }}</span>
                        @auth
                            <a href="{{ route('user.products.show', $product) }}" class="px-4 py-2 btn-primary rounded-lg text-sm">View</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 btn-primary rounded-lg text-sm">Log in</a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 sm:col-span-2 lg:col-span-4 p-8 bg-white rounded-3xl border border-gray-200 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">No featured products available</h3>
                <p class="text-gray-600">We’re adding products to the store soon. Check back later or log in to browse the catalog.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Footer -->
<footer class="bg-gray-50 border-t border-gray-200 py-8 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p class="text-gray-500 text-sm">&copy; 2024 ShopStyle. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>