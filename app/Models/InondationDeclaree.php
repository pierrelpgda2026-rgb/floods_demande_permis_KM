<?php

namespace App\Models;

use App\Enums\TypeInondation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use MatanYadaev\EloquentSpatial\GeometryCast;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class InondationDeclaree extends Model
{
    use HasSpatial;
    use SoftDeletes;

    protected $table = 'inondations_declarees';

    protected $fillable = [
        'user_id',
        'enregistre_par_id',
        'quartier_id',
        'code_suivi',
        'canal',
        'geom',
        'description',
        'type_inondation',
        'type_autre',
        'photo_path',
        'date_declaration',
        'statut',
        'motif_rejet',
        'nom_declarant',
        'prenom_declarant',
        'telephone_declarant',
    ];

    protected $hidden = [
        'telephone_declarant',
        'code_suivi',
    ];

    protected $casts = [
        'geom' => GeometryCast::class . ':' . Point::class,
        'date_declaration' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quartier(): BelongsTo
    {
        return $this->belongsTo(Quartier::class, 'quartier_id');
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par_id');
    }

    public function getTypeLabelAttribute(): string
    {
        if (empty($this->type_inondation)) {
            return 'Non renseigné';
        }

        if ($this->type_inondation === 'autre') {
            return $this->type_autre ?: 'Autre';
        }

        try {
            return TypeInondation::from($this->type_inondation)->libelle();
        } catch (\ValueError $e) {
            return $this->type_autre ?: 'Autre';
        }
    }
}