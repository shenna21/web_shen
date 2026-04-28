@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Order Header -->
        <div class="bg-gradient-to-r from-red-600 to-rose-700 rounded-2xl p-8 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Place Your Order</h1>
                    <p class="text-rose-100 text-lg">Complete your purchase for {{ $product->name }}</p>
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

        <!-- Product Summary -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Product Summary</h3>
            <div class="flex items-center space-x-4">
                @php
                    $imageUrl = $product->image ? asset('storage/' . $product->image) : 'https://source.unsplash.com/featured/400x400?'.urlencode($product->name);
                @endphp
                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <h4 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h4>
                    <p class="text-gray-600 text-sm">{{ $product->description ?? 'No description available.' }}</p>
                    <div class="flex items-center space-x-4 mt-2">
                        <span class="text-2xl font-bold text-rose-600">₱{{ number_format($product->price, 2) }}</span>
                        <span class="text-sm text-gray-500">{{ $product->quantity }} available</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Form -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Order Details</h3>

            <form action="{{ route('user.products.store-order', $product) }}" method="POST" id="orderForm">
                @csrf

                <!-- Quantity -->
                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Quantity <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-3">
                        <button type="button" id="decreaseQty"
                                class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                            -
                        </button>
                        <input type="number" name="quantity" id="quantity"
                               value="1" min="1" max="{{ $product->quantity }}"
                               class="w-20 text-center py-2 px-3 border border-gray-300 rounded-lg focus:ring-rose-500 focus:border-rose-500">
                        <button type="button" id="increaseQty"
                                class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                            +
                        </button>
                        <span class="text-sm text-gray-500">Max: {{ $product->quantity }}</span>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Order Summary</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Unit Price:</span>
                            <span id="unitPrice">₱{{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Quantity:</span>
                            <span id="orderQuantity">1</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total:</span>
                            <span id="totalPrice" class="text-rose-600">₱{{ number_format($product->price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-4">
                    <a href="{{ route('user.products.show', $product) }}"
                       class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg text-center hover:bg-gray-200 transition-colors">
                        ← Back to Product
                    </a>
                    <button type="submit"
                            class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg text-center hover:bg-red-700 transition-colors">
                        Place Order
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const unitPrice = {{ $product->price }};
            const maxQuantity = {{ $product->quantity }};

            function updateTotal() {
                const quantity = parseInt(quantityInput.value) || 1;
                const total = quantity * unitPrice;

                document.getElementById('orderQuantity').textContent = quantity;
                document.getElementById('totalPrice').textContent = '₱' + total.toFixed(2);
            }

            // Quantity buttons
            document.getElementById('decreaseQty').addEventListener('click', function() {
                const current = parseInt(quantityInput.value) || 1;
                if (current > 1) {
                    quantityInput.value = current - 1;
                    updateTotal();
                }
            });

            document.getElementById('increaseQty').addEventListener('click', function() {
                const current = parseInt(quantityInput.value) || 1;
                if (current < maxQuantity) {
                    quantityInput.value = current + 1;
                    updateTotal();
                }
            });

            // Quantity input change
            quantityInput.addEventListener('input', function() {
                let value = parseInt(this.value) || 1;
                if (value < 1) value = 1;
                if (value > maxQuantity) value = maxQuantity;
                this.value = value;
                updateTotal();
            });

            // Initial total calculation
            updateTotal();
        });
    </script>
@endsection