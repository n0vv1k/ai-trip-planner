<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateRouteRequest;
use App\Http\Resources\TripRouteResource;
use App\Models\TripRoute;
use App\Services\AiRouteService;
use Illuminate\Http\JsonResponse;

class RouteController extends Controller
{
    public function index(): JsonResponse
    {
        $routes = TripRoute::with([
            'points' => function ($query) {
                $query->orderBy('order_index');
            }
        ])
            ->latest()
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => TripRouteResource::collection($routes),
        ]);
    }

    public function generate(GenerateRouteRequest $request, AiRouteService $aiRouteService): JsonResponse
    {
        $route = $aiRouteService->generateFromPrompt($request->validated('prompt'));

        return response()->json([
            'success' => true,
            'data' => $route,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $route = TripRoute::findOrFail($id);
        $route->delete();

        return response()->json([
            'success' => true,
            'message' => 'Маршрут удалён',
        ]);
    }
}