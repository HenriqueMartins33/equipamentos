<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes da Reserva #') . $reserva->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <span class="text-sm text-gray-500">Equipamento:</span>
                    <p class="font-semibold text-gray-900">{{ $reserva->equipamento->codigo }} - {{ $reserva->equipamento->nome }}</p>
                </div>

                <div>
                    <span class="text-sm text-gray-500">Requerente:</span>
                    <p class="font-semibold text-gray-900">{{ $reserva->user->name }} ({{ $reserva->user->email }})</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm text-gray-500">Início:</span>
                        <p class="font-semibold text-gray-900">{{ $reserva->data_inicio->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fim:</span>
                        <p class="font-semibold text-gray-900">{{ $reserva->data_fim->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div>
                    <span class="text-sm text-gray-500">Estado:</span>
                    <p class="font-semibold text-gray-900">{{ ucfirst($reserva->estado) }}</p>
                </div>

                @if ($reserva->observacoes)
                    <div>
                        <span class="text-sm text-gray-500">Observações:</span>
                        <p class="text-gray-800">{{ $reserva->observacoes }}</p>
                    </div>
                @endif

                @if ($reserva->aprovador)
                    <div>
                        <span class="text-sm text-gray-500">Analisado por:</span>
                        <p class="text-gray-800">{{ $reserva->aprovador->name }}</p>
                    </div>
                @endif

                @if ($reserva->motivo_rejeicao)
                    <div class="p-3 bg-red-50 border border-red-200 rounded">
                        <span class="text-sm font-semibold text-red-700">Motivo da Rejeição:</span>
                        <p class="text-red-800">{{ $reserva->motivo_rejeicao }}</p>
                    </div>
                @endif

                @if ($reserva->estado === 'pendente' && in_array(Auth::user()->role, ['administrador', 'gestor']))
                    <div class="border-t pt-4 mt-4 space-y-3">
                        <h3 class="font-semibold text-gray-800">Decisão do Gestor / Administrador</h3>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <form action="{{ route('reservas.aprovar', $reserva) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold hover:bg-green-700">
                                    Aprovar Reserva
                                </button>
                            </form>

                            <form action="{{ route('reservas.rejeitar', $reserva) }}" method="POST" class="flex-1 flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="motivo_rejeicao" placeholder="Motivo da rejeição (opcional)" class="flex-1 rounded-md border-gray-300 shadow-sm text-sm">
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-semibold hover:bg-red-700">
                                    Rejeitar
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <div class="pt-4">
                    <a href="{{ route('reservas.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Voltar à Lista</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
