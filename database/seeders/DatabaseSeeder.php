<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bookstore.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Create Regular Users (5 users)
        User::factory(5)->create();
        
        // Also create specific user
        User::create([
            'name' => 'John Doe',
            'email' => 'user@bookstore.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
        ]);

        // Create Categories (10 categories)
        $categories = [
            ['name' => 'Fiction', 'description' => 'Fictional stories and novels'],
            ['name' => 'Non-Fiction', 'description' => 'Real-life stories and factual books'],
            ['name' => 'Science', 'description' => 'Scientific books and research'],
            ['name' => 'Technology', 'description' => 'Books about technology and programming'],
            ['name' => 'History', 'description' => 'Historical books and biographies'],
            ['name' => 'Business', 'description' => 'Business and entrepreneurship books'],
            ['name' => 'Self-Help', 'description' => 'Personal development and motivation'],
            ['name' => 'Romance', 'description' => 'Romantic novels and love stories'],
            ['name' => 'Mystery', 'description' => 'Mystery and thriller books'],
            ['name' => 'Fantasy', 'description' => 'Fantasy and magical stories'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Books (50 books)
        Book::factory(50)->create();

        // Create Orders for different users
        $users = User::where('role', 'user')->get();
        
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
    }
}
