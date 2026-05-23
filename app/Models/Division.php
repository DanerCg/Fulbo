<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;

    protected $table = 'divisiones';

    protected $fillable = [
        'federacion_id',
        'nombre',
        'categoria',
        'nivel',   
    ];

    public function federacion()
    {
        return $this->belongsTo(Federacion::class);
    }

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}

