@extends('layout.padrao')

@section('titulo-card')
    Editar Venda
@endsection

@section('conteudo-card')
    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
    <form action="{{ route('vendas.update', [$cliente->id, $carro->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="cliente_id">Cliente:</label>
            <select class="form-control" id="cliente_id" name="cliente_id" required>
                @foreach($clientes as $c)
                    <option value="{{ $c->id }}" {{ $cliente->id == $c->id ? 'selected' : '' }}>{{ $c->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mt-3">
            <label for="carro_id">Carro:</label>
            <select class="form-control" id="carro_id" name="carro_id" required>
                @foreach($carros as $c)
                    <option value="{{ $c->id }}" {{ $carro->id == $c->id ? 'selected' : '' }}>{{ $c->modelo }} - {{ $c->placa }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mt-3">
            <label for="quantidade">Quantidade:</label>
            <input type="number" class="form-control" id="quantidade" name="quantidade" min="1" value="{{ $pivot->quantidade }}" required>
        </div>
        <div class="form-group mt-3">
            <label for="preco_unitario">Preço Unitário (R$):</label>
            <input type="number" class="form-control" id="preco_unitario" name="preco_unitario" step="0.01" min="0" value="{{ $pivot->preco_unitario }}" required>
        </div>
        <div class="form-group mt-3">
            <label for="data_venda">Data da Venda:</label>
            <input type="date" class="form-control" id="data_venda" name="data_venda" value="{{ $pivot->data_venda }}" required>
        </div>
@endsection

@section('rodape-card')
    <button type="submit" class="btn btn-primary">Atualizar Venda</button>
    </form>
@endsection 