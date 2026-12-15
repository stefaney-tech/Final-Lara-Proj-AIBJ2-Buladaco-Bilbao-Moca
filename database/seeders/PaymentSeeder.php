<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $sales = Sale::orderBy('id')->get();

        // Available payment methods
        $paymentMethods = [
            'Cash',
            'GCash',
            'Debit Card',
            'Credit Card',
        ];

        foreach ($sales as $index => $sale) {

            // Assign payment methods in rotation
            $method = $paymentMethods[$index % count($paymentMethods)];

            $total = $sale->total_amount;

            // Default values
            $amountReceived = null;
            $changeAmount = null;

            // Cash payments include received amount and change
            if ($method === 'Cash') {
                $amountReceived = ceil($total / 100) * 100;
                $changeAmount = $amountReceived - $total;
            }

            // Create or update the payment
            Payment::updateOrCreate(
                [
                    'sale_id' => $sale->id,
                ],
                [
                    'payment_method' => $method,
                    'amount_paid' => $total,
                    'amount_received' => $amountReceived,
                    'change_amount' => $changeAmount,
                    'payment_status' => 'paid',
                    'created_at' => $sale->created_at,
                ]
            );
        }
    }
}
