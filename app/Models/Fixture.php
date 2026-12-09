<?php

namespace App\Models;

use Database\Factories\FixtureFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    /** @use HasFactory<FixtureFactory> */
    use HasFactory;

    protected $casts = [
        'start' => 'datetime',
    ];

    protected $appends = [
        'has_happened',
    ];

    public function getHasHappenedAttribute(): bool
    {
        return $this->start < now();
    }
}
