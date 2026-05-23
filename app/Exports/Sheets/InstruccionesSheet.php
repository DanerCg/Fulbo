<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class InstruccionesSheet implements FromArray, WithTitle
{
    public function array(): array
    {
        return [
            ['📋 INSTRUCCIONES IMPORTANTES'],
            [''],
            ['1. SOLO MODIFIQUE LA HOJA "JUGADORES"'],
            ['2. Use EXACTAMENTE los nombres de la hoja GUIA_TIPOS en la columna "tipo_jugador"'],
            ['3. Use EXACTAMENTE los nombres de la hoja GUIA_SELECCIONES en "seleccion_nacional"'],
            ['4. DEJE VACÍO si un jugador no tiene selección nacional'],
            [''],
            ['EJEMPLO CORRECTO:'],
            ['nombre    | apellido | tipo_jugador       | seleccion_nacional | foto_nombre'],
            ['Lionel    | Messi    | Delantero Centro   | Argentina          | messi.jpg'],
            ['Andrés    | Iniesta  | Mediocentro        | España             | iniesta.jpg'],
            ['Manuel    | Neuer    | Portero            | Alemania           | neuer.jpg'],
            [''],
            ['⚠️ ERROR COMÚN: NO USAR IDs, USAR NOMBRES'],
            ['❌ INCORRECTO: tipo_jugador = 2'],
            ['✅ CORRECTO: tipo_jugador = "Delantero Centro"'],
            [''],
            ['PARA FOTOS:'],
            ['1. Coloque todas las fotos en una carpeta llamada "fotos"'],
            ['2. Comprima esa carpeta en un archivo ZIP'],
            ['3. Suba el ZIP junto con el Excel'],
            ['4. Los nombres de fotos deben coincidir con "foto_nombre" en el Excel'],
        ];
    }

    public function title(): string
    {
        return 'INSTRUCCIONES';
    }
}
