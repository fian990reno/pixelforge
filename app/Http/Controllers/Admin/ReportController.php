<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        $totalGames = Game::count();
        $totalUsers = User::where('role', 'user')->count();
        $categories = Category::withCount('games')->get();
        $releasedCount = Game::where('status', 'released')->count();
        $upcomingCount = Game::where('status', 'upcoming')->count();

        return view('admin.reports.index', compact('totalGames', 'totalUsers', 'categories', 'releasedCount', 'upcomingCount'));
    }
}