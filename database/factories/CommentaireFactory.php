<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(2, true),
            'contenu' => $this->faker->sentence(25, true),
            'statut' =>  $this->faker->randomElement(['validé', 'en_attente', 'supprimé']),
            'note' =>  $this->faker->randomFloat(2, 0, 5),
            'user_id' => $this->faker->randomElement(User::all()->pluck('id')->toArray()),
            'film_id' => $this->faker->randomElement(Film::all()->pluck('id')->toArray()),
        ];
    }
}
