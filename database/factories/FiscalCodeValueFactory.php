<?php

namespace Database\Factories;

use App\Models\FiscalCodeValue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FiscalCodeValue>
 */
class FiscalCodeValueFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code_set' => FiscalCodeValue::SET_TITLE_TYPE,
            'code' => strtoupper(fake()->unique()->bothify('?#')),
            'label' => fake()->words(2, true),
            'source_reference' => 'Dato di prova (factory)',
        ];
    }
}
