<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Indisponibilidades</h2>
            <a href="{{ route('indisponibilidades.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Nova indisponibilidade
            </a>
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

            <form method="GET" action="{{ route('indisponibilidades.index') }}" class="mb-4 bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por motivo"
                       class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="equipamento_id" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todos os equipamentos</option>
                    @foreach ($equipamentos as $equipamento)
                        <option value="{{ $equipamento->id }}" @selected(request('equipamento_id') == $equipamento->id)>
                            {{ $equipamento->codigo }} - {{ $equipamento->nome }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        Filtrar
                    </button>
                    <a href="{{ route('indisponibilidades.index') }}" class="text-gray-600 hover:underline">Limpar</a>
                </div>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipamento</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Início</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fim</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse ($indisponibilidades as $indisponibilidade)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    <a href="{{ route('indisponibilidades.show', $indisponibilidade) }}" class="hover:underline">
                                        {{ $indisponibilidade->equipamento->codigo }} - {{ $indisponibilidade->equipamento->nome }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ \Illuminate\Support\Str::limit($indisponibilidade->motivo, 50) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $indisponibilidade->data_inicio->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $indisponibilidade->data_fim->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($indisponibilidade->estaAtiva())
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Ativa</span>
                                    @elseif ($indisponibilidade->data_inicio->isFuture())
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Agendada</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">Concluída</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('indisponibilidades.edit', $indisponibilidade) }}" class="text-indigo-600 hover:underline">Editar</a>
                                    <form action="{{ route('indisponibilidades.destroy', $indisponibilidade) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar esta indisponibilidade?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Nenhuma indisponibilidade registada.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $indisponibilidades->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
