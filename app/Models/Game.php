<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 
        'name', 
        'slug', 
        'description', 
        'cover_image', 
        'release_date', 
        'status', 
        'external_url' => 'nullable|url|max:255',
    ];

    protected $casts = [
        'release_date' => 'datetime',
    ];

    // Tambahkan relasi ini agar method with('category') dikenali
    public function categories()
{
    return $this->belongsToMany(Category::class, 'category_game');
}

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}