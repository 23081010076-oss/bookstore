<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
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

        $category = $this->faker->unique()->randomElement($categories);

        return [
            'name' => $category['name'],
            'description' => $category['description'],
        ];
    }
}
