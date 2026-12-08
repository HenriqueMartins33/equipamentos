<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\IndisponibilidadeResource;
use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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

        return IndisponibilidadeResource::collection($indisponibilidades);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'equipamento_id' => ['required', 'exists:equipamentos,id'],
            'motivo' => ['required', 'string', 'max:1000'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
            'gestor_id' => ['nullable', 'exists:users,id'],
        ]);

        $equipamento = Equipamento::findOrFail($dados['equipamento_id']);

        if ($this->cobreHoje($dados['data_inicio'], $dados['data_fim']) && $this->temEmprestimoAtivo($equipamento->id)) {
            return response()->json(
                ['message' => 'O equipamento encontra-se atualmente emprestado. Registe a devolução antes de o marcar como indisponível hoje.'],
                Response::HTTP_CONFLICT
            );
        }

        $gestorId = $dados['gestor_id']
            ?? $request->user()?->id
            ?? User::where('role', 'gestor')->value('id');

        $indisponibilidade = Indisponibilidade::create([
            'equipamento_id' => $dados['equipamento_id'],
            'gestor_id' => $gestorId,
            'motivo' => $dados['motivo'],
            'data_inicio' => $dados['data_inicio'],
            'data_fim' => $dados['data_fim'],
        ]);

        $this->cancelarReservasSobrepostas($indisponibilidade);
        $this->sincronizarEstadoEquipamento($equipamento);

        return (new IndisponibilidadeResource($indisponibilidade->load(['equipamento', 'gestor'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Indisponibilidade $indisponibilidade)
    {
        return new IndisponibilidadeResource($indisponibilidade->load(['equipamento', 'gestor']));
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
            return response()->json(
                ['message' => 'O equipamento selecionado encontra-se atualmente emprestado.'],
                Response::HTTP_CONFLICT
            );
        }

        $indisponibilidade->update($dados);

        $this->cancelarReservasSobrepostas($indisponibilidade);
        $this->sincronizarEstadoEquipamento($novoEquipamento);

        if ($equipamentoAnterior && $equipamentoAnterior->id !== $novoEquipamento->id) {
            $this->sincronizarEstadoEquipamento($equipamentoAnterior);
        }

        return new IndisponibilidadeResource($indisponibilidade->load(['equipamento', 'gestor']));
    }

    public function destroy(Indisponibilidade $indisponibilidade)
    {
        $equipamento = $indisponibilidade->equipamento;
        $indisponibilidade->delete();

        if ($equipamento) {
            $this->sincronizarEstadoEquipamento($equipamento);
        }

        return response()->noContent();
    }

    private function cancelarReservasSobrepostas(Indisponibilidade $indisponibilidade): void
    {
        $inicio = $indisponibilidade->data_inicio->copy()->startOfDay();
        $fim = $indisponibilidade->data_fim->copy()->endOfDay();

        Reserva::where('equipamento_id', $indisponibilidade->equipamento_id)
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
