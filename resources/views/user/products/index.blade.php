@extends('layouts.app')

@section('header', '')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-red-600 to-rose-700 rounded-2xl p-8 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Browse Products</h1>
                    <p class="text-rose-100 text-lg">Discover and order amazing products</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <form method="GET" action="{{ route('user.products.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Products</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                   class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="Search by name or description...">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                        <select name="sort" id="sort" class="block w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-rose-500 focus:border-rose-500">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                        </select>
                    </div>

                    <!-- Available Only -->
                    <div class="flex items-end">
                        <div class="flex items-center">
                            <input type="checkbox" name="available_only" id="available_only" value="1"
                                   {{ request('available_only') ? 'checked' : '' }}
                                   class="h-4 w-4 text-rose-600 focus:ring-rose-500 border-gray-300 rounded">
                            <label for="available_only" class="ml-2 block text-sm text-gray-700">
                                In Stock Only
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        Showing {{ $products->count() }} of {{ $products->total() }} products
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                            Apply Filters
                        </button>
                        <a href="{{ route('user.products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                            Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Product Image Placeholder -->
                        @php
                        $imageUrl = $product->image ? asset('storage/' . $product->image) : 'https://source.unsplash.com/featured/400x300?'.urlencode($product->name);
                    @endphp
                    <div class="h-48 overflow-hidden bg-gray-100">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>

                        <!-- Product Info -->
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $product->description ?? 'No description available.' }}</p>

                            <div class="flex items-center justify-between mb-4">
                                <div class="text-2xl font-bold text-rose-600">
                                    ₱{{ number_format($product->price, 2) }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    @if($product->quantity > 0)
                                        <span class="text-green-600 font-medium">{{ $product->quantity }} in stock</span>
                                    @else
                                        <span class="text-red-600 font-medium">Out of stock</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('user.products.show', $product) }}"
                                   class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-center hover:bg-gray-200 transition-colors">
                                    View Details
                                </a>
                                @if($product->quantity > 0)
                                    <a href="{{ route('user.products.order', $product) }}"
                                       class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg text-center hover:bg-red-700 transition-colors">
                                        Order Now
                                    </a>
                                @else
                                    <button disabled class="flex-1 bg-gray-300 text-gray-500 px-4 py-2 rounded-lg text-center cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <!-- No Products Found -->
            <div class="bg-white rounded-xl p-12 shadow-lg border border-gray-100 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0h-2"></path>
                </svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No Products Found</h3>
                <p class="text-gray-600 mb-6">We couldn't find any products matching your criteria.</p>
                <a href="{{ route('user.products.index') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors">
                    View All Products
                </a>
            </div>
        @endif
    </div>
@endsection