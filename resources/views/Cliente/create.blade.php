@extends('layout.padrao')

@section('titulo-card')
    Novo Cliente
@endsection

@section('conteudo-card')
    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
        </div>
        <div class="form-group mt-3">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group mt-3">
            <label for="telefone">Telefone:</label>
            <input type="text" class="form-control" id="telefone" name="telefone" required>
        </div>
@endsection

@section('rodape-card')
    <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
@endsection 