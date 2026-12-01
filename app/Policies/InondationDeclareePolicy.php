<?php

namespace App\Policies;

use App\Models\InondationDeclaree;
use App\Models\User;

class InondationDeclareePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['administrateur', 'agent_instructeur', 'citoyen']);
    }

    public function view(User $user, InondationDeclaree $inondation): bool
    {
        // Les administrateurs et agents voient toutes les déclarations.
        if (in_array($user->role, ['administrateur', 'agent_instructeur'])) {
            return true;
        }
        // Citoyen ne voit que ses propres déclarations
        return $user->id === $inondation->user_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['citoyen', 'administrateur']);
    }

    public function update(User $user, InondationDeclaree $inondation): bool
    {
        return $user->role === 'administrateur'
            || ($user->role === 'agent_instructeur' && $inondation->statut === 'en_attente');
    }

    public function delete(User $user, InondationDeclaree $inondation): bool
    {
        return $user->role === 'administrateur';
    }
}