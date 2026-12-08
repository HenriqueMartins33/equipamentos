<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('equipamentos')
            ->orderBy('nome')
            ->paginate(15);

        return CategoriaResource::collection($categorias);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:categorias,nome'],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ]);

        $categoria = Categoria::create($dados);

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Categoria $categoria)
    {
        return new CategoriaResource($categoria->loadCount('equipamentos'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ]);

        $categoria->update($dados);

        return new CategoriaResource($categoria);
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->equipamentos()->exists()) {
            return response()->json(
                ['message' => 'Não é possível eliminar uma categoria com equipamentos associados.'],
                Response::HTTP_CONFLICT
            );
        }

        $categoria->delete();

        return response()->noContent();
    }
}