<?php

use Illuminate\Support\Facades\Route;

use App\http\Controllers\CarroController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\ClienteController;

Route::get('/', [VendaController::class, 'index']);

Route::resource('carros', CarroController::class);
Route::resource('clientes', ClienteController::class);

// Rotas personalizadas para vendas com dois parâmetros
Route::get('vendas/{cliente_id}/{carro_id}/edit', [VendaController::class, 'edit'])->name('vendas.edit');
Route::put('vendas/{cliente_id}/{carro_id}', [VendaController::class, 'update'])->name('vendas.update');
Route::delete('vendas/{cliente_id}/{carro_id}', [VendaController::class, 'destroy'])->name('vendas.destroy');
Route::resource('vendas', VendaController::class)->except(['edit', 'update', 'destroy'])->parameters([
    'vendas' => 'cliente_id,carro_id'
]);



