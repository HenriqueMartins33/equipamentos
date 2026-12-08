<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="codigo" value="Código" />
        <x-text-input id="codigo" name="codigo" type="text" class="mt-1 block w-full" :value="old('codigo', $equipamento->codigo)" required autofocus />
        <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nome" value="Nome" />
        <x-text-input id="nome" name="nome" type="text" class="mt-1 block w-full" :value="old('nome', $equipamento->nome)" required />
        <x-input-error :messages="$errors->get('nome')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="categoria_id" value="Categoria" />
        <select id="categoria_id" name="categoria_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Selecione uma categoria</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $equipamento->categoria_id) == $categoria->id)>{{ $categoria->nome }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('categoria_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="estado" value="Estado" />
        <select id="estado" name="estado" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach (\App\Models\Equipamento::ESTADOS as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('estado', $equipamento->estado) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('estado')" class="mt-2" />
    </div>
</div>

<div class="mt-4">
    <x-input-label for="descricao" value="Descrição" />
    <textarea id="descricao" name="descricao" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descricao', $equipamento->descricao) }}</textarea>
    <x-input-error :messages="$errors->get('descricao')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Guardar</x-primary-button>
    <a href="{{ route('equipamentos.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
</div>