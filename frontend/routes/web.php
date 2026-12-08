<?php

use Illuminate\Support\Facades\Route;

// Controllers...
use App\Http\Controllers\{
    AlineacionesController,
    EquipoController,
    EstadisticasJugadorPartidoController,
    EstiloDefensivoController,
    EstiloOfensivoController,
    InstruccionIndividualController,
    InstruccionPorteroController,
    JugadorController,
    ProfileController,
    RolBalonParadoController,
    RoleController,
    TacticasPredefinidasController,
    TipoEstadisticaController,
    TipoJugadorController,
    UserController,
    CompeticionController,
    CompeticionEquipoController,
    FederacionController,
    PartidoController,
    ConfederacionController,
    DivisionController,
    EstadioController,
    SeleccionController,
    TacticasIAController
};

// Agrega el controlador del dashboard de entrenador
use App\Http\Controllers\Entrenador\DashboardController;
use App\Http\Controllers\Entrenador\IAController;
use App\Http\Controllers\Entrenador\PartidosController;
use App\Http\Controllers\Entrenador\PizarronController;
use App\Http\Controllers\Entrenador\PlantillaController;
use App\Http\Controllers\Entrenador\TacticasController;

Route::get('/', function () {
    return view('welcome');
});

// ---------------------- AUTENTICACIÓN ----------------------
require __DIR__ . '/auth.php';

// ---------------------- ÁREA PRIVADA ----------------------
Route::middleware(['auth'])->group(function () {

    // DASHBOARD DINÁMICO POR ROL (REEMPLAZA TU RUTA ACTUAL)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        // Verificar si es entrenador
        if ($user->role && $user->role->nombre === 'entrenador') {
            // Redirige al dashboard específico de entrenador
            return redirect()->route('entrenador.dashboard');
        }
        
        // Para otros roles o sin rol - tu vista actual
        return view('dashboard');
    })->name('dashboard');
    
    // DASHBOARD ESPECÍFICO PARA ENTRENADOR
    Route::get('/entrenador/dashboard', [DashboardController::class, 'index'])
         ->name('entrenador.dashboard');

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUDS GENERALES
    Route::resource('user', UserController::class);
    Route::resource('role', RoleController::class);

    // ---------------------- PLATAFORMA QA (AUTOMATIZACIÓN DE PRUEBAS) ----------------------
    Route::view('/qa', 'qa.index')->name('qa.index');

    Route::resource('tacticas-predefinidas', TacticasPredefinidasController::class)
        ->parameters(['tacticas-predefinidas' => 'tactica']);

    Route::resource('alineaciones', AlineacionesController::class)
        ->parameters(['alineaciones' => 'alineacion']);

Route::get('/jugadores/data', [JugadorController::class, 'data'])->name('jugadores.data');

Route::resource('jugadores', JugadorController::class)
    ->parameters(['jugadores' => 'jugador']);

    Route::resource('tipos-jugadores', TipoJugadorController::class)
        ->parameters(['tipos-jugadores' => 'tipo']);

    // Agrega esto ANTES del resource
    Route::get('/equipos/{equipo}/exportar-plantilla', [EquipoController::class, 'exportarPlantilla'])
        ->name('equipos.exportar-plantilla')
        ->where('equipo', '[0-9]+'); // Solo números para ID
    Route::post('/equipos/{equipo}/importar-plantilla', [EquipoController::class, 'importarPlantilla'])
        ->name('equipos.importar-plantilla');

    Route::resource('equipos', EquipoController::class);

    Route::resource('tipos-estadisticas', TipoEstadisticaController::class);

    // ---------------------- COMPETICIONES ----------------------
    Route::resource('competiciones', CompeticionController::class)
        ->parameters(['competiciones' => 'competicion'])
        ->only(['index', 'store', 'update', 'destroy']);

    // ---------------------- AJAX: PARTIDOS POR COMPETICIÓN ----------------------
    Route::get('/ajax/partidos-por-competicion/{id}', function ($id) {
        $partidos = \App\Models\Partido::where('competicion_id', $id)
            ->with(['equipoLocal', 'equipoVisitante'])
            ->orderBy('fecha')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'equipo_local' => ['nombre' => $p->equipoLocal->nombre],
                    'equipo_visitante' => ['nombre' => $p->equipoVisitante->nombre],
                    'fecha_formateada' => \Carbon\Carbon::parse($p->fecha)->format('d/m/Y'),
                ];
            });

        return response()->json($partidos);
    });

    // ---------------------- ESTADÍSTICAS ----------------------
    Route::resource('estadisticas-jugador', EstadisticasJugadorPartidoController::class);

    Route::get('/partidos/{id}', [EstadisticasJugadorPartidoController::class, 'show'])
        ->name('partidos.show');

    // ---------------------- ESTILOS OFENSIVOS ----------------------
    Route::resource('estilos-ofensivos', EstiloOfensivoController::class)
        ->parameters(['estilos-ofensivos' => 'estilo']);

    // ---------------------- ESTILOS DEFENSIVOS ----------------------
    Route::resource('estilos-defensivos', EstiloDefensivoController::class);

    // ---------------------- ROLES BALÓN PARADO ----------------------
    Route::prefix('tacticas-predefinidas/{tactica}')->group(function () {

        Route::get(
            '/roles-balon-parado/create',
            [RolBalonParadoController::class, 'create']
        )
            ->name('roles-balon-parado.create');

        Route::post(
            '/roles-balon-parado',
            [RolBalonParadoController::class, 'store']
        )
            ->name('roles-balon-parado.store');
    });

    Route::delete(
        '/roles-balon-parado/{rol}',
        [RolBalonParadoController::class, 'destroy']
    )
        ->name('roles-balon-parado.destroy');

    // ---------------------- INSTRUCCIONES INDIVIDUALES ----------------------
    Route::prefix('tacticas-predefinidas/{tactica}')->group(function () {

        Route::get(
            '/instrucciones-individuales/create',
            [InstruccionIndividualController::class, 'create']
        )
            ->name('instrucciones-individuales.create');

        Route::post(
            '/instrucciones-individuales',
            [InstruccionIndividualController::class, 'store']
        )
            ->name('instrucciones-individuales.store');
    });

    Route::delete(
        '/instrucciones-individuales/{instr}',
        [InstruccionIndividualController::class, 'destroy']
    )
        ->name('instrucciones-individuales.destroy');

    // ---------------------- INSTRUCCIONES PORTERO ----------------------
    Route::prefix('tacticas-predefinidas/{tactica}')->group(function () {

        Route::get(
            '/instrucciones-portero/create',
            [InstruccionPorteroController::class, 'create']
        )
            ->name('instrucciones-portero.create');

        Route::post(
            '/instrucciones-portero',
            [InstruccionPorteroController::class, 'store']
        )
            ->name('instrucciones-portero.store');
    });

    Route::delete(
        '/instrucciones-portero/{instr}',
        [InstruccionPorteroController::class, 'destroy']
    )
        ->name('instrucciones-portero.destroy');
});

