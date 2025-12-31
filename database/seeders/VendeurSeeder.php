<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendeurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'Ma Super Entreprise',
        'email' => 'vendeur@test.com',
        'password' => Hash::make('password123'), // Mot de passe sécurisé
        'telephone' => '0123456789',
        'adresse' => '10 Rue du Commerce, Paris',
        'rcs_siret' => '123 456 789 0001',
    ]);
}
}
