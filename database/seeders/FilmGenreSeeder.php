<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmGenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filmIds = Film::pluck('id')->toArray();
        $genreIds = Genre::pluck('id')->toArray();

        foreach ($filmIds as $filmId) {
            // Select a random number of metiers for each tache
            $randomGenreIds = collect($genreIds)->random(rand(1, 3))->toArray();
            foreach ($randomGenreIds as $genreId) {
                DB::table('metier_tache')->insert([
                    'tache_id' => $filmId,
                    'metier_id' => $genreId,
                ]);
            }
        }
    }
}
