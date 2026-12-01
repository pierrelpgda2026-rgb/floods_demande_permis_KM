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
    DB::statement("
        CREATE TABLE zones_inondables (
            id BIGSERIAL PRIMARY KEY,
            nom VARCHAR(255) NOT NULL,
            niveau_risque VARCHAR(20) NOT NULL DEFAULT 'moyen',
            source VARCHAR(255) NULL,
            geom geometry(MultiPolygon, 4326),
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )
    ");
    DB::statement('CREATE INDEX zones_inondables_geom_idx ON zones_inondables USING GIST (geom)');
    DB::statement("ALTER TABLE zones_inondables ADD CONSTRAINT chk_niveau_risque CHECK (niveau_risque IN ('faible','moyen','élevé'))");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('zones_inondables');
}
};
