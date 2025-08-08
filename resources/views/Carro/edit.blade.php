@extends('layout.padrao')

@section('titulo-card')
    Alteração de Registros
@endsection

@section('conteudo-card')
    <form action="{{ route('carros.update', $carro->id) }}" method="POST">
        @method('PUT')
        @csrf
        <div class="">
            <label for="nome" class="form-label">Modelo:</label>
            <input type="text" class="form-control" id="modelo" placeholder="Informe o modelo" name="modelo" value="{{ $carro->modelo }}">
        </div>
        <div class="mt-3">
            <label for="ano" class="form-label">Ano:</label>
            <input type="text" class="form-control" id="ano" placeholder="Informe o ano" name="ano" value="{{ $carro->ano }}">
        </div>
        <div class="mt-3">
            <label for="cor" class="form-label">Cor:</label>
            <input type="text" class="form-control" id="cor" placeholder="Informe a cor" name="cor" value="{{ $carro->cor }}">
        </div>
        <div class="mt-3">
            <label for="placa" class="form-label">Placa:</label>
            <input type="text" class="form-control" id="placa" placeholder="Informe a placa" name="placa" value="{{ $carro->placa }}">
        </div>

        
@endsection

@section('rodape-card')
        <button type="submit" class="btn btn-primary btn-sm">Gravar</button>
    </form>
@endsection
  