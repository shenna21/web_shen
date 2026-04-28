<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold bg-gradient-to-r from-rose-800 to-gray-900 bg-clip-text text-transparent"></h2>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Main Container - Adjusted Height with Maroon & Black Theme -->
        <div class="bg-white rounded-2xl shadow-xl border border-rose-200/50 overflow-hidden" style="min-height: 80vh;">
            
            <!-- Header Section with Title and Stats -->
            <div class="border-b border-rose-200 bg-gradient-to-r from-rose-50/80 to-gray-50/80 px-6 py-5">
                <div class="flex flex-row items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Product Inventory</h3>
                        <p class="text-sm text-gray-600 mt-0.5">Manage and organize your product catalog</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="bg-white/80 px-5 py-2.5 rounded-xl shadow-sm border border-rose-200">
                            <span class="text-xs text-gray-600 font-medium">Total Products</span>
                            <span class="ml-2 text-2xl font-bold bg-gradient-to-r from-rose-800 to-gray-900 bg-clip-text text-transparent">{{ $products->total() }}</span>
                        </div>
                        <a href="{{ route('admin.products.create') }}"
                           class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-rose-800 to-gray-900 text-white rounded-xl font-semibold text-sm hover:from-rose-900 hover:to-black transition-all duration-300 shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Product
                        </a>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <div class="px-6 py-5 border-b border-rose-100 bg-white">
                <div class="flex flex-row items-center justify-between gap-4">
                    <!-- Search Bar -->
                    <div class="flex-1">
                        <form method="GET" action="{{ route('admin.products.index') }}" id="searchForm">
                            <div class="relative">
                                <input type="text" 
                                       name="search"
                                       value="{{ request('search') }}"
                                       placeholder="Search products by name, description, or ID..." 
                                       class="w-full pl-10 pr-32 py-2.5 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all duration-300 bg-gray-50 text-gray-900 text-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <div class="absolute inset-y-0 right-0 flex items-center gap-1 pr-2">
                                    @if(request('search'))
                                        <a href="{{ route('admin.products.index') }}" 
                                           class="px-2 py-1 text-gray-400 hover:text-rose-600 transition-colors"
                                           title="Clear search">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </a>
                                    @endif
                                    <button type="submit" 
                                            class="px-4 py-1.5 bg-gradient-to-r from-rose-800 to-gray-900 text-white text-xs font-medium rounded-lg hover:from-rose-900 hover:to-black transition-all duration-300">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Sort Dropdown -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-600 font-medium hidden sm:inline">Sort by:</span>
                        <form method="GET" action="{{ route('admin.products.index') }}" id="sortForm">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            <select name="sort" onchange="this.form.submit()" 
                                    class="px-4 py-2 pr-10 border-2 border-rose-200 rounded-xl bg-gray-50 text-gray-700 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 cursor-pointer appearance-none font-medium text-sm">
                                <option value="">✨ Latest</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>📝 Name A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>📝 Name Z-A</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>💰 Price ↑</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>💰 Price ↓</option>
                                <option value="quantity_asc" {{ request('sort') == 'quantity_asc' ? 'selected' : '' }}>📦 Stock ↑</option>
                                <option value="quantity_desc" {{ request('sort') == 'quantity_desc' ? 'selected' : '' }}>📦 Stock ↓</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Search Results Info -->
                @if(request('search'))
                    <div class="mt-4 flex items-center justify-between bg-gradient-to-r from-rose-50 to-gray-50 rounded-xl px-4 py-2.5 border border-rose-100">
                        <div class="text-sm">
                            <span class="text-rose-700">Results for:</span>
                            <strong class="text-gray-900 ml-1">"{{ request('search') }}"</strong>
                            <span class="text-gray-500 ml-2">({{ $products->total() }} found)</span>
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="text-sm text-rose-700 hover:text-rose-900 font-medium">
                            Clear
                        </a>
                    </div>
                @endif
            </div>

            <!-- Products Table Section - Flexible Height -->
            <div class="overflow-y-auto" style="max-height: calc(80vh - 280px); min-height: 400px;">
                <table class="min-w-full">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-rose-50">
                        @forelse($products as $product)
                        <tr class="hover:bg-rose-50/40 transition-all duration-200">
                            <td class="px-6 py-3 whitespace-nowrap">
                                <span class="text-sm font-mono text-gray-500">#{{ $product->id }}</span>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-800">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-3">
                                <div class="text-sm text-gray-600 max-w-md truncate" title="{{ $product->description }}">
                                    {{ $product->description ?: '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                @php
                                    $stockClass = $product->quantity > 10 ? 'bg-emerald-100 text-emerald-700' : ($product->quantity > 0 ? 'bg-rose-100 text-rose-700' : 'bg-gray-100 text-gray-700');
                                @endphp
                                <span class="px-2.5 py-1 inline-flex text-xs font-medium rounded-full {{ $stockClass }}">
                                    {{ number_format($product->quantity) }} units
                                </span>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">
                                    ₱{{ number_format($product->price, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" 
                                       class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition-all duration-200 inline-flex items-center text-sm font-medium">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Delete this product?')"
                                                class="text-gray-600 hover:text-rose-700 bg-gray-50 hover:bg-rose-50 px-3 py-1.5 rounded-lg transition-all duration-200 inline-flex items-center text-sm font-medium">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-24 w-24 rounded-full bg-gradient-to-br from-rose-100 to-gray-100 flex items-center justify-center mb-4">
                                        <svg class="w-12 h-12 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                    </div>
                                    <p class="text-lg font-medium text-gray-600">No products found</p>
                                    @if(request('search'))
                                        <p class="text-sm mt-1 text-gray-500">No matches for "{{ request('search') }}"</p>
                                        <a href="{{ route('admin.products.index') }}" class="mt-3 text-rose-600 hover:text-rose-700 font-medium">Clear search</a>
                                    @else
                                        <p class="text-sm mt-1 text-gray-500">Get started by adding your first product</p>
                                        <a href="{{ route('admin.products.create') }}" class="mt-3 inline-flex items-center px-4 py-2 bg-gradient-to-r from-rose-800 to-gray-900 text-white rounded-lg text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                            Add Product
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Section -->
            @if($products->hasPages())
                <div class="border-t border-rose-100 px-6 py-4 bg-gray-50/50">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('styles')
    <style>
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23991b1b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1em;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        
        nav[role="navigation"] div {
            border-radius: 0.5rem;
        }
        
        nav[role="navigation"] span[aria-current="page"] span {
            background: linear-gradient(135deg, #991b1b, #1f2937);
            color: white;
            border-color: transparent;
        }
        
        nav[role="navigation"] a, 
        nav[role="navigation"] span {
            padding: 0.5rem 0.875rem;
            font-size: 0.875rem;
        }
        
        /* Custom scrollbar for table */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #991b1b;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #7f1a1a;
        }
    </style>
    @endpush
</x-app-layout> 