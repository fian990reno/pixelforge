@extends('layouts.app')

@section('title', 'My Wishlist - PixelForge')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold font-['Space_Grotesk'] mb-2">My Wishlist ❤️</h1>
    <p class="text-[#9698A9] mb-8">Your saved games, always here.</p>

    @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($wishlists as $item)
                <div class="card-pixelforge p-5 flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-[#8B5CF6] uppercase">{{ $item->game->category->name }}</span>
                        <h3 class="text-lg font-bold font-['Space_Grotesk'] mt-1 mb-2">
                            <a href="{{ route('game.detail', $item->game->slug) }}" class="hover:text-[#8B5CF6]">{{ $item->game->name }}</a>
                        </h3>
                        <p class="text-sm text-[#9698A9] line-clamp-2">{{ $item->game->description }}</p>
                    </div>
                    <div class="mt-6 flex justify-between items-center">
                        <a href="{{ route('game.detail', $item->game->slug) }}" class="text-xs text-[#8B5CF6]">View Detail</a>
                        <form action="{{ route('wishlist.toggle', $item->game->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-[#F97362] hover:underline">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card-pixelforge p-12 text-center text-[#9698A9]">
            <p>Wishlist kamu masih kosong. Yuk jelajahi katalog game!</p>
            <a href="{{ route('catalog') }}" class="btn-primary mt-4 inline-block px-6 py-2 text-sm">Explore Catalog</a>
        </div>
    @endif
</div>
@endsection