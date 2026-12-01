<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class GeometryPoint implements CastsAttributes
{
    public function get(Model $model, string $key, $value, array $attributes)
    {
        if (!$value) return null;
        return json_decode($value);
    }

    public function set(Model $model, string $key, $value, array $attributes)
    {
        if (is_array($value) && isset($value['latitude']) && isset($value['longitude'])) {
            return DB::raw("ST_GeomFromText('POINT({$value['longitude']} {$value['latitude']})', 4326)");
        }
        if (is_array($value) && $value['type'] === 'Point') {
            $lon = $value['coordinates'][0];
            $lat = $value['coordinates'][1];
            return DB::raw("ST_GeomFromText('POINT($lon $lat)', 4326)");
        }
        return $value;
    }
}