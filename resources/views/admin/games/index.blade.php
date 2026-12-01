@extends('layouts.admin')

@section('title', 'Products - PixelForge Admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div class="space-y-1">
        <h1 class="text-3xl font-extrabold tracking-tight text-white">Products</h1>
        <p class="text-sm text-[#9B9CAF]">Manage every game in the PixelForge catalog.</p>
    </div>
    <a href="{{ route('admin.games.create') }}" class="bg-[#9671FF] hover:bg-[#835ce0] text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-lg shadow-[#9671FF]/20 flex items-center space-x-2">
        <span>Add product</span>
        <span>+</span>
    </a>
</div>

<!-- Search & Table Card -->
<div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-6 shadow-xl">
    <div class="relative">
        <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#9B9CAF]">🔍</span>
        <input type="text" placeholder="Search products..." class="w-full bg-[#10111A] border border-[#303244] rounded-xl pl-11 pr-4 py-3 text-sm text-white placeholder-[#9B9CAF] focus:outline-none focus:border-[#9671FF]">
    </div>

    <!-- Games Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#303244] text-[10px] uppercase tracking-widest text-[#9B9CAF]">
                    <th class="py-3 px-4">GAME</th>
                    <th class="py-3 px-4">CATEGORY</th>
                    <th class="py-3 px-4">STATUS</th>
                    <th class="py-3 px-4">RELEASE DATE</th>
                    <th class="py-3 px-4 text-right">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-[#303244]/50">
                @forelse($games as $game)
                <tr class="hover:bg-[#1D1F2D]/50 transition">
                    <td class="py-4 px-4 flex items-center space-x-3">
                        <div class="w-12 h-10 rounded-lg bg-[#10111A] overflow-hidden flex-shrink-0 border border-[#303244]">
                            @if($game->cover_image)
                                <img src="{{ asset('storage/' . $game->cover_image) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <span class="font-bold text-white">{{ $game->name }}</span>
                    </td>
                    <td class="py-4 px-4 text-[#9B9CAF] text-xs">
                        {{ $game->categories->pluck('name')->implode(', ') ?: 'Indie' }}
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider {{ $game->status == 'released' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                            {{ $game->status }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-[#9B9CAF] text-xs">
                        {{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : '-' }}
                    </td>
                    <td class="py-4 px-4 text-right space-x-2">
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="text-[#9B9CAF] hover:text-white transition text-xs">✏️ Edit</a>
                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 transition text-xs" onclick="return confirm('Hapus game ini?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-[#9B9CAF]">Belum ada produk game.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(method_exists($games, 'links'))
    <div class="pt-4 border-t border-[#303244]">
        {{ $games->links() }}
    </div>
    @endif
</div>
@endsection