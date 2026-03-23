<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'city',
        'category',
        'description',
        'address',
        'image_url',
        'lat',
        'lng',
        'tags',
        'popularity',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function routePoints(): HasMany
    {
        return $this->hasMany(RoutePoint::class);
    }
}