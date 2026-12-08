<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalhes do Empréstimo</h2>
            @if (is_null($emprestimo->data_devolucao))
                <a href="{{ route('emprestimos.edit', $emprestimo) }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                    Registar Devolução
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Equipamento</span>
                        <p class="text-gray-900 font-medium">{{ $emprestimo->reserva->equipamento->codigo }} - {{ $emprestimo->reserva->equipamento->nome }}</p>
                    </div>
                    @if (is_null($emprestimo->data_devolucao))
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Em curso</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Devolvido</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Utilizador</span>
                        <p class="text-gray-900">{{ $emprestimo->reserva->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Gestor Responsável</span>
                        <p class="text-gray-900">{{ $emprestimo->gestor->name ?? 'N/D' }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Data de Levantamento</span>
                        <p class="text-gray-900">{{ \Carbon\Carbon::parse($emprestimo->data_levantamento)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Data de Devolução</span>
                        <p class="text-gray-900">
                            {{ $emprestimo->data_devolucao ? \Carbon\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y') : 'Pendente' }}
                        </p>
                    </div>
                </div>

                @if ($emprestimo->observacoes_devolucao)
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Observações de Devolução</span>
                        <p class="text-gray-900 whitespace-pre-line">{{ $emprestimo->observacoes_devolucao }}</p>
                    </div>
                @endif

                <div class="pt-4 border-t border-gray-200 flex justify-between items-center">
                    <a href="{{ route('emprestimos.index') }}" class="text-gray-600 hover:underline">Voltar à lista</a>
                    <form action="{{ route('emprestimos.destroy', $emprestimo) }}" method="POST" onsubmit="return confirm('Eliminar este empréstimo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-red-500">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
