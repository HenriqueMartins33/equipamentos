<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-slate-800">Dashboard</h2>
        <p class="mt-1 text-sm text-slate-500">Resumo dos equipamentos e das reservas.</p>
    </x-slot>

    @php
        $disponiveis = $porEstado['disponivel'] ?? 0;
        $emprestados = $porEstado['emprestado'] ?? 0;
        $indisponiveis = $porEstado['indisponivel'] ?? 0;
        $pct = fn ($valor) => $totalEquipamentos > 0 ? round($valor / $totalEquipamentos * 100) : 0;
        $estadosReserva = [
            'pendente' => ['Pendente', 'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'aprovada' => ['Aprovada', 'bg-green-50 text-green-700 ring-green-600/20'],
            'rejeitada' => ['Rejeitada', 'bg-red-50 text-red-700 ring-red-600/20'],
            'cancelada' => ['Cancelada', 'bg-slate-100 text-slate-600 ring-slate-500/20'],
            'concluida' => ['Concluída', 'bg-blue-50 text-blue-700 ring-blue-600/20'],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('equipamentos.index') }}" class="block rounded-xl bg-indigo-600 p-5 text-white shadow-sm hover:bg-indigo-500">
                    <p class="text-3xl font-semibold">{{ $totalEquipamentos }}</p>
                    <p class="mt-1 text-sm text-indigo-100">Equipamentos</p>
                </a>
                <a href="{{ route('equipamentos.index', ['estado' => 'disponivel']) }}" class="block rounded-xl bg-green-600 p-5 text-white shadow-sm hover:bg-green-500">
                    <p class="text-3xl font-semibold">{{ $disponiveis }}</p>
                    <p class="mt-1 text-sm text-green-100">Disponíveis</p>
                </a>
                <a href="{{ route('equipamentos.index', ['estado' => 'emprestado']) }}" class="block rounded-xl bg-amber-600 p-5 text-white shadow-sm hover:bg-amber-500">
                    <p class="text-3xl font-semibold">{{ $emprestados }}</p>
                    <p class="mt-1 text-sm text-amber-100">Emprestados</p>
                </a>
                <a href="{{ route('equipamentos.index', ['estado' => 'indisponivel']) }}" class="block rounded-xl bg-red-600 p-5 text-white shadow-sm hover:bg-red-500">
                    <p class="text-3xl font-semibold">{{ $indisponiveis }}</p>
                    <p class="mt-1 text-sm text-red-100">Indisponíveis</p>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-5">
                    <p class="text-sm text-slate-500">Taxa de utilização</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $pct($emprestados) }}%</p>
                    <div class="mt-3 flex h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="bg-green-500" style="width: {{ $pct($disponiveis) }}%"></div>
                        <div class="bg-amber-500" style="width: {{ $pct($emprestados) }}%"></div>
                        <div class="bg-red-500" style="width: {{ $pct($indisponiveis) }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Equipamentos emprestados em relação ao total.</p>
                </div>

                <a href="{{ route('reservas.index') }}" class="block bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-5 hover:ring-indigo-300">
                    <p class="text-sm text-slate-500">Reservas pendentes</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $reservasPendentes }}</p>
                    <p class="mt-2 text-xs text-slate-500">À espera de aprovação.</p>
                </a>

                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-5">
                    <p class="text-sm text-slate-500">Empréstimos ativos</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $emprestimosAtivos }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ $indisponibilidadesAtivas }} indisponibilidade(s) ativa(s) hoje.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-6">
                    <h3 class="font-semibold text-slate-800 mb-4">Equipamentos por categoria</h3>

                    <div class="space-y-4">
                        @forelse ($categorias as $categoria)
                            <div>
                                <div class="flex justify-between text-sm">
                                    <a href="{{ route('categorias.show', $categoria) }}" class="text-slate-700 hover:text-indigo-600">{{ $categoria->nome }}</a>
                                    <span class="text-slate-500">{{ $categoria->equipamentos_count }} ({{ $pct($categoria->equipamentos_count) }}%)</span>
                                </div>
                                <div class="mt-1 h-2 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $pct($categoria->equipamentos_count) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Ainda não existem categorias.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-6">
                    <h3 class="font-semibold text-slate-800 mb-2">Equipamentos mais reservados</h3>

                    <ul class="divide-y divide-slate-100">
                        @forelse ($maisReservados as $posicao => $equipamento)
                            <li class="flex items-center justify-between py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700">{{ $posicao + 1 }}</span>
                                    <div>
                                        <a href="{{ route('equipamentos.show', $equipamento) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $equipamento->nome }}</a>
                                        <div class="text-xs text-slate-500">{{ $equipamento->categoria->nome }}</div>
                                    </div>
                                </div>
                                <span class="text-sm text-slate-600">{{ $equipamento->reservas_count }} {{ $equipamento->reservas_count === 1 ? 'reserva' : 'reservas' }}</span>
                            </li>
                        @empty
                            <li class="py-6 text-center text-sm text-slate-500">Ainda não existem reservas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-6">
                    <h3 class="font-semibold text-slate-800 mb-4">Reservas por utilizador</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium uppercase tracking-wide text-slate-500">Utilizador</th>
                                    <th class="px-3 py-2 text-center text-xs font-medium uppercase tracking-wide text-slate-500">Total</th>
                                    <th class="px-3 py-2 text-center text-xs font-medium uppercase tracking-wide text-slate-500">Pendentes</th>
                                    <th class="px-3 py-2 text-center text-xs font-medium uppercase tracking-wide text-slate-500">Aprovadas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($reservasPorUtilizador as $linha)
                                    <tr>
                                        <td class="px-3 py-3">
                                            <div class="font-medium text-slate-900">{{ $linha->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $linha->email }}</div>
                                        </td>
                                        <td class="px-3 py-3 text-center text-sm">{{ $linha->total }}</td>
                                        <td class="px-3 py-3 text-center text-sm">{{ $linha->pendentes }}</td>
                                        <td class="px-3 py-3 text-center text-sm">{{ $linha->aprovadas }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-6 text-center text-sm text-slate-500">Ainda não existem reservas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-slate-800">Reservas recentes</h3>
                        <a href="{{ route('reservas.index') }}" class="text-sm text-indigo-600 hover:underline">Ver todas</a>
                    </div>

                    <ul class="divide-y divide-slate-100">
                        @forelse ($reservasRecentes as $reserva)
                            <li class="flex items-center justify-between py-3">
                                <div>
                                    <div class="font-medium text-slate-900">{{ $reserva->equipamento->nome }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ $reserva->user->name }} · {{ $reserva->data_inicio->format('d/m/Y') }} a {{ $reserva->data_fim->format('d/m/Y') }}
                                    </div>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $estadosReserva[$reserva->estado][1] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20' }}">
                                    {{ $estadosReserva[$reserva->estado][0] ?? $reserva->estado }}
                                </span>
                            </li>
                        @empty
                            <li class="py-6 text-center text-sm text-slate-500">Ainda não existem reservas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>