<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\PlaceOrder;
use App\Models\PriceRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceRule>
 */
class PriceRuleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            // il settore deve essere dello stesso evento (il db non lo controlla)
            'place_order_id' => fn (array $attributes) => PlaceOrder::factory()->create([
                'event_id' => $attributes['event_id'],
            ]),
            'title_type_code' => 'I1',
            'price_label' => 'Intero',
            'activity_amount_cents' => 2000,
            'presale_amount_cents' => 200,
            'vat_rate_basis_points' => 2200,
            'reduction_reason' => null,
        ];
    }

    public function free(string $reason = 'Omaggio organizzatore'): static
    {
        return $this->state([
            'title_type_code' => 'OX',
            'price_label' => 'Omaggio',
            'activity_amount_cents' => 0,
            'presale_amount_cents' => 0,
            'reduction_reason' => $reason,
        ]);
    }
}
