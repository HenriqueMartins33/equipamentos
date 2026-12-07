<?php

namespace App\Http\Controllers\Auth;

use App\Models\Equipamento;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Reserva::with(['user', 'equipamento'])->latest();

        if ($user->role === 'utilizador') {
            $query->where('user_id', $user->id);
        }

        $reservas = $query->paginate(10);

        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $equipamentos = Equipamento::where('estado', '!=', 'indisponivel')->orderBy('nome')->get();

        return view('reservas.create', compact('equipamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'data_inicio' => ['required', 'date', 'after_or_equal:now'],
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($erro = Reserva::temConflito($validated['equipamento_id'], $validated['data_inicio'], $validated['data_fim'])) {
            return back()->withInput()->withErrors(['data_inicio' => $erro]);
        }

        Reserva::create([
            'user_id' => Auth::id(),
            'equipamento_id' => $validated['equipamento_id'],
            'data_inicio' => $validated['data_inicio'],
            'data_fim' => $validated['data_fim'],
            'estado' => 'pendente',
            'observacoes' => $validated['observacoes'] ?? null,
        ]);

        return redirect()->route('reservas.index')->with('success', 'Reserva submetida com sucesso e aguarda aprovação.');
    }

    public function show(Reserva $reserva)
    {
        $this->autorizarVisualizacao($reserva);
        $reserva->load(['user', 'equipamento', 'aprovador']);

        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        $this->autorizarVisualizacao($reserva);

        if ($reserva->estado !== 'pendente') {
            return redirect()->route('reservas.index')->withErrors('Apenas reservas pendentes podem ser editadas.');
        }

        $equipamentos = Equipamento::where('estado', '!=', 'indisponivel')->orderBy('nome')->get();

        return view('reservas.edit', compact('reserva', 'equipamentos'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $this->autorizarVisualizacao($reserva);

        if ($reserva->estado !== 'pendente') {
            return redirect()->route('reservas.index')->withErrors('Apenas reservas pendentes podem ser alteradas.');
        }

        $validated = $request->validate([
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'data_inicio' => ['required', 'date', 'after_or_equal:now'],
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($erro = Reserva::temConflito($validated['equipamento_id'], $validated['data_inicio'], $validated['data_fim'], $reserva->id)) {
            return back()->withInput()->withErrors(['data_inicio' => $erro]);
        }

        $reserva->update($validated);

        return redirect()->route('reservas.index')->with('success', 'Reserva atualizada com sucesso.');
    }

    public function destroy(Reserva $reserva)
    {
        $this->autorizarVisualizacao($reserva);

        $reserva->update(['estado' => 'cancelada']);
        $reserva->delete();

        return redirect()->route('reservas.index')->with('success', 'Reserva cancelada com sucesso.');
    }

    public function aprovar(Reserva $reserva)
    {
        abort_unless(in_array(Auth::user()->role, ['administrador', 'gestor']), 403);

        if ($reserva->estado !== 'pendente') {
            return back()->withErrors('Esta reserva já foi processada.');
        }

        if ($erro = Reserva::temConflito($reserva->equipamento_id, $reserva->data_inicio, $reserva->data_fim, $reserva->id)) {
            return back()->withErrors(['conflito' => 'Não é possível aprovar: ' . $erro]);
        }

        $reserva->update([
            'estado' => 'aprovada',
            'aprovado_por' => Auth::id(),
            'motivo_rejeicao' => null,
        ]);

        return back()->with('success', 'Reserva aprovada!');
    }

    public function rejeitar(Request $request, Reserva $reserva)
    {
        abort_unless(in_array(Auth::user()->role, ['administrador', 'gestor']), 403);

        if ($reserva->estado !== 'pendente') {
            return back()->withErrors('Esta reserva já foi processada.');
        }

        $request->validate([
            'motivo_rejeicao' => ['nullable', 'string', 'max:500'],
        ]);

        $reserva->update([
            'estado' => 'rejeitada',
            'aprovado_por' => Auth::id(),
            'motivo_rejeicao' => $request->motivo_rejeicao,
        ]);

        return back()->with('success', 'Reserva rejeitada.');
    }

    private function autorizarVisualizacao(Reserva $reserva): void
    {
        $user = Auth::user();
        if ($user->role === 'utilizador' && $reserva->user_id !== $user->id) {
            abort(403);
        }
    }
}
