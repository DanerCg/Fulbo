<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TacticaPredefinida;
use App\Models\TipoJugador;

class Jugador extends Model
{
    use HasFactory;

    protected $table = 'jugadores';

    protected $fillable = [
        'nombre',
        'apellido',
        'tipo_jugador_id',
        'equipo_id',
        'habilidades',
        'nacionalidad',
        'seleccion_id',
        'foto',
    ];

    /**
     * Para que Laravel convierta automáticamente el JSON de habilidades en array.
     */
    protected $casts = [
        'habilidades' => 'array',
    ];

    /**
     * Relación con el tipo de jugador (por ejemplo: defensa, delantero, etc.)
     */
    public function tipo()
    {
        return $this->belongsTo(TipoJugador::class, 'tipo_jugador_id');
    }

    /**
     * Relación muchos a muchos con las tácticas predefinidas.
     */
    public function tacticas()
    {
        return $this->belongsToMany(
            TacticaPredefinida::class,
            'tactica_jugador',
            'jugador_id',
            relatedPivotKey: 'tactica_id'
        )->withPivot('posicion')
            ->withTimestamps();
    }
    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
    public function seleccion()
    {
        return $this->belongsTo(Seleccion::class);
    }
    public function tipoJugador()
{
    return $this->belongsTo(TipoJugador::class, 'tipo_jugador_id');
}

public function scopeBusquedaHeuristica($query, string $termino)
{
    return $query
        ->selectRaw("jugadores.*, similarity(nombre || ' ' || apellido, ?) as score", [$termino])
        ->whereRaw("
            levenshtein(lower(nombre), lower(?)) <= 1
            OR levenshtein(lower(apellido), lower(?)) <= 1
            OR levenshtein(lower(nombre || ' ' || apellido), lower(?)) <= 1
            OR similarity(nombre || ' ' || apellido, ?) > 0.3
        ", [$termino, $termino, $termino, $termino])
        ->orderByDesc('score');
}
}
