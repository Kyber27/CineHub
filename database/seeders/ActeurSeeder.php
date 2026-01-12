<?php

namespace Database\Seeders;

use App\Models\Acteur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActeurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Acteur::factory()->count(10)->create();
    }
}
