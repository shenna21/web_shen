@extends('layouts.app')


@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Product Header -->
        <div class="bg-white rounded-xl p-8 shadow-lg border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Product Image -->
                <div class="space-y-4">
                    @php
                        $imageUrl = $product->image ? asset('storage/' . $product->image) : 'https://source.unsplash.com/featured/640x640?'.urlencode($product->name);
                    @endphp
                    <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        <div class="flex items-center space-x-4">
                            <div class="text-3xl font-bold text-rose-600">
                                ₱{{ number_format($product->price, 2) }}
                            </div>
                            <div class="text-lg text-gray-500">
                                @if($product->quantity > 0)
                                    <span class="text-green-600 font-medium">{{ $product->quantity }} in stock</span>
                                @else
                                    <span class="text-red-600 font-medium">Out of stock</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description ?? 'No description available for this product.' }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        <a href="{{ route('user.products.index') }}"
                           class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg text-center hover:bg-gray-200 transition-colors">
                            ← Back to Products
                        </a>
                        @if($product->quantity > 0)
                            <a href="{{ route('user.products.order', $product) }}"
                               class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg text-center hover:bg-red-700 transition-colors">
                                Order This Product
                            </a>
                        @else
                            <button disabled class="flex-1 bg-gray-300 text-gray-500 px-6 py-3 rounded-lg text-center cursor-not-allowed">
                                Out of Stock
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Stats -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Product Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Product ID:</span>
                        <span class="font-medium">#{{ $product->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Price:</span>
                        <span class="font-medium">₱{{ number_format($product->price, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Stock Quantity:</span>
                        <span class="font-medium">{{ $product->quantity }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Added:</span>
                        <span class="font-medium">{{ $product->created_at->format('M j, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Last Updated:</span>
                        <span class="font-medium">{{ $product->updated_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('user.products.index') }}"
                       class="block w-full bg-red-50 text-red-700 px-4 py-3 rounded-lg text-center hover:bg-red-100 transition-colors">
                        Browse More Products
                    </a>
                    <a href="{{ route('user.orders.index') }}"
                       class="block w-full bg-rose-50 text-rose-700 px-4 py-3 rounded-lg text-center hover:bg-rose-100 transition-colors">
                        View My Orders
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                       class="block w-full bg-red-50 text-red-700 px-4 py-3 rounded-lg text-center hover:bg-red-100 transition-colors">
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection