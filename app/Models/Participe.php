<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Participe extends Pivot
{
    use HasFactory;
    protected $table = 'participe';
    protected $fillable = ['acteur_id', 'film_id', 'role', 'note'];

    protected function casts(): array {
        return [
            'quotite_participation' => 'float',
        ];
    }

}
