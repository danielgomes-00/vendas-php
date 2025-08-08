@extends('layout.padrao')

@section('titulo-card')
    Inclusão de Registros
@endsection

@section('conteudo-card')
    <form action="{{ route('carros.store') }}" method="POST">
        @csrf
        <div class="">
            <label for="modelo" class="form-label">Modelo:</label>
            <input type="text" class="form-control" id="modelo" placeholder="Informe o modelo" name="modelo">
        </div>
        <div class="mt-3">
            <label for="ano" class="form-label">Ano:</label>
            <input type="text" class="form-control" id="ano" placeholder="Informe o ano" name="ano">
        </div>
            <div class="mt-3">
                <label for="cor" class="form-label">Cor:</label>
                <input type="text" class="form-control" id="cor" placeholder="Informe a cor" name="cor">
        </div>
        <div class="">
            <label for="placa" class="form-label">Placa:</label>
            <input type="text" class="form-control" id="placa" placeholder="Informe a placa" name="placa">
        </div>
@endsection

@section('rodape-card')
         <button type="submit" class="btn btn-primary btn-sm">Gravar</button>
    </form>
@endsection


