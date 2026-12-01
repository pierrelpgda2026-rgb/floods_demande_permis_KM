<?php

namespace App\Http\Controllers;

use App\Models\DemandePermis;
use App\Models\InondationDeclaree;

class DetailController extends Controller
{
    public function declaration(int $inondation_declaree)
    {
        $query = InondationDeclaree::query();
        if (auth()->user()?->role === 'administrateur') {
            $query->withTrashed();
        }

        $declaration = $query->with(['user', 'quartier', 'enregistrePar'])->findOrFail($inondation_declaree);

        return view('details.declaration', compact('declaration'));
    }

    public function permis(int $demande_permis)
    {
        $query = DemandePermis::query();
        if (auth()->user()?->role === 'administrateur') {
            $query->withTrashed();
        }

        $demande = $query->with(['parcelle.quartier', 'demandeur', 'agentInstructeur', 'pieces'])
            ->findOrFail($demande_permis);

        $geom = $demande->parcelle?->geom;
        $geojson = $geom ? json_decode($geom->toJson(), true) : null;
        $centre = null;

        if ($geom) {
            $sommets = $geom->getGeometries()->first()?->getGeometries() ?? collect();
            $coordinates = $sommets->map(fn ($point) => $point->getCoordinates())->all();

            if (count($coordinates) > 1 && $coordinates[0] === end($coordinates)) {
                array_pop($coordinates);
            }

            if ($coordinates !== []) {
                $longitude = array_sum(array_column($coordinates, 0)) / count($coordinates);
                $latitude = array_sum(array_column($coordinates, 1)) / count($coordinates);
                $centre = round($latitude, 6) . ', ' . round($longitude, 6);
            }
        }

        return view('details.permis', [
            'demande' => $demande,
            'geojson' => $geojson,
            'centre' => $centre,
        ]);
    }
}