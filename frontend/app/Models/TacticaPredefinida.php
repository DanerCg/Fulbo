<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TacticaPredefinida extends Model
{
    use HasFactory;

    protected $table = 'tacticas_predefinidas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'formacion',
        'linea_defensiva',
        'posiciones',
        'equipo_id',
        'alineacion_id',
        'estilo_ofensivo_id',
        'estilo_defensivo_id',
        'user_id',
        'creada_por',
    ];


    protected $casts = [
        'posiciones' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    // Jugadores asociados (tabla pivote)
    public function jugadores()
    {
        return $this->belongsToMany(Jugador::class, 'tactica_jugador', 'tactica_id', 'jugador_id')
            ->withPivot('posicion')
            ->withTimestamps();
    }

    // Estilo ofensivo
    public function estiloOfensivo()
    {
        return $this->belongsTo(EstiloOfensivo::class, 'estilo_ofensivo_id');
    }

    // Estilo defensivo
    public function estiloDefensivo()
    {
        return $this->belongsTo(EstiloDefensivo::class, 'estilo_defensivo_id');
    }

    public function rolesBalonParado()
    {
        return $this->hasMany(RolBalonParado::class, 'tactica_predefinida_id');
    }


    // Instrucciones individuales (uno por jugador opcional)
    public function instruccionesIndividuales()
    {
        return $this->hasMany(InstruccionIndividual::class, 'tactica_predefinida_id');
    }

    // Instrucciones del portero
    public function instruccionesPortero()
    {
        return $this->hasOne(InstruccionPortero::class, 'tactica_predefinida_id');
    }
    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function alineacion()
    {
        return $this->belongsTo(Alineacion::class);
    }
}
