@extends('layouts.app')

@section('title', $game->name . ' - PixelForge')

@section('content')
<div class="min-h-screen bg-[#10111A] text-[#F8FAFC] py-10 px-6 lg:px-16">
    <div class="max-w-6xl mx-auto space-y-8">
        
        <!-- Back Link -->
        <div>
            <a href="{{ route('catalog') }}" class="text-xs text-[#9698A9] hover:text-[#F8FAFC] transition">&larr; Back to games</a>
        </div>

        <!-- Main Card Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 bg-[#1C1D2A] border border-[#303142] rounded-3xl p-6 lg:p-8 shadow-2xl">
            <!-- Cover Image -->
            <div class="h-[380px] lg:h-full min-h-[400px] bg-[#11121B] rounded-2xl overflow-hidden border border-[#303142]">
                @php
                    $coverImg = $game->cover_image ?? ($game->image ?? null);
                @endphp
                @if($coverImg)
                    <img src="{{ asset('storage/' . $coverImg) }}" alt="{{ $game->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-[#9698A9] text-xs">No Image Available</div>
                @endif
            </div>

            <!-- Detail Information -->
            <div class="flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="text-xs uppercase tracking-widest text-[#8B5CF6] font-bold">
                        PIXELFORGE SELECT / {{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('Y') : '2026' }}
                    </div>

                    <h1 class="text-3xl lg:text-4xl font-extrabold font-heading text-white">{{ $game->name }}</h1>

                    <!-- Kategori Multiple Badges -->
                    <div class="flex flex-wrap gap-2 pt-1">
                        @forelse($game->categories as $cat)
                            <span class="text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider bg-[#171824] text-[#9B9CAF] border border-[#303142]">
                                {{ $cat->name }}
                            </span>
                        @empty
                            <span class="text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider bg-[#171824] text-[#9B9CAF] border border-[#303142]">
                                Indie
                            </span>
                        @endforelse

                        <span class="text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider {{ ($game->status ?? 'released') == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                            {{ $game->status ?? 'released' }}
                        </span>
                    </div>

                    <p class="text-[#9698A9] text-sm leading-relaxed pt-2">{{ $game->description }}</p>

                    <!-- Meta Data: Release Date & Developer -->
                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-[#303142] text-xs">
                        <div>
                            <span class="text-[#9698A9] block uppercase tracking-wider font-bold mb-1">RELEASE DATE</span>
                            <span class="text-white font-semibold">{{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'Soon' }}</span>
                        </div>
                        <div>
                            <span class="text-[#9698A9] block uppercase tracking-wider font-bold mb-1">DEVELOPER</span>
                            <span class="text-white font-semibold">Northstar Assembly</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons: Wishlist & External URL -->
                <div class="flex flex-col sm:flex-row items-stretch gap-3 pt-6 border-t border-[#303142]">
                    <!-- Wishlist Toggle -->
                    <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-[#8B5CF6] hover:bg-[#7c3aed] text-white px-5 py-3 rounded-xl font-medium transition shadow-lg shadow-[#8B5CF6]/20 text-sm flex items-center justify-center space-x-2">
                            <span>❤️</span>
                            <span>Saved to wishlist</span>
                        </button>
                    </form>

                    <!-- Visit External Game URL (Itch.io / Link) -->
                    @if(!empty($game->external_url))
                        <a href="{{ $game->external_url }}" target="_blank" rel="noopener noreferrer" class="flex-1 bg-[#171824] hover:bg-[#252736] border border-[#303142] text-white px-5 py-3 rounded-xl font-medium transition text-sm flex items-center justify-center space-x-2 text-center">
                            <span>Visit game</span>
                            <svg class="w-4 h-4 text-[#8B5CF6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    @else
                        <div class="flex-1 bg-[#171824]/50 border border-[#303142] text-[#9698A9] px-5 py-3 rounded-xl font-medium text-sm flex items-center justify-center cursor-not-allowed">
                            No Link Available
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- About The Game Section -->
        <div class="bg-[#1C1D2A] border border-[#303142] rounded-3xl p-8 lg:p-12 space-y-4">
            <span class="text-[10px] uppercase tracking-widest text-[#8B5CF6] font-bold">ABOUT THE GAME</span>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <h2 class="text-3xl lg:text-4xl font-extrabold font-heading text-white leading-snug">
                    A journey about what we leave behind.
                </h2>
                <p class="text-[#9698A9] text-sm leading-relaxed">
                    {{ $game->name }} is a contemplative exploration adventure with environmental puzzles, rich sound design, and a world that responds to the path you choose.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection