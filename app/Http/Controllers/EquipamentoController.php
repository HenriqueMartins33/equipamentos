<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class EquipamentoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:manage-equipamentos', except: ['index', 'show']),
        ];
    }

    public function index(Request $request)
    {
        $equipamentos = Equipamento::with('categoria')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($sub) => $sub->where('nome', 'like', "%{$q}%")->orWhere('codigo', 'like', "%{$q}%")
            ))
            ->when($request->categoria_id, fn ($query, $id) => $query->where('categoria_id', $id))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('equipamentos.index', compact('equipamentos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('equipamentos.create', compact('categorias'));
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

        Equipamento::create($dados);

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento criado com sucesso.');
    }

    public function show(Equipamento $equipamento)
    {
        $equipamento->load('categoria');

        return view('equipamentos.show', compact('equipamento'));
    }

    public function edit(Equipamento $equipamento)
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('equipamentos.edit', compact('equipamento', 'categorias'));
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

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipamento $equipamento)
    {
        if ($equipamento->reservas()->exists() || $equipamento->indisponibilidades()->exists()) {
            return redirect()->route('equipamentos.index')
                ->with('error', 'Não é possível eliminar um equipamento com reservas ou indisponibilidades.');
        }

        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento eliminado com sucesso.');
    }
}