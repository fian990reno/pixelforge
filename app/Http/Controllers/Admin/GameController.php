<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('categories')->latest()->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'release_date' => 'nullable|date',
            'status' => 'required|in:released,upcoming',
            'categories' => 'required|array|min:1', // Minimal 1 kategori dipilih
            'categories.*' => 'exists:categories,id',
        ]);

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('games', 'public');
        }

        // Buat data game baru
        $game = Game::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'cover_image' => $imagePath,
            'release_date' => $request->release_date,
            'external_url' => $request->external_url,
            'status' => $request->status,
        ]);

        // Sinkronkan kategori relasi many-to-many
        $game->categories()->sync($request->categories);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::all();
        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'nullable|string',
    'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    'release_date' => 'nullable|date',
    'status' => 'required|in:released,upcoming',
    'external_url' => 'nullable|url|max:255', // Cukup gunakan 'nullable|url'
    'categories' => 'required|array|min:1',
    'categories.*' => 'exists:categories,id',
]);

        $imagePath = $game->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($game->cover_image) {
                Storage::disk('public')->delete($game->cover_image);
            }
            $imagePath = $request->file('cover_image')->store('games', 'public');
        }

        $game->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'cover_image' => $imagePath,
            'release_date' => $request->release_date,
            'status' => $request->status,
        ]);

        // Sinkronkan ulang kategori game
        $game->categories()->sync($request->categories);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->cover_image) {
            Storage::disk('public')->delete($game->cover_image);
        }
        
        $game->categories()->detach();
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus.');
    }
}