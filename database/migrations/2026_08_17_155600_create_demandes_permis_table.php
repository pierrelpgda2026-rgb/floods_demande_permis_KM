<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    DB::statement('
        CREATE TABLE demandes_permis (
            id BIGSERIAL PRIMARY KEY,
            parcelle_id BIGINT NOT NULL REFERENCES parcelles(id) ON DELETE CASCADE,
            demandeur_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
            agent_instructeur_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
            type_construction VARCHAR(255) NULL,
            description_projet TEXT NULL,
            en_zone_inondable BOOLEAN NOT NULL DEFAULT FALSE,
            niveau_risque_detecte VARCHAR(20) NULL,
            statut VARCHAR(20) NOT NULL DEFAULT \'en_attente\',
            motif_decision TEXT NULL,
            date_demande TIMESTAMP NOT NULL DEFAULT NOW(),
            date_decision TIMESTAMP NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )
    ');
    DB::statement("ALTER TABLE demandes_permis ADD CONSTRAINT chk_statut_permis CHECK (statut IN ('en_attente','accepté','refusé'))");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('demandes_permis');
}
};
