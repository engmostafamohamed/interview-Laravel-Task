<?php

namespace Database\Seeders;

use App\Models\Distributor;
use App\Models\TransactionReport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $transactions = [
            [
                'invoice' => 'ABC1234',
                'purchaser' => 'Stevie Cairns',
                'distributor' => 'Eryk Galvan',
                'referred_distributors' => 1,
                'order_date' => '2020-04-20',
                'order_total' => 100.00,
                'percentage' => '5%',
                'commission' => 5.00,
            ],
            [
                'invoice' => 'ABC1124',
                'purchaser' => 'Jemima Pennington',
                'distributor' => 'Cassie Conrad',
                'referred_distributors' => 3,
                'order_date' => '2020-04-21',
                'order_total' => 25.00,
                'percentage' => '10%',
                'commission' => 2.50,
            ],
            [
                'invoice' => 'ABC1334',
                'purchaser' => 'Arran Mill',
                'distributor' => 'Isobelle Dotson',
                'referred_distributors' => 3,
                'order_date' => '2020-04-22',
                'order_total' => 150.00,
                'percentage' => '10%',
                'commission' => 15.00,
            ],
        ];

        foreach ($transactions as $transactionData) {
            $transaction = TransactionReport::updateOrCreate(
                ['invoice' => $transactionData['invoice']],
                $transactionData,
            );

            $transaction->items()->delete();
            $transaction->items()->createMany([
                ['sku' => '12345', 'product_name' => 'Product A', 'price' => 10.00, 'quantity' => 2, 'total' => 20.00],
                ['sku' => '23453', 'product_name' => 'Product B', 'price' => 12.00, 'quantity' => 3, 'total' => 36.00],
                ['sku' => '23445', 'product_name' => 'Product C', 'price' => 15.00, 'quantity' => 1, 'total' => 15.00],
            ]);
        }

        $distributors = [
            ['top_rank' => 1, 'name' => 'John Doe', 'total_sales' => 500.00],
            ['top_rank' => 2, 'name' => 'Jane Smith', 'total_sales' => 200.00],
            ['top_rank' => 3, 'name' => 'Anne Cruz', 'total_sales' => 150.00],
            ['top_rank' => 4, 'name' => 'Cecilia Friedman', 'total_sales' => 100.00],
            ['top_rank' => 5, 'name' => 'Albert Myers', 'total_sales' => 50.00],
            ['top_rank' => 6, 'name' => 'Abdul Jenkins', 'total_sales' => 15.00],
            ['top_rank' => 7, 'name' => 'Shayne Hogan', 'total_sales' => 10.00],
            ['top_rank' => 8, 'name' => 'Effie Tyler', 'total_sales' => 5.00],
            ['top_rank' => 8, 'name' => 'Maura Scott', 'total_sales' => 5.00],
            ['top_rank' => 9, 'name' => 'Lindsay Rios', 'total_sales' => 3.00],
        ];

        foreach ($distributors as $distributorData) {
            Distributor::updateOrCreate(
                ['name' => $distributorData['name']],
                $distributorData,
            );
        }
    }
}
