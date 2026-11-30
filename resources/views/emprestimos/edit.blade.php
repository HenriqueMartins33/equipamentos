@extends('layouts.main')
@section('title', 'Registar Devolução')

@section('content')
    <div class="container mt-4">
        <h1>Registar Devolução — {{ $emprestimo->reserva->equipamento->nome }}</h1>
        <p><strong>Utilizador:</strong> {{ $emprestimo->reserva->user->name }} | <strong>Levantamento:</strong> {{ $emprestimo->data_levantamento }}</p>

        <form action="{{ route('emprestimos.update', $emprestimo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="data_devolucao" class="form-label">Data de Devolução</label>
                <input type="date" name="data_devolucao" id="data_devolucao" class="form-control" value="{{ $emprestimo->data_devolucao ?? date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label for="observacoes_devolucao" class="form-label">Observações sobre o estado do equipamento</label>
                <textarea name="observacoes_devolucao" id="observacoes_devolucao" class="form-control" rows="3">{{ $emprestimo->observacoes_devolucao }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">Confirmar Devolução</button>
            <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
