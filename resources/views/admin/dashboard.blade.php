@extends('layouts.admin')

@section('title', 'Dashboard - PixelForge Admin')

@section('content')
<div class="space-y-2">
    <h1 class="text-3xl font-extrabold tracking-tight text-white">Dashboard</h1>
    <p class="text-sm text-[#9B9CAF]">A clear view of what is happening across PixelForge.</p>
</div>

<!-- Stats 4 Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">TOTAL GAMES</p>
        <h3 class="text-3xl font-extrabold text-white">{{ $totalGames ?? 248 }}</h3>
        <p class="text-[10px] text-emerald-400">+12 this month</p>
    </div>
    <div class="bg-[#171824] border border-[#303142] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">CATEGORIES</p>
        <h3 class="text-3xl font-extrabold text-white">{{ $totalCategories ?? 16 }}</h3>
        <p class="text-[10px] text-emerald-400">+2 this month</p>
    </div>
    <div class="bg-[#171824] border border-[#303142] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">ACTIVE USERS</p>
        <h3 class="text-3xl font-extrabold text-white">18.4K</h3>
        <p class="text-[10px] text-emerald-400">+8.2% growth</p>
    </div>
    <div class="bg-[#171824] border border-[#303142] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">UPCOMING</p>
        <h3 class="text-3xl font-extrabold text-white">{{ $upcomingGames ?? 34 }}</h3>
        <p class="text-[10px] text-[#9B9CAF]">Next 90 days</p>
    </div>
</div>

<!-- Middle Section: Chart & Latest Games -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Discovery Activity Chart Card -->
    <div class="lg:col-span-2 bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-6 shadow-xl">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white">Discovery activity</h3>
                <p class="text-xs text-[#9B9CAF]">Games viewed over the last 8 months</p>
            </div>
            <span class="text-xs bg-[#10111A] border border-[#303244] px-3 py-1.5 rounded-xl text-[#9B9CAF]">Last 30 days ▾</span>
        </div>
        <!-- Bar Chart Mockup (Sesuai Figma) -->
        <div class="h-56 flex items-end justify-between gap-3 pt-6 border-b border-[#303244] pb-2">
            @foreach([40, 75, 55, 85, 70, 95, 80, 90] as $val)
            <div class="w-full bg-[#10111A] rounded-t-lg h-full flex items-end">
                <div class="w-full bg-[#9671FF] rounded-t-lg transition-all duration-500 hover:opacity-80" style="height: {{ $val }}%;"></div>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between text-[10px] text-[#9B9CAF] uppercase tracking-wider">
            <span>May</span>
            <span>Jun</span>
            <span>Jul</span>
            <span>Aug</span>
        </div>
    </div>

    <!-- Latest Games List Card -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-4 shadow-xl">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white">Latest games</h3>
                <p class="text-xs text-[#9B9CAF]">Recently added to the catalog</p>
            </div>
            <span class="text-xs bg-[#10111A] border border-[#303244] px-2.5 py-1 rounded-xl text-[#9B9CAF]">Last 30 days ▾</span>
        </div>

        <div class="space-y-3 pt-2">
            @foreach(($latestGames ?? [])->take(4) as $game)
            <div class="flex items-center justify-between p-2 rounded-xl bg-[#10111A] border border-[#303142]">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-10 rounded-lg bg-[#1D1F2D] overflow-hidden flex-shrink-0">
                        @if($game->cover_image)
                            <img src="{{ asset('storage/' . $game->cover_image) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white line-clamp-1">{{ $game->name }}</h4>
                        <p class="text-[10px] text-[#9B9CAF]">{{ $game->categories->pluck('name')->first() ?? 'Indie' }}</p>
                    </div>
                </div>
                <span class="text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider {{ $game->status == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                    {{ $game->status }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection