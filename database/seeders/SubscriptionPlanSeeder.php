<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Haguina Mensuel',
                'slug' => 'haguina-mensuel',
                'description' => 'Accès premium à Haguina pendant un mois.',
                'price' => '0.00',
                'currency' => 'XAF',
                'billing_interval' => 'monthly',
                'duration_days' => 30,
                'features' => [
                    'Écoute des morceaux premium',
                    'Accès au catalogue musical',
                    'Écoute sans publicité',
                ],
                'is_active' => false,
                'position' => 1,
            ],
            [
                'name' => 'Haguina Annuel',
                'slug' => 'haguina-annuel',
                'description' => 'Accès premium à Haguina pendant un an.',
                'price' => '0.00',
                'currency' => 'XAF',
                'billing_interval' => 'yearly',
                'duration_days' => 365,
                'features' => [
                    'Écoute des morceaux premium',
                    'Accès au catalogue musical',
                    'Écoute sans publicité',
                    'Abonnement valable pendant un an',
                ],
                'is_active' => false,
                'position' => 2,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
