<?php

namespace App\Exports;

use App\Models\Equipo;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PlantillaJugadoresExport implements WithMultipleSheets
{
    protected $equipo;
    
    public function __construct(Equipo $equipo)
    {
        $this->equipo = $equipo;
    }
    
    public function sheets(): array
    {
        $sheets = [];
        
        $sheets[] = new \App\Exports\Sheets\JugadoresSheet($this->equipo);
        $sheets[] = new \App\Exports\Sheets\TiposJugadoresSheet();
        $sheets[] = new \App\Exports\Sheets\SeleccionesSheet();
        $sheets[] = new \App\Exports\Sheets\InstruccionesSheet();
        
        return $sheets;
    }
}