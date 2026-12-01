<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Console - PixelForge')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #10111A; color: #F8FAFC; }
    </style>
</head>
<body class="min-h-screen flex bg-[#10111A] text-[#F8FAFC]">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#10111A] border-r border-[#303244] flex flex-col justify-between p-6">
        <div class="space-y-8">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-[#9671FF] flex items-center justify-center shadow-lg shadow-[#9671FF]/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8 4-8-4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                </div>
                <span class="text-lg font-bold tracking-tight text-white">PixelForge</span>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#9671FF] text-white shadow-lg shadow-[#9671FF]/20' : 'text-[#9B9CAF] hover:bg-[#171824] hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Overview</span>
                </a>
                <a href="{{ route('admin.games.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.games*') ? 'bg-[#9671FF] text-white shadow-lg shadow-[#9671FF]/20' : 'text-[#9B9CAF] hover:bg-[#171824] hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.categories*') ? 'bg-[#9671FF] text-white shadow-lg shadow-[#9671FF]/20' : 'text-[#9B9CAF] hover:bg-[#171824] hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.reports') ? 'bg-[#9671FF] text-white shadow-lg shadow-[#9671FF]/20' : 'text-[#9B9CAF] hover:bg-[#171824] hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Reports</span>
                </a>
            </nav>
        </div>

        <!-- User Profile Footer -->
        <div class="pt-6 border-t border-[#303244] flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-[#1D1F2D] border border-[#303244] flex items-center justify-center font-bold text-sm text-white">
                    {{ substr(Auth::user()->name ?? 'AR', 0, 2) }}
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">{{ Auth::user()->name ?? 'Alex Rowan' }}</h4>
                    <p class="text-[10px] text-[#9B9CAF]">Administrator</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-[#9B9CAF] hover:text-rose-400 text-xs transition" title="Logout">🚪</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen bg-[#10111A]">
        <!-- Top Bar -->
        <header class="h-20 border-b border-[#303244] px-10 flex items-center justify-between bg-[#10111A]">
            <div>
                <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF]">ADMIN CONSOLE</p>
                <h2 class="text-sm font-bold text-white">PixelForge Studio</h2>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="text-xs text-[#9B9CAF] hover:text-white transition">Back to site</a>
                <span class="text-xs text-[#9B9CAF]">|</span>
                <span class="text-xs font-semibold text-white">Account</span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-10 space-y-8">
            @yield('content')
        </main>
    </div>

</body>
</html>