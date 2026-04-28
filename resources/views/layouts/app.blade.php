<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>

<body class="font-sans antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-100">

        <!-- Dynamic Sidebar -->
        @auth
            @if(auth()->user()->role === 'admin')
                @include('layouts.admin-sidebar')
            @elseif(auth()->user()->role === 'user')
                @include('layouts.user-sidebar')
            @else
                @include('layouts.default-sidebar')
            @endif
        @endauth

        <!-- Main Content -->
        <div class="flex-1 min-h-screen transition-all duration-300 flex flex-col" :class="{'lg:ml-72': sidebarOpen, 'lg:ml-0': !sidebarOpen}">

            <!-- Mobile Header -->
            <header class="bg-white shadow-sm lg:hidden">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        @hasSection('header')
                            @yield('header')
                        @else
                            {{ $header ?? 'Dashboard' }}
                        @endif
                    </h2>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1">
                <div class="py-6 lg:py-10">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                        <!-- Desktop Header -->
                        @if(isset($header) || View::hasSection('header'))
                            <div class="hidden lg:block mb-6">
                                <h1 class="text-2xl font-semibold text-gray-900">
                                    @if(isset($header))
                                        {{ $header }}
                                    @else
                                        @yield('header')
                                    @endif
                                </h1>
                            </div>
                        @endif

                        <!-- Content: Supports both slot and yield -->
                        {{ $slot ?? '' }}
                        @yield('content')

                    </div>
                </div>
            </main>

        </div>
    </div>
    
    @stack('scripts')
</body>
</html>