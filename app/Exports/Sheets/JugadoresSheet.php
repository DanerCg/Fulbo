<?php

namespace App\Exports\Sheets;

use App\Models\Equipo;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class JugadoresSheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize
{
    protected $equipo;
    
    public function __construct(Equipo $equipo)
    {
        $this->equipo = $equipo;
    }
    
    public function headings(): array
    {
        return [
            'nombre',
            'apellido', 
            'tipo_jugador',      // ⚠️ USAR NOMBRES de GUIA_TIPOS
            'seleccion_nacional', // ⚠️ USAR NOMBRES de GUIA_SELECCIONES
            'foto_nombre',
            'nacionalidad'
        ];
    }
    
    public function array(): array
    {
        $data = [];
        // NO agregar $this->headings() aquí, se agrega automáticamente
        
        // Agregar jugadores existentes si los hay
        foreach ($this->equipo->jugadores as $jugador) {
            $data[] = [
                $jugador->nombre,
                $jugador->apellido,
                $jugador->tipo->nombre ?? '',           // Nombre del tipo
                $jugador->seleccion->nombre ?? '',      // Nombre de la selección
                $jugador->foto ? basename($jugador->foto) : '',
                $jugador->nacionalidad ?? ''
            ];
        }
        
        // Agregar 10 filas vacías para nuevos jugadores
        for ($i = 0; $i < 10; $i++) {
            $data[] = ['', '', '', '', '', ''];
        }
        
        return $data;
    }
    
    public function title(): string
    {
        return 'JUGADORES';
    }
}