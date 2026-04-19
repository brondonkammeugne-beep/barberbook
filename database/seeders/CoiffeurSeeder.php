<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coiffeur;

class CoiffeurSeeder extends Seeder
{
    public function run(): void
    {
        Coiffeur::query()->delete();

        $coiffeurs = [
            [
                'name'      => 'Ibrahim Kamga',
                'specialty' => 'Maître Barbier & Dégradés',
                'is_active' => true,
            ],
            [
                'name'      => 'André Mbarga',
                'specialty' => 'Rasage Traditionnel',
                'is_active' => true,
            ],
            [
                'name'      => 'Lionel Fotso',
                'specialty' => 'Soins & Coiffures Afro',
                'is_active' => true,
            ],
        ];

        foreach ($coiffeurs as $coiffeur) {
            Coiffeur::create($coiffeur);
        }

        $this->command->info('✅ ' . count($coiffeurs) . ' coiffeurs créés avec succès !');
    }
}
