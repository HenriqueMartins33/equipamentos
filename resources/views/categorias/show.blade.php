<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $categoria->nome }}</h2>
            @can('manage-categorias')
                <a href="{{ route('categorias.edit', $categoria) }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                    Editar
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600">{{ $categoria->descricao ?: 'Sem descrição.' }}</p>

                <h3 class="mt-6 mb-2 font-semibold text-gray-800">Equipamentos desta categoria</h3>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($equipamentos as $equipamento)
                            <tr>
                                <td class="px-4 py-3">{{ $equipamento->codigo }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('equipamentos.show', $equipamento) }}" class="hover:underline">{{ $equipamento->nome }}</a>
                                </td>
                                <td class="px-4 py-3">{{ \App\Models\Equipamento::ESTADOS[$equipamento->estado] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">Sem equipamentos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $equipamentos->links() }}
                </div>

                <div class="mt-6">
                    <a href="{{ route('categorias.index') }}" class="text-gray-600 hover:underline">&larr; Voltar às categorias</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>