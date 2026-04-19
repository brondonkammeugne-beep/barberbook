<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Coiffeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord administrateur avec statistiques
     */
    public function index(Request $request)
    {
        $period = $request->get('period', 'week'); // week, month, year
        
        // Statistiques générales
        $stats = $this->getStats($period);
        
        // Rendez-vous récents
        $recentAppointments = Appointment::with(['user', 'service', 'coiffeur'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Clients récents
        $recentClients = User::where('is_admin', false)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Services populaires
        $popularServices = Service::withCount(['appointments' => function($query) {
                $query->where('appointment_time', '>=', now()->subDays(30));
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit(5)
            ->get();

        // Coiffeurs les plus demandés
        $topCoiffeurs = Coiffeur::withCount(['appointments' => function($query) {
                $query->where('appointment_time', '>=', now()->subDays(30));
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentAppointments',
            'recentClients',
            'popularServices',
            'topCoiffeurs',
            'period'
        ));
    }

    /**
     * Calcule les statistiques selon la période
     */
    private function getStats($period)
    {
        $now = now();
        
        switch ($period) {
            case 'week':
                $startDate = $now->copy()->startOfWeek();
                $previousStart = $now->copy()->subWeek()->startOfWeek();
                $previousEnd = $now->copy()->subWeek()->endOfWeek();
                break;
            case 'month':
                $startDate = $now->copy()->startOfMonth();
                $previousStart = $now->copy()->subMonth()->startOfMonth();
                $previousEnd = $now->copy()->subMonth()->endOfMonth();
                break;
            case 'year':
                $startDate = $now->copy()->startOfYear();
                $previousStart = $now->copy()->subYear()->startOfYear();
                $previousEnd = $now->copy()->subYear()->endOfYear();
                break;
            default:
                $startDate = $now->copy()->startOfWeek();
                $previousStart = $now->copy()->subWeek()->startOfWeek();
                $previousEnd = $now->copy()->subWeek()->endOfWeek();
        }

        // Rendez-vous de la période actuelle
        $currentAppointments = Appointment::whereBetween('appointment_time', [$startDate, $now])
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();

        // Rendez-vous de la période précédente
        $previousAppointments = Appointment::whereBetween('appointment_time', [$previousStart, $previousEnd])
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();

        // Calcul des statistiques
        $totalRevenue = $currentAppointments->sum(function($appointment) {
            return $appointment->service->price ?? 0;
        });

        $previousRevenue = $previousAppointments->sum(function($appointment) {
            return $appointment->service->price ?? 0;
        });

        $revenueGrowth = $previousRevenue > 0 
            ? (($totalRevenue - $previousRevenue) / $previousRevenue) * 100 
            : 0;

        $totalClients = User::where('is_admin', false)->count();
        $newClients = User::where('is_admin', false)
            ->whereBetween('created_at', [$startDate, $now])
            ->count();

        $pendingAppointments = Appointment::where('status', 'pending')
            ->where('appointment_time', '>=', $now)
            ->count();

        $completedAppointments = $currentAppointments->where('status', 'completed')->count();
        $cancelledAppointments = Appointment::whereBetween('appointment_time', [$startDate, $now])
            ->where('status', 'cancelled')
            ->count();

        // Taux de complétion
        $totalCurrentAppointments = $currentAppointments->count();
        $completionRate = $totalCurrentAppointments > 0 
            ? ($completedAppointments / $totalCurrentAppointments) * 100 
            : 0;

        return [
            'totalRevenue' => $totalRevenue,
            'revenueGrowth' => round($revenueGrowth, 1),
            'totalClients' => $totalClients,
            'newClients' => $newClients,
            'pendingAppointments' => $pendingAppointments,
            'completedAppointments' => $completedAppointments,
            'cancelledAppointments' => $cancelledAppointments,
            'completionRate' => round($completionRate, 1),
            'totalAppointments' => $totalCurrentAppointments,
            'period' => $period,
            'startDate' => $startDate->format('d/m/Y'),
            'endDate' => $now->format('d/m/Y')
        ];
    }

    /**
     * API pour les graphiques (revenus mensuels)
     */
    public function getRevenueChart()
    {
        $revenue = Appointment::selectRaw('
                DATE_FORMAT(appointment_time, "%Y-%m") as month,
                SUM(s.price) as revenue,
                COUNT(*) as appointments
            ')
            ->join('services as s', 'appointments.service_id', '=', 's.id')
            ->where('appointments.status', 'completed')
            ->where('appointment_time', '>=', now()->subYear())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json($revenue);
    }

    /**
     * API pour les graphiques (rendez-vous par statut)
     */
    public function getAppointmentsByStatus()
    {
        $statusCounts = Appointment::selectRaw('
                status,
                COUNT(*) as count
            ')
            ->where('appointment_time', '>=', now()->subMonth())
            ->groupBy('status')
            ->get();

        return response()->json($statusCounts);
    }
}
