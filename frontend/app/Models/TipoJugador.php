<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoJugador extends Model
{
    use HasFactory;
 protected $table = 'tipos_jugadores';
    protected $fillable = ['nombre'];

    public function jugadores()
    {
        return $this->hasMany(Jugador::class);
    }
}
