<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:manage-categorias', except: ['index', 'show']),
        ];
    }

    public function index()
    {
        $categorias = Categoria::withCount('equipamentos')
            ->orderBy('nome')
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:categorias,nome'],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ]);

        Categoria::create($dados);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso.');
    }

    public function show(Categoria $categoria)
    {
        $equipamentos = $categoria->equipamentos()
            ->orderBy('nome')
            ->paginate(10);

        return view('categorias.show', compact('categoria', 'equipamentos'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ]);

        $categoria->update($dados);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->equipamentos()->exists()) {
            return redirect()->route('categorias.index')
                ->with('error', 'Não é possível eliminar uma categoria com equipamentos associados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria eliminada com sucesso.');
    }
}