<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold bg-gradient-to-r from-rose-800 to-gray-900 bg-clip-text text-transparent"></h2>
            <a href="{{ route('admin.products.index') }}" 
               class="inline-flex items-center text-sm text-rose-600 hover:text-rose-800 transition-all duration-200 group">
                <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Products
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Main Container - Maximized Space -->
        <div class="bg-white dark:bg-gray-800/95 rounded-2xl shadow-xl border border-rose-200/50 dark:border-gray-700/50 overflow-hidden">
            
            <!-- Form Header with Maroon Gradient -->
            <div class="bg-gradient-to-r from-rose-800 to-gray-900 px-8 py-6">
                <div class="flex items-center space-x-4">
                    <div class="bg-white/10 rounded-xl p-2.5 backdrop-blur-sm">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Edit Product</h3>
                        <p class="text-rose-200 text-sm mt-0.5">Update the product details below</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')
                
                <!-- Product ID and Status Bar -->
                <div class="mb-8 p-4 bg-gradient-to-r from-rose-50 to-gray-50 dark:from-gray-700/30 dark:to-gray-800/30 rounded-xl border border-rose-100 dark:border-gray-700">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Product ID</span>
                                <p class="text-sm font-mono font-bold text-rose-700 dark:text-rose-400">#{{ $product->id }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Created</span>
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $product->created_at ? $product->created_at->format('F d, Y') : 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-rose-800 to-gray-900 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Last Updated</span>
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $product->updated_at ? $product->updated_at->format('F d, Y') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Two Column Layout for Better Space Usage -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Left Column -->
                    <div>
                        <!-- Name Field -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Product Name <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-rose-400 group-focus-within:text-rose-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-4.5A2.5 2.5 0 0013 4.5V3m-6 4h4.5A2.5 2.5 0 0114 9.5V11m-6 0h4.5A2.5 2.5 0 0114 13.5V15m-6 0h4.5A2.5 2.5 0 0114 17.5V19"></path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="name" 
                                       id="name"
                                       value="{{ old('name', $product->name) }}"
                                       placeholder="e.g., Wireless Mouse, Gaming Keyboard..." 
                                       class="w-full pl-12 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('name') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror" 
                                       required>
                            </div>
                            @error('name')
                                <p class="mt-2 text-xs text-rose-600 dark:text-rose-400 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Quantity Field -->
                        <div class="mb-6">
                            <label for="quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Stock Quantity <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-rose-400 group-focus-within:text-rose-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <input type="number" 
                                       name="quantity" 
                                       id="quantity"
                                       value="{{ old('quantity', $product->quantity) }}"
                                       placeholder="0" 
                                       min="0"
                                       class="w-full pl-12 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('quantity') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror" 
                                       required>
                            </div>
                            @if($product->quantity <= 10 && $product->quantity > 0)
                                <p class="mt-2 text-xs text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    Low stock alert! Consider restocking soon.
                                </p>
                            @elseif($product->quantity == 0)
                                <p class="mt-2 text-xs text-red-600 dark:text-red-400 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                    </svg>
                                    Out of stock! Update quantity to make available.
                                </p>
                            @endif
                            @error('quantity')
                                <p class="mt-2 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <!-- Price Field -->
                        <div class="mb-6">
                            <label for="price" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Price <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-rose-500 font-bold text-lg group-focus-within:text-rose-600 transition-colors">₱</span>
                                </div>
                                <input type="number" 
                                       name="price" 
                                       id="price"
                                       value="{{ old('price', $product->price) }}"
                                       placeholder="0.00" 
                                       step="0.01" 
                                       min="0"
                                       class="w-full pl-10 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('price') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror" 
                                       required>
                            </div>
                            @error('price')
                                <p class="mt-2 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Upload Field -->
                        <div class="mb-6">
                            <label for="image" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Product Image
                            </label>
                            <input type="file"
                                   name="image"
                                   id="image"
                                   accept="image/*"
                                   class="block w-full text-sm text-gray-700 border border-gray-300 rounded-xl cursor-pointer bg-white dark:bg-gray-900 dark:text-gray-100 focus:ring-rose-500 focus:border-rose-500">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Upload a new image to update the product photo displayed to users.</p>
                            @error('image')
                                <p class="mt-2 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($product->image)
                            <div class="mb-6">
                                <span class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Current Image</span>
                                <div class="overflow-hidden rounded-3xl border border-gray-200 dark:border-gray-700">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                                </div>
                            </div>
                        @endif

                        <!-- Stock Status Indicator -->
                        <div class="mt-6 p-4 bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/30 dark:to-gray-800/30 rounded-xl border border-rose-100 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Current Stock Status</span>
                                    <div class="mt-2">
                                        @php
                                            $stockPercentage = min(100, ($product->quantity / 100) * 100);
                                            $stockColor = $product->quantity > 50 ? 'bg-emerald-500' : ($product->quantity > 10 ? 'bg-amber-500' : 'bg-red-500');
                                        @endphp
                                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                            <div class="{{ $stockColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $stockPercentage }}%"></div>
                                        </div>
                                        <p class="text-sm font-semibold mt-2 {{ $product->quantity > 10 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                            {{ $product->quantity }} units available
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-rose-700 dark:text-rose-400">₱{{ number_format($product->price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description Field - Full Width -->
                <div class="mb-8">
                    <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </label>
                    <div class="relative group">
                        <div class="absolute top-4 left-4 pointer-events-none">
                            <svg class="h-5 w-5 text-rose-400 group-focus-within:text-rose-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                        </div>
                        <textarea name="description" 
                                  id="description"
                                  rows="4"
                                  placeholder="Enter product description (e.g., features, specifications, details)..." 
                                  class="w-full pl-12 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('description') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Optional: Provide detailed product information for customers</p>
                    @error('description')
                        <p class="mt-2 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Inventory Value Card -->
                <div class="mb-8 p-5 bg-gradient-to-r from-rose-800/5 to-gray-900/5 dark:from-rose-900/10 dark:to-gray-900/10 rounded-xl border border-rose-200/50 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Inventory Value</span>
                            <p class="text-2xl font-bold text-rose-700 dark:text-rose-400 mt-1">₱{{ number_format($product->price * $product->quantity, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Total Value in Stock</span>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ number_format($product->quantity) }} units × ₱{{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 pt-6 border-t border-rose-200 dark:border-gray-700">
                    <button type="submit" 
                            class="flex-1 px-6 py-3.5 bg-gradient-to-r from-rose-800 to-gray-900 hover:from-rose-900 hover:to-black text-white text-sm font-semibold rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" 
                       class="flex-1 px-6 py-3.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold rounded-xl transition-all duration-300 text-center border border-rose-200 dark:border-gray-600 hover:shadow-md">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        
    @push('scripts')
    <script>
        // Auto-calculate inventory value preview
        const quantityInput = document.getElementById('quantity');
        const priceInput = document.getElementById('price');
        const inventoryValueElement = document.querySelector('.inventory-value-display');
        
        function updateInventoryValue() {
            const quantity = parseFloat(quantityInput?.value) || 0;
            const price = parseFloat(priceInput?.value) || 0;
            const value = quantity * price;
            
            const valueElement = document.querySelector('#inventory-value');
            if (valueElement) {
                valueElement.textContent = `₱${value.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
        }
        
        if (quantityInput && priceInput) {
            quantityInput.addEventListener('input', updateInventoryValue);
            priceInput.addEventListener('input', updateInventoryValue);
        }
        
        // Add focus effects
        const inputs = document.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-rose-200');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-rose-200');
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        input:focus, textarea:focus {
            outline: none;
        }
        
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button {
            opacity: 0.5;
        }
        
        /* Smooth transitions */
        .transition-all {
            transition: all 0.2s ease;
        }
        
        /* Custom hover effects */
        input:hover, textarea:hover {
            transform: translateY(-1px);
        }
        
        /* Gradient animation for submit button */
        button[type="submit"] {
            background-size: 200% auto;
            transition: all 0.3s ease;
        }
        
        button[type="submit"]:hover {
            background-position: right center;
            transform: translateY(-2px);
        }
        
        /* Dark mode compatibility */
        .dark input, .dark textarea {
            color-scheme: dark;
        }
        
        /* Focus ring animation */
        @keyframes pulse-ring {
            0% {
                box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.4);
            }
            100% {
                box-shadow: 0 0 0 4px rgba(225, 29, 72, 0);
            }
        }
        
        input:focus, textarea:focus {
            animation: pulse-ring 0.6s ease-out;
        }
        
        /* Progress bar animation */
        .progress-bar {
            transition: width 0.5s ease-in-out;
        }
    </style>
    @endpush
</x-app-layout>