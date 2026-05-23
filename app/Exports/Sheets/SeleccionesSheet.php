<?php

namespace App\Exports\Sheets;

use App\Models\Seleccion;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class SeleccionesSheet implements FromArray, WithTitle
{
    public function array(): array
    {
        $data = [];
        // Solo nombre (sin id)
        $data[] = ['nombre'];
        
        $selecciones = Seleccion::select('nombre')->orderBy('nombre')->get();
        
        foreach ($selecciones as $seleccion) {
            $data[] = [$seleccion->nombre];
        }
        
        return $data;
    }
    
    public function title(): string
    {
        return 'GUIA_SELECCIONES';
    }
}