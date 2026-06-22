<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = \App\Models\Client::first();
        $user = \App\Models\User::first();
        
        // Ensure we have a client and a user to associate with orders
        if (!$client || !$user) {
            return;
        }

        $products = \App\Models\Product::where('client_id', $client->id)->limit(2)->get();
        if ($products->count() < 2) {
            return;
        }

        // Order 1
        $order1_id = \App\Models\Order::insertGetId([
            'user_id' => $user->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St, Uptown',
            'street_address' => '123 Main St',
            'area' => 'Uptown',
            'instructions' => 'No onions please',
            'payment_type' => 'Cash On Delivery',
            'payment_method' => 'Cash On Delivery',
            'amount' => 50,
            'total_amount' => 50,
            'invoice_no' => 'INV-'.mt_rand(10000000, 99999999),
            'order_date' => now()->format('d F Y'),
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        \App\Models\OrderItem::insert([
            'order_id' => $order1_id,
            'product_id' => $products[0]->id,
            'client_id' => $client->id,
            'qty' => 2,
            'price' => $products[0]->price,
            'created_at' => now(),
        ]);

        // Order 2
        $order2_id = \App\Models\Order::insertGetId([
            'user_id' => $user->id,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '0987654321',
            'address' => '456 Oak Rd, Downtown',
            'street_address' => '456 Oak Rd',
            'area' => 'Downtown',
            'instructions' => 'Extra spicy',
            'payment_type' => 'Stripe',
            'payment_method' => 'Stripe',
            'amount' => 75,
            'total_amount' => 75,
            'invoice_no' => 'INV-'.mt_rand(10000000, 99999999),
            'order_date' => now()->format('d F Y'),
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        \App\Models\OrderItem::insert([
            'order_id' => $order2_id,
            'product_id' => $products[1]->id,
            'client_id' => $client->id,
            'qty' => 3,
            'price' => $products[1]->price,
            'created_at' => now(),
        ]);
    }
}
