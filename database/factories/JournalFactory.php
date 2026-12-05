<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Journal>
 */
class JournalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'code' => fake()->unique()->lexify('J????'),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
