<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seleccion extends Model
{
    use HasFactory;

    protected $table = 'selecciones';

    protected $fillable = [
        'nombre',
        'pais',
        'codigo_fifa',
        'entrenador',
        'confederacion_id',
        'bandera',
    ];

    public function confederacion()
    {
        return $this->belongsTo(Confederacion::class);
    }
}
