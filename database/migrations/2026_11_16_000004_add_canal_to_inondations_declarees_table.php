<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table): void {
            $table->string('canal', 20)->default('en_ligne');
            $table->foreignId('enregistre_par_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('enregistre_par_id');
            $table->dropColumn('canal');
        });
    }
};
