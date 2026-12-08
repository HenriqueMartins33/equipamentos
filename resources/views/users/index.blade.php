<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Utilizadores</h2>
            <a href="{{ route('users.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Novo utilizador
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('users.index') }}" class="mb-4 bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome ou email"
                       class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="role" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todos os tipos</option>
                    @foreach (\App\Models\User::ROLES as $valor => $texto)
                        <option value="{{ $valor }}" @selected(request('role') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        Filtrar
                    </button>
                    <a href="{{ route('users.index') }}" class="text-gray-600 hover:underline">Limpar</a>
                </div>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @php
                            $cores = [
                                'administrador' => 'bg-purple-100 text-purple-800',
                                'gestor' => 'bg-blue-100 text-blue-800',
                                'utilizador' => 'bg-gray-100 text-gray-800',
                            ];
                        @endphp
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    <a href="{{ route('users.show', $user) }}" class="hover:underline">{{ $user->name }}</a>
                                    @if ($user->id === auth()->id())
                                        <span class="ml-1 text-xs text-gray-400">(Utilizador Atual</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $cores[$user->role] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ \App\Models\User::ROLES[$user->role] ?? $user->role }}
                                        </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:underline">Editar</a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este utilizador?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Nenhum utilizador encontrado.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
