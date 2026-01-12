<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentaire extends Model {
    use HasFactory;

    /*
     * The attributes that are mass assignable.
     */
    protected $fillable = ['titre', 'contenu', 'statut', 'note', 'user_id', 'film_id',];

    protected $casts = [
        'note' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function film(): BelongsTo {
        return $this->belongsTo(Film::class);
    }
}
