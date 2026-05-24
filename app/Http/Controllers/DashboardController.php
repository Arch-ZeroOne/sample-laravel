<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Stats ---
        $totalVehicles = DB::table('vehicles')->count();
        $totalSlots = DB::table('parking_slots')->count();
        $availableSlots = DB::table('parking_slots')->where('status', 'available')->count();
        $activeTickets = DB::table('tickets')->where('status', 'active')->count();

        // Revenue calculations (completed payments)
        $totalRevenue = DB::table('payments')->where('status', 'completed')->sum('amount');

        // Today's revenue
        $todayRevenue = DB::table('payments')
            ->where('status', 'completed')
            ->whereDate('payment_time', today())
            ->sum('amount');

        // Recent tickets (last 5)
        $recentTickets = DB::table('tickets')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->join('parking_slots', 'tickets.slot_id', '=', 'parking_slots.id')
            ->select('tickets.*', 'vehicles.plate_number', 'parking_slots.slot_number')
            ->orderBy('tickets.created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent payments (last 5)
        $recentPayments = DB::table('payments')
            ->join('tickets', 'payments.ticket_id', '=', 'tickets.id')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->select('payments.*', 'tickets.entry_time', 'vehicles.plate_number')
            ->orderBy('payments.created_at', 'desc')
            ->limit(5)
            ->get();

        // --- Chart data: last 6 months revenue & ticket count ---
        $months = [];
        $revenueData = [];
        $ticketData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $months[] = $month->format('M Y');

            // Revenue for that month
            $revenue = DB::table('payments')
                ->where('status', 'completed')
                ->whereBetween('payment_time', [$start, $end])
                ->sum('amount');
            $revenueData[] = round($revenue, 2);

            // Tickets created that month
            $tickets = DB::table('tickets')
                ->whereBetween('created_at', [$start, $end])
                ->count();
            $ticketData[] = $tickets;
        }

        return view('dashboard', compact(
            'totalVehicles',
            'totalSlots',
            'availableSlots',
            'activeTickets',
            'totalRevenue',
            'todayRevenue',
            'recentTickets',
            'recentPayments',
            'months',
            'revenueData',
            'ticketData'
        ));
    }
}