<?php

namespace App\Policies;

use App\Models\User;

class ParcellePolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, ['citoyen', 'administrateur'], true);
    }
}