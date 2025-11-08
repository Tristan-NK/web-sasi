<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'lieu',
        'date_debut',
        'date_fin',
        'duree',
        'is_published',
        'image',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'formation_user')
                    ->withPivot('sujet', 'date_debut', 'date_fin', 'duree')
                    ->withTimestamps();
    }

     // ✅ Cast automatique en objets Carbon
    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];
}

