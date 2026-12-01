@extends('layouts.app')

@section('title', 'Game Catalog - PixelForge')

@section('content')
<div class="min-h-screen bg-[#10111A] text-[#F8FAFC] py-12 px-6 lg:px-16">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header Section -->
        <div class="space-y-2">
            <span class="text-xs uppercase tracking-widest text-[#8B5CF6] font-bold">THE ARCHIVE</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight font-heading">Find your next world.</h1>
            <p class="text-[#9698A9] text-sm">From quiet experiments to sprawling adventures, every game is worth your time.</p>
        </div>

        <!-- Search & Filter Bar -->
        <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4 pt-2">
            <!-- Search Input -->
            <form action="{{ route('catalog') }}" method="GET" class="relative w-full lg:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#9698A9]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title..." class="w-full bg-[#171824] border border-[#303244] rounded-xl pl-11 pr-4 py-3 text-sm text-white placeholder-[#9698A9] focus:outline-none focus:border-[#8B5CF6]">
            </form>

            <!-- Category Pills Filter -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 lg:pb-0">
                <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ !request('category') ? 'bg-white text-[#10111A]' : 'bg-[#171824] text-[#9698A9] border border-[#303244] hover:text-white' }}">
                    All
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('catalog', ['category' => $cat->id]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ request('category') == $cat->id ? 'bg-white text-[#10111A]' : 'bg-[#171824] text-[#9698A9] border border-[#303244] hover:text-white' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Counter & Metadata -->
        <div class="flex justify-between items-center text-xs text-[#9698A9] border-b border-[#303244] pb-4">
            <span class="font-bold text-white">{{ $games->total() ?? count($games) }} games</span>
            <span>Curated collection &bull; Updated weekly</span>
        </div>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($games as $game)
            <div class="bg-[#171824] border border-[#303244] rounded-2xl overflow-hidden group hover:border-[#8B5CF6]/50 transition flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Thumbnail dengan Tombol Wishlist Hati -->
                    <div class="relative h-60 overflow-hidden bg-[#1D1F2D]">
                        @php
                            $img = $game->cover_image ?? ($game->image ?? null);
                        @endphp
                        @if($img)
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $game->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#9698A9] text-xs">No Image</div>
                        @endif

                        <!-- Status Badge (Released / Upcoming) -->
                        <span class="absolute bottom-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider {{ ($game->status ?? 'released') == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                            {{ $game->status ?? 'released' }}
                        </span>

                        <!-- Wishlist Heart Button -->
                        <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            <button type="submit" class="w-8 h-8 rounded-full bg-[#10111A]/80 backdrop-blur border border-[#303142] flex items-center justify-center text-rose-500 hover:scale-110 transition shadow-lg">
                                ❤️
                            </button>
                        </form>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 space-y-2">
                        <div class="text-[10px] font-bold text-[#8B5CF6] uppercase tracking-wider">
                            {{ $game->categories->pluck('name')->implode(' • ') ?: 'Indie' }}
                        </div>
                        <h3 class="text-lg font-bold font-heading text-white line-clamp-1">
                            <a href="{{ route('game.detail', $game->slug) }}" class="hover:text-[#8B5CF6] transition">{{ $game->name }}</a>
                        </h3>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="px-5 pb-5 pt-2 flex justify-between items-center text-xs text-[#9698A9] border-t border-[#303142]/40">
                    <div class="flex items-center space-x-1 text-amber-400">
                        <span>★</span>
                        <span class="font-bold text-white">{{ $game->rating ?? '4.5' }}</span>
                    </div>
                    <div>{{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'Coming Soon' }}</div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 text-[#9698A9]">
                Tidak ada game yang ditemukan dalam katalog.
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($games, 'links'))
        <div class="mt-8">
            {{ $games->links() }}
        </div>
        @endif

    </div>
</div>
@endsection