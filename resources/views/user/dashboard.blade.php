@extends('layouts.app')

@section('header', '')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Section - Red Gradient -->
        <div class="bg-gradient-to-r from-red-600 to-rose-700 rounded-2xl p-8 text-white shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-red-400/20 rounded-full blur-2xl -ml-32 -mb-32"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <h1 class="text-3xl font-bold mb-2 tracking-tight">
                        Welcome back, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="text-red-100 text-lg">
                        Here's what's happening with your account today.
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats Cards - Red Shades -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Account Status Card -->
            <div class="group bg-white rounded-xl p-6 shadow-md border border-red-100 hover:shadow-xl hover:border-red-300 hover:shadow-red-100 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center group-hover:bg-red-100 transition-colors duration-300">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Account Status</p>
                        <p class="text-2xl font-bold text-gray-800">Active</p>
                    </div>
                </div>
            </div>

            <!-- Member Since Card -->
            <div class="group bg-white rounded-xl p-6 shadow-md border border-red-100 hover:shadow-xl hover:border-red-300 hover:shadow-red-100 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center group-hover:bg-red-100 transition-colors duration-300">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Member Since</p>
                        <p class="text-2xl font-bold text-gray-800">{{ auth()->user()->created_at->format('M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Last Login Card -->
            <div class="group bg-white rounded-xl p-6 shadow-md border border-red-100 hover:shadow-xl hover:border-red-300 hover:shadow-red-100 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center group-hover:bg-red-100 transition-colors duration-300">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Last Login</p>
                        <p class="text-lg font-bold text-gray-800">{{ auth()->user()->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="group bg-white rounded-xl p-6 shadow-md border border-red-100 hover:shadow-xl hover:border-red-300 hover:shadow-red-100 transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center group-hover:bg-red-100 transition-colors duration-300">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Quick Actions</p>
                        <p class="text-lg font-bold text-gray-800">Available</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Activity - Red Accents -->
            <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-md border border-red-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Recent Activity</h3>
                    <button class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1 transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center p-4 bg-red-50/30 rounded-xl hover:bg-red-50 transition-all">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-800">Account Created</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->created_at->format('M j, Y \a\t g:i A') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-red-50/30 rounded-xl hover:bg-red-50 transition-all">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-800">Welcome to the platform!</p>
                            <p class="text-xs text-gray-500">Just now</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weather Widget - Red Theme -->
            <div class="bg-gradient-to-br from-red-500 to-rose-600 rounded-xl p-6 shadow-md text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">Weather</h3>
                    <svg class="w-6 h-6 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.9 5.002 5.002 0 00-9.9.1A4.001 4.001 0 003 15z"></path>
                    </svg>
                </div>

                <div class="text-center">
                    <div class="text-5xl font-bold mb-2">22°C</div>
                    <p class="text-red-100 mb-4 font-medium">Sunny</p>
                    <div class="flex items-center justify-center space-x-4 text-sm">
                        <div class="flex items-center text-red-100">
                            <svg class="w-4 h-4 mr-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            High: 25°C
                        </div>
                        <div class="flex items-center text-red-100">
                            <svg class="w-4 h-4 mr-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            </svg>
                            Low: 18°C
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section - Red Accents -->
        <div class="bg-white rounded-xl p-6 shadow-md border border-red-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button class="flex items-center p-4 bg-red-50/30 hover:bg-red-100 rounded-xl transition-all duration-200 group border border-red-100 hover:border-red-300">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Update Profile</span>
                </button>

                <a href="{{ route('user.products.index') }}" class="flex items-center p-4 bg-red-50/30 hover:bg-red-100 rounded-xl transition-all duration-200 group border border-red-100 hover:border-red-300">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Browse Products</span>
                </a>

                <a href="{{ route('user.orders.index') }}" class="flex items-center p-4 bg-red-50/30 hover:bg-red-100 rounded-xl transition-all duration-200 group border border-red-100 hover:border-red-300">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">View My Orders</span>
                </a>

                <button class="flex items-center p-4 bg-red-50/30 hover:bg-red-100 rounded-xl transition-all duration-200 group border border-red-100 hover:border-red-300">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center group-hover:bg-red-200 transition-colors">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Help & Support</span>
                </button>
            </div>
        </div>
    </div>
@endsection