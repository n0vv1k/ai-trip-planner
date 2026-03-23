<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripRoute extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'prompt',
        'city',
        'summary',
    ];

    public function points(): HasMany
    {
        return $this->hasMany(RoutePoint::class);
    }
}