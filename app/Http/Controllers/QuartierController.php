<?php

namespace App\Http\Controllers;

use App\Models\Quartier;
use Illuminate\Http\JsonResponse;

class QuartierController extends Controller
{
    public function index(): JsonResponse
    {
        $quartiers = Quartier::query()
            ->whereRaw(
                'ST_Intersects(geom, ST_MakeEnvelope(?, ?, ?, ?, 4326))',
                [-17.342956, 14.751632, -17.288201, 14.820735]
            )
            ->get();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $quartiers->map(fn (Quartier $quartier) => [
                'type' => 'Feature',
                'geometry' => $quartier->geom,
                'properties' => [
                    'id' => $quartier->id,
                    'nom' => $quartier->nom,
                ],
            ]),
        ]);
    }

    public function show(Quartier $quartier): JsonResponse
    {
        return response()->json([
            'type' => 'Feature',
            'geometry' => $quartier->geom,
            'properties' => [
                'id' => $quartier->id,
                'nom' => $quartier->nom,
            ],
        ]);
    }
}