<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Reserva #') . $reserva->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('reservas.update', $reserva) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="equipamento_id" class="block text-sm font-medium text-gray-700">Equipamento</label>
                        <select name="equipamento_id" id="equipamento_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach ($equipamentos as $equipamento)
                                <option value="{{ $equipamento->id }}" @selected(old('equipamento_id', $reserva->equipamento_id) == $equipamento->id)>
                                    {{ $equipamento->codigo }} - {{ $equipamento->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="data_inicio" class="block text-sm font-medium text-gray-700">Data e Hora de Início</label>
                            <input type="datetime-local" name="data_inicio" id="data_inicio" value="{{ old('data_inicio', $reserva->data_inicio->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label for="data_fim" class="block text-sm font-medium text-gray-700">Data e Hora de Fim</label>
                            <input type="datetime-local" name="data_fim" id="data_fim" value="{{ old('data_fim', $reserva->data_fim->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label for="observacoes" class="block text-sm font-medium text-gray-700">Observações</label>
                        <textarea name="observacoes" id="observacoes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('observacoes', $reserva->observacoes) }}</textarea>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('reservas.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Voltar</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm font-semibold hover:bg-gray-700">Guardar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
