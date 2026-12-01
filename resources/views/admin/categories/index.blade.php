@extends('layouts.admin')

@section('title', 'Categories - PixelForge Admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div class="space-y-1">
        <h1 class="text-3xl font-extrabold tracking-tight text-white">Categories</h1>
        <p class="text-sm text-[#9B9CAF]">Organize the catalog into clear, discoverable collections.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left: Categories Table -->
    <div class="lg:col-span-2 bg-[#171824] border border-[#303244] rounded-2xl p-6 shadow-xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#303244] text-[10px] uppercase tracking-widest text-[#9B9CAF]">
                    <th class="py-3 px-4">NAME</th>
                    <th class="py-3 px-4">SLUG</th>
                    <th class="py-3 px-4">GAMES</th>
                    <th class="py-3 px-4 text-right">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-[#303244]/50">
                @forelse($categories as $category)
                <tr class="hover:bg-[#1D1F2D]/50 transition">
                    <td class="py-4 px-4 font-bold text-white">{{ $category->name }}</td>
                    <td class="py-4 px-4 text-[#9B9CAF] text-xs">/{{ $category->slug }}</td>
                    <td class="py-4 px-4 text-white text-xs font-semibold">{{ $category->games_count ?? 0 }}</td>
                    <td class="py-4 px-4 text-right space-x-2">
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs" onclick="return confirm('Hapus kategori ini?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-[#9B9CAF]">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Right: Add Category Form -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-6 shadow-xl h-fit">
        <div>
            <h3 class="text-sm font-bold text-white">Add category</h3>
            <p class="text-xs text-[#9B9CAF]">Create a new catalog grouping.</p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-[#9B9CAF]">Category name</label>
                <input type="text" name="name" placeholder="e.g. Strategy" required class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#9671FF]">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-[#9B9CAF]">Slug</label>
                <input type="text" name="slug" placeholder="strategy" class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#9671FF]">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-[#9B9CAF]">Description</label>
                <textarea name="description" rows="3" placeholder="Optional short description..." class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#9671FF]"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#9671FF] hover:bg-[#835ce0] text-white py-3 rounded-xl text-xs font-bold transition shadow-lg shadow-[#9671FF]/20">Save category</button>
        </form>
    </div>
</div>
@endsection