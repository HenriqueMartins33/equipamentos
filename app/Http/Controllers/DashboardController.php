<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipamentos = Equipamento::count();

        $porEstado = Equipamento::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $categorias = Categoria::withCount('equipamentos')
            ->orderByDesc('equipamentos_count')
            ->orderBy('nome')
            ->get();

        $emprestimosAtivos = DB::table('emprestimos')
            ->whereNull('data_devolucao')
            ->count();

        $reservasPendentes = DB::table('reservas')
            ->where('estado', 'pendente')
            ->count();

        $indisponibilidadesAtivas = DB::table('indisponibilidades')
            ->whereDate('data_inicio', '<=', today())
            ->whereDate('data_fim', '>=', today())
            ->count();

        $reservasPorUtilizador = DB::table('users')
            ->leftJoin('reservas', 'reservas.user_id', '=', 'users.id')
            ->when(auth()->user()->role === 'utilizador', fn ($query) => $query->where('users.id', auth()->id()))
            ->select(
                'users.name',
                'users.email',
                DB::raw('COUNT(reservas.id) as total'),
                DB::raw("COALESCE(SUM(reservas.estado = 'pendente'), 0) as pendentes"),
                DB::raw("COALESCE(SUM(reservas.estado = 'aprovada'), 0) as aprovadas")
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total')
            ->orderBy('users.name')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalEquipamentos',
            'porEstado',
            'categorias',
            'emprestimosAtivos',
            'reservasPendentes',
            'indisponibilidadesAtivas',
            'reservasPorUtilizador'
        ));
    }
}