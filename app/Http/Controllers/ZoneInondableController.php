<?php

namespace App\Http\Controllers;

use App\Models\ZoneInondable;
use Illuminate\Http\JsonResponse;

class ZoneInondableController extends Controller
{
    public function index(): JsonResponse
    {
        $zones = ZoneInondable::all();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $zones->map(fn (ZoneInondable $zone) => [
                'type' => 'Feature',
                'geometry' => $zone->geom,
                'properties' => [
                    'id' => $zone->id,
                    'nom' => $zone->nom,
                    'niveau_risque' => $zone->niveau_risque,
                    'source' => $zone->source,
                ],
            ]),
        ]);
    }

    public function show(ZoneInondable $zoneInondable): JsonResponse
    {
        return response()->json([
            'type' => 'Feature',
            'geometry' => $zoneInondable->geom,
            'properties' => [
                'id' => $zoneInondable->id,
                'nom' => $zoneInondable->nom,
                'niveau_risque' => $zoneInondable->niveau_risque,
                'source' => $zoneInondable->source,
            ],
        ]);
    }
}