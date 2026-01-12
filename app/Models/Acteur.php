<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Acteur extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'date_naissance', 'biographie'];

    protected $casts = [
        'date_naissance' => 'datetime',
        ];

    // Un acteur joue dans plusieurs films (pivot avec infos supplémentaires)
    public function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'participe')
            ->using(Participe::class)
            ->withPivot(['role', 'note'])
            ->withTimestamps();
    }
}
