<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class Geometry implements CastsAttributes
{
    /**
     * Convertit la valeur PostGIS (WKB) en tableau GeoJSON lisible en PHP.
     */
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return null;
        }

        $geojson = DB::selectOne('SELECT ST_AsGeoJSON(?) AS geojson', [$value])->geojson;

        return json_decode($geojson, true);
    }

    /**
     * Convertit un tableau GeoJSON (envoyé par le formulaire / la carte Leaflet)
     * en expression SQL que PostGIS comprend.
     */
    public function set($model, string $key, $value, array $attributes)
{
    if (is_null($value)) {
        return [$key => null];
    }

    $geojson = is_string($value) ? $value : json_encode($value);
    $escaped = str_replace("'", "''", $geojson);

    return [$key => new Expression("ST_GeomFromGeoJSON('" . $escaped . "')")];
}
}