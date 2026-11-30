@extends('layouts.main')
@section('title', 'Empréstimos')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Empréstimos Ativos</h1>
            <a href="{{ route('emprestimos.create') }}" class="btn btn-primary">Registar Empréstimo</a>
        </div>

        @if($emprestimosAtivos->isEmpty())
            <p>Não existem empréstimos ativos.</p>
        @else
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Equipamento</th>
                    <th>Utilizador</th>
                    <th>Levantamento</th>
                    <th>Devolução Prevista</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($emprestimosAtivos as $emp)
                    <tr>
                        <td>{{ $emp->id }}</td>
                        <td>{{ $emp->reserva->equipamento->nome }}</td>
                        <td>{{ $emp->reserva->user->name }}</td>
                        <td>{{ $emp->data_levantamento }}</td>
                        <td>{{ $emp->reserva->data_fim }}</td>
                        <td>
                            <a href="{{ route('emprestimos.show', $emp) }}" class="btn btn-sm btn-secondary">Ver</a>
                            <a href="{{ route('emprestimos.edit', $emp) }}" class="btn btn-sm btn-success">Registar Devolução</a>
                            <form action="{{ route('emprestimos.destroy', $emp) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar este empréstimo?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        <h2 class="mt-5">Histórico de Devoluções</h2>
        @if($emprestimosDevolvidos->isEmpty())
            <p>Ainda não existem devoluções registadas.</p>
        @else
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Equipamento</th>
                    <th>Utilizador</th>
                    <th>Levantamento</th>
                    <th>Devolução</th>
                    <th>Observações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($emprestimosDevolvidos as $emp)
                    <tr>
                        <td>{{ $emp->id }}</td>
                        <td>{{ $emp->reserva->equipamento->nome }}</td>
                        <td>{{ $emp->reserva->user->name }}</td>
                        <td>{{ $emp->data_levantamento }}</td>
                        <td>{{ $emp->data_devolucao }}</td>
                        <td>{{ $emp->observacoes_devolucao ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
