<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $start = today()->addDays(fake()->numberBetween(1, 60));

        return [
            'user_id' => User::factory(),
            'property_id' => Property::factory(),
            'start_date' => $start,
            'end_date' => $start->copy()->addDays(fake()->numberBetween(1, 10)),
            'total_price' => function (array $attributes) {
                $nights = Carbon::parse($attributes['start_date'])->diffInDays($attributes['end_date']);

                return $nights * Property::find($attributes['property_id'])->price_per_night;
            },
            'status' => BookingStatus::Confirmed,
        ];
    }
}