// ---------------------- PARTIDOS (DEBE QUEDAR FUERA DEL AUTH SOLO SI LO NECESITAS PÚBLICO) ----------------------

// RUTAS JERÁRQUICAS PARA PARTIDOS
Route::get('/partidos', [PartidoController::class, 'competiciones'])->name('partidos.competiciones');
Route::get('/partidos/{competicion}/fases', [PartidoController::class, 'fases'])->name('partidos.fases');
Route::get('/partidos/{competicion}/{fase}', [PartidoController::class, 'index'])->name('partidos.index');

// CRUD DE PARTIDOS (manteniendo tus controladores)
Route::post('/partidos', [PartidoController::class, 'store'])->name('partidos.store');
Route::put('/partidos/{partido}', [PartidoController::class, 'update'])->name('partidos.update');
Route::delete('/partidos/{partido}', [PartidoController::class, 'destroy'])->name('partidos.destroy');


Route::resource('federaciones', FederacionController::class)
    ->parameters(['federaciones' => 'federacion'])
    ->middleware('auth');

Route::resource('divisiones', DivisionController::class)
    ->parameters(['divisiones' => 'division'])
    ->middleware('auth');

Route::resource('confederaciones', ConfederacionController::class)
    ->parameters(['confederaciones' => 'confederacion'])
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('competiciones/{competicion}/inscripciones', [CompeticionEquipoController::class, 'index'])
        ->name('competiciones.inscripciones.index');

    Route::post('competiciones/{competicion}/inscripciones', [CompeticionEquipoController::class, 'store'])
        ->name('competiciones.inscripciones.store');

    Route::delete('competiciones/{competicion}/inscripciones/{inscripcion}', [CompeticionEquipoController::class, 'destroy'])
        ->name('competiciones.inscripciones.destroy');
});

Route::prefix('selecciones')->group(function() {
    // Nivel 1: Listado de confederaciones para navegar
    Route::get('/confederaciones', [SeleccionController::class, 'confederaciones'])
        ->name('selecciones.confederaciones');
        
    // Nivel 2: Selecciones de una confederación
    Route::get('/confederaciones/{confederacion}/selecciones', [SeleccionController::class, 'index'])
        ->name('selecciones.byConfederacion');
});
Route::resource('selecciones', SeleccionController::class)
    ->parameters(['selecciones' => 'seleccion'])
    ->middleware('auth');

Route::resource('estadios', EstadioController::class);

Route::middleware(['auth'])->prefix('entrenador')->name('entrenador.')->group(function () {
    Route::get('/dashboard',           [DashboardController::class, 'index'])->name('dashboard');

    // Plantilla
    Route::get('/plantilla',           [PlantillaController::class,  'index'])->name('plantilla.index');
    Route::get('/plantilla/{jugador}', [PlantillaController::class,  'show']) ->name('plantilla.show');

    // Tácticas
    Route::get('/tacticas',            [TacticasController::class, 'index'])  ->name('tacticas.index');
    Route::get('/tacticas/crear',      [TacticasController::class, 'create']) ->name('tacticas.create');
    Route::post('/tacticas',           [TacticasController::class, 'store'])  ->name('tacticas.store');
    Route::get('/tacticas/{id}/editar',[TacticasController::class, 'edit'])   ->name('tacticas.edit');
    Route::put('/tacticas/{id}',       [TacticasController::class, 'update']) ->name('tacticas.update');
    Route::delete('/tacticas/{id}',    [TacticasController::class, 'destroy'])->name('tacticas.destroy');

    // Partidos
    Route::get('/partidos',            [PartidosController::class, 'index'])  ->name('partidos.index');

    // IA
    Route::get('/ia',                  [IAController::class, 'index'])                ->name('ia.index');
    Route::post('/ia/recomendaciones', [IAController::class, 'obtenerRecomendaciones'])->name('ia.recomendaciones');

    // Pizarrón
    Route::get('/pizarron', [PizarronController::class, 'index'])->name('pizarron.index');
});

Route::prefix('tacticas-ia')->name('tacticas.')->group(function () {
    Route::get('/',                    [TacticasIAController::class, 'index'])                ->name('index');
    Route::post('/recomendaciones',    [TacticasIAController::class, 'obtenerRecomendaciones'])->name('recomendaciones');
    Route::get('/partido/nuevo',       [TacticasIAController::class, 'crearPartido'])         ->name('crear_partido');
    Route::post('/partido/guardar',    [TacticasIAController::class, 'guardarPartido'])        ->name('guardar_partido');
});