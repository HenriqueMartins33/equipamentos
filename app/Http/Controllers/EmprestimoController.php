<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Reserva;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function index()
    {
        $emprestimosAtivos = Emprestimo::with(['reserva.user', 'reserva.equipamento', 'gestor'])
            ->whereNull('data_devolucao')
            ->orderBy('data_levantamento', 'desc')
            ->get();

        $emprestimosDevolvidos = Emprestimo::with(['reserva.user', 'reserva.equipamento', 'gestor'])
            ->whereNotNull('data_devolucao')
            ->orderBy('data_devolucao', 'desc')
            ->get();

        return view('emprestimos.index', [
            'emprestimosAtivos' => $emprestimosAtivos,
            'emprestimosDevolvidos' => $emprestimosDevolvidos,
        ]);
    }

    public function create()
    {
        $reservasAprovadas = Reserva::with(['user', 'equipamento'])
            ->where('estado', 'aprovada')
            ->doesntHave('emprestimo')
            ->get();

        return view('emprestimos.create', ['reservas' => $reservasAprovadas]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'reserva_id' => 'required|exists:reservas,id|unique:emprestimos,reserva_id',
            'data_levantamento' => 'required|date',
        ]);

        $reserva = Reserva::with('equipamento')->findOrFail($request->reserva_id);

        if ($reserva->estado !== 'aprovada') {
            return redirect()->back()->with('msg', 'Apenas reservas aprovadas podem originar um empréstimo.');
        }

        Emprestimo::create([
            'reserva_id' => $reserva->id,
            'gestor_id' => auth()->id(),
            'data_levantamento' => $request->data_levantamento,
        ]);

        $reserva->equipamento->update(['estado' => 'emprestado']);

        return redirect()->route('emprestimos.index')->with('msg', 'Empréstimo registado');
    }

    public function show(Emprestimo $emprestimo)
    {
        $emprestimo->load(['reserva.user', 'reserva.equipamento', 'gestor']);
        return view('emprestimos.show', ['emprestimo' => $emprestimo]);
    }

    public function edit(Emprestimo $emprestimo)
    {
        $emprestimo->load(['reserva.user', 'reserva.equipamento']);
        return view('emprestimos.edit', ['emprestimo' => $emprestimo]);
    }

    public function update(Request $request, Emprestimo $emprestimo)
    {
        $request->validate([
            'data_devolucao' => 'required|date|after_or_equal:' . $emprestimo->data_levantamento,
            'observacoes_devolucao' => 'nullable|string',
        ]);

        $emprestimo->update([
            'data_devolucao' => $request->data_devolucao,
            'observacoes_devolucao' => $request->observacoes_devolucao,
        ]);
        $emprestimo->reserva->equipamento->update(['estado' => 'disponivel']);
        $emprestimo->reserva->update(['estado' => 'concluida']);

        return redirect()->route('emprestimos.index')->with('msg', 'Devolução registada');
    }

    public function destroy(Emprestimo $emprestimo)
    {
        if (is_null($emprestimo->data_devolucao)) {
            $emprestimo->reserva->equipamento->update(['estado' => 'disponivel']);
        }

        $emprestimo->delete();

        return redirect()->route('emprestimos.index')->with('msg', 'Empréstimo eliminado');
    }
}
