<?php

namespace Database\Seeders;

use App\Models\Acteur;
use App\Models\Film;
use App\Models\Participe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParticipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filmIds = Film::pluck('id')->toArray();
        $acteurIds = Acteur::pluck('id')->toArray();

        foreach ($filmIds as $filmId) {
            // Select a random number of personnes for each tache
            $randomActeurIds = collect($acteurIds)->random(rand(2, 5))->toArray();
            foreach ($randomActeurIds as $acteurId) {
                Participe::factory()->create([
                    'film_id' => $filmId,
                    'acteur_id' => $acteurId,
                ]);
            }
        }
    }
}
