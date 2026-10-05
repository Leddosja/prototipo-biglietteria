<?php

use App\Models\Event;
use App\Models\Organizer;
use App\Models\PriceRule;
use App\Models\Venue;
use Illuminate\Database\QueryException;

test('si crea un evento completo con organizzatore, locale, settore e prezzo', function () {
    $prezzo = PriceRule::factory()->create();

    $evento = $prezzo->event;

    expect($evento->organizer)->not->toBeNull()
        ->and($evento->venue)->not->toBeNull()
        ->and($evento->placeOrders)->toHaveCount(1)
        ->and($prezzo->totalCents())->toBe(2200);
});

test('due locali non possono avere lo stesso codice SIAE', function () {
    Venue::factory()->create(['siae_local_code' => '1234567890123']);

    expect(fn () => Venue::factory()->create(['siae_local_code' => '1234567890123']))
        ->toThrow(QueryException::class);
});

test('un codice fiscale con un formato sbagliato viene rifiutato', function () {
    expect(fn () => Organizer::factory()->create(['tax_code' => 'abc']))
        ->toThrow(QueryException::class);
});

test('un prezzo negativo viene rifiutato', function () {
    expect(fn () => PriceRule::factory()->create(['activity_amount_cents' => -100]))
        ->toThrow(QueryException::class);
});

test('la natura di un evento può essere solo S o I', function () {
    expect(fn () => Event::factory()->create(['activity_nature' => 'X']))
        ->toThrow(QueryException::class);
});

test('non si può cancellare un organizzatore che ha eventi', function () {
    $evento = Event::factory()->create();

    expect(fn () => $evento->organizer->delete())
        ->toThrow(QueryException::class);
});
