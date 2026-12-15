<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Database\Seeder;

class SaleItemSeeder extends Seeder
{
    public function run(): void
    {
        // Get all existing sales and products
        $sales = Sale::orderBy('id')->get();
        $products = Product::orderBy('id')->get();

        // Make sure there are enough products
        if ($products->count() < 2) {
            throw new \Exception('At least 2 products are required.');
        }

        foreach ($sales as $index => $sale) {

            // Select two different products for each sale
            $firstProduct = $products[$index % $products->count()];
            $secondProduct = $products[($index + 1) % $products->count()];

            $selectedProducts = [
                $firstProduct,
                $secondProduct,
            ];

            foreach ($selectedProducts as $product) {

                // Sample quantity: either 1 or 2
                $quantity = (($index + $product->id) % 2) + 1;

                // Calculate the subtotal
                $subtotal = $product->price * $quantity;

                // Create or update the sale item
                SaleItem::updateOrCreate(
                    [
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                        'subtotal' => $subtotal,
                    ]
                );
            }

            // Calculate the sale total using its sale items
            $sale->total_amount = $sale->saleItems()->sum('subtotal');
            $sale->save();
        }
    }
}