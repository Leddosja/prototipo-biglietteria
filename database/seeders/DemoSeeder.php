<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\PlaceOrder;
use App\Models\PriceRule;
use App\Models\Venue;
use Illuminate\Database\Seeder;

// Dati di prova fissi per vedere qualcosa di sensato e fare le demo.
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $organizzatore = Organizer::firstOrCreate(
            ['tax_code' => 'DMORGN80A01G224X'],
            [
                'legal_name' => 'Demo Eventi S.r.l. (PROVA)',
                'vat_number' => '01234567890',
                'registered_address' => 'Via Roma 1, Padova',
            ],
        );

        $locale = Venue::firstOrCreate(
            ['siae_local_code' => '0000000000001'],
            [
                'name' => 'Discoteca Demo (PROVA)',
                'address' => 'Via Venezia 10',
                'municipality' => 'Padova',
                'province' => 'PD',
            ],
        );

        $evento = Event::firstOrCreate(
            ['title' => 'Kings Club', 'venue_id' => $locale->id],
            [
                'organizer_id' => $organizzatore->id,
                'activity_nature' => Event::NATURE_ENTERTAINMENT,
                'genre_code' => '61', // ballo con musica preregistrata
                'starts_at' => now()->next('Saturday')->setTime(23, 0),
                'capacity' => 500,
            ],
        );

        $settore = PlaceOrder::firstOrCreate(
            ['event_id' => $evento->id, 'official_code' => 'UN'],
            ['label' => 'Posto unico', 'capacity' => 500],
        );

        // codice tipo titolo => [nome, ingresso, prevendita, motivo riduzione]
        $prezzi = [
            'I1' => ['Intero', 2000, 200, null],
            'RX' => ['Ridotto', 1500, 200, 'Ridotto entro mezzanotte'],
            'OX' => ['Omaggio', 0, 0, 'Omaggio organizzatore'],
        ];

        foreach ($prezzi as $codice => [$nome, $ingresso, $prevendita, $motivo]) {
            PriceRule::firstOrCreate(
                ['event_id' => $evento->id, 'place_order_id' => $settore->id, 'title_type_code' => $codice],
                [
                    'price_label' => $nome,
                    'activity_amount_cents' => $ingresso,
                    'presale_amount_cents' => $prevendita,
                    'reduction_reason' => $motivo,
                ],
            );
        }
    }
}
