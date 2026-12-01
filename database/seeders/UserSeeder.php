<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Système',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'administrateur',
        ]);

        User::create([
            'name' => 'Administrateur municipal',
            'email' => 'administrateur-municipal@test.com',
            'password' => Hash::make('password'),
            'role' => 'administrateur',
        ]);

        User::create([
            'name' => 'Agent Fatou Ndiaye',
            'email' => 'agent@test.com',
            'password' => Hash::make('password'),
            'role' => 'agent_instructeur',
        ]);

        User::create([
            'name' => 'Citoyen Moussa Diop',
            'email' => 'citoyen@test.com',
            'password' => Hash::make('password'),
            'role' => 'citoyen',
        ]);
    }
}