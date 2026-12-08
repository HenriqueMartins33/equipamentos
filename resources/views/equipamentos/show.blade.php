<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $equipamento->nome }}</h2>
            @can('manage-equipamentos')
                <a href="{{ route('equipamentos.edit', $equipamento) }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                    Editar
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-y-4">
                    <dt class="text-sm font-medium text-gray-500">Código</dt>
                    <dd class="sm:col-span-2">{{ $equipamento->codigo }}</dd>

                    <dt class="text-sm font-medium text-gray-500">Nome</dt>
                    <dd class="sm:col-span-2">{{ $equipamento->nome }}</dd>

                    <dt class="text-sm font-medium text-gray-500">Categoria</dt>
                    <dd class="sm:col-span-2">
                        <a href="{{ route('categorias.show', $equipamento->categoria) }}" class="text-indigo-600 hover:underline">{{ $equipamento->categoria->nome }}</a>
                    </dd>

                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                    <dd class="sm:col-span-2">{{ \App\Models\Equipamento::ESTADOS[$equipamento->estado] }}</dd>

                    <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                    <dd class="sm:col-span-2">{{ $equipamento->descricao ?: 'Sem descrição.' }}</dd>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('equipamentos.index') }}" class="text-gray-600 hover:underline">&larr; Voltar à lista</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>