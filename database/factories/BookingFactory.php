<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
         'user_id'=> $this->faker->numberBetween(1,50),
         'event_id'=> $this->faker->numberBetween(1,20),
         'status'=> $this->faker->randomElement(['confirmed','pending','cancelled']),
        ];
    }
}
