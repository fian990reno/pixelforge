<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@pixelforge.test'],
            [
                'name' => 'Admin PixelForge',
                'email' => 'admin@pixelforge.com',
                'password' => Hash::make('adminpixe1'),
                'role' => 'admin',
            ]);

        // Akun User Biasa
        User::create([
            'name' => 'Gamer User',
            'email' => 'user@pixelforge.com',
            'password' => Hash::make('userpixe1'),
            'role' => 'user',
        ]);

        // 2. Kategori
        $action = Category::create(['name' => 'Action', 'slug' => 'action', 'description' => 'Fast-paced action games']);
        $survival = Category::create(['name' => 'Survival', 'slug' => 'survival', 'description' => 'Survive the harsh environment']);

        // 3. Game Dummy
        Game::create([
            'category_id' => $action->id,
            'name' => 'Echoes of Ashenvale',
            'slug' => 'echoes-of-ashenvale',
            'description' => 'Step into the mysterious world of Ashenvale...',
            'cover_image' => 'images/echoes.jpg',
            'release_date' => Carbon::now()->subDays(5),
            'status' => 'released',
            'external_link' => 'https://itch.io',
        ]);
    }
}