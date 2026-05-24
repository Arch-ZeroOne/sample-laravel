<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard()
    {
        $userId = Auth::id();
        $totalVehicles = DB::table('vehicles')->where('user_id', $userId)->count();
        $activeTickets = DB::table('tickets')
            ->whereIn('vehicle_id', function ($q) use ($userId) {
                $q->select('id')->from('vehicles')->where('user_id', $userId);
            })
            ->where('status', 'active')
            ->count();
        $totalSpent = DB::table('payments')
            ->whereIn('ticket_id', function ($q) use ($userId) {
                $q->select('id')->from('tickets')
                    ->whereIn('vehicle_id', function ($q2) use ($userId) {
                        $q2->select('id')->from('vehicles')->where('user_id', $userId);
                    });
            })
            ->where('status', 'completed')
            ->sum('amount');

        return view('user.dashboard', compact('totalVehicles', 'activeTickets', 'totalSpent'));
    }

    /**
     * Vehicles - main view
     */
    public function vehicles()
    {
        return view('user.vehicles');
    }

    /**
     * Vehicles DataTable
     */
    public function vehiclesList(Request $request)
    {
        $vehicles = DB::table('vehicles')
            ->where('user_id', Auth::id())
            ->select('*');
        return DataTables::of($vehicles)->make(true);
    }

    /**
     * Store a new vehicle
     */
    public function vehiclesStore(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
            'status' => 'sometimes|required|in:active,inactive,maintenance,retired',
        ]);

        $id = DB::table('vehicles')->insertGetId([
            'user_id' => Auth::id(),
            'plate_number' => $validated['plate_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'status' => $validated['status'] ?? 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('vehicles')->where('id', $id)->first(), 201);
    }

    /**
     * Show one vehicle
     */
    public function vehiclesShow($id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$vehicle)
            return response()->json(['message' => 'Not found'], 404);
        return response()->json($vehicle);
    }

    /**
     * Update a vehicle
     */
    public function vehiclesUpdate(Request $request, $id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$vehicle)
            return response()->json(['message' => 'Not found'], 404);

        $validated = $request->validate([
            'plate_number' => ['required', 'string', Rule::unique('vehicles', 'plate_number')->ignore($id)],
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
            'status' => 'required|in:active,inactive,maintenance,retired',
        ]);

        DB::table('vehicles')->where('id', $id)->update([
            'plate_number' => $validated['plate_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('vehicles')->where('id', $id)->first());
    }

    /**
     * Delete a vehicle (hard delete, or soft)
     */
    public function vehiclesDestroy($id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$vehicle)
            return response()->json(['message' => 'Not found'], 404);

        DB::table('vehicles')->where('id', $id)->delete();
        return response()->json(['message' => 'Vehicle deleted']);
    }

    /**
     * Tickets - main view (list only)
     */
    public function tickets()
    {
        return view('user.tickets');
    }

    /**
     * Tickets DataTable
     */
    public function ticketsList(Request $request)
    {
        $tickets = DB::table('tickets')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->join('parking_slots', 'tickets.slot_id', '=', 'parking_slots.id')
            ->where('vehicles.user_id', Auth::id())
            ->select('tickets.*', 'vehicles.plate_number', 'parking_slots.slot_number');
        return DataTables::of($tickets)->make(true);
    }

    /**
     * Payments - main view
     */
    public function payments()
    {
        return view('user.payments');
    }

    /**
     * Payments DataTable
     */
    public function paymentsList(Request $request)
    {
        $payments = DB::table('payments')
            ->join('tickets', 'payments.ticket_id', '=', 'tickets.id')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->where('vehicles.user_id', Auth::id())
            ->select('payments.*', 'vehicles.plate_number');
        return DataTables::of($payments)->make(true);
    }
}