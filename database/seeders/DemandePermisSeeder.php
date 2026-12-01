<?php

namespace Database\Seeders;

use App\Models\DemandePermis;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemandePermisSeeder extends Seeder
{
    public function run(): void
    {
        $parcelles = Parcelle::query()
            ->whereNotNull('geom')
            ->whereRaw("ST_X(ST_Centroid(geom)) BETWEEN -17.34 AND -17.27")
            ->whereRaw("ST_Y(ST_Centroid(geom)) BETWEEN 14.75 AND 14.82")
            ->orderBy('id')
            ->limit(4)
            ->get();

        if ($parcelles->isEmpty()) {
            throw new \RuntimeException('Aucune parcelle de Keur Massar disponible pour créer les demandes de permis.');
        }

        $demandeurId = User::where('role', 'citoyen')->value('id');
        $agentId = User::where('role', 'agent_instructeur')->value('id');
        $demandes = [
            [
                'type_construction' => 'Habitation R+1',
                'description_projet' => 'Construction d’une maison familiale.',
                'statut' => 'en_attente',
            ],
            [
                'type_construction' => 'Extension d’habitation',
                'description_projet' => 'Extension d’une habitation existante pour créer deux chambres supplémentaires.',
                'statut' => 'accepté',
            ],
            [
                'type_construction' => 'Commerce de proximité',
                'description_projet' => 'Aménagement d’un petit commerce de services au rez-de-chaussée.',
                'statut' => 'en_attente',
            ],
            [
                'type_construction' => 'Habitation R+2',
                'description_projet' => 'Projet de logement familial sur deux niveaux.',
                'statut' => 'refusé',
            ],
        ];

        foreach ($parcelles as $index => $parcelle) {
            $risque = $parcelle->niveauRisqueDetecte();
            $demande = $demandes[$index % count($demandes)];

            DemandePermis::create([
                'parcelle_id' => $parcelle->id,
                'demandeur_id' => $demandeurId,
                'agent_instructeur_id' => $agentId,
                'type_construction' => $demande['type_construction'],
                'description_projet' => $demande['description_projet'],
                'en_zone_inondable' => $risque !== null,
                'niveau_risque_detecte' => $risque,
                'statut' => $demande['statut'],
                'motif_decision' => $demande['statut'] === 'refusé'
                    ? 'Parcelle située dans une zone présentant un risque d’inondation.'
                    : null,
                'date_demande' => now(),
                'date_decision' => $demande['statut'] === 'en_attente' ? null : now(),
            ]);
        }
    }
}