<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstruccionPortero extends Model
{
    protected $fillable = [
        'tactica_predefinida_id',
        'tipo_instruccion',
        'valor'
    ];

    public function tactica()
    {
        return $this->belongsTo(TacticaPredefinida::class);
    }
}
