<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        // Get the existing Admin and Staff accounts.
        $users = User::orderBy('id')->get();

        if ($users->isEmpty()) {
            throw new \Exception('Please seed the users first.');
        }

        // Use the same 10 transaction numbers already in the database.
        $sales = [
            ['LC-202612-001', '2026-12-01 10:07:00'],
            ['LC-202612-002', '2026-12-02 11:14:00'],
            ['LC-202612-003', '2026-12-03 12:21:00'],
            ['LC-202612-004', '2026-12-04 13:28:00'],
            ['LC-202612-005', '2026-12-05 14:35:00'],
            ['LC-202612-006', '2026-12-06 15:42:00'],
            ['LC-202612-007', '2026-12-07 16:49:00'],
            ['LC-202612-008', '2026-12-01 09:56:00'],
            ['LC-202612-009', '2026-12-02 10:03:00'],
            ['LC-202612-010', '2026-12-03 11:10:00'],
        ];

        foreach ($sales as $index => $saleData) {

            // Find the existing transaction or prepare a new one.
            $sale = Sale::firstOrNew([
                'transaction_number' => $saleData[0],
            ]);

            // Assign an existing Admin or Staff account.
            $sale->user_id = $users[$index % $users->count()]->id;

            $sale->status = 'completed';

            // Set the initial total only for newly created transactions.
            if (!$sale->exists) {
                $sale->total_amount = 0;
            }

            // Set the transaction date.
            $sale->created_at = $saleData[1];

            $sale->save();
        }
    }
}
