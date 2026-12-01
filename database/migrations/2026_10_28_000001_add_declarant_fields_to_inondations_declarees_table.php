<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('nom_declarant')->nullable()->after('user_id');
            $table->string('prenom_declarant')->nullable()->after('nom_declarant');
            $table->string('telephone_declarant', 20)->nullable()->after('prenom_declarant');
        });

        Schema::table('historique', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->dropColumn(['nom_declarant', 'prenom_declarant', 'telephone_declarant']);
        });
    }
};
