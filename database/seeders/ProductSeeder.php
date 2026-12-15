<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Coffee',
                'product_name' => 'Iced Tiramisu Latte',
                'description' => 'Cool, creamy coffee with a cocoa finish.',
                'price' => 165,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Coffee',
                'product_name' => 'Caramel Brulée Latte',
                'description' => 'Velvety coffee finished with caramel cream.',
                'price' => 170,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Coffee',
                'product_name' => 'Caffe Americano',
                'description' => 'Strong, bold coffee with a smooth finish.',
                'price' => 130,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Coffee',
                'product_name' => 'Peppermint Mocha',
                'description' => 'Rich chocolate with a hint of peppermint.',
                'price' => 170,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Coffee',
                'product_name' => 'Caramel Macchiato',
                'description' => 'Espresso with a touch of caramel and steamed milk.',
                'price' => 145,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Non-Coffee',
                'product_name' => 'Peppermint Hot Chocolate',
                'description' => 'Rich cocoa topped with peppermint cream.',
                'price' => 155,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Non-Coffee',
                'product_name' => 'Strawberry Frappe',
                'description' => 'Creamy strawberry with a bright berry swirl.',
                'price' => 175,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Non-Coffee',
                'product_name' => 'Apple Pomegranate Lemonade Refresher',
                'description' => 'Bright apple with pomegranate and a hint of lemon.',
                'price' => 150,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Non-Coffee',
                'product_name' => 'Pistachio Creme',
                'description' => 'A creamy, nutty treat with a hint of pistachio.',
                'price' => 145,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Non-Coffee',
                'product_name' => 'Pink Energy Drink',
                'description' => 'A refreshing energy drink with a hint of strawberry.',
                'price' => 130,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Tea',
                'product_name' => 'Sugar Cookie Matcha Latte',
                'description' => 'Creamy milk matcha with a lightly sweet finish.',
                'price' => 175,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Tea',
                'product_name' => 'Pumpkin Spice Chai',
                'description' => 'Rich, spiced tea with a warm, comforting finish.',
                'price' => 145,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Tea',
                'product_name' => 'Iced Matcha Latte',
                'description' => 'Cool and creamy milk matcha.',
                'price' => 130,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Tea',
                'product_name' => 'Honey Citrus Mint Tea',
                'description' => 'A refreshing blend of honey, citrus, and mint.',
                'price' => 145,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Tea',
                'product_name' => 'Earl Grey Tea',
                'description' => 'Classic black tea with a hint of bergamot.',
                'price' => 145,
                'stock_quantity' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Pastries',
                'product_name' => 'Mini Thick Pumpkin Pie',
                'description' => 'A warm little pie with a spiced pumpkin center.',
                'price' => 90,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Pastries',
                'product_name' => 'Cookie Croissant Swirl',
                'description' => 'Buttery pastry layered with chocolate cookies.',
                'price' => 105,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Pastries',
                'product_name' => 'Classic Butter Croissant',
                'description' => 'Golden, flaky, and freshly baked.',
                'price' => 90,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Pastries',
                'product_name' => 'Sugar Plum Cheese Danish',
                'description' => 'Flaky pastry with bright fruit center.',
                'price' => 105,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Pastries',
                'product_name' => 'Cinnamon Coffee Cake',
                'description' => 'Soft cinnamon cake with a buttery crumb topping.',
                'price' => 115,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Sandwiches',
                'product_name' => 'Crispy Grilled Cheese on Sourdough',
                'description' => 'A classic grilled cheese sandwich with a crispy exterior and gooey interior.',
                'price' => 115,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Sandwiches',
                'product_name' => 'Turkey & Stuffing Sandwich',
                'description' => 'A delicious sandwich with turkey and stuffing.',
                'price' => 125,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Sandwiches',
                'product_name' => 'Braised Short Rib Grilled Cheese',
                'description' => 'A delicious sandwich with braised short rib and grilled cheese.',
                'price' => 125,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Sandwiches',
                'product_name' => 'Tomato & Mozzarella on Focaccia',
                'description' => 'A toast with tomato and mozzarella on focaccia.',
                'price' => 145,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Sandwiches',
                'product_name' => 'Ham & Swiss on Baguette',
                'description' => 'A toast with ham and Swiss cheese on a baguette.',
                'price' => 145,
                'stock_quantity' => 20,
                'reorder_level' => 5,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where(
                'category_name',
                $product['category']
            )->firstOrFail();

            Product::updateOrCreate(
                ['product_name' => $product['product_name']],
                [
                    'category_id' => $category->id,
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock_quantity' => $product['stock_quantity'],
                    'reorder_level' => $product['reorder_level'],
                    'image' => null,
                ]
            );
        }
    }
}