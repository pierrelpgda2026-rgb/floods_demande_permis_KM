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
        CREATE TABLE inondations_declarees (
            id BIGSERIAL PRIMARY KEY,
            user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
            quartier_id BIGINT NULL REFERENCES quartiers(id) ON DELETE SET NULL,
            geom geometry(Point, 4326),
            description TEXT NULL,
            photo_path VARCHAR(255) NULL,
            date_declaration TIMESTAMP NOT NULL DEFAULT NOW(),
            statut VARCHAR(20) NOT NULL DEFAULT \'en_attente\',
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )
    ');
    DB::statement('CREATE INDEX inondations_declarees_geom_idx ON inondations_declarees USING GIST (geom)');
    DB::statement("ALTER TABLE inondations_declarees ADD CONSTRAINT chk_statut_inondation CHECK (statut IN ('en_attente','vérifiée','rejetée'))");
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('inondations_declarees');
}
};
