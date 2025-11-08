<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeContent extends Model
{

    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'image',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Retourne l'URL publique de l'image
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
