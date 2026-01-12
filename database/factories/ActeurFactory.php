<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Acteur>
 */
class ActeurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(2, true),
            'date_naissance' => $this->faker->dateTimeInInterval('-35 years', '+ 10 years'),
            'biographie' => $this->faker->sentence(10, true),
            ];
    }
}
