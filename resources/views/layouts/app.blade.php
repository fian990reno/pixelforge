<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PixelForge') }} — Premium Indie Games</title>

    <!-- Google Fonts: Space Grotesk & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #10111A;
            color: #F8FAFC;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Space Grotesk', sans-serif;
        }
    </style>
</head>
<body class="bg-[#10111A] text-[#F8FAFC] antialiased min-h-screen flex flex-col selection:bg-[#9671FF] selection:text-white">

    <!-- Navigation Bar -->
    <header class="sticky top-0 z-50 bg-[#10111A]/80 backdrop-blur-md border-b border-[#303244]">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight font-heading flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#9671FF]"></span>
                    <span>PixelForge</span>
                </a>
                <nav class="hidden md:flex items-center space-x-6 text-sm font-medium text-[#9B9CAF]">
                    <a href="{{ route('home') }}" class="hover:text-[#F8FAFC] transition {{ request()->routeIs('home') ? 'text-[#F8FAFC]' : '' }}">Discover</a>
                    <!-- Navbar Menu Lainnya ... -->
<a href="{{ route('catalog') }}" class="text-[#9B9CAF] hover:text-white transition">Games</a>
<a href="{{ route('upcoming') }}" class="text-[#9B9CAF] hover:text-white transition">Upcoming</a>
<a href="{{ route('wishlist.index') }}" class="text-[#9B9CAF] hover:text-white transition">Wishlist</a>

<!-- Navbar Khusus Admin (Hanya tampil jika user sudah login dan berstatus admin) -->
@auth
    @if(Auth::user()->is_admin ?? false)
        <a href="{{ route('admin.dashboard') }}" class="bg-[#9671FF]/20 border border-[#9671FF]/40 text-[#9671FF] hover:bg-[#9671FF] hover:text-white px-3 py-1.5 rounded-xl text-xs font-bold transition">
            ⚡ Admin Dashboard
        </a>
    @endif
@endauth

                </nav>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-xs bg-[#26283A] hover:bg-[#303244] text-[#F8FAFC] px-3 py-2 rounded-lg border border-[#303244] transition">Admin Dashboard</a>
                    @endif
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-sm font-medium focus:outline-none">
                            <span class="w-8 h-8 rounded-full bg-[#9671FF]/20 border border-[#9671FF]/40 flex items-center justify-center text-[#9671FF] font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-[#171824] border border-[#303244] rounded-xl shadow-xl py-2 hidden group-hover:block">
                            <a href="#" class="block px-4 py-2 text-sm text-[#9B9CAF] hover:text-white hover:bg-[#26283A]">Profile Settings</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-[#F47B68] hover:bg-[#26283A]">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-[#9B9CAF] hover:text-white transition">Sign in</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium bg-[#9671FF] hover:bg-[#835ce0] text-white px-4 py-2 rounded-xl transition shadow-lg shadow-[#9671FF]/20">Get Started</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#171824] border-t border-[#303244] py-12 px-6 lg:px-16 mt-20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6 text-sm text-[#9B9CAF]">
            <p>&copy; {{ date('Y') }} PixelForge. Curated Indie Worlds.</p>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-white transition">Privacy Policy</a>
                <a href="#" class="hover:text-white transition">Terms of Service</a>
                <a href="#" class="hover:text-white transition">Contact</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>