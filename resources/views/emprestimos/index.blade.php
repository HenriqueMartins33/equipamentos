<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Empréstimos</h2>
            <a href="{{ route('emprestimos.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Novo empréstimo
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('msg') || session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('msg') ?? session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            {{-- Empréstimos Ativos --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Empréstimos Ativos</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipamento</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilizador</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Levantamento</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse ($emprestimosAtivos as $emprestimo)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    <a href="{{ route('emprestimos.show', $emprestimo) }}" class="hover:underline">
                                        {{ $emprestimo->reserva->equipamento->codigo }} - {{ $emprestimo->reserva->equipamento->nome }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $emprestimo->reserva->user->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($emprestimo->data_levantamento)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Em curso</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('emprestimos.edit', $emprestimo) }}" class="text-indigo-600 hover:underline">Registar Devolução</a>
                                    <form action="{{ route('emprestimos.destroy', $emprestimo) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este empréstimo ativo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Nenhum empréstimo ativo de momento.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Histórico de Devoluções --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Histórico de Devoluções</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipamento</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilizador</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Levantamento</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Devolução</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse ($emprestimosDevolvidos as $emprestimo)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    <a href="{{ route('emprestimos.show', $emprestimo) }}" class="hover:underline">
                                        {{ $emprestimo->reserva->equipamento->codigo }} - {{ $emprestimo->reserva->equipamento->nome }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $emprestimo->reserva->user->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($emprestimo->data_levantamento)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Devolvido</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('emprestimos.show', $emprestimo) }}" class="text-indigo-600 hover:underline">Detalhes</a>
                                    <form action="{{ route('emprestimos.destroy', $emprestimo) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este registo de empréstimo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Nenhuma devolução registada.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
