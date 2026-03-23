<?php

namespace App\Services;

use App\Models\Place;
use App\Models\RoutePoint;
use App\Models\TripRoute;
use Illuminate\Support\Str;

class AiRouteService
{
    public function generateFromPrompt(string $prompt): array
    {
        $city = $this->extractCity($prompt);
        $categories = $this->extractCategories($prompt);
        $routeTitle = $this->generateTitle($prompt, $city);
        $summary = $this->generateSummary($prompt, $city, $categories);

        $placesQuery = Place::query();

        if ($city) {
            $placesQuery->where('city', $city);
        }

        if (!empty($categories)) {
            $placesQuery->where(function ($query) use ($categories) {
                foreach ($categories as $category) {
                    $query->orWhere('category', $category);
                }
            });
        }

        $places = $placesQuery
            ->orderByDesc('popularity')
            ->limit(5)
            ->get();

        if ($places->count() < 5) {
            $fallbackPlaces = Place::query()
                ->when($city, fn($query) => $query->where('city', $city))
                ->whereNotIn('id', $places->pluck('id'))
                ->orderByDesc('popularity')
                ->limit(5 - $places->count())
                ->get();

            $places = $places->concat($fallbackPlaces);
        }

        $tripRoute = TripRoute::create([
            'title' => $routeTitle,
            'prompt' => $prompt,
            'city' => $city,
            'summary' => $summary,
        ]);

        $points = [];

        foreach ($places->values() as $index => $place) {
            $point = RoutePoint::create([
                'trip_route_id' => $tripRoute->id,
                'place_id' => $place->id,
                'title' => $place->title,
                'description' => $place->description,
                'address' => $place->address,
                'image_url' => $place->image_url,
                'lat' => $place->lat,
                'lng' => $place->lng,
                'order_index' => $index + 1,
                'visit_duration' => 60,
                'category' => $place->category,
            ]);

            $points[] = [
                'id' => $point->id,
                'title' => $point->title,
                'description' => $point->description,
                'address' => $point->address,
                'image_url' => $point->image_url,
                'lat' => (float) $point->lat,
                'lng' => (float) $point->lng,
                'order_index' => $point->order_index,
                'visit_duration' => $point->visit_duration,
                'category' => $point->category,
            ];
        }

        return [
            'id' => $tripRoute->id,
            'route_title' => $tripRoute->title,
            'summary' => $tripRoute->summary,
            'city' => $tripRoute->city,
            'points' => $points,
        ];
    }

    private function extractCity(string $prompt): ?string
    {
        $promptLower = mb_strtolower($prompt);

        if (Str::contains($promptLower, 'варшав')) {
            return 'Варшава';
        }

        return 'Варшава';
    }

    private function extractCategories(string $prompt): array
    {
        $promptLower = mb_strtolower($prompt);
        $categories = [];

        if (Str::contains($promptLower, ['музей', 'музеи'])) {
            $categories[] = 'museum';
        }

        if (Str::contains($promptLower, ['кофе', 'кофейня', 'кафе'])) {
            $categories[] = 'cafe';
        }

        if (Str::contains($promptLower, ['парк', 'природа'])) {
            $categories[] = 'park';
        }

        if (Str::contains($promptLower, ['прогулка', 'погулять', 'улицы'])) {
            $categories[] = 'walk';
            $categories[] = 'sight';
        }

        if (Str::contains($promptLower, ['еда', 'поесть', 'ужин', 'обед', 'ресторан'])) {
            $categories[] = 'food';
        }

        if (Str::contains($promptLower, ['архитектура', 'здания'])) {
            $categories[] = 'architecture';
        }

        return array_values(array_unique($categories));
    }

    private function generateTitle(string $prompt, ?string $city): string
    {
        $promptLower = mb_strtolower($prompt);

        if (Str::contains($promptLower, 'вечер')) {
            return 'Вечерний маршрут по ' . ($city ?? 'городу');
        }

        if (Str::contains($promptLower, ['музей', 'музеи'])) {
            return 'Культурный маршрут по ' . ($city ?? 'городу');
        }

        if (Str::contains($promptLower, ['кофе', 'кафе'])) {
            return 'Уютный маршрут с кофе по ' . ($city ?? 'городу');
        }

        return 'Авторский маршрут по ' . ($city ?? 'городу');
    }

    private function generateSummary(string $prompt, ?string $city, array $categories): string
    {
        $parts = [];

        $parts[] = 'Маршрут составлен на основе вашего запроса';

        if ($city) {
            $parts[] = 'для города ' . $city;
        }

        if (!empty($categories)) {
            $parts[] = 'с акцентом на: ' . implode(', ', $categories);
        }

        return implode(' ', $parts) . '.';
    }
}