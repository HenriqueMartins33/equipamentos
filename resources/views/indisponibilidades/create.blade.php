<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nova Indisponibilidade</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('indisponibilidades.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="equipamento_id" class="block text-sm font-medium text-gray-700">Equipamento</label>
                        <select id="equipamento_id" name="equipamento_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecione um equipamento</option>
                            @foreach ($equipamentos as $equipamento)
                                <option value="{{ $equipamento->id }}" @selected(old('equipamento_id') == $equipamento->id)>
                                    {{ $equipamento->codigo }} - {{ $equipamento->nome }} ({{ \App\Models\Equipamento::ESTADOS[$equipamento->estado] ?? $equipamento->estado }})
                                </option>
                            @endforeach
                        </select>
                        @error('equipamento_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="data_inicio" class="block text-sm font-medium text-gray-700">Data de Início</label>
                            <input id="data_inicio" type="date" name="data_inicio" value="{{ old('data_inicio', today()->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('data_inicio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="data_fim" class="block text-sm font-medium text-gray-700">Data de Fim</label>
                            <input id="data_fim" type="date" name="data_fim" value="{{ old('data_fim', today()->addDays(2)->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('data_fim') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="motivo" class="block text-sm font-medium text-gray-700">Motivo</label>
                        <textarea id="motivo" name="motivo" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('motivo') }}</textarea>
                        @error('motivo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-2">
                        <a href="{{ route('indisponibilidades.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
