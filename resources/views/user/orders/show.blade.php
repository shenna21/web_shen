@extends('layouts.app')

@section('header', 'Order Details')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Order Header -->
        <div class="bg-gradient-to-r from-red-600 to-rose-700 rounded-2xl p-8 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Order #{{ $order->id }}</h1>
                    <p class="text-rose-100 text-lg">Order placed on {{ $order->order_date->format('F j, Y \a\t g:i A') }}</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">Order Status</h3>
                <span class="px-4 py-2 rounded-full text-sm font-medium
                    @if($order->status === 'pending') bg-red-100 text-red-800 border border-red-200
                    @elseif($order->status === 'processing') bg-rose-100 text-rose-800 border border-rose-200
                    @elseif($order->status === 'shipped') bg-pink-100 text-pink-800 border border-pink-200
                    @elseif($order->status === 'delivered') bg-rose-50 text-rose-700 border border-rose-200
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <!-- Status Timeline -->
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-500 rounded-full mr-4
                        {{ $order->status === 'pending' || $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered' ? 'bg-red-500' : 'bg-gray-300' }}">
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Order Placed</p>
                        <p class="text-sm text-gray-600">{{ $order->order_date->format('M j, Y \a\t g:i A') }}</p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="w-4 h-4 rounded-full mr-4
                        {{ $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered' ? 'bg-rose-500' : 'bg-gray-300' }}">
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Processing</p>
                        <p class="text-sm text-gray-600">Your order is being prepared</p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="w-4 h-4 rounded-full mr-4
                        {{ $order->status === 'shipped' || $order->status === 'delivered' ? 'bg-pink-500' : 'bg-gray-300' }}">
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Shipped</p>
                        <p class="text-sm text-gray-600">Your order has been shipped</p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="w-4 h-4 rounded-full mr-4
                        {{ $order->status === 'delivered' ? 'bg-rose-500' : 'bg-gray-300' }}">
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Delivered</p>
                        <p class="text-sm text-gray-600">Your order has been delivered</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Product Details</h3>

            <div class="flex items-center space-x-6">
                <!-- Product Image -->
                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>

                <!-- Product Info -->
                <div class="flex-1">
                    <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $order->product->name }}</h4>
                    <p class="text-gray-600 mb-4">{{ $order->product->description ?? 'No description available.' }}</p>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Unit Price:</span>
                            <p class="font-semibold">₱{{ number_format($order->product->price, 2) }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Quantity:</span>
                            <p class="font-semibold">{{ $order->quantity }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Total Price:</span>
                            <p class="font-semibold text-rose-600">₱{{ number_format($order->total_price, 2) }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Product ID:</span>
                            <p class="font-semibold">#{{ $order->product->id }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h3>

            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Order ID:</span>
                    <span class="font-medium">#{{ $order->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Order Date:</span>
                    <span class="font-medium">{{ $order->order_date->format('F j, Y \a\t g:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-medium">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Product:</span>
                    <span class="font-medium">{{ $order->product->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Quantity:</span>
                    <span class="font-medium">{{ $order->quantity }}</span>
                </div>
                <hr class="my-4">
                <div class="flex justify-between text-lg font-bold">
                    <span>Total Amount:</span>
                    <span class="text-rose-600">₱{{ number_format($order->total_price, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-4">
            <a href="{{ route('user.orders.index') }}"
               class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg text-center hover:bg-gray-200 transition-colors">
                ← Back to Orders
            </a>
            <a href="{{ route('user.products.index') }}"
               class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg text-center hover:bg-red-700 transition-colors">
                Shop More Products
            </a>
        </div>
    </div>
@endsection