<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalhes da Indisponibilidade</h2>
            <a href="{{ route('indisponibilidades.edit', $indisponibilidade) }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Editar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase">Equipamento</span>
                    <p class="text-gray-900 font-medium">{{ $indisponibilidade->equipamento->codigo }} - {{ $indisponibilidade->equipamento->nome }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Data de Início</span>
                        <p class="text-gray-900">{{ $indisponibilidade->data_inicio->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Data de Fim</span>
                        <p class="text-gray-900">{{ $indisponibilidade->data_fim->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase">Registado por</span>
                    <p class="text-gray-900">{{ $indisponibilidade->gestor->name ?? 'N/D' }}</p>
                </div>

                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase">Motivo</span>
                    <p class="text-gray-900 whitespace-pre-line">{{ $indisponibilidade->motivo }}</p>
                </div>

                <div class="pt-4 border-t border-gray-200 flex justify-between items-center">
                    <a href="{{ route('indisponibilidades.index') }}" class="text-gray-600 hover:underline">Voltar à lista</a>
                    <form action="{{ route('indisponibilidades.destroy', $indisponibilidade) }}" method="POST" onsubmit="return confirm('Eliminar esta indisponibilidade?')">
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
