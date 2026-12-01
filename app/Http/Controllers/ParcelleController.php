<?php

namespace App\Http\Controllers;

use App\Models\Parcelle;
use App\Models\Quartier;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreParcelleRequest;
use Illuminate\Support\Facades\Gate;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;

class ParcelleController extends Controller
{
    public function store(StoreParcelleRequest $request): JsonResponse
    {
        Gate::authorize('create', Parcelle::class);

        $lineString = new LineString(array_map(
            fn (array $coordinate) => new Point($coordinate[1], $coordinate[0]),
            $request->geom,
        ));
        $polygon = new Polygon([$lineString]);

        $demandeurId = $request->user()->role === 'administrateur'
            ? (int) $request->validated('demandeur_id')
            : null;
        $proprietaire = $demandeurId
            ? User::findOrFail($demandeurId)->name
            : $request->user()->name;

        $parcelle = Parcelle::create([
            'geom' => $polygon,
            'type_construction' => $request->type_construction,
            'description_projet' => $request->description_projet,
            'reference_cadastrale' => $request->reference_cadastrale,
            'proprietaire' => $proprietaire,
        ]);

        $quartier = Quartier::whereRaw(
            'ST_Intersects(geom, ST_SetSRID(ST_GeomFromText(?, 4326), 4326))',
            [$polygon->toWkt()]
        )->first();

        if ($quartier) {
            $parcelle->update(['quartier_id' => $quartier->id]);
        }

        return response()->json($parcelle->load('quartier'), 201);
    }

    public function index(): JsonResponse
    {
        $parcelles = Parcelle::with('quartier')->get();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $parcelles->map(fn (Parcelle $parcelle) => [
                'type' => 'Feature',
                'geometry' => $parcelle->geom,
                'properties' => [
                    'id' => $parcelle->id,
                    'reference_cadastrale' => $parcelle->reference_cadastrale,
                    'proprietaire' => $parcelle->proprietaire,
                    'quartier' => $parcelle->quartier?->nom,
                    'en_zone_inondable' => $parcelle->estEnZoneInondable(),
                ],
            ]),
        ]);
    }

    public function show(Parcelle $parcelle): JsonResponse
    {
        return response()->json([
            'type' => 'Feature',
            'geometry' => $parcelle->geom,
            'properties' => [
                'id' => $parcelle->id,
                'reference_cadastrale' => $parcelle->reference_cadastrale,
                'proprietaire' => $parcelle->proprietaire,
                'quartier' => $parcelle->quartier?->nom,
                'en_zone_inondable' => $parcelle->estEnZoneInondable(),
                'niveau_risque_detecte' => $parcelle->niveauRisqueDetecte(),
            ],
        ]);
    }
}