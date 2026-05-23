<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competicion extends Model
{
    use HasFactory;

    protected $table = 'competiciones';

    protected $fillable = [
        'nombre',
        'temporada',
        'imagen',

        // Relaciones
        'federacion_id',
        'division_id',
        'confederacion_id',

        // Nuevos campos
        'formato',
        'formato_extra',
        'nivel_minimo',
        'nivel_maximo',
        'es_oficial',
        'es_internacional',
    ];

    // ============================
    // RELACIONES
    // ============================

    public function federacion()
    {
        return $this->belongsTo(Federacion::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function confederacion()
    {
        return $this->belongsTo(Confederacion::class);
    }

    // Equipos inscritos
    // ...

    public function inscripciones()
    {
        return $this->hasMany(CompeticionEquipo::class);
    }

    public function equipos()
    {
        return $this->belongsToMany(Equipo::class, 'competicion_equipo')
            ->withPivot('estado')
            ->withTimestamps();
    }
    public function partidos()
    {
        return $this->hasMany(Partido::class, 'competicion_id');
    }
}
