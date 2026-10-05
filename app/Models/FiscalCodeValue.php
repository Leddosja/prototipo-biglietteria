<?php

namespace App\Models;

use Database\Factories\FiscalCodeValueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Un codice ufficiale: genere, settore, tipo di biglietto, altro incasso o causale di annullo.
#[Fillable(['code_set', 'code', 'label', 'source_reference'])]
class FiscalCodeValue extends Model
{
    /** @use HasFactory<FiscalCodeValueFactory> */
    use HasFactory;

    public const SET_GENRE = 'genre';

    public const SET_PLACE_ORDER = 'place_order';

    public const SET_TITLE_TYPE = 'title_type';

    public const SET_OTHER_REVENUE = 'other_revenue';

    public const SET_CANCELLATION_CAUSE = 'cancellation_cause';

    /**
     * @param  Builder<FiscalCodeValue>  $query
     */
    public function scopeOfSet(Builder $query, string $codeSet): void
    {
        $query->where('code_set', $codeSet);
    }
}
