<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Property> */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['Appartement', 'Maison', 'Studio', 'Villa', 'Loft']);
        $city = fake()->randomElement(['Paris', 'Lyon', 'Bordeaux', 'Nantes', 'Marseille', 'Toulouse']);
        $capacity = fake()->numberBetween(1, 8);

        return [
            'name' => "$type à $city",
            'description' => "$type tout équipé à $city, pour $capacity personne(s), proche des commerces et des transports.",
            'price_per_night' => fake()->randomFloat(2, 45, 350),
            'capacity' => $capacity,
        ];
    }
}
