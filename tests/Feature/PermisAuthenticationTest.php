<?php

namespace Tests\Feature;

use Tests\TestCase;

class PermisAuthenticationTest extends TestCase
{
    public function test_visiteur_est_redirige_vers_la_connexion_avec_un_message_et_une_url_de_retour(): void
    {
        $response = $this->get(route('permis.create'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas(
            'status',
            'Connectez-vous pour demander un permis de construire.'
        );
        $response->assertSessionHas('url.intended', route('permis.create'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Connectez-vous pour demander un permis de construire.');
    }
}