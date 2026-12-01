<?php

namespace App\Http\Controllers;

use App\Enums\TypeInondation;
use App\Models\DemandePermis;
use App\Models\InondationDeclaree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use MatanYadaev\EloquentSpatial\Objects\Point;

class AdminEditionController extends Controller
{
    public function editDeclaration(InondationDeclaree $inondation_declaree)
    {
        return view('admin.declarations.edit', ['declaration' => $inondation_declaree]);
    }

    public function updateDeclaration(Request $request, InondationDeclaree $inondation_declaree)
    {
        Gate::authorize('update', $inondation_declaree);

        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'type_inondation' => ['required', Rule::enum(TypeInondation::class)],
            'type_autre' => ['required_if:type_inondation,autre', 'nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'statut' => ['required', Rule::in(['en_attente', 'vérifiée', 'rejetée'])],
            'motif_rejet' => ['required_if:statut,rejetée', 'nullable', 'string', 'min:10', 'max:1000'],
            'nom_declarant' => ['nullable', 'string', 'max:100'],
            'prenom_declarant' => ['nullable', 'string', 'max:100'],
            'telephone_declarant' => ['nullable', 'string', 'max:20'],
        ]);

        if ($data['type_inondation'] !== 'autre') {
            $data['type_autre'] = null;
        }

        $quartierId = DB::table('quartiers')
            ->whereRaw('ST_Contains(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))', [
                $data['longitude'],
                $data['latitude'],
            ])
            ->value('id');

        $inondation_declaree->fill([
            'geom' => new Point($data['latitude'], $data['longitude'], 4326),
            'quartier_id' => $quartierId,
            'type_inondation' => $data['type_inondation'],
            'type_autre' => $data['type_autre'],
            'description' => $data['description'] ?? null,
            'statut' => $data['statut'],
            'motif_rejet' => $data['statut'] === 'rejetée' ? $data['motif_rejet'] : null,
            'nom_declarant' => $data['nom_declarant'] ?? null,
            'prenom_declarant' => $data['prenom_declarant'] ?? null,
            'telephone_declarant' => $data['telephone_declarant'] ?? null,
        ])->save();

        return redirect()->route('details.declaration', $inondation_declaree)
            ->with('status', 'Déclaration mise à jour.');
    }

    public function destroyDeclaration(InondationDeclaree $inondation_declaree)
    {
        Gate::authorize('delete', $inondation_declaree);
        $inondation_declaree->delete();

        return redirect()->route('declarations.index')
            ->with('status', 'Déclaration supprimée.');
    }

    public function restoreDeclaration(int $inondation_declaree)
    {
        $declaration = InondationDeclaree::withTrashed()->findOrFail($inondation_declaree);
        abort_unless($declaration->trashed(), 404);
        $declaration->restore();

        return redirect()->route('details.declaration', $declaration)
            ->with('status', 'Déclaration restaurée.');
    }

    public function editDemande(DemandePermis $demande_permis)
    {
        return view('admin.demandes.edit', ['demande' => $demande_permis]);
    }

    public function updateDemande(Request $request, DemandePermis $demande_permis)
    {
        Gate::authorize('update', $demande_permis);
        $request->merge([
            'titre_foncier_definitif' => $request->boolean('titre_foncier_definitif'),
        ]);

        $data = $request->validate([
            'type_construction' => ['required', 'string', 'max:100'],
            'description_projet' => ['nullable', 'string', 'max:1000'],
            'titre_foncier_definitif' => ['required', 'boolean'],
            'statut' => ['required', Rule::in(['en_attente', 'accepté', 'refusé'])],
            'motif_decision' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['statut'] === 'en_attente') {
            $data['date_decision'] = null;
            $data['agent_instructeur_id'] = null;
        } else {
            $data['date_decision'] = now();
            $data['agent_instructeur_id'] = $request->user()->id;
        }

        $demande_permis->update($data);

        return redirect()->route('details.permis', $demande_permis)
            ->with('status', 'Demande mise à jour.');
    }

    public function destroyDemande(DemandePermis $demande_permis)
    {
        Gate::authorize('delete', $demande_permis);
        $demande_permis->delete();

        return redirect()->route('demandes.index')
            ->with('status', 'Demande supprimée.');
    }

    public function restoreDemande(int $demande_permis)
    {
        $demande = DemandePermis::withTrashed()->findOrFail($demande_permis);
        abort_unless($demande->trashed(), 404);
        $demande->restore();

        return redirect()->route('details.permis', $demande)
            ->with('status', 'Demande restaurée.');
    }
}
