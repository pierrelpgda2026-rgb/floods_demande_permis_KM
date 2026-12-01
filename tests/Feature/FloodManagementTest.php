<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Quartier;
use App\Models\Parcelle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FloodManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_citoyen_peut_declarer_inondation()
    {
        $citoyen = User::factory()->create(['role' => 'citoyen']);

        $response = $this->actingAs($citoyen)->postJson('/api/inondations-declarees', [
            'latitude' => 14.79,
            'longitude' => -17.32,
            'description' => 'Route inondée',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('inondations_declarees', [
            'user_id' => $citoyen->id,
            'description' => 'Route inondée',
        ]);
    }

    public function test_visiteur_peut_declarer_inondation_sans_compte_avec_coordonnees_personnelles()
    {
        $response = $this->postJson('/api/inondations-declarees', [
            'latitude' => 14.79,
            'longitude' => -17.32,
            'description' => 'Route inondée devant l’école',
            'nom' => 'Diop',
            'prenom' => 'Awa',
            'telephone' => '+221771234567',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('description', 'Route inondée devant l’école')
            ->assertJsonMissingPath('telephone_declarant');

        $this->assertDatabaseHas('inondations_declarees', [
            'user_id' => null,
            'nom_declarant' => 'Diop',
            'prenom_declarant' => 'Awa',
            'telephone_declarant' => '+221771234567',
            'description' => 'Route inondée devant l’école',
        ]);
    }

    public function test_agent_peut_instruire_permis()
    {
        $agent = User::factory()->create(['role' => 'agent_instructeur']);
        $demande = \App\Models\DemandePermis::factory()->create(['statut' => 'en_attente']);

        $response = $this->actingAs($agent)->putJson("/api/demandes-permis/{$demande->id}", [
            'statut' => 'accepté',
            'motif_decision' => 'Approuvé',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('demandes_permis', [
            'id' => $demande->id,
            'statut' => 'accepté',
        ]);
    }

    public function test_citoyen_ne_voit_que_ses_demandes()
    {
        $citoyen1 = User::factory()->create(['role' => 'citoyen']);
        $citoyen2 = User::factory()->create(['role' => 'citoyen']);

        \App\Models\DemandePermis::factory()->create(['demandeur_id' => $citoyen1->id]);
        \App\Models\DemandePermis::factory()->create(['demandeur_id' => $citoyen2->id]);

        $response = $this->actingAs($citoyen1)->getJson('/api/demandes-permis');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json()));
    }
}