<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $user = User::factory()->create([
            'name' => 'Client',
            'email' => 'client@example.com',
        ]);

        $properties = Property::factory()->count(12)->create();

        foreach ($properties->take(4) as $property) {
            Booking::factory()->for($user)->for($property)->create();
        }

        Booking::factory()->for($user)->for($properties->last())->create([
            'status' => BookingStatus::Cancelled,
        ]);
    }
}
