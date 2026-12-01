<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pieces_dossier_fichiers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('demande_permis_id')->constrained('demandes_permis')->cascadeOnDelete();
            $table->string('type_piece', 50);
            $table->string('fichier_path');
            $table->timestamps();
            $table->unique(['demande_permis_id', 'type_piece']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pieces_dossier_fichiers');
    }
};