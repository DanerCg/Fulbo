<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadisticaJugadorPartido extends Model
{
    protected $table = 'estadisticas_jugador_partido'; // 👈 importantísimo en tu caso (Postgres)
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'jugador_id',
        'tipo_estadistica_id',
        'valor',
        'partido_id', // 👈 sin esto, a veces Eloquent no mantiene el FK en memoria y fallan redirecciones
    ];


    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }

    public function tipoEstadistica()
    {
        return $this->belongsTo(TipoEstadistica::class);
    }
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }
}
