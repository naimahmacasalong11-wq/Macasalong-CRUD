<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::factory(100)->create();
        $orders = Order::factory(100)->create();

        foreach ($orders as $order) {

            $total = 0;

            for ($i = 0; $i < 10; $i++) {

                $product = $products->random();

                $qty = rand(1, 5);
                $subtotal = $product->price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update([
                'total_amount' => $total
            ]);
        }
    }
}