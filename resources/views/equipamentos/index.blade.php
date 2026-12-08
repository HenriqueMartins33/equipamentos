<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Equipamentos</h2>
            @can('manage-equipamentos')
                <a href="{{ route('equipamentos.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                    Novo equipamento
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('equipamentos.index') }}" class="mb-4 bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome ou código"
                    class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="categoria_id" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todas as categorias</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>{{ $categoria->nome }}</option>
                    @endforeach
                </select>

                <select name="estado" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todos os estados</option>
                    @foreach (\App\Models\Equipamento::ESTADOS as $valor => $texto)
                        <option value="{{ $valor }}" @selected(request('estado') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        Filtrar
                    </button>
                    <a href="{{ route('equipamentos.index') }}" class="text-gray-600 hover:underline">Limpar</a>
                </div>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoria</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                @can('manage-equipamentos')
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php
                                $cores = [
                                    'disponivel' => 'bg-green-100 text-green-800',
                                    'emprestado' => 'bg-yellow-100 text-yellow-800',
                                    'indisponivel' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            @forelse ($equipamentos as $equipamento)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $equipamento->codigo }}</td>
                                    <td class="px-4 py-3 font-medium">
                                        <a href="{{ route('equipamentos.show', $equipamento) }}" class="hover:underline">{{ $equipamento->nome }}</a>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $equipamento->categoria->nome }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $cores[$equipamento->estado] }}">
                                            {{ \App\Models\Equipamento::ESTADOS[$equipamento->estado] }}
                                        </span>
                                    </td>
                                    @can('manage-equipamentos')
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <a href="{{ route('equipamentos.edit', $equipamento) }}" class="text-indigo-600 hover:underline">Editar</a>
                                            <form action="{{ route('equipamentos.destroy', $equipamento) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este equipamento?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Nenhum equipamento encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $equipamentos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>