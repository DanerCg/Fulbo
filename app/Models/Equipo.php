<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ciudad',
        'entrenador',
        'logo',
        'federacion_id',
        'division_id',
    ];

    // 🔗 Un equipo tiene muchos jugadores
    public function jugadores()
    {
        return $this->hasMany(Jugador::class);
    }
    public function federacion()
    {
        return $this->belongsTo(Federacion::class);
    }
    public function division()
    {
        return $this->belongsTo(Division::class);
    }
    // ...

    public function inscripcionesCompeticiones()
    {
        return $this->hasMany(CompeticionEquipo::class);
    }

    public function competiciones()
    {
        return $this->belongsToMany(Competicion::class, 'competicion_equipo')
            ->withPivot('estado')
            ->withTimestamps();
    }
    // Agrega esta relación
    public function entrenadorUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
    public function entrenador()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
