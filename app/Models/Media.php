<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias'; // <-- Spécifie le nom correct de la table

    protected $fillable = ['film_id','type','url','description'];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}
