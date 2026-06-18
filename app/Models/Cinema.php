<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cinema extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude'
    ];

    /**
     * Relasi: Satu bioskop mempunyai banyak jadwal tayang.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}