<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // On supprime les anciens pour éviter les doublons
        Service::query()->delete();

        $services = [
            // ─── COUPES ───────────────────────────────────────────────
            [
                'name'             => 'Coupe Royale',
                'description'      => 'Coupe classique homme avec finition rasoir, modelage des contours et brillantine premium.',
                'price'            => 3000,
                'duration_minutes' => 30,
            ],
            [
                'name'             => 'Coupe + Dégradé',
                'description'      => 'Coupe avec dégradé fondu progressif façon barbershop américain.',
                'price'            => 4000,
                'duration_minutes' => 40,
            ],
            [
                'name'             => 'Coupe Enfant',
                'description'      => 'Coupe soignée et rapide pour les enfants jusqu\'à 12 ans, sans stress.',
                'price'            => 1500,
                'duration_minutes' => 20,
            ],
            [
                'name'             => 'Coupe Afro (Naturel)',
                'description'      => 'Mise en forme et définition de la coupe sur cheveux afro naturels.',
                'price'            => 3500,
                'duration_minutes' => 35,
            ],

            // ─── BARBE ────────────────────────────────────────────────
            [
                'name'             => 'Taille de Barbe',
                'description'      => 'Taille et mise en forme précise de la barbe avec ciseaux et tondeuse.',
                'price'            => 2000,
                'duration_minutes' => 20,
            ],
            [
                'name'             => 'Rasage Traditionnel',
                'description'      => 'Rasage complet à la lame droite avec serviette chaude, mousse artisanale et huile après-rasage.',
                'price'            => 2500,
                'duration_minutes' => 30,
            ],
            [
                'name'             => 'Coupe + Barbe Complète',
                'description'      => 'Combo premium : coupe homme + taille et modelage de barbe. La formule la plus populaire.',
                'price'            => 5000,
                'duration_minutes' => 55,
            ],

            // ─── SOINS ────────────────────────────────────────────────
            [
                'name'             => 'Soin du Crâne',
                'description'      => 'Traitement nourrissant avec massage du cuir chevelu, huile de soin et finition brillance.',
                'price'            => 3000,
                'duration_minutes' => 40,
            ],
            [
                'name'             => 'Soin Visage Homme',
                'description'      => 'Nettoyage profond du visage, gommage, masque argile et hydratation post-rasage.',
                'price'            => 4500,
                'duration_minutes' => 45,
            ],
            [
                'name'             => 'Massage Cuir Chevelu',
                'description'      => 'Massage relaxant de 20 minutes avec huile de ricin et menthe pour stimuler la pousse.',
                'price'            => 2000,
                'duration_minutes' => 20,
            ],

            // ─── SPÉCIAL ──────────────────────────────────────────────
            [
                'name'             => 'Forfait Marié (Mariage)',
                'description'      => 'Coupe de prestige + rasage traditionnel + soin visage + coiffage final. Pour les grands jours.',
                'price'            => 15000,
                'duration_minutes' => 90,
            ],
            [
                'name'             => 'Forfait VIP Mensuel',
                'description'      => 'Abonnement mensuel incluant 2 coupes, 2 tailles de barbe et 1 soin crâne. Sur réservation uniquement.',
                'price'            => 12000,
                'duration_minutes' => 60,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        $this->command->info('✅ ' . count($services) . ' services créés avec succès !');
    }
}
