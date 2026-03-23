<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            [
                'title' => 'Дворец культуры и науки',
                'city' => 'Варшава',
                'category' => 'architecture',
                'description' => 'Одна из самых известных достопримечательностей Варшавы.',
                'address' => 'plac Defilad 1, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2318380,
                'lng' => 21.0059950,
                'tags' => ['центр', 'архитектура', 'обзор'],
                'popularity' => 95,
            ],
            [
                'title' => 'Старый город',
                'city' => 'Варшава',
                'category' => 'sight',
                'description' => 'Исторический центр города с красивыми улицами.',
                'address' => 'Stare Miasto, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1526481280695-3c4691facc3c?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2497000,
                'lng' => 21.0122000,
                'tags' => ['прогулка', 'история', 'центр'],
                'popularity' => 99,
            ],
            [
                'title' => 'Королевский замок',
                'city' => 'Варшава',
                'category' => 'museum',
                'description' => 'Исторический музей и символ польской государственности.',
                'address' => 'plac Zamkowy 4, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2477000,
                'lng' => 21.0142000,
                'tags' => ['музей', 'история', 'архитектура'],
                'popularity' => 92,
            ],
            [
                'title' => 'Łazienki Park',
                'city' => 'Варшава',
                'category' => 'park',
                'description' => 'Большой живописный парк для спокойных прогулок.',
                'address' => 'Agrykola 1, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2152000,
                'lng' => 21.0351000,
                'tags' => ['природа', 'прогулка', 'спокойно'],
                'popularity' => 96,
            ],
            [
                'title' => 'Copernicus Science Centre',
                'city' => 'Варшава',
                'category' => 'museum',
                'description' => 'Современный научный центр с интерактивными экспозициями.',
                'address' => 'Wybrzeże Kościuszkowskie 20, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2418000,
                'lng' => 21.0283000,
                'tags' => ['музей', 'наука', 'интерактив'],
                'popularity' => 90,
            ],
            [
                'title' => 'Hala Koszyki',
                'city' => 'Варшава',
                'category' => 'food',
                'description' => 'Популярное гастрономическое пространство.',
                'address' => 'Koszykowa 63, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2237000,
                'lng' => 21.0111000,
                'tags' => ['еда', 'ужин', 'современно'],
                'popularity' => 85,
            ],
            [
                'title' => 'Ministerstwo Kawy',
                'city' => 'Варшава',
                'category' => 'cafe',
                'description' => 'Популярная кофейня для любителей specialty coffee.',
                'address' => 'Marszałkowska 27/35, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2230000,
                'lng' => 21.0184000,
                'tags' => ['кофе', 'кафе', 'спокойно'],
                'popularity' => 82,
            ],
            [
                'title' => 'POLIN Museum',
                'city' => 'Варшава',
                'category' => 'museum',
                'description' => 'Музей истории польских евреев.',
                'address' => 'Anielewicza 6, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2493000,
                'lng' => 20.9936000,
                'tags' => ['музей', 'история', 'культура'],
                'popularity' => 88,
            ],
            [
                'title' => 'Vistula Boulevards',
                'city' => 'Варшава',
                'category' => 'walk',
                'description' => 'Набережная для прогулок и отдыха у реки.',
                'address' => 'Bulwary Wiślane, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2441000,
                'lng' => 21.0409000,
                'tags' => ['прогулка', 'вечер', 'вид'],
                'popularity' => 91,
            ],
            [
                'title' => 'Nowy Świat',
                'city' => 'Варшава',
                'category' => 'walk',
                'description' => 'Одна из самых известных улиц для прогулок, кафе и атмосферы.',
                'address' => 'Nowy Świat, Warszawa',
                'image_url' => 'https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=1200&q=80',
                'lat' => 52.2346000,
                'lng' => 21.0189000,
                'tags' => ['центр', 'кафе', 'прогулка'],
                'popularity' => 94,
            ],
        ];

        foreach ($places as $place) {
            Place::updateOrCreate(
                ['title' => $place['title'], 'city' => $place['city']],
                $place
            );
        }
    }
}