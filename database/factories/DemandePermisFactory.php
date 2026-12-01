<?php

namespace Database\Factories;

use App\Models\DemandePermis;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DemandePermis>
 */
class DemandePermisFactory extends Factory
{
    protected $model = DemandePermis::class;

    public function definition(): array
    {
        return [
            'parcelle_id' => Parcelle::factory(),
            'demandeur_id' => User::factory(),
            'type_construction' => 'Habitation',
            'description_projet' => 'Projet de test',
            'titre_foncier_definitif' => false,
            'en_zone_inondable' => false,
            'niveau_risque_detecte' => null,
            'statut' => 'en_attente',
            'date_demande' => now(),
        ];
    }
}