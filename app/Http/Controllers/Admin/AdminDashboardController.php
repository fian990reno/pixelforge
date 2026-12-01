<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
{
    $totalGames = Game::count();
    $totalUsers = User::count();
    $totalCategories = Category::count();
    $releasedGames = Game::where('status', 'released')->count();
    $upcomingGames = Game::where('status', 'upcoming')->count();

    $recentGames = Game::latest()->take(5)->get();
    $recentUsers = User::latest()->take(5)->get();

    // Data untuk Chart Kategori
    $categoryData = Category::withCount('games')->get();

    return view('admin.dashboard', compact(
        'totalGames', 'totalUsers', 'totalCategories', 
        'releasedGames', 'upcomingGames', 'recentGames', 
        'recentUsers', 'categoryData'
    ));
}
}