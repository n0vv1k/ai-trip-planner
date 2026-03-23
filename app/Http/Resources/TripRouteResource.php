<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripRouteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'route_title' => $this->title,
            'prompt' => $this->prompt,
            'city' => $this->city,
            'summary' => $this->summary,
            'created_at' => $this->created_at,
            'points' => RoutePointResource::collection($this->whenLoaded('points')),
        ];
    }
}