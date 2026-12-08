<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IndisponibilidadeController extends Controller
{
    public function index(Request $request)
    {
        $indisponibilidades = Indisponibilidade::with(['equipamento', 'gestor'])
            ->when($request->q, fn ($query, $q) => $query->where('motivo', 'like', "%{$q}%"))
            ->when($request->equipamento_id, fn ($query, $id) => $query->where('equipamento_id', $id))
            ->orderByDesc('data_inicio')
            ->paginate(15)
            ->withQueryString();

        $equipamentos = Equipamento::orderBy('nome')->get();

        return view('indisponibilidades.index', compact('indisponibilidades', 'equipamentos'));
    }

    public function create()
    {
        $equipamentos = Equipamento::orderBy('nome')->get();

        return view('indisponibilidades.create', compact('equipamentos'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'motivo' => ['required', 'string', 'max:1000'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
        ]);

        $equipamento = Equipamento::findOrFail($dados['equipamento_id']);

        if ($this->cobreHoje($dados['data_inicio'], $dados['data_fim']) && $this->temEmprestimoAtivo($equipamento->id)) {
            return back()
                ->withInput()
                ->with('error', 'Este equipamento encontra-se atualmente emprestado. Registe a devolução antes de o marcar como indisponível.');
        }

        $indisponibilidade = Indisponibilidade::create([
            'equipamento_id' => $dados['equipamento_id'],
            'gestor_id' => auth()->id(),
            'motivo' => $dados['motivo'],
            'data_inicio' => $dados['data_inicio'],
            'data_fim' => $dados['data_fim'],
        ]);

        $canceladas = $this->cancelarReservasSobrepostas($indisponibilidade);
        $this->sincronizarEstadoEquipamento($equipamento);

        $mensagem = 'Indisponibilidade registada com sucesso.';
        if ($canceladas > 0) {
            $mensagem .= " {$canceladas} reserva(s) sobreposta(s) foram rejeitadas automaticamente.";
        }

        return redirect()->route('indisponibilidades.index')->with('success', $mensagem);
    }

    public function show(Indisponibilidade $indisponibilidade)
    {
        $indisponibilidade->load(['equipamento.categoria', 'gestor']);

        return view('indisponibilidades.show', compact('indisponibilidade'));
    }

    public function edit(Indisponibilidade $indisponibilidade)
    {
        $equipamentos = Equipamento::orderBy('nome')->get();

        return view('indisponibilidades.edit', compact('indisponibilidade', 'equipamentos'));
    }

    public function update(Request $request, Indisponibilidade $indisponibilidade)
    {
        $dados = $request->validate([
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'motivo' => ['required', 'string', 'max:1000'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
        ]);

        $equipamentoAnterior = $indisponibilidade->equipamento;
        $novoEquipamento = Equipamento::findOrFail($dados['equipamento_id']);

        if ($this->cobreHoje($dados['data_inicio'], $dados['data_fim']) && $this->temEmprestimoAtivo($novoEquipamento->id)) {
            return back()
                ->withInput()
                ->with('error', 'O equipamento selecionado encontra-se atualmente emprestado.');
        }

        $indisponibilidade->update($dados);

        $canceladas = $this->cancelarReservasSobrepostas($indisponibilidade);
        $this->sincronizarEstadoEquipamento($novoEquipamento);

        if ($equipamentoAnterior && $equipamentoAnterior->id !== $novoEquipamento->id) {
            $this->sincronizarEstadoEquipamento($equipamentoAnterior);
        }

        $mensagem = 'Indisponibilidade atualizada com sucesso.';
        if ($canceladas > 0) {
            $mensagem .= " {$canceladas} reserva(s) sobreposta(s) foram rejeitadas automaticamente.";
        }

        return redirect()->route('indisponibilidades.index')->with('success', $mensagem);
    }

    public function destroy(Indisponibilidade $indisponibilidade)
    {
        $equipamento = $indisponibilidade->equipamento;
        $indisponibilidade->delete();

        if ($equipamento) {
            $this->sincronizarEstadoEquipamento($equipamento);
        }

        return redirect()->route('indisponibilidades.index')->with('success', 'Indisponibilidade eliminada com sucesso.');
    }

    private function cancelarReservasSobrepostas(Indisponibilidade $indisponibilidade): int
    {
        $inicio = $indisponibilidade->data_inicio->copy()->startOfDay();
        $fim = $indisponibilidade->data_fim->copy()->endOfDay();

        return Reserva::where('equipamento_id', $indisponibilidade->equipamento_id)
            ->whereIn('estado', ['pendente', 'aprovada'])
            ->doesntHave('emprestimo')
            ->where('data_inicio', '<=', $fim)
            ->where('data_fim', '>=', $inicio)
            ->update([
                'estado' => 'cancelada',
                'motivo_rejeicao' => 'Cancelada automaticamente por indisponibilidade do equipamento: ' . $indisponibilidade->motivo,
            ]);
    }

    private function sincronizarEstadoEquipamento(Equipamento $equipamento): void
    {
        if ($this->temEmprestimoAtivo($equipamento->id)) {
            $equipamento->update(['estado' => 'emprestado']);
            return;
        }

        $temIndisponibilidadeAtiva = Indisponibilidade::where('equipamento_id', $equipamento->id)
            ->whereDate('data_inicio', '<=', today())
            ->whereDate('data_fim', '>=', today())
            ->exists();

        $equipamento->update([
            'estado' => $temIndisponibilidadeAtiva ? 'indisponivel' : 'disponivel',
        ]);
    }

    private function temEmprestimoAtivo(int $equipamentoId): bool
    {
        return Emprestimo::whereNull('data_devolucao')
            ->whereHas('reserva', fn ($q) => $q->where('equipamento_id', $equipamentoId))
            ->exists();
    }

    private function cobreHoje(string $dataInicio, string $dataFim): bool
    {
        $hoje = today();

        return Carbon::parse($dataInicio)->lte($hoje) && Carbon::parse($dataFim)->gte($hoje);
    }
}
