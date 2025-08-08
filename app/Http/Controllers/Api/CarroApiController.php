<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carro;

class CarroApiController extends Controller
{
    public function index()
    {
        return response()->json(Carro::all());
    }

    public function store(Request $request)
    {
        $carro = Carro::create($request->all());
        return response()->json($carro, 201);
    }

    public function show($id)
    {
        $carro = Carro::findOrFail($id);
        return response()->json($carro);
    }

    public function update(Request $request, $id)
    {
        $carro = Carro::findOrFail($id);
        $carro->update($request->all());
        return response()->json($carro);
    }

    public function destroy($id)
    {
        Carro::destroy($id);
        return response()->json(['mensagem' => 'Carro excluído com sucesso']);
    }
}
