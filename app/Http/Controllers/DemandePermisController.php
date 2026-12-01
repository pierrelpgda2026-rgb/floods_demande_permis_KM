<?php

namespace App\Http\Controllers;

use App\Enums\PieceDossier;
use App\Http\Requests\StoreDemandePermisRequest;
use App\Models\DemandePermis;
use App\Models\PieceDossierFichier;
use App\Models\Parcelle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DemandePermisController extends Controller
{
    public function index(): JsonResponse
{
    Gate::authorize('viewAny', DemandePermis::class);

    $user = auth()->user();
    $query = DemandePermis::with(['parcelle.quartier', 'demandeur', 'agentInstructeur']);

    // Les citoyens ne voient que leurs propres demandes
    if ($user->role === 'citoyen') {
        $query->where('demandeur_id', $user->id);
    }

    $demandes = $query->latest('date_demande')->get();

    return response()->json($demandes);
}

    public function store(StoreDemandePermisRequest $request): JsonResponse
    {
        abort_unless(
            in_array($request->user()->role, ['citoyen', 'administrateur'], true),
            403,
            'Seuls les citoyens et les administrateurs peuvent déposer une demande.'
        );

        $parcelle = Parcelle::findOrFail($request->parcelle_id);
        $demandeurId = $request->user()->role === 'administrateur'
            ? (int) $request->validated('demandeur_id')
            : $request->user()->id;

        $demande = DemandePermis::create([
            'parcelle_id' => $parcelle->id,
            'demandeur_id' => $demandeurId,
            'type_construction' => $request->type_construction,
            'description_projet' => $request->description_projet,
            'titre_foncier_definitif' => $request->boolean('titre_foncier_definitif'),
            'en_zone_inondable' => $parcelle->estEnZoneInondable(),
            'niveau_risque_detecte' => $parcelle->niveauRisqueDetecte(),
            'statut' => 'en_attente',
            'date_demande' => now(),
        ]);

        foreach (PieceDossier::cases() as $piece) {
            if ($request->hasFile($piece->value)) {
                $chemin = $request->file($piece->value)->store('dossiers/' . $demande->id, 'local');

                PieceDossierFichier::updateOrCreate(
                    ['demande_permis_id' => $demande->id, 'type_piece' => $piece->value],
                    ['fichier_path' => $chemin]
                );
            }
        }

        return response()->json($demande->load('parcelle'), 201);
    }

    public function downloadPiece(DemandePermis $demande_permis, PieceDossierFichier $piece)
    {
        abort_unless($piece->demande_permis_id === $demande_permis->id, 404);
        abort_unless(Storage::disk('local')->exists($piece->fichier_path), 404);

        return response()->download(Storage::disk('local')->path($piece->fichier_path));
    }

    public function show(DemandePermis $demande_permis): JsonResponse
    {
        return response()->json(
            $demande_permis->load(['parcelle.quartier', 'demandeur', 'agentInstructeur'])
        );
    }

    public function update(Request $request, DemandePermis $demande_permis): JsonResponse
{
    Gate::authorize('update', $demande_permis);

    $request->validate([
        'statut' => ['required', 'in:accepté,refusé'],
        'motif_decision' => ['nullable', 'string'],
    ]);

    $demande_permis->update([
        'statut' => $request->statut,
        'motif_decision' => $request->motif_decision,
        'agent_instructeur_id' => $request->user()->id,
        'date_decision' => now(),
    ]);

    return response()->json($demande_permis);
}
}