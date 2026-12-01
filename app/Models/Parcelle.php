<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ZoneInondable;
use Illuminate\Support\Collection;
use MatanYadaev\EloquentSpatial\GeometryCast;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class Parcelle extends Model
{
    use HasFactory;

    use HasSpatial;

    protected $table = 'parcelles';

    protected $fillable = [
        'reference_cadastrale',
        'quartier_id',
        'proprietaire',
        'type_construction',
        'description_projet',
        'geom',
    ];

    protected $casts = [
        'geom' => GeometryCast::class . ':' . Polygon::class,
    ];

    public function quartier(): BelongsTo
    {
        return $this->belongsTo(Quartier::class, 'quartier_id');
    }

    public function demandesPermis(): HasMany
    {
        return $this->hasMany(DemandePermis::class, 'parcelle_id');
    }

    public function zonesInondablesIntersectees(): Collection
{
    return ZoneInondable::whereRaw(
        'ST_Intersects(geom, (SELECT geom FROM parcelles WHERE id = ?))',
        [$this->id]
    )->get();
}

public function estEnZoneInondable(): bool
{
    return $this->zonesInondablesIntersectees()->isNotEmpty();
}

public function niveauRisqueDetecte(): ?string
{
    $zones = $this->zonesInondablesIntersectees();

    if ($zones->isEmpty()) {
        return null;
    }

    // Si la parcelle chevauche plusieurs zones, on retient le niveau le plus élevé
    $ordre = ['faible' => 1, 'moyen' => 2, 'élevé' => 3];

    return $zones
        ->sortByDesc(fn ($zone) => $ordre[$zone->niveau_risque] ?? 0)
        ->first()
        ->niveau_risque;
}
}