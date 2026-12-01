@extends('layouts.app')

@section('title', 'My Wishlist - PixelForge')

@section('content')
<section class="max-w-7xl mx-auto px-6 pt-10 pb-16">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-[#303244] pb-6">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#9671FF] font-bold">Personal Library</span>
            <h1 class="text-4xl md:text-5xl font-bold font-heading mt-2 text-[#F8FAFC]">Your Wishlist.</h1>
            <p class="text-[#9B9CAF] mt-1">Games you are following and waiting to play.</p>
        </div>
        <div>
            <a href="{{ route('catalog') }}" class="inline-flex items-center space-x-2 text-sm font-medium text-[#9671FF] hover:text-[#835ce0] transition">
                <span>Browse more games</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>

    <!-- Grid Wishlist -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($wishlists ?? [] as $item)
            @php $game = $item->game; @endphp
            @if($game)
            <div class="bg-[#171824] border border-[#303244] rounded-2xl overflow-hidden group hover:border-[#9671FF]/50 transition flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Thumbnail / Cover Image Container -->
                    <div class="h-52 bg-[#1D1F2D] relative overflow-hidden">
                        @if(!empty($game->cover_image))
                            <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->name ?? $game->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @elseif(!empty($game->image))
                            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name ?? $game->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#9B9CAF] text-sm">No Image Available</div>
                        @endif

                        <!-- Status Badge -->
                        <span class="absolute bottom-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider {{ ($game->status ?? 'released') == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                            {{ $game->status ?? 'Released' }}
                        </span>

                        <!-- Wishlist Toggle Button (Remove) -->
                        <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            <button type="submit" class="w-9 h-9 rounded-full bg-[#171824]/80 backdrop-blur border border-[#303244] flex items-center justify-center text-rose-500 hover:bg-rose-500 hover:text-white transition shadow-lg" title="Remove from wishlist">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Game Information -->
                    <div class="p-5 space-y-2">
                        <span class="text-xs text-[#9671FF] uppercase font-bold tracking-wider">{{ optional($game->category)->name ?? 'Indie' }}</span>
                        <h3 class="text-lg font-bold font-heading text-[#F8FAFC] line-clamp-1">
                            <a href="{{ route('game.detail', $game->slug) }}" class="hover:text-[#9671FF] transition">{{ $game->name ?? $game->title }}</a>
                        </h3>
                    </div>
                </div>

                <!-- Footer Card Meta -->
                <div class="p-5 pt-3 flex items-center justify-between text-xs text-[#9B9CAF] border-t border-[#303244]/50">
                    <div class="flex items-center space-x-1 text-amber-400">
                        <span>★</span>
                        <span class="font-bold text-white">{{ $game->rating ?? '4.8' }}</span>
                    </div>
                    <div>{{ !empty($game->release_date) ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'Coming Soon' }}</div>
                </div>
            </div>
            @endif
        @empty
            <div class="col-span-full py-20 text-center space-y-4 bg-[#171824] rounded-2xl border border-[#303244]">
                <div class="text-5xl">🎮</div>
                <h3 class="text-xl font-bold font-heading text-white">Your wishlist is currently empty</h3>
                <p class="text-[#9B9CAF] max-w-sm mx-auto text-sm">Explore our catalog and click the heart icon to keep track of games you want to play.</p>
                <div class="pt-2">
                    <a href="{{ route('catalog') }}" class="inline-block bg-[#9671FF] hover:bg-[#835ce0] text-white px-6 py-3 rounded-xl font-medium transition shadow-lg shadow-[#9671FF]/20 text-sm">
                        Explore Catalog
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection