<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get all regular users
        $users = User::where('role', 'user')->get();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please seed users first.');
            return;
        }

        foreach ($users as $user) {
            // Each user gets 2-4 orders
            $orderCount = rand(2, 4);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'total_amount' => 0, // Will be calculated
                    'status' => fake()->randomElement(['pending', 'processing', 'completed', 'cancelled']),
                    'shipping_address' => fake()->address(),
                    'created_at' => fake()->dateTimeBetween('-3 months', 'now'),
                ]);

                // Add 1-5 items to each order
                $itemCount = rand(1, 5);
                $total = 0;

                for ($j = 0; $j < $itemCount; $j++) {
                    $book = Book::inRandomOrder()->first();
                    $quantity = rand(1, 3);
                    $subtotal = $book->price * $quantity;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $book->id,
                        'quantity' => $quantity,
                        'price' => $book->price,
                    ]);

                    $total += $subtotal;
                }

                // Update order total
                $order->update(['total_amount' => $total]);
            }
        }

        $this->command->info('Orders seeded successfully!');
    }
}
