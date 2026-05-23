<?php

namespace App\Imports;

use App\Models\Jugador;
use App\Models\TipoJugador;
use App\Models\Seleccion;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;

class JugadoresImport implements ToModel, WithHeadingRow
{
    protected $equipoId;
    protected $sobreescribir;
    protected $tiposCache = [];
    protected $seleccionesCache = [];
    protected $rowCount = 0;

    public function __construct($equipoId, $sobreescribir = false)
    {
        $this->equipoId = $equipoId;
        $this->sobreescribir = $sobreescribir;
        
        $this->cargarTipos();
        $this->cargarSelecciones();
    }

    private function cargarTipos()
    {
        $tipos = TipoJugador::all();
        foreach ($tipos as $tipo) {
            $this->tiposCache[strtolower(trim($tipo->nombre))] = $tipo->id;
        }
    }

    private function cargarSelecciones()
    {
        $selecciones = Seleccion::all();
        foreach ($selecciones as $seleccion) {
            $this->seleccionesCache[strtolower(trim($seleccion->nombre))] = $seleccion->id;
        }
    }

    public function model(array $row)
    {
        $this->rowCount++;
        
        // Limpiar datos
        foreach ($row as $key => $value) {
            $row[$key] = is_null($value) ? '' : trim(strval($value));
        }
        
        // Saltar si es fila de encabezados
        if (isset($row['nombre']) && strtolower($row['nombre']) === 'nombre') {
            return null;
        }
        
        // Saltar si está completamente vacía
        $allEmpty = true;
        foreach ($row as $value) {
            if (!empty($value)) {
                $allEmpty = false;
                break;
            }
        }
        if ($allEmpty) {
            return null;
        }
        
        // Validar datos mínimos
        $nombre = $row['nombre'] ?? '';
        $apellido = $row['apellido'] ?? '';
        $tipoNombre = $row['tipo_jugador'] ?? '';
        
        if (empty($nombre) || empty($apellido) || empty($tipoNombre)) {
            Log::warning("Fila {$this->rowCount} incompleta - Nombre: '{$nombre}', Apellido: '{$apellido}', Tipo: '{$tipoNombre}'");
            return null; // Omitir fila incompleta
        }
        
        // Buscar tipo de jugador
        $tipoBusqueda = strtolower($tipoNombre);
        $tipoJugadorId = $this->tiposCache[$tipoBusqueda] ?? null;
        
        if (!$tipoJugadorId) {
            // Buscar coincidencia parcial
            $tipo = TipoJugador::whereRaw('LOWER(nombre) LIKE ?', ['%' . $tipoBusqueda . '%'])->first();
            if ($tipo) {
                $tipoJugadorId = $tipo->id;
            } else {
                Log::error("Tipo no encontrado: '{$tipoNombre}'");
                return null; // Omitir esta fila
            }
        }
        
        // Buscar selección
        $seleccionId = null;
        $seleccionNombre = $row['seleccion_nacional'] ?? '';
        
        if (!empty($seleccionNombre)) {
            $seleccionBusqueda = strtolower($seleccionNombre);
            $seleccionId = $this->seleccionesCache[$seleccionBusqueda] ?? null;
            
            if (!$seleccionId) {
                $seleccion = Seleccion::whereRaw('LOWER(nombre) LIKE ?', ['%' . $seleccionBusqueda . '%'])->first();
                if ($seleccion) {
                    $seleccionId = $seleccion->id;
                }
            }
        }
        
        // Preparar datos
        $data = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'tipo_jugador_id' => $tipoJugadorId,
            'equipo_id' => $this->equipoId,
            'nacionalidad' => $row['nacionalidad'] ?? null,
            'foto' => !empty($row['foto_nombre']) ? 'jugadores/fotos/' . $row['foto_nombre'] : null,
        ];
        
        if ($seleccionId) {
            $data['seleccion_id'] = $seleccionId;
        }
        
        // Buscar jugador existente
        if ($this->sobreescribir) {
            $jugadorExistente = Jugador::where('equipo_id', $this->equipoId)
                ->where('nombre', $nombre)
                ->where('apellido', $apellido)
                ->first();
                
            if ($jugadorExistente) {
                $jugadorExistente->update($data);
                Log::info("Jugador actualizado: {$nombre} {$apellido}");
                return null;
            }
        }
        
        Log::info("Nuevo jugador creado: {$nombre} {$apellido}");
        return new Jugador($data);
    }
}