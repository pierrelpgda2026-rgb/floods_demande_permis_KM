<?php

namespace Database\Factories;

use App\Models\Parcelle;
use Illuminate\Database\Eloquent\Factories\Factory;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;

/**
 * @extends Factory<Parcelle>
 */
class ParcelleFactory extends Factory
{
    protected $model = Parcelle::class;

    public function definition(): array
    {
        $lineString = new LineString([
            new Point(14.758, -17.392),
            new Point(14.758, -17.390),
            new Point(14.760, -17.390),
            new Point(14.760, -17.392),
            new Point(14.758, -17.392),
        ]);

        return [
            'geom' => new Polygon([$lineString]),
            'type_construction' => 'Habitation',
            'description_projet' => 'Projet de test',
            'reference_cadastrale' => fake()->unique()->bothify('TEST-###'),
            'proprietaire' => fake()->name(),
        ];
    }
}