<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $disponiveis = $porEstado['disponivel'] ?? 0;
        $emprestados = $porEstado['emprestado'] ?? 0;
        $indisponiveis = $porEstado['indisponivel'] ?? 0;
        $pct = fn ($valor) => $totalEquipamentos > 0 ? round($valor / $totalEquipamentos * 100) : 0;
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total de equipamentos</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalEquipamentos }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Disponíveis</p>
                    <p class="mt-1 text-3xl font-semibold text-green-600">{{ $disponiveis }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Emprestados</p>
                    <p class="mt-1 text-3xl font-semibold text-yellow-600">{{ $emprestados }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Indisponíveis</p>
                    <p class="mt-1 text-3xl font-semibold text-red-600">{{ $indisponiveis }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Empréstimos ativos</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $emprestimosAtivos }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Reservas pendentes</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $reservasPendentes }}</p>
                    <p class="mt-1 text-xs text-gray-400">{{ $indisponibilidadesAtivas }} indisponibilidade(s) ativa(s) hoje</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Equipamentos por estado</h3>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Disponíveis</span>
                                <span class="text-gray-500">{{ $disponiveis }} ({{ $pct($disponiveis) }}%)</span>
                            </div>
                            <div class="mt-1 h-2 bg-gray-100 rounded-full">
                                <div class="h-2 bg-green-500 rounded-full" style="width: {{ $pct($disponiveis) }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Emprestados</span>
                                <span class="text-gray-500">{{ $emprestados }} ({{ $pct($emprestados) }}%)</span>
                            </div>
                            <div class="mt-1 h-2 bg-gray-100 rounded-full">
                                <div class="h-2 bg-yellow-500 rounded-full" style="width: {{ $pct($emprestados) }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Indisponíveis</span>
                                <span class="text-gray-500">{{ $indisponiveis }} ({{ $pct($indisponiveis) }}%)</span>
                            </div>
                            <div class="mt-1 h-2 bg-gray-100 rounded-full">
                                <div class="h-2 bg-red-500 rounded-full" style="width: {{ $pct($indisponiveis) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Equipamentos por categoria</h3>

                    <div class="space-y-4">
                        @forelse ($categorias as $categoria)
                            <div>
                                <div class="flex justify-between text-sm">
                                    <a href="{{ route('categorias.show', $categoria) }}" class="hover:underline">{{ $categoria->nome }}</a>
                                    <span class="text-gray-500">{{ $categoria->equipamentos_count }} ({{ $pct($categoria->equipamentos_count) }}%)</span>
                                </div>
                                <div class="mt-1 h-2 bg-gray-100 rounded-full">
                                    <div class="h-2 bg-indigo-500 rounded-full" style="width: {{ $pct($categoria->equipamentos_count) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Ainda não existem categorias.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Reservas por utilizador</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilizador</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pendentes</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aprovadas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($reservasPorUtilizador as $linha)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $linha->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $linha->email }}</td>
                                    <td class="px-4 py-3 text-center">{{ $linha->total }}</td>
                                    <td class="px-4 py-3 text-center">{{ $linha->pendentes }}</td>
                                    <td class="px-4 py-3 text-center">{{ $linha->aprovadas }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Sem dados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>