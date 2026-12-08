<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        User::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
            'role' => $dados['role'],
        ]);

        return redirect()->route('users.index')->with('success', 'Utilizador criado com sucesso.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        if ($user->id === auth()->id() && $dados['role'] !== $user->role) {
            return back()
                ->withInput()
                ->with('error', 'Não pode alterar o seu próprio tipo de utilizador.');
        }

        $atualizacao = [
            'name' => $dados['name'],
            'email' => $dados['email'],
            'role' => $dados['role'],
        ];

        if ($request->filled('password')) {
            $atualizacao['password'] = Hash::make($dados['password']);
        }

        $user->update($atualizacao);

        return redirect()->route('users.index')->with('success', 'Utilizador atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Não pode eliminar a sua própria conta.');
        }

        $temRegistos = Reserva::where('user_id', $user->id)->exists()
            || $user->emprestimosRegistados()->exists()
            || $user->indisponibilidadesDeclaradas()->exists();

        if ($temRegistos) {
            return redirect()->route('users.index')
                ->with('error', 'Não é possível eliminar um utilizador com reservas, empréstimos ou indisponibilidades associados.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Utilizador eliminado com sucesso.');
    }
}
