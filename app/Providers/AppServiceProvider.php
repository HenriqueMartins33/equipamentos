<?php

namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-emprestimos', fn (User $user) => $user->role === 'gestor');
        Gate::define('manage-indisponibilidades', fn (User $user) => $user->role === 'gestor');
        Gate::define('manage-reservas', fn (User $user) => $user->role === 'gestor');
        Gate::define('manage-users', fn (User $user) => $user->role === 'administrador');
        Gate::define('manage-equipamentos', fn (User $user) => $user->role === 'administrador');
        Gate::define('manage-categorias', fn (User $user) => $user->role === 'administrador');
    }
}
