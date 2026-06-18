<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'cinema_id',
        'show_date',
        'show_time',
        'price'
    ];

    /**
     * Relasi: Jadwal ini dimiliki oleh sebuah film.
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * Relasi: Jadwal ini dimiliki oleh sebuah bioskop.
     */
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }
}