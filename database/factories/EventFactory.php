<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'name' => fake()->company(),
            'ticket_price_cents' => fake()->numberBetween(1000, 2000),
            'starts_at' => fake()->dateTimeBetween('+1 week', '+6 weeks'),
        ];
    }
}
