<?php

namespace App\Models;

use App\Casts\Geometry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quartier extends Model
{
    protected $table = 'quartiers';

    protected $fillable = [
        'nom',
        'geom',
    ];

    protected $casts = [
        'geom' => Geometry::class,
    ];

    public function parcelles(): HasMany
    {
        return $this->hasMany(Parcelle::class, 'quartier_id');
    }

    public function inondationsDeclarees(): HasMany
    {
        return $this->hasMany(InondationDeclaree::class, 'quartier_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'quartier_id');
    }

    public static function contenant(array $point): ?self
{
    $wkt = "POINT({$point['coordinates'][0]} {$point['coordinates'][1]})";

    return static::whereRaw(
        'ST_Contains(geom, ST_GeomFromText(?, 4326))',
        [$wkt]
    )->first();
}
}