<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Coffee',
                'description' => 'Espresso-based and brewed coffee.',
            ],
            [
                'category_name' => 'Non-Coffee',
                'description' => 'Drinks without coffee.',
            ],
            [
                'category_name' => 'Tea',
                'description' => 'Tea-based beverages.',
            ],
            [
                'category_name' => 'Pastries',
                'description' => 'Baked goods and sweet treats.',
            ],
            [
                'category_name' => 'Sandwiches',
                'description' => 'Prepared sandwiches and snacks.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['category_name' => $category['category_name']],
                ['description' => $category['description']]
            );
        }
    }
}
