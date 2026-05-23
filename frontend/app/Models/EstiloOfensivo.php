<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstiloOfensivo extends Model
{
    protected $table = 'estilos_ofensivos';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function tacticas()
    {
        return $this->hasMany(TacticaPredefinida::class, 'estilo_ofensivo_id');
    }
}
