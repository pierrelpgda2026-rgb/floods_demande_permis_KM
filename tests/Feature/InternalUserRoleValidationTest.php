<?php

namespace Tests\Feature;

use App\Enums\PieceDossier;
use App\Models\DemandePermis;
use App\Models\User;
use App\Models\PieceDossierFichier;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use Tests\TestCase;

class InternalUserRoleValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('email')->unique();
            $table->string('role')->default('citoyen');
            $table->string('name')->nullable();
        });
    }

    public function test_internal_user_endpoint_rejects_mairie_role(): void
    {
        $administrator = new User();
        $administrator->forceFill(['role' => 'administrateur']);

        $this->actingAs($administrator, 'sanctum')
            ->postJson('/api/users/internes', [
                'name' => 'Compte mairie interdit',
                'email' => 'mairie-role@example.test',
                'password' => 'password123',
                'role' => 'mairie',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('role');
    }

    public function test_administrator_can_access_admin_dashboard(): void
    {
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->string('statut')->nullable();
            $table->softDeletes();
        });
        Schema::create('inondations_declarees', function (Blueprint $table): void {
            $table->id();
            $table->string('statut')->nullable();
            $table->softDeletes();
        });
        Schema::create('historique', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('action')->nullable();
            $table->string('entite_type')->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->text('details')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        DB::table('historique')->insert([
            'user_id' => null,
            'action' => 'declaration_creee',
            'entite_type' => 'inondation_declaree',
            'entite_id' => 17,
            'details' => json_encode([
                'declarant' => 'Awa Dia',
                'informations' => ['niveau' => 'élevé'],
                'zone_inondable' => true,
                'precision' => null,
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ]);
        DB::table('historique')->insert([
            'user_id' => null,
            'action' => 'permis_cree',
            'entite_type' => 'permis',
            'entite_id' => 23,
            'details' => null,
            'created_at' => now()->subMinute(),
        ]);

        $administrator = new User();
        $administrator->forceFill(['role' => 'administrateur']);

        $this->actingAs($administrator)
            ->get('/dashboard/admin')
            ->assertOk()
            ->assertSee('Tableau de bord — Administration')
            ->assertSee(route('historique.index'), false)
            ->assertDontSee('Demandes de permis en attente')
            ->assertDontSee("Déclarations d'inondation à modérer")
            ->assertSee('Historique des 20 dernières actions')
            ->assertSee('Visiteur')
            ->assertSee('declaration_creee')
            ->assertSee('inondation_declaree #17')
            ->assertSee('details/declaration/17', false)
            ->assertSee('details/permis/23', false)
            ->assertSee('Détails')
            ->assertSee('declarant')
            ->assertSee('Awa Dia')
            ->assertSee('{"niveau":"élevé"}')
            ->assertSee('Oui')
            ->assertSee('—');
    }

    public function test_only_administrators_can_view_and_filter_the_full_history(): void
    {
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->string('statut')->nullable();
            $table->softDeletes();
        });
        Schema::create('inondations_declarees', function (Blueprint $table): void {
            $table->id();
            $table->string('statut')->nullable();
            $table->softDeletes();
        });
        Schema::create('historique', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action')->nullable();
            $table->string('entite_type')->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->text('details')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        $now = now();
        $entries = [];
        for ($index = 1; $index <= 51; $index++) {
            $entries[] = [
                'user_id' => null,
                'action' => 'declaration_creee',
                'entite_type' => 'inondation_declaree',
                'entite_id' => $index,
                'details' => null,
                'created_at' => $now->copy()->addMinutes($index),
            ];
        }
        $entries[] = [
            'user_id' => null,
            'action' => 'permis_cree',
            'entite_type' => 'demande_permis',
            'entite_id' => 52,
            'details' => null,
            'created_at' => $now->copy()->addHour(),
        ];
        DB::table('historique')->insert($entries);

        $administrator = new User();
        $administrator->forceFill(['role' => 'administrateur']);

        $this->actingAs($administrator)
            ->get(route('historique.index'))
            ->assertOk()
            ->assertSee('Historique des actions')
            ->assertSee('inondation_declaree #51')
            ->assertDontSee('inondation_declaree #1</td>', false);

        $this->get(route('historique.index', ['action' => 'declaration_creee', 'page' => 2]))
            ->assertOk()
            ->assertSee('inondation_declaree #1</td>', false)
            ->assertDontSee('demande_permis #52</td>', false);

        $agent = new User();
        $agent->forceFill(['role' => 'agent_instructeur']);

        $this->actingAs($agent)
            ->get(route('historique.index'))
            ->assertForbidden();
    }

    public function test_navigation_shows_role_dashboard_and_processing_links_only_to_staff(): void
    {
        $citizen = new User();
        $citizen->forceFill(['role' => 'citoyen']);
        $this->actingAs($citizen);

        $citizenMenu = view('components.navbar')->render();
        $this->assertStringContainsString('href="/dashboard/citoyen"', $citizenMenu);
        $this->assertStringNotContainsString('Modération', $citizenMenu);
        $this->assertStringNotContainsString('Instruction', $citizenMenu);
        $this->get(route('declarations.index'))->assertForbidden();
        $this->get(route('demandes.index'))->assertForbidden();

        Schema::create('quartiers', function (Blueprint $table): void {
            $table->id();
            $table->string('nom')->nullable();
        });
        Schema::create('inondations_declarees', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('quartier_id')->nullable();
            $table->text('geom')->nullable();
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('date_declaration')->nullable();
            $table->string('statut')->nullable();
            $table->string('nom_declarant')->nullable();
            $table->string('prenom_declarant')->nullable();
            $table->string('telephone_declarant')->nullable();
            $table->string('type_inondation')->nullable();
            $table->string('type_autre')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        DB::table('inondations_declarees')->insert([
            'statut' => 'en_attente',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parcelle_id')->nullable();
            $table->unsignedBigInteger('demandeur_id')->nullable();
            $table->unsignedBigInteger('agent_instructeur_id')->nullable();
            $table->string('type_construction')->nullable();
            $table->text('description_projet')->nullable();
            $table->boolean('en_zone_inondable')->default(false);
            $table->boolean('titre_foncier_definitif')->default(false);
            $table->string('niveau_risque_detecte')->nullable();
            $table->string('statut')->nullable();
            $table->text('motif_decision')->nullable();
            $table->timestamp('date_demande')->nullable();
            $table->timestamp('date_decision')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('demande_permis_id');
            $table->string('type_piece');
            $table->string('fichier_path');
            $table->timestamps();
        });
        DB::table('demandes_permis')->insert([
            'statut' => 'en_attente',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get('/details/declaration/1')->assertForbidden();
        $this->get('/details/permis/1')->assertForbidden();

        $agent = new User();
        $agent->forceFill(['role' => 'agent_instructeur']);
        $this->actingAs($agent);

        $agentMenu = view('components.navbar')->render();
        $this->assertStringContainsString('href="' . route('declarations.index') . '"', $agentMenu);
        $this->assertStringContainsString('href="' . route('demandes.index') . '"', $agentMenu);
        $this->assertStringNotContainsString('href="' . route('historique.index') . '"', $agentMenu);

        $administrator = new User();
        $administrator->forceFill(['role' => 'administrateur']);
        $this->actingAs($administrator);

        $administratorMenu = view('components.navbar')->render();
        $this->assertStringContainsString('href="' . route('declarations.index') . '"', $administratorMenu);
        $this->assertStringContainsString('href="' . route('demandes.index') . '"', $administratorMenu);
        $this->assertStringContainsString('href="' . route('historique.index') . '"', $administratorMenu);

        $agentDashboard = view('dashbord.agent', [
            'stats' => [
                'permis_en_attente' => 0,
                'declarations_a_moderer' => 0,
                'permis_acceptes_ce_mois' => 0,
                'permis_refuses_ce_mois' => 0,
            ],
        ])->render();
        $this->assertStringNotContainsString('Demandes de permis en attente', $agentDashboard);
        $this->assertStringNotContainsString('Déclarations d\'inondation en attente', $agentDashboard);
    }

    public function test_staff_pages_show_only_pending_declarations_and_permit_requests(): void
    {
        Schema::create('parcelles', function (Blueprint $table): void {
            $table->id();
            $table->binary('geom')->nullable();
        });
        Schema::create('inondations_declarees', function (Blueprint $table): void {
            $table->id();
            $table->string('statut');
            $table->string('type_inondation')->nullable();
            $table->string('type_autre')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('date_declaration')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parcelle_id')->nullable();
            $table->string('statut');
            $table->string('type_construction')->nullable();
            $table->boolean('en_zone_inondable')->default(false);
            $table->boolean('titre_foncier_definitif')->default(false);
            $table->string('niveau_risque_detecte')->nullable();
            $table->timestamp('date_demande')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('demande_permis_id');
            $table->string('type_piece');
            $table->string('fichier_path');
            $table->timestamps();
        });

        DB::table('inondations_declarees')->insert([
            ['statut' => 'en_attente', 'type_inondation' => 'pluie_intense', 'photo_path' => 'inondations/test.jpg', 'date_declaration' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['statut' => 'vérifiée', 'type_inondation' => 'canal_bouche', 'photo_path' => null, 'date_declaration' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);
        $geom = new Polygon([
            new LineString([
                new Point(14.8, -17.3),
                new Point(14.81, -17.3),
                new Point(14.81, -17.29),
                new Point(14.8, -17.3),
            ]),
        ], 4326);
        DB::table('parcelles')->insert(['id' => 1, 'geom' => $geom->toWkb()]);
        DB::table('demandes_permis')->insert([
            ['parcelle_id' => 1, 'statut' => 'en_attente', 'type_construction' => 'Habitation', 'date_demande' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['parcelle_id' => 1, 'statut' => 'accepté', 'type_construction' => 'Hangar', 'date_demande' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $administrator = new User();
        $administrator->forceFill(['role' => 'administrateur']);

        $this->actingAs($administrator)
            ->get(route('declarations.index'))
            ->assertOk()
            ->assertSee('Déclaration n° 1')
            ->assertSee('Pluies intenses')
            ->assertSee('src="http://localhost:8000/storage/inondations/test.jpg"', false)
            ->assertSee('alt="Photo de la déclaration 1"', false)
            ->assertDontSee('Déclaration n° 2');

        $this->get(route('demandes.index'))
            ->assertOk()
            ->assertDontSee('carte-instruction')
            ->assertDontSee('FeatureCollection')
            ->assertSee('Demande n° 1')
            ->assertSee('Habitation')
            ->assertSee('8 pièce(s) manquante(s)')
            ->assertDontSee('Demande n° 2');
    }

    public function test_staff_can_view_declaration_and_permit_details(): void
    {
        Schema::create('quartiers', function (Blueprint $table): void {
            $table->id();
            $table->string('nom');
        });
        Schema::create('parcelles', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('quartier_id')->nullable();
            $table->string('reference_cadastrale')->nullable();
            $table->binary('geom')->nullable();
        });
        Schema::create('inondations_declarees', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('quartier_id')->nullable();
            $table->text('geom')->nullable();
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('date_declaration')->nullable();
            $table->string('statut');
            $table->string('nom_declarant')->nullable();
            $table->string('prenom_declarant')->nullable();
            $table->string('telephone_declarant')->nullable();
            $table->string('type_inondation')->nullable();
            $table->string('type_autre')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parcelle_id')->nullable();
            $table->unsignedBigInteger('demandeur_id')->nullable();
            $table->unsignedBigInteger('agent_instructeur_id')->nullable();
            $table->string('type_construction')->nullable();
            $table->text('description_projet')->nullable();
            $table->boolean('en_zone_inondable')->default(false);
            $table->boolean('titre_foncier_definitif')->default(false);
            $table->string('niveau_risque_detecte')->nullable();
            $table->string('statut');
            $table->text('motif_decision')->nullable();
            $table->timestamp('date_demande')->nullable();
            $table->timestamp('date_decision')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('demande_permis_id');
            $table->string('type_piece');
            $table->string('fichier_path');
            $table->timestamps();
        });

        DB::table('quartiers')->insert(['id' => 1, 'nom' => 'Unité 7']);
        $geom = new Polygon([
            new LineString([
                new Point(14.8, -17.3),
                new Point(14.81, -17.3),
                new Point(14.81, -17.29),
                new Point(14.8, -17.3),
            ]),
        ], 4326);
        DB::table('parcelles')->insert([
            'id' => 1,
            'quartier_id' => 1,
            'reference_cadastrale' => 'KM-204',
            'geom' => $geom->toWkb(),
        ]);
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Awa Ndiaye',
            'email' => 'awa@example.test',
            'role' => 'citoyen',
        ]);
        DB::table('inondations_declarees')->insert([
            'id' => 1,
            'quartier_id' => 1,
            'description' => 'Rue inondée',
            'date_declaration' => now(),
            'statut' => 'en_attente',
            'nom_declarant' => 'Ndiaye',
            'prenom_declarant' => 'Awa',
            'telephone_declarant' => '+221 77 000 00 00',
            'type_inondation' => 'pluie_intense',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('demandes_permis')->insert([
            'id' => 1,
            'parcelle_id' => 1,
            'demandeur_id' => 1,
            'type_construction' => 'Habitation',
            'statut' => 'accepté',
            'date_demande' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $agent = new User();
        $agent->forceFill(['role' => 'agent_instructeur']);

        $this->actingAs($agent)
            ->get(route('details.declaration', 1))
            ->assertOk()
            ->assertSee('Awa')
            ->assertSee('Ndiaye')
            ->assertSee('+221 77 000 00 00')
            ->assertSee('Unité 7');

        $this->get(route('details.permis', 1))
            ->assertOk()
            ->assertSee('id="carte-parcelle"', false)
            ->assertSee('Coordonnées du centre : 14.806667, -17.296667')
            ->assertSee('Habitation')
            ->assertSee('KM-204')
            ->assertSee('Unité 7')
            ->assertSee('Accepté')
            ->assertSee('Demande écrite adressée au maire');

        DB::table('demandes_permis')->where('id', 1)->update(['statut' => 'en_attente']);
        $this->get(route('dashboard.instruire-permis', 1))
            ->assertRedirect(route('details.permis', 1));
    }

    public function test_bail_provision_is_required_only_without_definitive_land_title(): void
    {
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->boolean('titre_foncier_definitif')->default(false);
            $table->softDeletes();
        });
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('demande_permis_id');
            $table->string('type_piece');
            $table->string('fichier_path');
            $table->timestamps();
        });

        DB::table('demandes_permis')->insert([
            ['id' => 1, 'titre_foncier_definitif' => false],
            ['id' => 2, 'titre_foncier_definitif' => true],
        ]);

        $withoutTitle = DemandePermis::findOrFail(1);
        $withTitle = DemandePermis::findOrFail(2);

        $this->assertContains(PieceDossier::ProvisionBail->libelle(), $withoutTitle->piecesManquantes());
        $this->assertNotContains(PieceDossier::ProvisionBail->libelle(), $withTitle->piecesManquantes());
        $this->assertNotContains(PieceDossier::PreuvePaiement->libelle(), $withoutTitle->piecesManquantes());
        $this->assertCount(8, $withoutTitle->piecesManquantes());
        $this->assertCount(7, $withTitle->piecesManquantes());
    }

    public function test_private_piece_download_is_restricted_to_staff_and_bound_to_its_permit(): void
    {
        Schema::create('demandes_permis', function (Blueprint $table): void {
            $table->id();
            $table->softDeletes();
        });
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('demande_permis_id');
            $table->string('type_piece');
            $table->string('fichier_path');
            $table->timestamps();
        });
        DB::table('demandes_permis')->insert([['id' => 1], ['id' => 2]]);

        Storage::fake('local');
        Storage::disk('local')->put('dossiers/1/titre.pdf', 'private-document');
        DB::table('pieces_dossier_fichiers')->insert([
            'id' => 1,
            'demande_permis_id' => 1,
            'type_piece' => PieceDossier::TitrePropriete->value,
            'fichier_path' => 'dossiers/1/titre.pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $citizen = new User();
        $citizen->forceFill(['role' => 'citoyen']);
        $this->actingAs($citizen)
            ->get(route('permis.piece.download', [1, 1]))
            ->assertForbidden();

        $agent = new User();
        $agent->forceFill(['role' => 'agent_instructeur']);
        $this->actingAs($agent)
            ->get(route('permis.piece.download', [1, 1]))
            ->assertOk()
            ->assertDownload('titre.pdf');

        $this->get(route('permis.piece.download', [2, 1]))
            ->assertNotFound();
    }
}