<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Carro;

class CarroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $termo = $request->input('termo');

    if ($termo) {
        $relacaoCarros = Carro::where('modelo', 'like', "%{$termo}%")
                              ->orWhere('placa', 'like', "%{$termo}%")
                              ->get();
    } else {
        $relacaoCarros = Carro::all();
    }

    return view('Carro.index')
        ->with('carros', $relacaoCarros);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('Carro.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $carro = new Carro();
        $carro->modelo = $request->modelo;
        $carro->ano = $request->ano;
        $carro->cor = $request->cor;
        $carro->placa = $request->placa;

        $carro->save();
        return redirect()->route('carros.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Carro::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $carro = Carro::find($id);

        return view('Carro.edit')
            ->with('carro', $carro);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $carro = Carro::find($id);

        $carro->modelo = $request->modelo;
        $carro->ano = $request->ano;
        $carro->cor = $request->cor;
        $carro->placa = $request->placa;

        $carro->save();
        return redirect()->route('carros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $carro = Carro::find($id);
        $carro->delete();

        return redirect()->route('carros.index');
    }
}