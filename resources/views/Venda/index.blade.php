@extends('layout.padrao')

@section('titulo-card')
    Registro de Vendas
@endsection

@section('conteudo-card')
    <div class="table-responsive">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Vendas de Carros</h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('vendas.index') }}" method="GET" class="mb-3">
            <div class="form-group">
                <label for="cliente_id">Filtrar por Cliente:</label>
                <select class="form-control" id="cliente_id" name="cliente_id" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    @foreach($vendas as $cliente)
                        <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $cliente->nome }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        @foreach($vendas as $cliente)
            @if(request('cliente_id') == '' || request('cliente_id') == $cliente->id)
                <h5 class="mt-4">Cliente: {{ $cliente->nome }}</h5>
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Carro</th>
                            <th>Quantidade</th>
                            <th>Preço Unitário</th>
                            <th>Preço Total</th>
                            <th>Data da Venda</th>
                            <th colspan="2">Operações</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($cliente->carros as $carro)
                        <tr>
                            <td>{{ $carro->modelo }} - {{ $carro->placa }}</td>
                            <td>{{ $carro->pivot->quantidade }}</td>
                            <td>R$ {{ number_format($carro->pivot->preco_unitario, 2, ',', '.') }}</td>
                            <td>R$ {{ number_format($carro->pivot->preco_total, 2, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($carro->pivot->data_venda)->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('vendas.edit', [$cliente->id, $carro->id]) }}" class="btn btn-warning btn-sm">Alterar</a>
                            </td>
                            <td>
                                <form action="{{ route('vendas.destroy', [$cliente->id, $carro->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir esta venda?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        @endforeach
    </div>
@endsection

@section('rodape-card')
    <a href="{{ route('vendas.create') }}" class="btn btn-primary btn-sm">Nova Venda</a>
@endsection 