<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 9.99,
            'billing_period' => 'one_time',
            'features' => [
                'Detailed scoring breakdown',
                'Gap analysis report',
                'Personalized action plan',
                'PDF report download',
            ],
            'is_popular' => false,
            'sort_order' => 1,
        ]);

        Plan::create([
            'name' => 'Professional',
            'slug' => 'professional',
            'price' => 29.99,
            'billing_period' => 'monthly',
            'features' => [
                'Everything in Basic',
                'Cover letter generator',
                'Document checklist & tracking',
                'Application tracker',
                'Monthly re-assessments',
                'Email support',
            ],
            'is_popular' => true,
            'sort_order' => 2,
        ]);

        Plan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise',
            'price' => 99.99,
            'billing_period' => 'monthly',
            'features' => [
                'Everything in Professional',
                'Unlimited assessments',
                'Priority support',
                'Custom branding on reports',
                'Team management dashboard',
                'API access',
            ],
            'is_popular' => false,
            'sort_order' => 3,
        ]);
    }
}
