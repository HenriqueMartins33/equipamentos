<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmprestimoResource;
use App\Models\Emprestimo;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EmprestimoController extends Controller
{
    public function index(Request $request)
    {
        $emprestimos = Emprestimo::with(['reserva.user', 'reserva.equipamento', 'gestor'])
            ->when($request->estado === 'ativos', fn ($q) => $q->whereNull('data_devolucao'))
            ->when($request->estado === 'devolvidos', fn ($q) => $q->whereNotNull('data_devolucao'))
            ->orderByDesc('data_levantamento')
            ->paginate(15)
            ->withQueryString();

        return EmprestimoResource::collection($emprestimos);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'reserva_id' => ['required', 'exists:reservas,id', 'unique:emprestimos,reserva_id'],
            'data_levantamento' => ['required', 'date'],
            'gestor_id' => ['nullable', 'exists:users,id'],
        ]);

        $reserva = Reserva::with('equipamento')->findOrFail($dados['reserva_id']);

        if ($reserva->estado !== 'aprovada') {
            return response()->json(
                ['message' => 'Apenas reservas aprovadas podem originar um empréstimo.'],
                Response::HTTP_CONFLICT
            );
        }

        $gestorId = $dados['gestor_id']
            ?? $request->user()?->id
            ?? User::where('role', 'gestor')->value('id');

        $emprestimo = Emprestimo::create([
            'reserva_id' => $reserva->id,
            'gestor_id' => $gestorId,
            'data_levantamento' => $dados['data_levantamento'],
        ]);

        $reserva->equipamento->update(['estado' => 'emprestado']);

        return (new EmprestimoResource($emprestimo->load(['reserva.user', 'reserva.equipamento', 'gestor'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Emprestimo $emprestimo)
    {
        return new EmprestimoResource($emprestimo->load(['reserva.user', 'reserva.equipamento', 'gestor']));
    }

    public function update(Request $request, Emprestimo $emprestimo)
    {
        $dados = $request->validate([
            'data_devolucao' => ['required', 'date', 'after_or_equal:' . $emprestimo->data_levantamento],
            'observacoes_devolucao' => ['nullable', 'string', 'max:2000'],
        ]);

        $emprestimo->update([
            'data_devolucao' => $dados['data_devolucao'],
            'observacoes_devolucao' => $dados['observacoes_devolucao'] ?? null,
        ]);

        $emprestimo->reserva->equipamento->update(['estado' => 'disponivel']);
        $emprestimo->reserva->update(['estado' => 'concluida']);

        return new EmprestimoResource($emprestimo->load(['reserva.user', 'reserva.equipamento', 'gestor']));
    }

    public function destroy(Emprestimo $emprestimo)
    {
        if (is_null($emprestimo->data_devolucao)) {
            $emprestimo->reserva->equipamento->update(['estado' => 'disponivel']);
        }

        $emprestimo->delete();

        return response()->noContent();
    }
}
