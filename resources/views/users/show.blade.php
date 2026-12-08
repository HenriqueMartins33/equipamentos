<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalhes do Utilizador</h2>
            <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Editar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase">Nome</span>
                    <p class="text-gray-900 font-medium">{{ $user->name }}</p>
                </div>

                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase">Email</span>
                    <p class="text-gray-900">{{ $user->email }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Tipo de Utilizador</span>
                        <p class="text-gray-900">{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-500 uppercase">Registado em</span>
                        <p class="text-gray-900">{{ $user->created_at?->format('d/m/Y H:i') ?? 'N/D' }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 flex justify-between items-center">
                    <a href="{{ route('users.index') }}" class="text-gray-600 hover:underline">Voltar à lista</a>
                    @if ($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Eliminar este utilizador?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-red-500">
                                Eliminar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
