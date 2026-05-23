<?php

namespace App\Exports\Sheets;

use App\Models\TipoJugador;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class TiposJugadoresSheet implements FromArray, WithTitle
{
    public function array(): array
    {
        $data = [];
        // Solo mostramos nombre (sin id para que el usuario vea solo nombres)
        $data[] = ['nombre'];
        
        $tipos = TipoJugador::select('nombre')->orderBy('nombre')->get();
        
        foreach ($tipos as $tipo) {
            $data[] = [$tipo->nombre];
        }
        
        return $data;
    }
    
    public function title(): string
    {
        return 'GUIA_TIPOS';
    }
}