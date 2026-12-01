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
        CREATE TABLE historique (
            id BIGSERIAL PRIMARY KEY,
            user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
            action VARCHAR(255) NOT NULL,
            entite_type VARCHAR(100) NOT NULL,
            entite_id BIGINT NOT NULL,
            details JSONB NULL,
            created_at TIMESTAMP NOT NULL DEFAULT NOW()
        )
    ');
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('historique');
}
};
