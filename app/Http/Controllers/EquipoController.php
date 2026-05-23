<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Federacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Division;
use ZipArchive;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PlantillaJugadoresExport;
use App\Imports\JugadoresImport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with([
            'federacion',
            'division',
            'jugadores.tipo' // 👈 IMPORTANTE: jugadores + tipo del jugador
        ])->get();

        $federaciones = Federacion::orderBy('nombre')->get();
        $divisiones = Division::with('federacion')->orderBy('nombre')->get();

        return view('equipos.index', compact('equipos', 'federaciones', 'divisiones'));
    }



    public function create()
    {
        $federaciones = Federacion::orderBy('nombre')->get();
        return view('equipos.create', compact('federaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipos')->where(function ($q) use ($request) {
                    return $q->where('ciudad', $request->ciudad)
                        ->where('entrenador', $request->entrenador)
                        ->where('federacion_id', $request->federacion_id); // opcional, si quieres unicidad por federación
                })
            ],
            'ciudad'        => 'nullable|string|max:255',
            'entrenador'    => 'nullable|string|max:255',
            'logo'          => 'nullable|image|max:2048',
            'federacion_id' => 'nullable|exists:federaciones,id',
            'division_id'   => 'nullable|exists:divisiones,id',
        ], [
            'nombre.unique' => 'Ya existe un equipo con este nombre, ciudad, entrenador, federación y division.'
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $equipo = Equipo::create($validated);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo creado correctamente.')
            ->with('equipo_creado_id', $equipo->id);
    }

    public function edit(Equipo $equipo)
    {
        $federaciones = Federacion::orderBy('nombre')->get();
        return view('equipos.edit', compact('equipo', 'federaciones'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipos')->ignore($equipo->id)->where(function ($q) use ($request) {
                    return $q->where('ciudad', $request->ciudad)
                        ->where('entrenador', $request->entrenador)
                        ->where('federacion_id', $request->federacion_id);
                })
            ],
            'ciudad'        => 'nullable|string|max:255',
            'entrenador'    => 'nullable|string|max:255',
            'logo'          => 'nullable|image|max:2048',
            'federacion_id' => 'nullable|exists:federaciones,id',
            'division_id'   => 'nullable|exists:divisiones,id',
        ], [
            'nombre.unique' => 'Ya existe un equipo con este nombre, ciudad, entrenador, federación y division.'
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $equipo->update($validated);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente.');
    }

    public function show($id)
    {
        $equipo = Equipo::findOrFail($id);
        return view('equipos.show', compact('equipo'));
    }

    public function exportarPlantilla($id)
    {
        $equipo = Equipo::with(['jugadores.tipo', 'jugadores.seleccion'])->findOrFail($id);
        $nombreArchivo = preg_replace('/[^a-zA-Z0-9_]/', '_', $equipo->nombre);

        // Crear archivo ZIP en memoria
        $tempFile = tempnam(sys_get_temp_dir(), 'plantilla_');
        $zip = new ZipArchive();

        if ($zip->open($tempFile, ZipArchive::CREATE) !== TRUE) {
            abort(500, 'No se pudo crear el archivo ZIP');
        }

        try {
            // 1. Generar Excel
            $excelContent = Excel::raw(
                new PlantillaJugadoresExport($equipo),
                \Maatwebsite\Excel\Excel::XLSX
            );

            // 2. Agregar Excel al ZIP
            $zip->addFromString("{$nombreArchivo}_Plantilla.xlsx", $excelContent);

            // 3. Carpeta vacía para fotos
            $zip->addEmptyDir('fotos');

            // 4. Instrucciones
            $instrucciones = "📦 PLANTILLA PARA: {$equipo->nombre}\n\n";
            $instrucciones .= "📁 CONTENIDO:\n";
            $instrucciones .= "├── {$nombreArchivo}_Plantilla.xlsx\n";
            $instrucciones .= "│   ├── JUGADORES (para llenar)\n";
            $instrucciones .= "│   ├── GUIA_TIPOS (referencia)\n";
            $instrucciones .= "│   ├── GUIA_SELECCIONES (referencia)\n";
            $instrucciones .= "│   └── INSTRUCCIONES (detalles)\n";
            $instrucciones .= "└── fotos/ (carpeta para fotos)\n\n";
            $instrucciones .= "📋 PASOS:\n";
            $instrucciones .= "1. Extraiga TODO el contenido del ZIP\n";
            $instrucciones .= "2. Abra el Excel y llene la hoja 'JUGADORES'\n";
            $instrucciones .= "3. Coloque las fotos en la carpeta 'fotos/'\n";
            $instrucciones .= "4. Suba ambos archivos al sistema\n\n";
            $instrucciones .= "⚠️ IMPORTANTE:\n";
            $instrucciones .= "• Los nombres en Excel deben coincidir EXACTAMENTE\n";
            $instrucciones .= "• Las fotos deben tener el mismo nombre que en 'foto_nombre'\n";
            $zip->addFromString('📚 INSTRUCCIONES.txt', $instrucciones);

            // 5. Si hay fotos existentes, agregar referencia
            $jugadoresConFoto = $equipo->jugadores()->whereNotNull('foto')->get();
            if ($jugadoresConFoto->count() > 0) {
                $contenido = "📸 FOTOS EXISTENTES EN EL SISTEMA:\n\n";
                foreach ($jugadoresConFoto as $jugador) {
                    $contenido .= "• {$jugador->nombre} {$jugador->apellido}: {$jugador->foto}\n";
                }
                $contenido .= "\n💡 Puedes usar estos mismos nombres o cambiarlos.\n";
                $zip->addFromString('fotos_existentes.txt', $contenido);
            }

            $zip->close();

            // Descargar
            return response()->download($tempFile, "{$nombreArchivo}_Plantilla_Completa.zip")
                ->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            if ($zip) {
                $zip->close();
            }
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }

            // Mensaje de error útil
            return response("Error al generar la plantilla: " . $e->getMessage() .
                "\n\nPor favor, verifica que todos los archivos en app/Exports/ existan.", 500);
        }
    }
    public function importarPlantilla(Request $request, $id)
    {
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls',
            'fotos' => 'nullable|file|mimes:zip',
            'sobreescribir' => 'nullable|boolean'
        ]);

        $equipo = Equipo::findOrFail($id);
        $sobreescribir = $request->boolean('sobreescribir');

        try {
            DB::beginTransaction();

            Log::info("Iniciando importación para equipo: {$equipo->nombre} (ID: {$id})");

            // 1. Procesar Excel
            $import = new JugadoresImport($equipo->id, $sobreescribir);
            Excel::import($import, $request->file('excel'));

            // 2. Procesar ZIP de fotos si existe
            $fotosProcesadas = 0;
            if ($request->hasFile('fotos')) {
                $fotosProcesadas = $this->procesarFotos($request->file('fotos'), $equipo);
            }

            // 3. Obtener estadísticas
            $totalJugadores = $equipo->jugadores()->count();
            $jugadoresNuevos = $equipo->jugadores()
                ->whereDate('created_at', today())
                ->count();

            DB::commit();

            Log::info("Importación exitosa: {$totalJugadores} jugadores totales, {$jugadoresNuevos} nuevos");

            return redirect()
                ->route('equipos.index')
                ->with(
                    'success',
                    "✅ Plantilla importada correctamente\n" .
                        "Se procesaron $totalJugadores jugadores ($jugadoresNuevos nuevos). " .
                        ($fotosProcesadas > 0 ? "$fotosProcesadas fotos procesadas." : "")
                );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('ERROR en importación:', [
                'equipo_id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Ver logs en storage/logs/laravel.log
            $logPath = storage_path('logs/laravel.log');
            $logContent = file_exists($logPath) ? file_get_contents($logPath) : 'No hay archivo de log';

            $mensajeError = $e->getMessage();

            // Mensaje más específico
            if (str_contains($mensajeError, 'nombre es requerido') || str_contains($mensajeError, 'apellido es requerido')) {
                $mensajeError = "El archivo Excel tiene filas incompletas.\n\n" .
                    "Por favor verifica que:\n" .
                    "1. Todas las filas tengan nombre y apellido\n" .
                    "2. No haya filas completamente vacías\n" .
                    "3. La primera fila sean solo los encabezados\n\n" .
                    "Revisa el archivo de logs para más detalles.";
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', '❌ Error al importar: ' . $mensajeError);
        }
    }
    private function procesarFotos($archivoZip, $equipo)
    {
        $zip = new \ZipArchive();
        $tempDir = storage_path('app/temp_fotos_' . time());
        $fotosProcesadas = 0;

        Log::info("Iniciando procesamiento de fotos para equipo: {$equipo->nombre}");

        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        if ($zip->open($archivoZip->getRealPath()) === TRUE) {
            Log::info("Archivo ZIP abierto correctamente: " . $archivoZip->getClientOriginalName());

            // Extraer archivos
            $zip->extractTo($tempDir);
            $zip->close();

            Log::info("Archivos extraídos a: {$tempDir}");

            // Buscar carpeta de fotos
            $fotosDir = $tempDir . '/fotos';
            if (!file_exists($fotosDir)) {
                Log::info("Carpeta 'fotos' no encontrada en raíz, buscando en subdirectorios...");
                $fotosDir = $this->buscarCarpetaFotos($tempDir);
            }

            if ($fotosDir && file_exists($fotosDir)) {
                Log::info("Carpeta de fotos encontrada: {$fotosDir}");

                // Crear directorio de destino si no existe
                $destinoDir = storage_path('app/public/jugadores/fotos');
                if (!file_exists($destinoDir)) {
                    mkdir($destinoDir, 0755, true);
                    Log::info("Directorio de destino creado: {$destinoDir}");
                }

                // Procesar cada archivo de foto
                $archivos = scandir($fotosDir);
                Log::info("Archivos encontrados en carpeta de fotos: " . count($archivos));

                foreach ($archivos as $archivo) {
                    if ($archivo !== '.' && $archivo !== '..' && !is_dir($fotosDir . '/' . $archivo)) {
                        $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

                        // Validar que sea una imagen
                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            Log::info("Procesando archivo: {$archivo}");

                            // Buscar jugador por nombre de foto (sin la extensión)
                            $nombreSinExt = pathinfo($archivo, PATHINFO_FILENAME);

                            // Buscar jugador que tenga este nombre de archivo en su campo 'foto'
                            $jugador = $equipo->jugadores()
                                ->where('foto', 'like', '%' . $nombreSinExt . '%')
                                ->orWhere('foto', 'like', '%' . $archivo . '%')
                                ->first();

                            // Si no se encuentra por nombre de archivo, buscar por nombre/apellido
                            if (!$jugador) {
                                Log::info("No encontrado por nombre de archivo, buscando por nombre...");

                                // Intentar extraer nombre y apellido del nombre del archivo
                                // Ej: "pedro_pascal.jpg" o "pascal.jpg" o "pedro.jpg"
                                $nombreBusqueda = str_replace(['_', '-', '.jpg', '.jpeg', '.png', '.gif'], ' ', $nombreSinExt);
                                $partes = explode(' ', trim($nombreBusqueda));

                                if (count($partes) >= 2) {
                                    // Buscar por nombre y apellido
                                    $jugador = $equipo->jugadores()
                                        ->where('nombre', 'like', '%' . $partes[0] . '%')
                                        ->where('apellido', 'like', '%' . end($partes) . '%')
                                        ->first();
                                }

                                if (!$jugador && count($partes) > 0) {
                                    // Buscar solo por apellido
                                    $jugador = $equipo->jugadores()
                                        ->where('apellido', 'like', '%' . $partes[0] . '%')
                                        ->orWhere('nombre', 'like', '%' . $partes[0] . '%')
                                        ->first();
                                }
                            }

                            if ($jugador) {
                                Log::info("Jugador encontrado: {$jugador->nombre} {$jugador->apellido} (ID: {$jugador->id})");

                                // Generar nombre único para la foto
                                $nombreUnico = $jugador->id . '_' . time() . '_' . $archivo;
                                $rutaDestino = 'jugadores/fotos/' . $nombreUnico;
                                $rutaCompleta = storage_path('app/public/' . $rutaDestino);

                                // Copiar la foto
                                if (copy($fotosDir . '/' . $archivo, $rutaCompleta)) {
                                    // Actualizar jugador
                                    $jugador->update(['foto' => $rutaDestino]);
                                    $fotosProcesadas++;
                                    Log::info("✓ Foto asignada: {$rutaDestino}");
                                } else {
                                    Log::error("Error al copiar foto: {$archivo}");
                                }
                            } else {
                                Log::warning("No se encontró jugador para la foto: {$archivo}");
                            }
                        } else {
                            Log::info("Archivo ignorado (no es imagen): {$archivo}");
                        }
                    }
                }
            } else {
                Log::warning("No se encontró carpeta de fotos en el ZIP");
            }

            // Limpiar directorio temporal
            $this->eliminarDirectorio($tempDir);
            Log::info("Directorio temporal eliminado: {$tempDir}");
        } else {
            Log::error("Error al abrir el archivo ZIP");
        }

        Log::info("Fotos procesadas: {$fotosProcesadas}");
        return $fotosProcesadas;
    }

    private function buscarCarpetaFotos($directorio)
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directorio, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isDir() && strtolower($file->getFilename()) === 'fotos') {
                return $file->getPathname();
            }
        }

        // Si no encuentra carpeta 'fotos', buscar cualquier carpeta con imágenes
        foreach ($iterator as $file) {
            if ($file->isDir()) {
                $subDir = $file->getPathname();
                $subFiles = scandir($subDir);
                foreach ($subFiles as $subFile) {
                    if ($subFile !== '.' && $subFile !== '..') {
                        $extension = strtolower(pathinfo($subFile, PATHINFO_EXTENSION));
                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            return $subDir;
                        }
                    }
                }
            }
        }

        return null;
    }

    private function eliminarDirectorio($dir)
    {
        if (!file_exists($dir)) return;

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "$dir/$file";
            if (is_dir($path)) {
                $this->eliminarDirectorio($path);
            } else {
                unlink($path);
            }
        }
        rmdir($dir);
    }
}
