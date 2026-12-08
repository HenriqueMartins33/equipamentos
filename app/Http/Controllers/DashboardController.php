<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use App\Models\Reserva;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $apenasPropriasReservas = auth()->user()->role === 'utilizador';

        $totalEquipamentos = Equipamento::count();

        $porEstado = Equipamento::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $categorias = Categoria::withCount('equipamentos')
            ->orderByDesc('equipamentos_count')
            ->orderBy('nome')
            ->get();

        $maisReservados = Equipamento::with('categoria')
            ->has('reservas')
            ->withCount('reservas')
            ->orderByDesc('reservas_count')
            ->orderBy('nome')
            ->limit(5)
            ->get();

        $reservasPendentes = Reserva::where('estado', 'pendente')->count();

        $emprestimosAtivos = DB::table('emprestimos')
            ->whereNull('data_devolucao')
            ->count();

        $indisponibilidadesAtivas = DB::table('indisponibilidades')
            ->whereDate('data_inicio', '<=', today())
            ->whereDate('data_fim', '>=', today())
            ->count();

        $reservasPorUtilizador = DB::table('users')
            ->join('reservas', 'reservas.user_id', '=', 'users.id')
            ->whereNull('reservas.deleted_at')
            ->when($apenasPropriasReservas, fn ($query) => $query->where('users.id', auth()->id()))
            ->select(
                'users.name',
                'users.email',
                DB::raw('COUNT(reservas.id) as total'),
                DB::raw("SUM(reservas.estado = 'pendente') as pendentes"),
                DB::raw("SUM(reservas.estado = 'aprovada') as aprovadas")
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total')
            ->orderBy('users.name')
            ->limit(10)
            ->get();

        $reservasRecentes = Reserva::with(['user:id,name', 'equipamento:id,nome,codigo'])
            ->when($apenasPropriasReservas, fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalEquipamentos',
            'porEstado',
            'categorias',
            'maisReservados',
            'reservasPendentes',
            'emprestimosAtivos',
            'indisponibilidadesAtivas',
            'reservasPorUtilizador',
            'reservasRecentes'
        ));
    }
}