<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apropos extends Model
{
    use HasFactory;

    protected $fillable = [
        'histoire',
        'vision',
        'mot_dg',
        'image_dg',
    ];
}
