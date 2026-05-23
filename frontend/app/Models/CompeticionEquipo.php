<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompeticionEquipo extends Model
{
    use HasFactory;

    protected $table = 'competicion_equipo';

    protected $fillable = [
        'competicion_id',
        'equipo_id',
        'estado',
    ];

    public function competicion()
    {
        return $this->belongsTo(Competicion::class);
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
