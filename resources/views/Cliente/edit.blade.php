@extends('layout.padrao')

@section('titulo-card')
    Editar Cliente
@endsection

@section('conteudo-card')
    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" class="form-control" id="nome" name="nome" value="{{ $cliente->nome }}" required>
        </div>
        <div class="form-group mt-3">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $cliente->email }}" required>
        </div>
        <div class="form-group mt-3">
            <label for="telefone">Telefone:</label>
            <input type="text" class="form-control" id="telefone" name="telefone" value="{{ $cliente->telefone }}" required>
        </div>
@endsection

@section('rodape-card')
    <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
@endsection 