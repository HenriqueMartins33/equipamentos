@php
    $links = [
        [
            'rota' => 'dashboard',
            'ativo' => 'dashboard',
            'nome' => 'Dashboard',
            'icone' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        ],
        [
            'rota' => 'equipamentos.index',
            'ativo' => 'equipamentos.*',
            'nome' => 'Equipamentos',
            'icone' => 'M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25',
        ],
        [
            'rota' => 'categorias.index',
            'ativo' => 'categorias.*',
            'nome' => 'Categorias',
            'icone' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        ],
        [
            'rota' => 'reservas.index',
            'ativo' => 'reservas.*',
            'nome' => 'Reservas',
            'icone' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        ],
        [
            'rota' => 'emprestimos.index',
            'ativo' => 'emprestimos.*',
            'nome' => 'Empréstimos',
            'permissao' => 'manage-emprestimos',
            'icone' => 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
        ],
        [
            'rota' => 'indisponibilidades.index',
            'ativo' => 'indisponibilidades.*',
            'nome' => 'Indisponibilidades',
            'permissao' => 'manage-indisponibilidades',
            'icone' => 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636',
        ],
        [
            'rota' => 'users.index',
            'ativo' => 'users.*',
            'nome' => 'Utilizadores',
            'permissao' => 'manage-users',
            'icone' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        ],
    ];
@endphp

<div x-show="sidebar" x-transition.opacity @click="sidebar = false" style="display: none;" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-slate-900 transition-transform duration-200 lg:translate-x-0">
    <div class="flex items-center justify-between h-16 px-5 border-b border-slate-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="h-9 w-9" />
            <span class="text-lg font-semibold text-white">Equi<span class="text-indigo-400">Hub</span></span>
        </a>
        <button @click="sidebar = false" class="lg:hidden text-slate-400 hover:text-white" aria-label="Fechar menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @foreach ($links as $link)
            @if (! isset($link['permissao']) || auth()->user()->can($link['permissao']))
                <a href="{{ route($link['rota']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs($link['ativo']) ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icone'] }}" />
                    </svg>
                    {{ $link['nome'] }}
                </a>
            @endif
        @endforeach
    </nav>

    <div class="px-5 py-4 border-t border-slate-800 text-xs text-slate-500">
        Programação Web 2026/2027
    </div>
</aside>