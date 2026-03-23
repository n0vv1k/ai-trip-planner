<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutePoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_route_id',
        'place_id',
        'title',
        'description',
        'address',
        'image_url',
        'lat',
        'lng',
        'order_index',
        'visit_duration',
        'category',
    ];

    public function tripRoute(): BelongsTo
    {
        return $this->belongsTo(TripRoute::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}