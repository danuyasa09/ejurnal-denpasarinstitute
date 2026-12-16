<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'category' => fake()->randomElement(['MITRA INDUSTRI', 'MITRA AKADEMIK', 'MITRA INTERNASIONAL']),
            'row_number' => fake()->randomElement([1, 2]),
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
