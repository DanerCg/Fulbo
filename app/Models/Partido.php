<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $fillable = [
        'competicion_id',
        'equipo_local_id',
        'equipo_visitante_id',
        'fecha',
        'estadio',
        'fase',
        'estado_partido',
        'marcador_local',
        'marcador_visitante',
        'notas'
    ];

    /** 👌 CAST para convertir fecha a Carbon */
    protected $casts = [
        'fecha' => 'date', // Ahora siempre será Carbon, sin hora
    ];

    public function competicion()
    {
        return $this->belongsTo(Competicion::class);
    }

    public function equipoLocal()
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    public function equipoVisitante()
    {
        return $this->belongsTo(Equipo::class, 'equipo_visitante_id');
    }

    /** 🔥 RELACIÓN QUE TE FALTABA */
    public function estadisticas()
    {
        return $this->hasMany(EstadisticaJugadorPartido::class, 'partido_id');
    }
}
