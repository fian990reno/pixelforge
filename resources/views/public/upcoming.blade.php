@extends('layouts.app')

@section('title', 'Release Calendar - PixelForge')

@section('content')
<div class="min-h-screen bg-[#10111A] text-[#F8FAFC] py-12 px-6 lg:px-16 space-y-12">
    <!-- Header -->
    <div class="max-w-7xl mx-auto space-y-2">
        <span class="text-xs uppercase tracking-widest text-[#F47B68] font-bold">RELEASE CALENDAR</span>
        <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight font-heading">Worth the wait.</h1>
        <p class="text-[#9698A9] text-sm">Keep an eye on the independent games shaping the months ahead.</p>
    </div>

    <!-- Upcoming List Container -->
    <div class="max-w-7xl mx-auto space-y-6">
        @forelse($upcomingGames as $game)
        <div class="bg-[#171824] border border-[#303142] rounded-2xl p-6 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 shadow-xl">
            <!-- Left: Thumbnail & Info -->
            <div class="flex items-center space-x-6 w-full lg:w-auto">
                <div class="w-36 h-24 rounded-xl bg-[#1D1F2D] overflow-hidden flex-shrink-0 border border-[#303142]">
                    @php
                        $upImg = $game->cover_image ?? ($game->image ?? null);
                    @endphp
                    @if($upImg)
                        <img src="{{ asset('storage/' . $upImg) }}" alt="{{ $game->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-[#9698A9] text-xs">No Image</div>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30">Upcoming</span>
                    <h3 class="text-xl font-bold font-heading">
                        <a href="{{ route('game.detail', $game->slug) }}" class="hover:text-[#8B5CF6] transition text-white">{{ $game->name }}</a>
                    </h3>
                    <p class="text-xs text-[#9698A9]">
                        {{ $game->categories->pluck('name')->implode(' • ') ?: 'Indie' }} &bull; Releasing {{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'Soon' }}
                    </p>
                </div>
            </div>

            <!-- Right: Countdown Timer & Wishlist Button -->
            <div class="flex items-center justify-between lg:justify-end gap-8 w-full lg:w-auto pt-4 lg:pt-0 border-t lg:border-t-0 border-[#303142]">
                <!-- Countdown Timer dengan Floor Pembulatan Angka -->
                <div class="flex items-center space-x-3 text-center">
                    @php
                        $releaseDate = $game->release_date ? \Carbon\Carbon::parse($game->release_date) : now()->addDays(30);
                        $days = max(0, (int) floor(now()->diffInDays($releaseDate, false)));
                        $hours = max(0, (int) floor(now()->copy()->addDays($days)->diffInHours($releaseDate, false) % 24));
                        $mins = max(0, (int) floor(now()->copy()->addDays($days)->addHours($hours)->diffInMinutes($releaseDate, false) % 60));
                        $secs = max(0, (int) floor(now()->copy()->addDays($days)->addHours($hours)->addMinutes($mins)->diffInSeconds($releaseDate, false) % 60));
                    @endphp
                    <div>
                        <span class="text-xl font-bold font-heading block text-white">{{ str_pad($days, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[9px] uppercase tracking-wider text-[#9698A9]">DAYS</span>
                    </div>
                    <span class="text-lg text-[#9698A9] font-bold">:</span>
                    <div>
                        <span class="text-xl font-bold font-heading block text-white">{{ str_pad($hours, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[9px] uppercase tracking-wider text-[#9698A9]">HOURS</span>
                    </div>
                    <span class="text-lg text-[#9698A9] font-bold">:</span>
                    <div>
                        <span class="text-xl font-bold font-heading block text-white">{{ str_pad($mins, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[9px] uppercase tracking-wider text-[#9698A9]">MINS</span>
                    </div>
                    <span class="text-lg text-[#9698A9] font-bold">:</span>
                    <div>
                        <span class="text-xl font-bold font-heading block text-white">{{ str_pad($secs, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[9px] uppercase tracking-wider text-[#9698A9]">SECS</span>
                    </div>
                </div>

                <!-- Action Button -->
                <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-[#10111A] hover:bg-[#252736] border border-[#303142] text-white px-5 py-2.5 rounded-xl text-xs font-medium transition flex items-center space-x-2">
                        <span>❤️</span>
                        <span>Wishlist</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-16 text-[#9698A9]">
            Belum ada game mendatang yang dijadwalkan.
        </div>
        @endforelse
    </div>
</div>
@endsection