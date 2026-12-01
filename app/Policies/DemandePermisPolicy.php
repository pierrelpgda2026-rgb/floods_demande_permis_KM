<?php

namespace App\Policies;

use App\Models\DemandePermis;
use App\Models\User;

class DemandePermisPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['administrateur', 'agent_instructeur', 'citoyen']);
    }

    public function view(User $user, DemandePermis $demande): bool
    {
        // Les administrateurs voient toutes les demandes.
        if ($user->role === 'administrateur') {
            return true;
        }
        // Agent instructeur voit toutes les demandes
        if ($user->role === 'agent_instructeur') {
            return true;
        }
        // Citoyen ne voit que ses propres demandes
        return $user->id === $demande->demandeur_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['citoyen', 'administrateur']);
    }

    public function update(User $user, DemandePermis $demande): bool
    {
        return $user->role === 'administrateur'
            || ($user->role === 'agent_instructeur' && $demande->statut === 'en_attente');
    }
    

    public function delete(User $user, DemandePermis $demande): bool
    {
        return $user->role === 'administrateur';
    }
}