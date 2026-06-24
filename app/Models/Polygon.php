<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Polygon extends Model
{
    protected $fillable = ['name', 'description', 'geometry', 'image', 'properties'];
    protected $casts = ['geometry' => 'array', 'properties' => 'array'];
}
