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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Create New Product</h3>
                        <p class="text-rose-200 text-sm mt-0.5">Fill in the details to add a new product to your inventory</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                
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
                                       value="{{ old('name') }}"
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
                                       value="{{ old('quantity') }}"
                                       placeholder="0" 
                                       min="0"
                                       class="w-full pl-12 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('quantity') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror" 
                                       required>
                            </div>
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
                                       value="{{ old('price') }}"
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
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Upload a product image that will appear on the welcome page and user product listings.</p>
                            @error('image')
                                <p class="mt-2 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock Status Indicator (Preview) -->
                        <div class="mt-6 p-4 bg-gradient-to-br from-rose-50 to-gray-50 dark:from-gray-700/30 dark:to-gray-800/30 rounded-xl border border-rose-100 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Stock Preview</span>
                                    <div class="mt-2">
                                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                            <div id="stockPreviewBar" class="bg-gray-400 h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                                        </div>
                                        <p id="stockPreviewText" class="text-sm font-semibold mt-2 text-gray-600 dark:text-gray-400">
                                            Enter quantity to preview
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span id="pricePreview" class="text-2xl font-bold text-rose-700 dark:text-rose-400">₱0.00</span>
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
                                  class="w-full pl-12 pr-4 py-3.5 border-2 border-rose-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50/50 dark:bg-gray-900/50 hover:bg-white dark:hover:bg-gray-800 text-gray-900 dark:text-gray-100 @error('description') border-rose-500 bg-rose-50/50 dark:bg-rose-900/20 @enderror">{{ old('description') }}</textarea>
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
                            <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estimated Inventory Value</span>
                            <p id="inventoryValue" class="text-2xl font-bold text-rose-700 dark:text-rose-400 mt-1">₱0.00</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Based on quantity × price</span>
                            <p id="valueFormula" class="text-sm text-gray-600 dark:text-gray-400 mt-1">0 units × ₱0.00</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 pt-6 border-t border-rose-200 dark:border-gray-700">
                    <button type="submit" 
                            class="flex-1 px-6 py-3.5 bg-gradient-to-r from-rose-800 to-gray-900 hover:from-rose-900 hover:to-black text-white text-sm font-semibold rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Save Product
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
        // Real-time preview updates
        const nameInput = document.getElementById('name');
        const quantityInput = document.getElementById('quantity');
        const priceInput = document.getElementById('price');
        
        function updatePreview() {
            // Get values
            const quantity = parseFloat(quantityInput?.value) || 0;
            const price = parseFloat(priceInput?.value) || 0;
            const value = quantity * price;
            
            // Update price preview
            const pricePreview = document.getElementById('pricePreview');
            if (pricePreview) {
                pricePreview.textContent = `₱${price.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
            
            // Update inventory value
            const inventoryValue = document.getElementById('inventoryValue');
            if (inventoryValue) {
                inventoryValue.textContent = `₱${value.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
            
            // Update formula text
            const valueFormula = document.getElementById('valueFormula');
            if (valueFormula) {
                valueFormula.textContent = `${quantity.toLocaleString()} units × ₱${price.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
            
            // Update stock preview bar
            const stockPreviewBar = document.getElementById('stockPreviewBar');
            const stockPreviewText = document.getElementById('stockPreviewText');
            
            if (stockPreviewBar && stockPreviewText) {
                let percentage = 0;
                let statusColor = '';
                let statusText = '';
                
                if (quantity === 0) {
                    percentage = 0;
                    statusColor = 'bg-red-500';
                    statusText = '⚠️ Out of stock';
                } else if (quantity <= 10) {
                    percentage = Math.min(100, (quantity / 100) * 100);
                    statusColor = 'bg-red-500';
                    statusText = `⚠️ Low stock: ${quantity} units remaining`;
                } else if (quantity <= 50) {
                    percentage = Math.min(100, (quantity / 100) * 100);
                    statusColor = 'bg-amber-500';
                    statusText = `📦 Moderate stock: ${quantity} units`;
                } else {
                    percentage = Math.min(100, (quantity / 100) * 100);
                    statusColor = 'bg-emerald-500';
                    statusText = `✅ Good stock: ${quantity} units available`;
                }
                
                stockPreviewBar.className = `${statusColor} h-2 rounded-full transition-all duration-500`;
                stockPreviewBar.style.width = `${percentage}%`;
                stockPreviewText.textContent = statusText;
                stockPreviewText.className = `text-sm font-semibold mt-2 ${quantity === 0 ? 'text-red-600 dark:text-red-400' : (quantity <= 10 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400')}`;
            }
        }
        
        // Add event listeners
        if (quantityInput) quantityInput.addEventListener('input', updatePreview);
        if (priceInput) priceInput.addEventListener('input', updatePreview);
        if (nameInput) nameInput.addEventListener('input', updatePreview);
        
        // Initial update
        updatePreview();
        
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