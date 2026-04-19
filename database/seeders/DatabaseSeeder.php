<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte Admin
        User::create([
            'name'     => 'Admin BarberBook',
            'email'    => 'admin@barberbook.cm',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Compte client de test
        User::create([
            'name'     => 'Client Test',
            'email'    => 'client@barberbook.cm',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Services du salon
        $services = [
            ['name' => 'Coupe Homme',         'description' => 'Coupe classique homme avec finition',      'price' => 2000,  'duration_minutes' => 30],
            ['name' => 'Coupe + Barbe',       'description' => 'Coupe homme et taille de barbe complète',  'price' => 3500,  'duration_minutes' => 45],
            ['name' => 'Coupe Enfant',        'description' => 'Coupe pour enfants de moins de 12 ans',    'price' => 1500,  'duration_minutes' => 20],
            ['name' => 'Soin du crâne',       'description' => 'Traitement nourrissant et massage du crâne','price' => 2500, 'duration_minutes' => 40],
            ['name' => 'Rasage Traditionnel', 'description' => 'Rasage à la lame avec serviette chaude',    'price' => 1500,  'duration_minutes' => 25],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
