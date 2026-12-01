<?php

namespace Database\Seeders;

use App\Models\InondationDeclaree;
use App\Models\Quartier;
use App\Models\User;
use Illuminate\Database\Seeder;

class InondationDeclareeSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::where('role', 'citoyen')->value('id');

        $declarations = [
            [
                'coordinates' => [-17.318, 14.778],
                'description' => 'Accumulation importante d’eau dans la rue après une forte pluie.',
                'statut' => 'en_attente',
            ],
            [
                'coordinates' => [-17.305, 14.786],
                'description' => 'Route difficilement praticable à cause des eaux de ruissellement.',
                'statut' => 'vérifiée',
            ],
            [
                'coordinates' => [-17.292, 14.768],
                'description' => 'Inondation signalée près des habitations, circulation interrompue.',
                'statut' => 'en_attente',
            ],
            [
                'coordinates' => [-17.331, 14.797],
                'description' => 'Caniveau débordé et accès au quartier perturbé après les pluies.',
                'statut' => 'rejetée',
            ],
        ];

        foreach ($declarations as $declaration) {
            $point = [
                'type' => 'Point',
                'coordinates' => $declaration['coordinates'],
            ];

            $quartier = Quartier::contenant($point);

            InondationDeclaree::create([
                'user_id' => $userId,
                'quartier_id' => $quartier?->id,
                'geom' => $point,
                'description' => $declaration['description'],
                'statut' => $declaration['statut'],
            ]);
        }
    }
}