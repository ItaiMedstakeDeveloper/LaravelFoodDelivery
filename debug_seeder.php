<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$client = App\Models\Client::first();
$user = App\Models\User::first();

echo "Client: " . ($client ? $client->id . " - " . $client->name : "NONE") . "\n";
echo "User: " . ($user ? $user->id . " - " . $user->name : "NONE") . "\n";

if ($client) {
    $products = App\Models\Product::where('client_id', $client->id)->get();
    echo "Products for client {$client->id}: " . $products->count() . "\n";
    foreach ($products as $p) {
        echo "  - ID: {$p->id}, Name: {$p->name}, Price: {$p->price}\n";
    }
} else {
    echo "No client found!\n";
}

echo "Orders count: " . App\Models\Order::count() . "\n";
echo "OrderItems count: " . App\Models\OrderItem::count() . "\n";
