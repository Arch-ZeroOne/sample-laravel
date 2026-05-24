<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UserPageController extends Controller
{
    public function index()
    {
        return view('user-page');
    }

    // ---------- VEHICLES (with filters) ----------
    public function vehiclesList(Request $request)
    {
        $query = DB::table('vehicles')
            ->where('status', '!=', 'inactive'); // soft‑deleted hidden

        // Filter by exact status (active, maintenance, retired)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by plate number (partial match)
        if ($request->filled('search')) {
            $query->where('plate_number', 'like', '%' . $request->search . '%');
        }

        $vehicles = $query->get();
        return response()->json($vehicles);
    }

    public function storeVehicle(Request $request)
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

        return response()->json(DB::table('vehicles')->find($id), 201);
    }

    public function vehiclesShow($id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }
        return response()->json($vehicle);
    }

    public function updateVehicle(Request $request, $id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }

        $validated = $request->validate([
            'plate_number' => ['required', 'string', Rule::unique('vehicles')->ignore($id)],
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
            'status' => 'required|in:active,inactive,maintenance,retired',
        ]);

        DB::table('vehicles')->where('id', $id)->update([
            'plate_number' => $validated['plate_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('vehicles')->find($id));
    }

    // Soft delete: mark as 'inactive'
    public function destroyVehicle($id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }

        DB::table('vehicles')->where('id', $id)->update([
            'status' => 'inactive',
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Vehicle deactivated (soft deleted)']);
    }

    // ---------- SLOTS (unchanged) ----------
    public function availableSlots(Request $request)
    {
        $vehicleType = $request->query('vehicle_type');
        $compatible = match ($vehicleType) {
            'motorcycle' => ['motorcycle'],
            'car', 'suv', 'van' => ['compact', 'standard'],
            'truck' => ['standard'],
            default => ['compact', 'standard', 'handicapped', 'ev', 'motorcycle']
        };

        $slots = DB::table('parking_slots')
            ->where('status', 'available')
            ->whereIn('type', $compatible)
            ->select('id', 'slot_number', 'type')
            ->get();
        return response()->json($slots);
    }

    // ---------- TICKETS (with filters) ----------
    public function activeTickets(Request $request)
    {
        $query = DB::table('tickets')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->join('parking_slots', 'tickets.slot_id', '=', 'parking_slots.id')
            ->where('tickets.status', 'active');

        // Filter by vehicle plate number (partial match)
        if ($request->filled('vehicle_search')) {
            $query->where('vehicles.plate_number', 'like', '%' . $request->vehicle_search . '%');
        }

        // Filter by slot type
        if ($request->filled('slot_type')) {
            $query->where('parking_slots.type', $request->slot_type);
        }

        // Filter by entry date range
        if ($request->filled('date_from')) {
            $query->where('tickets.entry_time', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('tickets.entry_time', '<=', $request->date_to . ' 23:59:59');
        }

        $tickets = $query->select('tickets.*', 'vehicles.plate_number', 'parking_slots.slot_number', 'parking_slots.type as slot_type')
            ->get();
        return response()->json($tickets);
    }

    public function createTicket(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'slot_id' => 'required|exists:parking_slots,id',
        ]);

        $slot = DB::table('parking_slots')->find($validated['slot_id']);
        if ($slot->status !== 'available') {
            return response()->json(['message' => 'Slot no longer available'], 409);
        }

        DB::beginTransaction();
        try {
            $ticketId = DB::table('tickets')->insertGetId([
                'vehicle_id' => $validated['vehicle_id'],
                'slot_id' => $validated['slot_id'],
                'entry_time' => now(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('parking_slots')->where('id', $validated['slot_id'])->update([
                'status' => 'occupied',
                'updated_at' => now(),
            ]);
            DB::commit();
            return response()->json(['ticket_id' => $ticketId, 'message' => 'Ticket created'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create ticket'], 500);
        }
    }

    public function completeTicket(Request $request, $ticketId)
    {
        $ticket = DB::table('tickets')
            ->where('id', $ticketId)
            ->where('status', 'active')
            ->first();
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found or already closed'], 404);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,gcash,other',
        ]);

        $slot = DB::table('parking_slots')->find($ticket->slot_id);
        $rate = DB::table('rates')->where('type', $slot->type)->first();
        $hourlyRate = $rate ? $rate->price : 50;

        $entry = new \DateTime($ticket->entry_time);
        $exit = new \DateTime();
        $hours = max(1, ceil($entry->diff($exit)->h + ($entry->diff($exit)->i / 60)));
        $amount = $hours * $hourlyRate;

        DB::beginTransaction();
        try {
            DB::table('tickets')->where('id', $ticketId)->update([
                'exit_time' => now(),
                'status' => 'completed',
                'updated_at' => now(),
            ]);
            DB::table('parking_slots')->where('id', $ticket->slot_id)->update([
                'status' => 'available',
                'updated_at' => now(),
            ]);
            DB::table('payments')->insert([
                'ticket_id' => $ticketId,
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'payment_time' => now(),
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::commit();
            return response()->json(['message' => 'Payment successful', 'amount' => $amount]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Payment failed'], 500);
        }
    }

    // ---------- PAYMENTS (with filters, supports DataTables server‑side) ----------
    public function paymentsList(Request $request)
    {
        $query = DB::table('payments')
            ->join('tickets', 'payments.ticket_id', '=', 'tickets.id')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id');

        // Filter by vehicle plate number
        if ($request->filled('vehicle_search')) {
            $query->where('vehicles.plate_number', 'like', '%' . $request->vehicle_search . '%');
        }

        // Filter by payment status
        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payments.payment_method', $request->payment_method);
        }

        // Filter by date range (payment_time)
        if ($request->filled('date_from')) {
            $query->where('payments.payment_time', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('payments.payment_time', '<=', $request->date_to . ' 23:59:59');
        }

        // For DataTables server‑side processing, we use Yajra
        if ($request->ajax() && $request->has('draw')) {
            $payments = $query->select('payments.*', 'vehicles.plate_number');
            return DataTables::of($payments)->make(true);
        }

        // Fallback for non‑DataTables (if any)
        $payments = $query->select('payments.*', 'vehicles.plate_number')
            ->orderBy('payments.payment_time', 'desc')
            ->get();
        return response()->json($payments);
    }
}