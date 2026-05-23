<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alineacion extends Model
{
    use HasFactory;

    protected $table = 'alineaciones';

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'formacion',
        'posiciones',
    ];

    protected $casts = [
        'posiciones' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
