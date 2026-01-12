<?php

namespace Database\Seeders;

use App\Models\Commentaire;
use App\Models\Film;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->count(10)->create();

        User::factory()->create([
            'name' => 'Robert Duchmol',
            'email' => 'robert.duchmol@domain.fr',
            'password' => bcrypt('GrosSecret'),
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Lucy Danvers',
            'email' => 'lucy.danvers@domain.fr',
            'password' => bcrypt('GrosSecret'),
            'role' => 'gestionnaire'
        ]);

        User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@domain.fr',
            'password' => bcrypt('GrosSecret'),
            'role' => 'user'
        ]);

        $this->call([
            FilmSeeder::class,
            CommentaireSeeder::class,
            ActeurSeeder::class,
            GenreSeeder::class,
            ParticipeSeeder::class,
        ]);
    }
}
