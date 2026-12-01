@extends('layouts.admin')

@section('title', 'Reports - PixelForge Admin')

@section('content')
<div class="space-y-1">
    <h1 class="text-3xl font-extrabold tracking-tight text-white">Reports</h1>
    <p class="text-sm text-[#9B9CAF]">Catalog performance and audience insights.</p>
</div>

<!-- 4 Top KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">TOTAL USERS</p>
        <h3 class="text-3xl font-extrabold text-white">24.5K</h3>
        <p class="text-[10px] text-emerald-400">+7.4%</p>
    </div>
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">WISHLIST ADDS</p>
        <h3 class="text-3xl font-extrabold text-white">3.8K</h3>
        <p class="text-[10px] text-emerald-400">+11.2%</p>
    </div>
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">GAME VISITS</p>
        <h3 class="text-3xl font-extrabold text-white">9.2K</h3>
        <p class="text-[10px] text-emerald-400">+5.9%</p>
    </div>
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-2 shadow-xl">
        <p class="text-[10px] uppercase tracking-widest text-[#9B9CAF] font-bold">NEW GAMES</p>
        <h3 class="text-3xl font-extrabold text-white">42</h3>
        <p class="text-[10px] text-[#9B9CAF]">This month</p>
    </div>
</div>

<!-- Middle Section: Growth Chart & Release Status Donut -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Growth Chart -->
    <div class="lg:col-span-2 bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-6 shadow-xl">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white">Audience growth</h3>
                <p class="text-xs text-[#9B9CAF]">Unique users over time</p>
            </div>
            <span class="text-xs bg-[#10111A] border border-[#303244] px-3 py-1.5 rounded-xl text-[#9B9CAF]">Last 30 days ▾</span>
        </div>
        <div class="h-52 flex items-end justify-between gap-3 pt-6 border-b border-[#303244] pb-2">
            @foreach([35, 60, 50, 75, 65, 85, 70, 80] as $val)
            <div class="w-full bg-[#10111A] rounded-t-lg h-full flex items-end">
                <div class="w-full bg-[#9671FF] rounded-t-lg" style="height: {{ $val }}%;"></div>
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

    <!-- Release Status Card -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 flex flex-col justify-between shadow-xl">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white">Release status</h3>
                <p class="text-xs text-[#9B9CAF]">Current catalog split</p>
            </div>
            <span class="text-xs bg-[#10111A] border border-[#303244] px-2.5 py-1 rounded-xl text-[#9B9CAF]">Last 30 days ▾</span>
        </div>

        <div class="flex items-center justify-center my-auto py-6">
            <div class="w-36 h-36 rounded-full border-8 border-[#9671FF] border-t-amber-500 flex flex-col items-center justify-center shadow-inner">
                <span class="text-2xl font-extrabold text-white">68%</span>
                <span class="text-[9px] uppercase tracking-widest text-[#9B9CAF]">Released</span>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section: Games by Category & Newest Additions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Games by Category Progress Bars -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-6 shadow-xl">
        <div>
            <h3 class="text-base font-bold text-white">Games by category</h3>
            <p class="text-xs text-[#9B9CAF]">Top catalog groupings</p>
        </div>

        <div class="space-y-4 pt-2">
            @foreach([['Adventure', '90%', 54], ['Action', '80%', 47], ['RPG', '65%', 40], ['Simulation', '50%', 33]] as $cat)
            <div class="space-y-1.5">
                <div class="flex justify-between text-xs font-semibold text-white">
                    <span>{{ $cat[0] }}</span>
                    <span class="text-[#9B9CAF]">{{ $cat[2] }}</span>
                </div>
                <div class="w-full bg-[#10111A] h-2.5 rounded-full overflow-hidden border border-[#303244]">
                    <div class="bg-[#9671FF] h-full rounded-full" style="width: {{ $cat[1] }};"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Newest Additions Table -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-4 shadow-xl">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-white">Newest additions</h3>
                <p class="text-xs text-[#9B9CAF]">Published in the last 30 days</p>
            </div>
            <span class="text-xs bg-[#10111A] border border-[#303244] px-2.5 py-1 rounded-xl text-[#9B9CAF]">Last 30 days ▾</span>
        </div>

<div class="space-y-3 pt-2">
    @foreach(collect($latestGames ?? [])->take(4) as $game)
    <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#10111A] border border-[#303142]">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-10 rounded-lg bg-[#1D1F2D] overflow-hidden flex-shrink-0">
                @if(!empty($game->cover_image))
                    <img src="{{ asset('storage/' . $game->cover_image) }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div>
                <h4 class="text-xs font-bold text-white">{{ $game->name ?? $game['name'] ?? '' }}</h4>
                <p class="text-[10px] text-[#9B9CAF]">
                    @if(is_object($game) && method_exists($game, 'categories'))
                        {{ $game->categories->pluck('name')->first() ?? 'Indie' }}
                    @else
                        Indie
                    @endif
                </p>
            </div>
        </div>
        <span class="text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider {{ ($game->status ?? ($game['status'] ?? '')) == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
            {{ $game->status ?? ($game['status'] ?? 'released') }}
        </span>
    </div>
    @endforeach
</div>
    </div>
</div>
@endsection