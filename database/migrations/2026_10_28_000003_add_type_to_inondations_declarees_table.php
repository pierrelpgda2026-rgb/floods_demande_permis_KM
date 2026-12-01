<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->string('type_inondation', 50)->nullable()->after('description');
            $table->string('type_autre', 100)->nullable()->after('type_inondation');
        });
    }

    public function down(): void
    {
        Schema::table('inondations_declarees', function (Blueprint $table) {
            $table->dropColumn(['type_inondation', 'type_autre']);
        });
    }
};
