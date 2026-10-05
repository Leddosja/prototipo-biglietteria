<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venue>
 */
class VenueFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'siae_local_code' => fake()->unique()->numerify('#############'),
            'name' => fake()->company(),
            'address' => fake()->streetAddress(),
            'municipality' => fake()->city(),
            'province' => strtoupper(fake()->lexify('??')),
            'relai_store_id' => null,
        ];
    }
}
