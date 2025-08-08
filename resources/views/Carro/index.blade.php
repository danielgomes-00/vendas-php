@extends('layout.padrao')

@section('titulo-card')
    Registro de Carros
@endsection

@section('conteudo-card')
    <div class="table-responsive">
        <!-- Cabeçalho e campo de busca -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Cadastro de Carro</h4>
            <form action="{{ route('carros.index') }}" method="GET" class="form-inline">
                <input type="text" name="termo" value="{{ request('termo') }}" class="form-control mr-2" placeholder="Pesquisar modelo ou placa" style="width: 200px;">
                <button type="submit" class="btn btn-info mr-2">Procurar</button>
            <a href="{{ route('carros.index') }}" class="btn btn-secondary">Limpar</a>
            </form>
        </div>

        <!-- Tabela -->
        <table class="table table-hover">
            <thead class="thead-light">
                <tr>
                    <th>Código</th>
                    <th>Modelo</th>
                    <th>Ano</th>
                    <th>Cor</th>
                    <th>Placa</th>
                    <th colspan="2">Operações</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($carros as $c)
                <tr>
                    <td>{{$c->id}}</td>
                    <td>{{$c->modelo}}</td>
                    <td>{{$c->ano}}</td>
                    <td>{{$c->cor}}</td>
                    <td>{{$c->placa}}</td>
                    <td>
                         <a href="{{ route('carros.edit', $c->id) }}" class="btn btn-warning btn-sm">Alterar</a>
                    </td>
                    <td>
                        <form action="{{ route('carros.destroy', $c->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este carro?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody></tbody>
        </table>
    </div>
@endsection

@section('rodape-card')
    <a href="{{ route('carros.create') }}" class="btn btn-primary btn-sm">Novo Carro</a>
    </form>
@endsection


