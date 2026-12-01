<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGames = Game::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $releasedGames = Game::where('status', 'released')->count();
        $upcomingGames = Game::where('status', 'upcoming')->count();

        $recentGames = Game::latest()->take(5)->get();
        $latestGames = $recentGames; // Menambahkan variabel $latestGames agar tidak error
        $recentUsers = User::latest()->take(5)->get();
        $categoryData = Category::withCount('games')->get();

        return view('admin.dashboard', compact(
            'totalGames', 
            'totalUsers', 
            'totalCategories', 
            'releasedGames', 
            'upcomingGames', 
            'recentGames', 
            'latestGames', // Daftarkan di sini
            'recentUsers',
            'categoryData'
        ));
    }
}