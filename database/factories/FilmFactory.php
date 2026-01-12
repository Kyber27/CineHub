<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $createAt = $this->faker->dateTimeInInterval('-6 months', '+ 180 days');
        return [
            'titre' => $this->faker->sentence(2, true),
            'date_sortie' => $this->faker->dateTimeInInterval('-25 years', '+ 25 years'),
            'synopsis' => $this->faker->sentence(10, true),
            'duree' =>  $this->faker->numberBetween(70, 130),
            'note' =>  $this->faker->randomFloat(2, 0, 5),
        ];
    }
}
