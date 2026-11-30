@extends('layouts.main')
@section('title', 'Detalhes do Empréstimo')

@section('content')
    <div class="container mt-4">
        <h1>Empréstimo #{{ $emprestimo->id }}</h1>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Equipamento:</strong> {{ $emprestimo->reserva->equipamento->nome }} ({{ $emprestimo->reserva->equipamento->codigo }})</li>
            <li class="list-group-item"><strong>Utilizador:</strong> {{ $emprestimo->reserva->user->name }}</li>
            <li class="list-group-item"><strong>Gestor Responsável:</strong> {{ $emprestimo->gestor->name }}</li>
            <li class="list-group-item"><strong>Data de Levantamento:</strong> {{ $emprestimo->data_levantamento }}</li>
            <li class="list-group-item"><strong>Devolução Prevista:</strong> {{ $emprestimo->reserva->data_fim }}</li>
            <li class="list-group-item"><strong>Data de Devolução:</strong> {{ $emprestimo->data_devolucao ?? 'Em curso' }}</li>
            <li class="list-group-item"><strong>Observações:</strong> {{ $emprestimo->observacoes_devolucao ?? '-' }}</li>
        </ul>
        <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
@endsection
