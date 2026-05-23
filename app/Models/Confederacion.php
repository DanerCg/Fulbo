<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Confederacion extends Model
{
    use HasFactory;

    protected $table = 'confederaciones';

    protected $fillable = [
        'nombre',
        'codigo',
        'region',
        'logo',
    ];

    // Una confederación tiene muchas federaciones
    public function federaciones()
    {
        return $this->hasMany(Federacion::class);
    }

    // (Opcional, si quieres relacionar competiciones directamente a confederaciones)
    public function competiciones()
    {
        return $this->hasMany(Competicion::class);
    }
    public function selecciones()
    {
        return $this->hasMany(Seleccion::class, 'confederacion_id');
    }
}
