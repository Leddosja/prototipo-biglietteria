<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizer_id' => Organizer::factory(),
            'venue_id' => Venue::factory(),
            'relai_event_id' => null,
            'title' => fake()->words(3, true),
            'activity_nature' => fake()->randomElement([Event::NATURE_SHOW, Event::NATURE_ENTERTAINMENT]),
            'genre_code' => fake()->numerify('##'),
            'starts_at' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'capacity' => fake()->numberBetween(100, 2000),
            'status' => 'draft',
        ];
    }
}
