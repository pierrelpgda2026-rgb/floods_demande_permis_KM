<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT chk_role');
        DB::statement("ALTER TABLE users ADD CONSTRAINT chk_role CHECK (role IN ('administrateur','agent_instructeur','citoyen'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT chk_role');
        DB::statement("ALTER TABLE users ADD CONSTRAINT chk_role CHECK (role IN ('administrateur','mairie','agent_instructeur','citoyen'))");
    }
};