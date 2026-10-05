<?php

namespace App\Models;

use Database\Factories\PriceRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Importi in centesimi: 20 € = 2000.
#[Fillable(['event_id', 'place_order_id', 'title_type_code', 'price_label', 'activity_amount_cents', 'presale_amount_cents', 'vat_rate_basis_points', 'reduction_reason'])]
class PriceRule extends Model
{
    /** @use HasFactory<PriceRuleFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activity_amount_cents' => 'integer',
            'presale_amount_cents' => 'integer',
            'vat_rate_basis_points' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<PlaceOrder, $this>
     */
    public function placeOrder(): BelongsTo
    {
        return $this->belongsTo(PlaceOrder::class);
    }

    public function totalCents(): int
    {
        return $this->activity_amount_cents + $this->presale_amount_cents;
    }
}
