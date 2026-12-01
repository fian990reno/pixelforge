@extends('layouts.admin')

@section('title', 'Edit Product - PixelForge Admin')

@section('content')
<div class="space-y-1">
    <h1 class="text-3xl font-extrabold tracking-tight text-white">Edit product</h1>
    <p class="text-sm text-[#9B9CAF]">Update game details and release information.</p>
</div>

<form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-12">
    @csrf
    @method('PUT')

    <!-- Left Column: Current Artwork -->
    <div class="bg-[#171824] border border-[#303244] rounded-2xl p-6 space-y-4 shadow-xl">
        <div>
            <h3 class="text-sm font-bold text-white">Game artwork</h3>
            <p class="text-xs text-[#9B9CAF]">Upload a landscape image at least 1600 × 900 px.</p>
        </div>

        <div class="border border-[#303244] rounded-2xl overflow-hidden bg-[#10111A] relative group">
            @if($game->cover_image)
                <img src="{{ asset('storage/' . $game->cover_image) }}" class="w-full h-64 object-cover">
            @else
                <div class="h-64 flex items-center justify-center text-xs text-[#9B9CAF]">No Image</div>
            @endif
            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                <span class="text-xs font-bold text-white bg-[#9671FF] px-4 py-2 rounded-xl">Change Artwork</span>
            </div>
            <input type="file" name="cover_image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
        </div>
        <p class="text-[10px] text-[#9B9CAF] text-center">PNG, JPG or WEBP &bull; Max 8 MB</p>
    </div>

    <!-- Right Column: Game Information -->
    <div class="lg:col-span-2 bg-[#171824] border border-[#303244] rounded-2xl p-8 space-y-6 shadow-xl">
        <h3 class="text-sm font-bold text-white border-b border-[#303244] pb-4">Game information</h3>

        <div class="space-y-2">
            <label class="text-xs font-bold text-[#9B9CAF]">Game name</label>
            <input type="text" name="name" value="{{ old('name', $game->name) }}" required class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#9671FF]">
        </div>

        <!-- Categories Checkbox -->
        <div class="space-y-2">
            <label class="text-xs font-bold text-[#9B9CAF]">Categories (Pilih Kategori)</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 bg-[#10111A] p-4 rounded-xl border border-[#303142]">
                @foreach($categories as $cat)
                    <label class="flex items-center space-x-2 text-xs text-white cursor-pointer bg-[#171824] p-3 rounded-lg border border-[#303142] hover:border-[#9671FF] transition">
                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}" class="rounded bg-[#10111A] border-[#303244] text-[#9671FF]"
                            {{ (isset($game) && $game->categories->contains($cat->id)) || (is_array(old('categories')) && in_array($cat->id, old('categories'))) ? 'checked' : '' }}>
                        <span>{{ $cat->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold text-[#9B9CAF]">Description</label>
            <textarea name="description" rows="4" required class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#9671FF]">{{ old('description', $game->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-[#9B9CAF]">Release date</label>
                <input type="date" name="release_date" value="{{ old('release_date', optional($game->release_date)->format('Y-m-d')) }}" required class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#9671FF]">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-[#9B9CAF]">Status</label>
                <select name="status" required class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#9671FF]">
                    <option value="released" {{ old('status', $game->status) == 'released' ? 'selected' : '' }}>Released</option>
                    <option value="upcoming" {{ old('status', $game->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold text-[#9B9CAF]">External game link (Itch.io / Demo)</label>
            <input type="url" name="external_url" value="{{ old('external_url', $game->external_url ?? '') }}" placeholder="https://..." class="w-full bg-[#10111A] border border-[#303142] rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#9671FF]">
        </div>

        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-[#303244]">
            <a href="{{ route('admin.games.index') }}" class="px-6 py-3 rounded-xl text-xs font-semibold bg-[#10111A] text-[#9B9CAF] hover:text-white transition">Cancel</a>
            <button type="submit" class="bg-[#9671FF] hover:bg-[#835ce0] text-white px-6 py-3 rounded-xl text-xs font-bold transition shadow-lg shadow-[#9671FF]/20">Save changes</button>
        </div>
    </div>
</form>
@endsection