<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Starter Plan',
                'description' => 'Perfect for individuals. Includes basic features, 5GB storage, and email support.',
                'price'       => 29.00,
                'active'      => true,
            ],
            [
                'name'        => 'Professional Plan',
                'description' => 'Best for growing teams. Unlimited projects, 50GB storage, priority support.',
                'price'       => 99.00,
                'active'      => true,
            ],
            [
                'name'        => 'Enterprise Plan',
                'description' => 'For large organizations. Custom integrations, unlimited storage, dedicated manager.',
                'price'       => 299.00,
                'active'      => true,
            ],
            [
                'name'        => 'Lifetime Access',
                'description' => 'One-time payment for lifetime access to all features and future updates.',
                'price'       => 499.00,
                'active'      => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
