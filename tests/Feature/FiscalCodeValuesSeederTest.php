<?php

use App\Models\FiscalCodeValue;
use Database\Seeders\FiscalCodeValuesSeeder;

beforeEach(function () {
    $this->seed(FiscalCodeValuesSeeder::class);
});

test('carica tutte le tabelle dei codici', function (string $codeSet, int $expected) {
    expect(FiscalCodeValue::ofSet($codeSet)->count())->toBe($expected);
})->with([
    'generi' => [FiscalCodeValue::SET_GENRE, 61],
    'ordini di posto' => [FiscalCodeValue::SET_PLACE_ORDER, 40],
    'tipi titolo' => [FiscalCodeValue::SET_TITLE_TYPE, 23],
    'altri proventi' => [FiscalCodeValue::SET_OTHER_REVENUE, 32],
    'causali di annullo' => [FiscalCodeValue::SET_CANCELLATION_CAUSE, 10],
]);

test('le causali di annullo sono quelle del 2019, da 001 a 010', function () {
    expect(FiscalCodeValue::ofSet(FiscalCodeValue::SET_CANCELLATION_CAUSE)->orderBy('code')->pluck('code')->all())
        ->toBe(['001', '002', '003', '004', '005', '006', '007', '008', '009', '010']);
});

test('il genere 54 ha la descrizione del 2019', function () {
    $genre = FiscalCodeValue::ofSet(FiscalCodeValue::SET_GENRE)->where('code', '54')->sole();

    expect($genre->label)->toBe('Varietà/arte varia punto 4')
        ->and($genre->source_reference)->toContain('2019');
});

test('lanciato due volte non crea doppioni', function () {
    $before = FiscalCodeValue::count();

    $this->seed(FiscalCodeValuesSeeder::class);

    expect(FiscalCodeValue::count())->toBe($before);
});

test('ogni codice ha la sua fonte', function () {
    expect(FiscalCodeValue::where('source_reference', '')->orWhereNull('source_reference')->exists())->toBeFalse();
});
