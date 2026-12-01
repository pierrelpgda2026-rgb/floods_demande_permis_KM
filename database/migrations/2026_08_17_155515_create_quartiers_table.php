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
        CREATE TABLE quartiers (
            id BIGSERIAL PRIMARY KEY,
            nom VARCHAR(255) NOT NULL,
            geom geometry(MultiPolygon, 4326),
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )
    ');
    DB::statement('CREATE INDEX quartiers_geom_idx ON quartiers USING GIST (geom)');
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('quartiers');
}
};
