<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PieceDossierFichier extends Model
{
    protected $table = 'pieces_dossier_fichiers';

    protected $fillable = [
        'demande_permis_id',
        'type_piece',
        'fichier_path',
    ];

    public function demandePermis(): BelongsTo
    {
        return $this->belongsTo(DemandePermis::class, 'demande_permis_id');
    }
}