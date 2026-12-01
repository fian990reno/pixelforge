@extends('layouts.app')

@section('title', 'PixelForge - Independent Worlds')

@section('content')
<div class="min-h-screen bg-[#10111A] text-[#F8FAFC] space-y-16 pb-20">
    
    <!-- 1. HERO SECTION (Full Banner dengan Teks & Editor's Pick Card) -->
    <section class="relative w-full h-[580px] lg:h-[640px] overflow-hidden flex items-center px-6 lg:px-16">
        <!-- Background Banner Image -->
        <div class="absolute inset-0 z-0">
            @php
                $heroGame = $editorsPick ?? ($featuredGames->first() ?? null);
                $heroImg = $heroGame->cover_image ?? ($heroGame->image ?? null);
            @endphp
            @if($heroImg)
                <img src="{{ asset('storage/' . $heroImg) }}" alt="Hero Background" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-[#1D1F2D]"></div>
            @endif
            <!-- Gradient Overlay agar teks terbaca jelas seperti Figma -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#10111A] via-[#10111A]/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#10111A] via-transparent to-[#10111A]/40"></div>
        </div>

        <!-- Hero Content & Editor Pick Card -->
        <div class="relative z-10 max-w-7xl mx-auto w-full flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 pt-16">
            <!-- Left: Headline & CTA -->
            <div class="max-w-2xl space-y-6">
                <span class="text-xs uppercase tracking-widest text-[#8B5CF6] font-bold">CURATED INDIE WORLDS</span>
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight font-heading leading-tight">
                    Play beyond <br>the expected.
                </h1>
                <p class="text-[#9698A9] text-sm lg:text-base leading-relaxed">
                    Discover expressive games, new voices, and unforgettable worlds selected by people who care about play.
                </p>
                <div class="flex items-center space-x-4 pt-2">
                    <a href="{{ route('catalog') }}" class="bg-[#8B5CF6] hover:bg-[#7c3aed] text-white px-6 py-3.5 rounded-xl font-medium transition shadow-lg shadow-[#8B5CF6]/30 text-sm">
                        Explore games &rarr;
                    </a>
                    <a href="{{ route('upcoming') }}" class="text-white hover:text-[#8B5CF6] px-4 py-3.5 text-sm font-medium transition">
                        View upcoming releases
                    </a>
                </div>
            </div>

            <!-- Right: Editor's Pick Mini Card (Persis di sudut kanan bawah hero Figma) -->
            @if($editorsPick)
            <div class="w-full lg:w-72 bg-[#171824]/90 backdrop-blur-md border border-[#303142] rounded-2xl p-4 space-y-2 shadow-2xl">
                <span class="text-[9px] uppercase tracking-widest text-[#8B5CF6] font-bold">EDITOR'S PICK 01</span>
                <h3 class="text-base font-bold text-white font-heading">
                    <a href="{{ route('game.detail', $editorsPick->slug) }}" class="hover:text-[#8B5CF6] transition">{{ $editorsPick->name }}</a>
                </h3>
                <p class="text-xs text-[#9698A9] line-clamp-2">
                    {{ $editorsPick->description }}
                </p>
            </div>
            @endif
        </div>
    </section>

    <!-- 2. FEATURED GAMES SECTION -->
    <section class="max-w-7xl mx-auto px-6 lg:px-16 space-y-6">
        <div class="flex justify-between items-end">
            <div>
                <span class="text-[10px] uppercase tracking-widest text-[#9698A9] font-bold">HANDPICKED</span>
                <h2 class="text-2xl lg:text-3xl font-bold font-heading text-white mt-1">Featured games</h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-xs text-[#9698A9] hover:text-white transition font-medium">View all &rarr;</a>
        </div>

        <!-- Grid 3 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredGames as $game)
            <div class="bg-[#171824] border border-[#303142] rounded-2xl overflow-hidden group hover:border-[#8B5CF6]/50 transition flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Thumbnail dengan Wishlist Heart Button -->
                    <div class="relative h-56 overflow-hidden bg-[#1D1F2D]">
                        @php
                            $img = $game->cover_image ?? ($game->image ?? null);
                        @endphp
                        @if($img)
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $game->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#9698A9] text-xs">No Image</div>
                        @endif

                        <!-- Status Badge -->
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

                    <!-- Info Card -->
                    <div class="p-5 space-y-1.5">
                        <div class="text-[10px] font-bold text-[#8B5CF6] uppercase tracking-wider">
                            {{ $game->categories->pluck('name')->implode(' • ') ?: 'Indie' }}
                        </div>
                        <h3 class="text-lg font-bold font-heading text-white line-clamp-1">
                            <a href="{{ route('game.detail', $game->slug) }}" class="hover:text-[#8B5CF6] transition">{{ $game->name }}</a>
                        </h3>
                    </div>
                </div>

                <!-- Footer Card -->
                <div class="px-5 pb-5 pt-2 flex justify-between items-center text-xs text-[#9698A9] border-t border-[#303142]/40">
                    <div class="flex items-center space-x-1 text-amber-400">
                        <span>★</span>
                        <span class="font-bold text-white">{{ $game->rating ?? '4.5' }}</span>
                    </div>
                    <div>{{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'Coming Soon' }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- 3. LATEST RELEASES & NEXT MAJOR RELEASE SECTION -->
    <section class="max-w-7xl mx-auto px-6 lg:px-16 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Latest Releases (Span 1 / Kolom Kiri) -->
        <div class="bg-[#171824] border border-[#303142] rounded-3xl p-6 lg:p-8 space-y-6 shadow-xl flex flex-col justify-between">
            <div class="space-y-1">
                <span class="text-[10px] uppercase tracking-widest text-[#8B5CF6] font-bold">NEW THIS WEEK</span>
                <h2 class="text-xl font-bold font-heading text-white">Latest releases</h2>
            </div>

            <!-- List 3 Latest Games -->
            <div class="space-y-4">
                @foreach(($latestReleases ?? [])->take(3) as $latest)
                <a href="{{ route('game.detail', $latest->slug) }}" class="flex items-center justify-between p-2 rounded-xl bg-[#10111A] border border-[#303142] hover:border-[#8B5CF6]/50 transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-14 h-12 rounded-lg bg-[#1D1F2D] overflow-hidden flex-shrink-0">
                            @php
                                $latImg = $latest->cover_image ?? ($latest->image ?? null);
                            @endphp
                            @if($latImg)
                                <img src="{{ asset('storage/' . $latImg) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white group-hover:text-[#8B5CF6] transition line-clamp-1">{{ $latest->name }}</h4>
                            <p class="text-[10px] text-[#9698A9]">{{ $latest->categories->pluck('name')->first() ?? 'Indie' }}</p>
                        </div>
                    </div>
                    <span class="text-[#9698A9] group-hover:text-white transition pr-2">&rarr;</span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Right: Next Major Release / Countdown Card (Span 2 / Kolom Kanan) -->
        <div class="lg:col-span-2 bg-[#171824] border border-[#303142] rounded-3xl p-8 lg:p-10 flex flex-col justify-between shadow-xl relative overflow-hidden">
            @php
                $nextGame = \App\Models\Game::where('status', 'upcoming')->orderBy('release_date', 'asc')->first();
                $targetDate = $nextGame && $nextGame->release_date ? \Carbon\Carbon::parse($nextGame->release_date) : now()->addDays(24);
                $days = max(0, now()->diffInDays($targetDate, false));
                $hours = max(0, now()->copy()->addDays($days)->diffInHours($targetDate, false) % 24);
                $mins = max(0, now()->copy()->addDays($days)->addHours($hours)->diffInMinutes($targetDate, false) % 60);
            @endphp

            <div class="space-y-4">
                <span class="text-[10px] uppercase tracking-widest text-[#F47B68] font-bold">NEXT MAJOR RELEASE</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold font-heading text-white">
                    {{ $nextGame->name ?? 'Iron Pilgrim' }}
                </h2>
                <p class="text-[#9698A9] text-sm max-w-lg leading-relaxed">
                    {{ $nextGame->description ?? 'Walk the red frontier. Rebuild what remains.' }}
                </p>
            </div>

            <!-- Countdown Timer & Button -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pt-8 mt-6 border-t border-[#303142]">
                <!-- Timer Blocks -->
                <div class="flex items-center space-x-6">
                    <div>
                        <span class="text-3xl font-extrabold font-heading text-white">{{ str_pad($days, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] uppercase tracking-wider text-[#9698A9] block mt-0.5">DAYS</span>
                    </div>
                    <span class="text-2xl text-[#9698A9] font-bold">:</span>
                    <div>
                        <span class="text-3xl font-extrabold font-heading text-white">{{ str_pad($hours, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] uppercase tracking-wider text-[#9698A9] block mt-0.5">HOURS</span>
                    </div>
                    <span class="text-2xl text-[#9698A9] font-bold">:</span>
                    <div>
                        <span class="text-3xl font-extrabold font-heading text-white">{{ str_pad($mins, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] uppercase tracking-wider text-[#9698A9] block mt-0.5">MINS</span>
                    </div>
                </div>

                <!-- See Release Calendar Button -->
                <a href="{{ route('upcoming') }}" class="bg-[#10111A] hover:bg-[#252736] border border-[#303142] text-white px-6 py-3 rounded-xl font-medium transition text-sm shadow-md">
                    See release calendar
                </a>
            </div>
        </div>

    </section>
</div>
@endsection