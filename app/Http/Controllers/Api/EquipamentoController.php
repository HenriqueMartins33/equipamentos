<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipamentoResource;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class EquipamentoController extends Controller
{
    public function index(Request $request)
    {
        $equipamentos = Equipamento::with('categoria')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($sub) => $sub->where('nome', 'like', "%{$q}%")->orWhere('codigo', 'like', "%{$q}%")
            ))
            ->when($request->categoria_id, fn ($query, $id) => $query->where('categoria_id', $id))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return EquipamentoResource::collection($equipamentos);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:255', 'unique:equipamentos,codigo'],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'estado' => ['required', Rule::in(['disponivel', 'emprestado', 'indisponivel'])],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        $equipamento = Equipamento::create($dados);

        return (new EquipamentoResource($equipamento->load('categoria')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Equipamento $equipamento)
    {
        return new EquipamentoResource($equipamento->load('categoria'));
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:255', Rule::unique('equipamentos', 'codigo')->ignore($equipamento->id)],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'estado' => ['required', Rule::in(['disponivel', 'emprestado', 'indisponivel'])],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        $equipamento->update($dados);

        return new EquipamentoResource($equipamento->load('categoria'));
    }

    public function destroy(Equipamento $equipamento)
    {
        if ($equipamento->reservas()->exists() || $equipamento->indisponibilidades()->exists()) {
            return response()->json(
                ['message' => 'Não é possível eliminar um equipamento com reservas ou indisponibilidades.'],
                Response::HTTP_CONFLICT
            );
        }

        $equipamento->delete();

        return response()->noContent();
    }
}