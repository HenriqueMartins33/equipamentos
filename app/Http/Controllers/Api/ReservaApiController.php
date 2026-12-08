<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Reserva::with(['user:id,name,email', 'equipamento:id,codigo,nome']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('equipamento_id')) {
            $query->where('equipamento_id', $request->equipamento_id);
        }

        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($erro = Reserva::temConflito($validated['equipamento_id'], $validated['data_inicio'], $validated['data_fim'])) {
            return response()->json(['message' => $erro], 422);
        }

        $reserva = Reserva::create([
            ...$validated,
            'estado' => 'pendente',
        ]);

        return response()->json($reserva->load(['user', 'equipamento']), 201);
    }

    public function show(Reserva $reserva)
    {
        return response()->json($reserva->load(['user', 'equipamento', 'aprovador', 'emprestimo']));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'equipamento_id' => ['sometimes', 'exists:equipamentos,id'],
            'data_inicio' => ['sometimes', 'date'],
            'data_fim' => ['sometimes', 'date', 'after:data_inicio'],
            'estado' => ['sometimes', 'in:pendente,aprovada,rejeitada,cancelada'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
            'motivo_rejeicao' => ['nullable', 'string', 'max:500'],
        ]);

        $equipamentoId = $validated['equipamento_id'] ?? $reserva->equipamento_id;
        $inicio = $validated['data_inicio'] ?? $reserva->data_inicio;
        $fim = $validated['data_fim'] ?? $reserva->data_fim;
        $novoEstado = $validated['estado'] ?? $reserva->estado;

        if ($novoEstado === 'aprovada') {
            if ($erro = Reserva::temConflito($equipamentoId, $inicio, $fim, $reserva->id)) {
                return response()->json(['message' => $erro], 422);
            }
        }

        $reserva->update($validated);

        return response()->json($reserva->fresh(['user', 'equipamento']));
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->update(['estado' => 'cancelada']);
        $reserva->delete();

        return response()->json(['message' => 'Reserva cancelada/removida com sucesso.']);
    }
}