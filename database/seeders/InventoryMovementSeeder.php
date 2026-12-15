<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\InventoryMovement;
use Illuminate\Database\Seeder;

class InventoryMovementSeeder extends Seeder
{
    public function run(): void
    {
        // Get the Admin account.
        $admin = User::where('role', 'admin')->firstOrFail();

        // Get all products that have available stock.
        $products = Product::where('stock_quantity', '>', 0)->get();

        foreach ($products as $product) {

            // Record the initial stock of each product.
            InventoryMovement::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'remarks' => 'Initial stock entry',
                ],
                [
                    'user_id' => $admin->id,
                    'movement_type' => 'stock_in',
                    'quantity' => $product->stock_quantity,
                    'previous_stock' => 0,
                    'new_stock' => $product->stock_quantity,
                    'created_at' => now(),
                ]
            );
        }
    }
}
