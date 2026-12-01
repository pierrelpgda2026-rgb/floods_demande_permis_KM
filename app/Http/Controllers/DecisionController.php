<?php

namespace App\Http\Controllers;

use App\Models\DemandePermis;
use App\Models\InondationDeclaree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DecisionController extends Controller
{
    public function declaration(Request $request, InondationDeclaree $inondation_declaree)
    {
        Gate::authorize('update', $inondation_declaree);

        $data = $request->validate([
            'statut' => ['required', Rule::in(['vérifiée', 'rejetée'])],
            'motif_rejet' => ['required_if:statut,rejetée', 'nullable', 'string', 'min:10', 'max:1000'],
        ], [
            'motif_rejet.required_if' => 'Le motif est obligatoire pour rejeter une déclaration.',
            'motif_rejet.min' => 'Le motif doit contenir au moins 10 caractères.',
        ]);

        $inondation_declaree->update([
            'statut' => $data['statut'],
            'motif_rejet' => $data['statut'] === 'rejetée' ? $data['motif_rejet'] : null,
        ]);

        return redirect()->route('details.declaration', $inondation_declaree)
            ->with('status', 'Décision enregistrée.');
    }

    public function demande(Request $request, DemandePermis $demande_permis)
    {
        Gate::authorize('update', $demande_permis);

        $data = $request->validate([
            'statut' => ['required', Rule::in(['accepté', 'refusé'])],
            'motif_decision' => ['required_if:statut,refusé', 'nullable', 'string', 'min:10', 'max:1000'],
        ], [
            'motif_decision.required_if' => 'Le motif est obligatoire pour refuser une demande.',
            'motif_decision.min' => 'Le motif doit contenir au moins 10 caractères.',
        ]);

        $demande_permis->update([
            'statut' => $data['statut'],
            'motif_decision' => $data['statut'] === 'refusé' ? $data['motif_decision'] : null,
            'agent_instructeur_id' => $request->user()->id,
            'date_decision' => now(),
        ]);

        return redirect()->route('details.permis', $demande_permis)
            ->with('status', 'Décision enregistrée.');
    }
}
