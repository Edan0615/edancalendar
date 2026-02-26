<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Edan Calendar') }}</title>

    <!-- Fonts: Luxury Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div id="app" class="relative">
        <!-- Navigation -->
        <nav class="glass-nav px-6 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <a class="flex items-center space-x-3 group" href="{{ url('/') }}">
                    <div class="w-10 h-10 bg-luxury-gray-deep rounded-xl flex items-center justify-center transition-transform group-hover:rotate-12">
                        <span class="text-luxury-gold font-bold text-xl">E</span>
                    </div>
                    <span class="text-luxury-gray-deep font-bold text-xl tracking-tight">{{ config('app.name', 'Edan Calendar') }}</span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-luxury-gray/70 hover:text-luxury-gold transition-colors font-medium">Dashboard</a>
                        <a href="/students" class="text-luxury-gray/70 hover:text-luxury-gold transition-colors font-medium">Students</a>
                        <a href="/study-vision" class="text-luxury-gray/70 hover:text-luxury-gold transition-colors font-medium">Vision</a>
                    @endauth
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-luxury-gray/70 hover:text-luxury-gold transition-colors font-medium">{{ __('Login') }}</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="luxury-button !py-2 !px-5 text-sm font-semibold">Join Now</a>
                        @endif
                    @else
                        <div class="relative group">
                            <button class="flex items-center space-x-3 focus:outline-none">
                                <div class="w-9 h-9 bg-luxury-gold/10 border border-luxury-gold/20 rounded-full flex items-center justify-center overflow-hidden">
                                     <span class="text-luxury-gold font-semibold uppercase">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                                <span class="text-luxury-gray-deep font-medium">{{ Auth::user()->name }}</span>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-48 bg-white/90 backdrop-blur-xl border border-luxury-gold/10 rounded-2xl shadow-luxury-glow opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 z-50 py-2">
                                <a class="block px-4 py-2 text-sm text-luxury-gray/70 hover:text-luxury-gold hover:bg-luxury-gold/5 transition-colors" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-12">
            @yield('content')
        </main>

        <!-- Background Blobs -->
        <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] bg-luxury-gold/5 rounded-full blur-[120px] -z-10 animate-pulse"></div>
        <div class="fixed bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-luxury-gold/3 rounded-full blur-[120px] -z-10 animate-pulse" style="animation-delay: 2s;"></div>
    </div>
</body>
</html>
