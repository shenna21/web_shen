<!-- resources/views/layouts/user-sidebar.blade.php -->
@if(request()->routeIs(['user.dashboard', 'user.products.*', 'user.orders.*', 'user.profile.*']))
<div class="relative">
    
    <!-- Burger Menu Button -->
    <button 
        @click="sidebarOpen = !sidebarOpen"
        class="fixed top-4 left-4 z-50 p-2.5 rounded-xl bg-gradient-to-r from-rose-800 to-gray-900 text-white shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl"
        x-show="!sidebarOpen"
        x-cloak>
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <!-- Overlay -->
    <div 
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 transition-all duration-300">
    </div>

    <!-- Sidebar -->
    <aside 
        class="fixed inset-y-0 left-0 w-72 bg-gradient-to-b from-gray-900 to-rose-900 border-r border-rose-800/30 shadow-2xl z-50
               transform transition-all duration-300 ease-in-out"
        :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">

        <!-- Header -->
        <div class="flex items-center justify-between h-20 px-6 border-b border-rose-800/30 bg-gradient-to-r from-gray-900 to-rose-900">
            <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 group" @click="sidebarOpen = false">
                <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-gray-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <span class="text-white font-bold text-xl">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div>
                   
                    </span>
                    <p class="text-m text-rose-300/80 mt-0.5">Customer Dashboard</p>
                </div>
            </a>
            
            <!-- Close Button -->
            <button 
                @click="sidebarOpen = false"
                class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white transition-all duration-200 hover:scale-105">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 px-4 overflow-y-auto custom-scrollbar" style="height: calc(100% - 14rem);">
            
            <div class="px-3 mb-3">
                <p class="text-xs font-semibold text-rose-300/60 uppercase tracking-wider">Main Menu</p>
            </div>

            <!-- Dashboard Only -->
            <a href="{{ route('user.dashboard') }}" 
               @click="sidebarOpen = false"
               class="flex items-center px-4 py-3 mb-1 text-sm font-medium rounded-xl transition-all duration-200 group
               {{ request()->routeIs('user.dashboard') 
                   ? 'bg-gradient-to-r from-rose-600 to-rose-700 text-white shadow-md' 
                   : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
                @if(request()->routeIs('user.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <!-- Products -->
            <a href="{{ route('user.products.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center px-4 py-3 mb-1 text-sm font-medium rounded-xl transition-all duration-200 group
               {{ request()->routeIs('user.products.*')
                   ? 'bg-gradient-to-r from-rose-600 to-rose-700 text-white shadow-md'
                   : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Browse Products
                @if(request()->routeIs('user.products.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <!-- Orders -->
            <a href="{{ route('user.orders.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center px-4 py-3 mb-1 text-sm font-medium rounded-xl transition-all duration-200 group
               {{ request()->routeIs('user.orders.*')
                   ? 'bg-gradient-to-r from-rose-600 to-rose-700 text-white shadow-md'
                   : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                My Orders
                @if(request()->routeIs('user.orders.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <!-- Profile -->
            <a href="{{ route('user.profile.edit') }}"
               @click="sidebarOpen = false"
               class="flex items-center px-4 py-3 mb-1 text-sm font-medium rounded-xl transition-all duration-200 group
               {{ request()->routeIs('user.profile.*')
                   ? 'bg-gradient-to-r from-rose-600 to-rose-700 text-white shadow-md'
                   : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profile
                @if(request()->routeIs('user.profile.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

        </nav>

        <!-- User Footer (Avatar remains) -->
        <div class="absolute bottom-0 left-0 right-0 p-5 border-t border-rose-800/30 bg-gradient-to-r from-gray-900 to-rose-900">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-gray-600 flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-rose-300/80 truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="ml-3">
                    @csrf
                    <button type="submit" 
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 hover:bg-red-500/20 text-rose-300 hover:text-red-400 transition-all duration-200 group">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
@endif

<style>
    [x-cloak] {
        display: none !important;
    }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(225, 29, 72, 0.5);
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(225, 29, 72, 0.8);
    }
    
    /* Desktop styles */
    @media (min-width: 1024px) {
        .lg\:translate-x-0 {
            transform: translateX(0) !important;
        }
    }
    
    /* Mobile styles */
    @media (max-width: 1023px) {
        .transform {
            transition: transform 0.3s ease-in-out;
        }
    }
</style>