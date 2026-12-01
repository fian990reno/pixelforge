<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredGames = Game::with('categories')->latest()->take(3)->get();
        $editorsPick = Game::with('categories')->latest()->first();
        $latestReleases = Game::with('categories')->where('status', 'released')->latest()->take(4)->get();

        return view('public.home', compact('featuredGames', 'editorsPick', 'latestReleases'));
    }

    public function catalog(Request $request)
    {
        $query = Game::with('categories');

        // Pencarian Berdasarkan Nama (Menggunakan ILIKE agar abaikan huruf besar/kecil di PostgreSQL)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'ILIKE', '%' . $search . '%');
        }

        // Filter Kategori (Many-to-Many menggunakan whereHas)
        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Filter Status (released / upcoming)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        switch ($request->get('sort')) {
            case 'az':
                $query->orderBy('name', 'asc');
                break;
            case 'za':
                $query->orderBy('name', 'desc');
                break;
            case 'oldest':
                $query->orderBy('release_date', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('release_date', 'desc');
                break;
        }

        $games = $query->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('public.catalog', compact('games', 'categories'));
    }

    public function upcoming()
    {
        $upcomingGames = Game::with('categories')->where('status', 'upcoming')->orderBy('release_date', 'asc')->get();
        return view('public.upcoming', compact('upcomingGames'));
    }

    public function detail($slug)
    {
        $game = Game::with('categories')->where('slug', $slug)->firstOrFail();
        return view('public.detail', compact('game'));
    }
}