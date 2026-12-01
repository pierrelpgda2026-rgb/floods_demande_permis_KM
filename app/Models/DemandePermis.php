<?php

namespace App\Models;

use App\Enums\PieceDossier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandePermis extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'demandes_permis';

    protected $fillable = [
        'parcelle_id',
        'demandeur_id',
        'agent_instructeur_id',
        'type_construction',
        'description_projet',
        'titre_foncier_definitif',
        'en_zone_inondable',
        'niveau_risque_detecte',
        'statut',
        'motif_decision',
        'date_demande',
        'date_decision',
    ];

    protected $casts = [
        'en_zone_inondable' => 'boolean',
        'titre_foncier_definitif' => 'boolean',
        'date_demande' => 'datetime',
        'date_decision' => 'datetime',
    ];

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class, 'parcelle_id');
    }

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function agentInstructeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_instructeur_id');
    }

    public function pieces(): HasMany
    {
        return $this->hasMany(PieceDossierFichier::class, 'demande_permis_id');
    }

    public function piecesManquantes(): array
    {
        $fournies = $this->pieces->pluck('type_piece')->all();

        return collect(PieceDossier::cases())
            ->filter(fn (PieceDossier $piece) => $piece->estObligatoire($this->titre_foncier_definitif))
            ->reject(fn (PieceDossier $piece) => in_array($piece->value, $fournies, true))
            ->map(fn (PieceDossier $piece) => $piece->libelle())
            ->values()
            ->all();
    }

    public function dossierComplet(): bool
    {
        return empty($this->piecesManquantes());
    }
}