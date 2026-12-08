<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Registar Empréstimo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('msg') || session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') ?? session('msg') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($reservas->isEmpty())
                    <p class="text-gray-600 mb-4">Não existem reservas aprovadas pendentes de levantamento.</p>
                    <a href="{{ route('emprestimos.index') }}" class="text-indigo-600 hover:underline">Voltar aos empréstimos</a>
                @else
                    <form method="POST" action="{{ route('emprestimos.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="reserva_id" class="block text-sm font-medium text-gray-700">Reserva Aprovada</label>
                            <select id="reserva_id" name="reserva_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Selecione uma reserva</option>
                                @foreach ($reservas as $reserva)
                                    <option value="{{ $reserva->id }}" @selected(old('reserva_id') == $reserva->id)>
                                        #{{ $reserva->id }} — {{ $reserva->equipamento->codigo }} {{ $reserva->equipamento->nome }} ({{ $reserva->user->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('reserva_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="data_levantamento" class="block text-sm font-medium text-gray-700">Data de Levantamento</label>
                            <input id="data_levantamento" type="date" name="data_levantamento" value="{{ old('data_levantamento', today()->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('data_levantamento') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-2">
                            <a href="{{ route('emprestimos.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                                Registar Levantamento
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
