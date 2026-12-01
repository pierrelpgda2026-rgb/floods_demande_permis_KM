<?php

namespace App\Models;

use App\Casts\Geometry;
use Illuminate\Database\Eloquent\Model;

class ZoneInondable extends Model
{
    protected $table = 'zones_inondables';

    protected $fillable = [
        'nom',
        'niveau_risque',
        'source',
        'geom',
    ];

    protected $casts = [
        'geom' => Geometry::class,
    ];
}