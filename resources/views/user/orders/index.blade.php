@extends('layouts.app')


@section('content')
    <div class="space-y-6">
        <!-- Header Section - Black & Red Gradient -->
        <div class="bg-gradient-to-r from-black via-gray-900 to-red-900 rounded-2xl p-8 text-white shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-red-600/10 rounded-full blur-3xl -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-red-500/5 rounded-full blur-2xl -ml-32 -mb-32"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <h1 class="text-3xl font-bold mb-2 tracking-tight">My Orders</h1>
                    <p class="text-red-200 text-lg">Track and manage your order history</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-20 h-20 bg-gradient-to-br from-red-500/30 to-red-600/20 rounded-full flex items-center justify-center backdrop-blur-sm border border-red-400/30 shadow-xl">
                        <svg class="w-10 h-10 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        @if($orders->count() > 0)
            <!-- Orders List -->
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="group bg-white rounded-xl p-6 shadow-md border border-gray-200 hover:border-red-300 hover:shadow-xl hover:shadow-red-100/50 transition-all duration-300">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex items-start space-x-4">
                                <!-- Order Icon - Red Theme -->
                                <div class="w-14 h-14 bg-gradient-to-br from-red-50 to-red-100 rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-all">
                                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>

                                <!-- Order Details -->
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-3 mb-2">
                                        <h3 class="text-lg font-bold text-gray-900">Order #{{ $order->id }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if($order->status === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                            @elseif($order->status === 'processing') bg-red-100 text-red-800 border border-red-200
                                            @elseif($order->status === 'shipped') bg-rose-100 text-rose-800 border border-rose-200
                                            @elseif($order->status === 'delivered') bg-emerald-100 text-emerald-800 border border-emerald-200
                                            @else bg-gray-100 text-gray-800 border border-gray-200 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700 font-medium mb-2">{{ $order->product->name }}</p>
                                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-gray-500">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $order->order_date->format('M j, Y \a\t g:i A') }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                            </svg>
                                            Qty: {{ $order->quantity }}
                                        </span>
                                        <span class="flex items-center gap-1 font-semibold text-gray-900">
                                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            ₱{{ number_format($order->total_price, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-3 lg:ml-4">
                                <a href="{{ route('user.orders.show', $order) }}"
                                   class="bg-red-600 text-white px-5 py-2.5 rounded-lg hover:bg-red-700 transition-all duration-200 text-sm font-medium shadow-md hover:shadow-lg flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination - Styled with Red Theme -->
            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
                {{ $orders->links() }}
            </div>
        @else
            <!-- No Orders - Red Themed Empty State -->
            <div class="bg-white rounded-xl p-12 shadow-md border border-gray-200 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-red-50 to-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">No Orders Yet</h3>
                <p class="text-gray-500 mb-6 max-w-md mx-auto">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                <a href="{{ route('user.products.index') }}" class="inline-flex items-center bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-all duration-200 shadow-md hover:shadow-lg font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Start Shopping
                </a>
            </div>
        @endif

        <!-- Quick Actions - Black & Red Theme -->
        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-200">
            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Quick Actions
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('user.products.index') }}"
                   class="group flex items-center justify-center gap-2 bg-gray-50 text-gray-700 px-4 py-3 rounded-lg text-center hover:bg-red-50 hover:text-red-700 transition-all duration-200 border border-gray-200 hover:border-red-300">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                
                </a>
                <a href="{{ route('user.dashboard') }}"
                   class="group flex items-center justify-center gap-2 bg-gray-50 text-gray-700 px-4 py-3 rounded-lg text-center hover:bg-red-50 hover:text-red-700 transition-all duration-200 border border-gray-200 hover:border-red-300">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Back to Dashboard
                </a>
                <button class="group flex items-center justify-center gap-2 bg-gray-50 text-gray-700 px-4 py-3 rounded-lg text-center hover:bg-red-50 hover:text-red-700 transition-all duration-200 border border-gray-200 hover:border-red-300">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download Invoice
                </button>
            </div>
        </div>
    </div>
@endsection