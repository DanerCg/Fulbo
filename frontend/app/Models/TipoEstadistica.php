<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoEstadistica extends Model
{
    use HasFactory;

    protected $table = 'tipos_estadisticas';

    protected $fillable = [
        'nombre',
        'tipo',
        'unidad',
        'descripcion',
    ];
}
