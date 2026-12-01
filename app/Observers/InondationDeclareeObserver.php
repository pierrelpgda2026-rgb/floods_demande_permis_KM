<?php

namespace App\Observers;

use App\Models\InondationDeclaree;
use App\Models\Historique;
use Illuminate\Support\Facades\Auth;

class InondationDeclareeObserver
{
    public function created(InondationDeclaree $inondation): void
    {
        Historique::create([
            'user_id' => auth()->id(),
            'action' => 'inondation_declaree',
            'entite_type' => 'inondation_declaree',
            'entite_id' => $inondation->id,
            'details' => [
                'declarant' => trim(($inondation->prenom_declarant ?? '') . ' ' . ($inondation->nom_declarant ?? '')) ?: 'Anonyme',
                'quartier_id' => $inondation->quartier_id,
                'statut' => $inondation->statut,
            ],
        ]);
    }

    public function updated(InondationDeclaree $inondation): void
    {
        if ($inondation->isDirty('statut') || $inondation->isDirty('motif_rejet')) {
            Historique::create([
                'user_id' => auth()->id(),
                'action' => 'inondation_moderee',
                'entite_type' => 'inondation_declaree',
                'entite_id' => $inondation->id,
                'details' => [
                    'ancien_statut' => $inondation->getOriginal('statut'),
                    'statut' => $inondation->statut,
                    'motif' => $inondation->statut === 'rejetée' ? $inondation->motif_rejet : null,
                ],
            ]);
        } else {
            $champs = array_values(array_diff(
                array_keys($inondation->getChanges()),
                ['updated_at']
            ));

            if ($champs !== []) {
                Historique::create([
                    'user_id' => auth()->id(),
                    'action' => 'inondation_modifiee',
                    'entite_type' => 'inondation_declaree',
                    'entite_id' => $inondation->id,
                    'details' => ['champs_modifies' => $champs],
                ]);
            }
        }
    }

    public function deleted(InondationDeclaree $inondation): void
    {
        Historique::create([
            'user_id' => auth()->id(),
            'action' => 'inondation_supprimee',
            'entite_type' => 'inondation_declaree',
            'entite_id' => $inondation->id,
            'details' => ['supprime_le' => $inondation->deleted_at?->toDateTimeString()],
        ]);
    }

    public function restored(InondationDeclaree $inondation): void
    {
        Historique::create([
            'user_id' => auth()->id(),
            'action' => 'inondation_restaurée',
            'entite_type' => 'inondation_declaree',
            'entite_id' => $inondation->id,
            'details' => ['restauree_le' => now()->toDateTimeString()],
        ]);
    }
}