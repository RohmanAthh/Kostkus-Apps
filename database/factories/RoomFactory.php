<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_number' => 'A-'.fake()->unique()->numberBetween(101, 999),
            'floor' => fake()->numberBetween(1, 3),
            'type' => fake()->randomElement(['AC', 'Non-AC', 'VIP']),
            'monthly_price' => 1500000,
            'facilities' => 'Kasur, Lemari, Kamar Mandi Dalam',
            'status' => 'tersedia',
        ];
    }
}
