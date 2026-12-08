<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Registar Devolução</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-4 border-b border-gray-200">
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Equipamento</span>
                        <p class="text-gray-900 font-medium">{{ $emprestimo->reserva->equipamento->codigo }} - {{ $emprestimo->reserva->equipamento->nome }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Utilizador</span>
                        <p class="text-gray-900">{{ $emprestimo->reserva->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Data de Levantamento</span>
                        <p class="text-gray-900">{{ \Carbon\Carbon::parse($emprestimo->data_levantamento)->format('d/m/Y') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('emprestimos.update', $emprestimo) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="data_devolucao" class="block text-sm font-medium text-gray-700">Data de Devolução</label>
                        <input id="data_devolucao" type="date" name="data_devolucao" value="{{ old('data_devolucao', $emprestimo->data_devolucao ? \Carbon\Carbon::parse($emprestimo->data_devolucao)->format('Y-m-d') : today()->format('Y-m-d')) }}" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('data_devolucao') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="observacoes_devolucao" class="block text-sm font-medium text-gray-700">Observações de Devolução</label>
                        <textarea id="observacoes_devolucao" name="observacoes_devolucao" rows="4"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observacoes_devolucao', $emprestimo->observacoes_devolucao) }}</textarea>
                        @error('observacoes_devolucao') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-2">
                        <a href="{{ route('emprestimos.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                            Confirmar Devolução
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
