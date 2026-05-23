<?php
// app/Models/Estadio.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estadio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 
        'ciudad', 
        'pais', 
        'imagen', 
        'equipo_id'
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function getUbicacionAttribute()
    {
        return "{$this->ciudad}, {$this->pais}";
    }
}