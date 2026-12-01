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
        CREATE TABLE parcelles (
            id BIGSERIAL PRIMARY KEY,
            reference_cadastrale VARCHAR(255) NULL,
            quartier_id BIGINT NULL REFERENCES quartiers(id) ON DELETE SET NULL,
            proprietaire VARCHAR(255) NULL,
            geom geometry(Polygon, 4326),
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )
    ');
    DB::statement('CREATE INDEX parcelles_geom_idx ON parcelles USING GIST (geom)');
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('parcelles');
}
};
