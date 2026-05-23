<?php

namespace App\Http\Controllers;

use App\Models\InstruccionPortero;
use App\Models\TacticaPredefinida;
use Illuminate\Http\Request;

class InstruccionPorteroController extends Controller
{
    public function create(TacticaPredefinida $tactica)
    {
        return view('instrucciones-portero.create', compact('tactica'));
    }

    public function store(Request $request, TacticaPredefinida $tactica)
    {
        $request->validate([
            'tipo_instruccion' => 'required|string',
            'valor' => 'required|string'
        ]);

        InstruccionPortero::create([
            'tactica_predefinida_id' => $tactica->id,
            'tipo_instruccion' => $request->tipo_instruccion,
            'valor' => $request->valor
        ]);

        return back()->with('success', 'Instrucción para el portero agregada.');
    }

    public function destroy(InstruccionPortero $instr)
    {
        $instr->delete();
        return back()->with('success', 'Instrucción eliminada.');
    }
}
