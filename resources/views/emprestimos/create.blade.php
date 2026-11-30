@extends('layouts.main')
@section('title', 'Registar Empréstimo')

@section('content')
    <div class="container mt-4">
        <h1>Registar Empréstimo</h1>

        @if($reservas->isEmpty())
            <p>Não existem reservas aprovadas disponíveis para levantamento.</p>
            <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Voltar</a>
        @else
            <form action="{{ route('emprestimos.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="reserva_id" class="form-label">Reserva Aprovada</label>
                    <select name="reserva_id" id="reserva_id" class="form-control" required>
                        @foreach($reservas as $reserva)
                            <option value="{{ $reserva->id }}">
                                #{{ $reserva->id }} — {{ $reserva->equipamento->nome }} ({{ $reserva->user->name }} | {{ $reserva->data_inicio }} a {{ $reserva->data_fim }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="data_levantamento" class="form-label">Data de Levantamento</label>
                    <input type="date" name="data_levantamento" id="data_levantamento" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Confirmar Levantamento</button>
                <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        @endif
    </div>
@endsection
