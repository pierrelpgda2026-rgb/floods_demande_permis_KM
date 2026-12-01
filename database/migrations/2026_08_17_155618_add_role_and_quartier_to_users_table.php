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
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('citoyen');
        $table->foreignId('quartier_id')->nullable()->constrained('quartiers')->nullOnDelete();
    });
    DB::statement("ALTER TABLE users ADD CONSTRAINT chk_role CHECK (role IN ('administrateur','mairie','agent_instructeur','citoyen'))");
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('quartier_id');
        $table->dropColumn('role');
    });
}
};
