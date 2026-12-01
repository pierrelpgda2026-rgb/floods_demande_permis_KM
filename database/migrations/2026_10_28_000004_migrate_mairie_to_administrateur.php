<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'mairie')
            ->update(['role' => 'administrateur']);
    }

    public function down(): void
    {
        // Non réversible : les anciens comptes mairie ne sont pas identifiables.
    }
};