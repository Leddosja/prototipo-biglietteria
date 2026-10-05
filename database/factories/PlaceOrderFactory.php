<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\PlaceOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlaceOrder>
 */
class PlaceOrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'official_code' => strtoupper(fake()->unique()->lexify('??')),
            'label' => fake()->randomElement(['Platea', 'Galleria', 'Posto unico', 'Tribuna']),
            'capacity' => fake()->numberBetween(50, 500),
        ];
    }
}
