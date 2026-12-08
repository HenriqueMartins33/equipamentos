<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $apenasPropriasReservas = auth()->user()->role === 'utilizador';

        $totalEquipamentos = Equipamento::count();

        $idsEmprestados = Equipamento::whereHas('reservas.emprestimo', function ($query) {
            $query->whereNull('data_devolucao');
        })->pluck('id');

        $idsIndisponiveis = Equipamento::whereHas('indisponibilidades', function ($query) {
            $query->whereDate('data_inicio', '<=', today())
                ->whereDate('data_fim', '>=', today());
        })->whereNotIn('id', $idsEmprestados)->pluck('id');

        $emprestados = $idsEmprestados->count();
        $indisponiveis = $idsIndisponiveis->count();

        $porEstado = collect([
            'disponivel' => $totalEquipamentos - $emprestados - $indisponiveis,
            'emprestado' => $emprestados,
            'indisponivel' => $indisponiveis,
        ]);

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

        $emprestimosAtivos = Emprestimo::whereNull('data_devolucao')->count();

        $indisponibilidadesAtivas = Indisponibilidade::whereDate('data_inicio', '<=', today())
            ->whereDate('data_fim', '>=', today())
            ->count();

        $reservasPorUtilizador = User::query()
            ->join('reservas', 'reservas.user_id', '=', 'users.id')
            ->whereNull('reservas.deleted_at')
            ->when($apenasPropriasReservas, function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->select(
                'users.id',
                'users.name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(reservas.estado = 'pendente') as pendentes"),
                DB::raw("SUM(reservas.estado = 'aprovada') as aprovadas")
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $reservasRecentes = Reserva::with(['user:id,name', 'equipamento:id,nome,codigo'])
            ->when($apenasPropriasReservas, function ($query) {
                $query->where('user_id', auth()->id());
            })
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