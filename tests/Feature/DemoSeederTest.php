<?php

use App\Models\Event;
use App\Models\PriceRule;
use Database\Seeders\DemoSeeder;

test('il seeder demo crea la discoteca con tre prezzi', function () {
    $this->seed(DemoSeeder::class);

    $evento = Event::where('title', 'Kings Club')->sole();

    expect($evento->venue->name)->toBe('Discoteca Demo (PROVA)')
        ->and($evento->priceRules)->toHaveCount(3);
});

test('il seeder demo lanciato due volte non crea doppioni', function () {
    $this->seed(DemoSeeder::class);
    $this->seed(DemoSeeder::class);

    expect(Event::count())->toBe(1)
        ->and(PriceRule::count())->toBe(3);
});
