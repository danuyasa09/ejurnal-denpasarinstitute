<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Proceeding;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proceeding>
 */
class ProceedingFactory extends Factory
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
            'code' => fake()->unique()->lexify('PROC-????'),
            'title' => 'Prosiding '.fake()->sentence(4),
            'description' => fake()->paragraph(),
            'isbn_issn' => fake()->numerify('978-602-####-##-#'),
            'organizer' => 'Denpasar Institute',
            'event_date' => '2026',
            'location' => 'Denpasar, Bali',
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
