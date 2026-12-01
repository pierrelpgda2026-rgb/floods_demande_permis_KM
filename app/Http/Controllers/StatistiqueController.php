<?php

namespace App\Http\Controllers;

use App\Models\DemandePermis;
use App\Models\InondationDeclaree;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function index(): JsonResponse
    {
        // 1. Inondations par quartier
        $inondationsParQuartier = InondationDeclaree::query()
            ->join('quartiers', 'quartiers.id', '=', 'inondations_declarees.quartier_id')
            ->selectRaw('quartiers.nom as quartier, count(*) as total')
            ->groupBy('quartiers.nom')
            ->orderByDesc('total')
            ->get();

        // 2. Inondations par mois
        $inondationsParMois = InondationDeclaree::query()
            ->selectRaw("to_char(date_declaration, 'YYYY-MM') as mois, count(*) as total")
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        // 3. Permis par statut
        $permisParStatut = DemandePermis::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->get();

        // 4. Taux de refus lié aux zones à risque
        $permisParZoneEtStatut = DemandePermis::query()
            ->selectRaw('en_zone_inondable, statut, count(*) as total')
            ->groupBy('en_zone_inondable', 'statut')
            ->get();

        $enZone = $permisParZoneEtStatut->where('en_zone_inondable', true);
        $horsZone = $permisParZoneEtStatut->where('en_zone_inondable', false);

        $tauxRefus = fn ($collection) => [
            'total' => $collection->sum('total'),
            'refuses' => $collection->firstWhere('statut', 'refusé')?->total ?? 0,
            'acceptes' => $collection->firstWhere('statut', 'accepté')?->total ?? 0,
            'en_attente' => $collection->firstWhere('statut', 'en_attente')?->total ?? 0,
        ];

        return response()->json([
            'inondations_par_quartier' => $inondationsParQuartier,
            'inondations_par_mois' => $inondationsParMois,
            'permis_par_statut' => $permisParStatut,
            'permis_en_zone_inondable' => $tauxRefus($enZone),
            'permis_hors_zone_inondable' => $tauxRefus($horsZone),
        ]);
    }
}