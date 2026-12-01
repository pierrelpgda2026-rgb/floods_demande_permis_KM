<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInondationDeclareeRequest;
use App\Models\InondationDeclaree;
use App\Models\Quartier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use MatanYadaev\EloquentSpatial\Objects\Point;

class InondationDeclareeController extends Controller
{
    public function index(): JsonResponse
    {
        $inondations = InondationDeclaree::query()
            ->latest('date_declaration')
            ->get();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $inondations->map(fn (InondationDeclaree $i) => [
                'type' => 'Feature',
                'geometry' => $i->geom,
                'properties' => [
                    'type_inondation' => $i->type_label,
                    'date_declaration' => $i->date_declaration,
                ],
            ]),
        ]);
    }

    public function moderationUpdate(Request $request, InondationDeclaree $inondation_declaree): JsonResponse
{
    Gate::authorize('update', $inondation_declaree);

    $request->validate([
        'statut' => ['required', 'in:vérifiée,rejetée'],
    ]);

    $inondation_declaree->update([
        'statut' => $request->statut,
    ]);

    return response()->json($inondation_declaree);
}

    public function store(StoreInondationDeclareeRequest $request): JsonResponse
{
        $estSaisieAgent = $request->user()
            && in_array($request->user()->role, ['agent_instructeur', 'administrateur'], true)
            && $request->filled('canal');

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('inondations', 'public');
        }

        $inondation = InondationDeclaree::create([
            'user_id' => $estSaisieAgent ? null : $request->user()?->id,
            'canal' => $estSaisieAgent ? $request->input('canal') : 'en_ligne',
            'enregistre_par_id' => $estSaisieAgent ? $request->user()->id : null,
            'geom' => new Point($request->latitude, $request->longitude, 4326),
            'description' => $request->description ?: null,
            'type_inondation' => $request->type_inondation,
            'type_autre' => $request->type_inondation === 'autre' ? $request->type_autre : null,
            'nom_declarant' => $request->nom,
            'prenom_declarant' => $request->prenom,
            'telephone_declarant' => $request->telephone,
            'code_suivi' => Str::upper(Str::random(8)),
            'photo_path' => $photoPath,
            'date_declaration' => now(),
            'statut' => 'en_attente',
        ]);

        $quartier = Quartier::whereRaw(
            'ST_Contains(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))',
            [$request->longitude, $request->latitude]
        )->first();

        if ($quartier) {
            $inondation->update(['quartier_id' => $quartier->id]);
        }

        return response()->json([
            'id' => $inondation->id,
            'code_suivi' => $inondation->code_suivi,
            'quartier' => $quartier ? ['nom' => $quartier->nom] : null,
        ], 201);
    }

    public function show(InondationDeclaree $inondation_declaree): JsonResponse
    {
        return response()->json([
            'type' => 'Feature',
            'geometry' => $inondation_declaree->geom,
            'properties' => [
                'id' => $inondation_declaree->id,
                'description' => $inondation_declaree->description,
                'type_inondation' => $inondation_declaree->type_label,
                'statut' => $inondation_declaree->statut,
                'quartier' => $inondation_declaree->quartier?->nom,
                'photo_url' => $inondation_declaree->photo_path
                    ? asset('storage/' . $inondation_declaree->photo_path)
                    : null,
                'date_declaration' => $inondation_declaree->date_declaration,
            ],
        ]);
    }
}