<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
    ];

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
