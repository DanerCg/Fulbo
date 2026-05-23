<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstiloDefensivo extends Model
{
    protected $table = 'estilos_defensivos';
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function tacticas()
    {
        return $this->hasMany(TacticaPredefinida::class, 'estilo_defensivo_id');
    }
}
