<?php

namespace App\Observers;

use App\Models\DemandePermis;
use App\Models\Historique;
use Illuminate\Support\Facades\Auth;

class DemandePermisObserver
{
    public function created(DemandePermis $demande): void
    {
        Historique::create([
            'user_id' => Auth::id(),
            'action' => 'permis_cree',
            'entite_type' => 'permis',
            'entite_id' => $demande->id,
            'details' => [
                'parcelle_id' => $demande->parcelle_id,
                'demandeur_id' => $demande->demandeur_id,
                'saisi_par_administrateur' => Auth::id() !== $demande->demandeur_id
                    && Auth::user()?->role === 'administrateur',
                'en_zone_inondable' => $demande->en_zone_inondable,
            ],
        ]);
    }

    public function updated(DemandePermis $demande): void
    {
        if ($demande->isDirty('statut')) {
            Historique::create([
                'user_id' => Auth::id(),
                'action' => 'permis_decision',
                'entite_type' => 'permis',
                'entite_id' => $demande->id,
                'details' => ['statut' => $demande->statut, 'motif' => $demande->motif_decision],
            ]);
        } else {
            $champs = array_values(array_diff(
                array_keys($demande->getChanges()),
                ['updated_at']
            ));

            if ($champs !== []) {
                Historique::create([
                    'user_id' => Auth::id(),
                    'action' => 'permis_modifie',
                    'entite_type' => 'permis',
                    'entite_id' => $demande->id,
                    'details' => ['champs_modifies' => $champs],
                ]);
            }
        }
    }

    public function deleted(DemandePermis $demande): void
    {
        Historique::create([
            'user_id' => Auth::id(),
            'action' => 'permis_supprime',
            'entite_type' => 'permis',
            'entite_id' => $demande->id,
            'details' => ['supprime_le' => $demande->deleted_at?->toDateTimeString()],
        ]);
    }

    public function restored(DemandePermis $demande): void
    {
        Historique::create([
            'user_id' => Auth::id(),
            'action' => 'permis_restaure',
            'entite_type' => 'permis',
            'entite_id' => $demande->id,
            'details' => ['restaure_le' => now()->toDateTimeString()],
        ]);
    }
}