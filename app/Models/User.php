<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'quartier_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function quartier(): BelongsTo
{
    return $this->belongsTo(Quartier::class, 'quartier_id');
}

public function inondationsDeclarees(): HasMany
{
    return $this->hasMany(InondationDeclaree::class, 'user_id');
}

public function demandesPermis(): HasMany
{
    return $this->hasMany(DemandePermis::class, 'demandeur_id');
}

public function permisInstruits(): HasMany
{
    return $this->hasMany(DemandePermis::class, 'agent_instructeur_id');
}

public function historique(): HasMany
{
    return $this->hasMany(Historique::class, 'user_id');
}
}
