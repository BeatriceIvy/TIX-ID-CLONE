<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi massal lewat Seeder
    protected $fillable = [
        'title',
        'poster',
        'genre',
        'director',
        'synopsis',
        'duration',
        'rating',
        'age'
    ];

    /**
     * Relasi: Satu film mempunyai banyak jadwal tayang.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}