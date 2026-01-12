<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    use HasFactory;

    /*
     * The attributes that are mass assignable.
     */
    protected $fillable = ['titre', 'date_sortie', 'synopsis', 'duree', 'note'];

    protected $casts = [
        'date_sortie' => 'datetime',
        'note' => 'float',
        'duree' => 'integer',
    ];

    // Un film a plusieurs commentaires
    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    // Un film a plusieurs médias
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    // Un film appartient à plusieurs genres
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'film_genre');
    }

    // Un film a plusieurs acteurs (relation pivot avec infos supplémentaires)
    public function acteurs(): BelongsToMany
    {
        return $this->belongsToMany(Acteur::class, 'participe')
            ->using(Participe::class)
            ->withPivot(['role', 'note']);
    }

    public function getAfficheAttribute()
    {
        return $this->medias->first()?->url;
    }


    public function comments()
    {
        return $this->hasMany(Commentaire::class);
    }

}
