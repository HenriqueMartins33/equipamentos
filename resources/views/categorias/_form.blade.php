<div>
    <x-input-label for="nome" value="Nome" />
    <x-text-input id="nome" name="nome" type="text" class="mt-1 block w-full" :value="old('nome', $categoria->nome)" required autofocus />
    <x-input-error :messages="$errors->get('nome')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="descricao" value="Descrição" />
    <textarea id="descricao" name="descricao" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descricao', $categoria->descricao) }}</textarea>
    <x-input-error :messages="$errors->get('descricao')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Guardar</x-primary-button>
    <a href="{{ route('categorias.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
</div>