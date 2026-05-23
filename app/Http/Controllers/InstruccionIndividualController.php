<?php

namespace App\Http\Controllers;

use App\Models\InstruccionIndividual;
use App\Models\Jugador;
use App\Models\TacticaPredefinida;
use Illuminate\Http\Request;

class InstruccionIndividualController extends Controller
{
    public function create(TacticaPredefinida $tactica)
    {
        $jugadores = Jugador::all();
        return view('instrucciones-individuales.create', compact('tactica', 'jugadores'));
    }

    public function store(Request $request, TacticaPredefinida $tactica)
    {
        $request->validate([
            'jugador_id' => 'required|exists:jugadores,id',
            'instruccion' => 'required|string'
        ]);

        InstruccionIndividual::create([
            'tactica_predefinida_id' => $tactica->id,
            'jugador_id' => $request->jugador_id,
            'instruccion' => $request->instruccion
        ]);

        return back()->with('success', 'Instrucción individual agregada.');
    }

    public function destroy(InstruccionIndividual $instr)
    {
        $instr->delete();
        return back()->with('success', 'Instrucción eliminada.');
    }
}
