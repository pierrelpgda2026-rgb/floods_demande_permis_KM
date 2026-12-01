<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->string('code_suivi', 8)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->dropColumn('code_suivi');
        });
    }
};
