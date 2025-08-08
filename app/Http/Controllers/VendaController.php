<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use App\Models\Cliente;
use Illuminate\Http\Request;

class VendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendas = Cliente::with('carros')->get();
        return view('Venda.index', compact('vendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $carros = Carro::all();
        $clientes = Cliente::all();
        return view('Venda.create', compact('carros', 'clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required',
            'carro_id' => 'required',
            'quantidade' => 'required|numeric|min:1',
            'preco_unitario' => 'required|numeric|min:0',
            'data_venda' => 'required|date'
        ]);

        $cliente = Cliente::findOrFail($request->cliente_id);
        if ($cliente->carros()->where('carro_id', $request->carro_id)->exists()) {
            return redirect()->back()->withErrors('Este cliente já possui uma venda para este carro.');
        }
        $preco_total = $request->quantidade * $request->preco_unitario;

        $cliente->carros()->attach($request->carro_id, [
            'quantidade' => $request->quantidade,
            'preco_unitario' => $request->preco_unitario,
            'preco_total' => $preco_total,
            'data_venda' => $request->data_venda
        ]);

        return redirect()->route('vendas.index')->with('success', 'Venda registrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($cliente_id, $carro_id)
    {
        $cliente = Cliente::findOrFail($cliente_id);
        $carro = $cliente->carros()->where('carro_id', $carro_id)->first();
        $pivot = $carro->pivot;
        $carros = Carro::all();
        $clientes = Cliente::all();
        return view('Venda.edit', compact('cliente', 'carro', 'pivot', 'carros', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $cliente_id, $carro_id)
    {
        $request->validate([
            'cliente_id' => 'required',
            'carro_id' => 'required',
            'quantidade' => 'required|numeric|min:1',
            'preco_unitario' => 'required|numeric|min:0',
            'data_venda' => 'required|date'
        ]);

        $novoCliente = Cliente::findOrFail($request->cliente_id);
        $preco_total = $request->quantidade * $request->preco_unitario;

        $jaExiste = $novoCliente->carros()
            ->where('carro_id', $request->carro_id)
            ->where(function($q) use ($cliente_id, $carro_id) {
                $q->where('cliente_id', '!=', $cliente_id)
                  ->orWhere('carro_id', '!=', $carro_id);
            })
            ->exists();
        if ($jaExiste) {
            return redirect()->back()->withErrors('Este cliente já possui uma venda para este carro.');
        }

        $clienteAntigo = Cliente::findOrFail($cliente_id);
        $clienteAntigo->carros()->detach($carro_id);
        $novoCliente->carros()->attach($request->carro_id, [
            'quantidade' => $request->quantidade,
            'preco_unitario' => $request->preco_unitario,
            'preco_total' => $preco_total,
            'data_venda' => $request->data_venda
        ]);

        return redirect()->route('vendas.index')->with('success', 'Venda atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($cliente_id, $carro_id)
    {
        $cliente = Cliente::findOrFail($cliente_id);
        $cliente->carros()->detach($carro_id);

        return redirect()->route('vendas.index')->with('success', 'Venda excluída com sucesso!');
    }
}
