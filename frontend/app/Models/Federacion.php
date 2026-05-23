<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Federacion extends Model
{
    use HasFactory;

    protected $table = 'federaciones';

    protected $fillable = [
        'nombre',
        'pais',
        'sigla',
        'logo',
        'divisiones',
        'confederacion_id',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
    public function confederacion()
    {
        return $this->belongsTo(Confederacion::class);
    }
    public function divisiones()
    {
        return $this->hasMany(Division::class);
    }
}
