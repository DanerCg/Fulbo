<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolBalonParado extends Model
{
    protected $table = 'roles_balon_parado';

    protected $fillable = [
        'tactica_predefinida_id',
        'jugador_id',
        'tipo_rol'
    ];

    public function tactica()
    {
        return $this->belongsTo(TacticaPredefinida::class);
    }

    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }
}
