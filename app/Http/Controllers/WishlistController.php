<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Auth::user()->wishlists()->with('game')->latest()->paginate(10);
        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Game $game)
    {
        $userId = Auth::id();

        // Cek apakah wishlist sudah ada
        $wishlist = Wishlist::where('user_id', $userId)
                            ->where('game_id', $game->id)
                            ->first();

        if ($wishlist) {
            // Jika sudah ada, hapus (unlike)
            $wishlist->delete();
            return back()->with('success', 'Game removed from wishlist.');
        } else {
            // Jika belum ada, buat baru dengan mengisi user_id dan game_id secara eksplisit
            Wishlist::create([
                'user_id' => $userId,
                'game_id' => $game->id,
            ]);
            return back()->with('success', 'Game added to wishlist.');
        }
    }
}