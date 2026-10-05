<?php

namespace Database\Factories;

use App\Models\Organizer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organizer>
 */
class OrganizerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tax_code' => strtoupper(fake()->unique()->bothify('??????##?##?###?')),
            'vat_number' => fake()->numerify('###########'),
            'legal_name' => fake()->company(),
            'registered_address' => fake()->address(),
            'relai_organization_id' => null,
            'status' => 'active',
        ];
    }
}
