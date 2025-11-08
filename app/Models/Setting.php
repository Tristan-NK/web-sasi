<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Colonnes autorisées pour le mass-assignment
    protected $fillable = [
        'logo',           // URL ou chemin du logo
        'primary_color',  // Couleur principale
        'secondary_color',// Couleur secondaire
        'font_family',    // Police de texte
    ];

    // Optionnel : si tu stockes le logo comme un fichier dans storage
    protected $casts = [
        'logo' => 'string',
    ];
}
