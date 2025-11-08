<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestation extends Model
{
    use HasFactory;

    // ✅ Autoriser le remplissage en masse pour ces champs
    protected $fillable = [
        'title',
        'description',
        'image',
        'is_published'
        // ajoute ici tous les champs de ta table 'prestations'
    ];
}
