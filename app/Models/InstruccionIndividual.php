<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstruccionIndividual extends Model
{
    protected $fillable = [
        'tactica_predefinida_id',
        'jugador_id',
        'instruccion'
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
