<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserParkingController extends Controller
{
    public function index()
    {
        return view('user-parking');
    }

    // ---------- Vehicles ----------
    public function vehicles()
    {
        $vehicles = DB::table('vehicles')
            ->where('user_id', Auth::id())
            ->get();
        return response()->json($vehicles);
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
            'status' => 'sometimes|in:active,inactive,maintenance,retired',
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

    public function updateVehicle(Request $request, $id)
    {
        $vehicle = DB::table('vehicles')
            ->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$vehicle)
            return response()->json(['message' => 'Not found'], 404);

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

    public function destroyVehicle($id)
    {
        $vehicle = DB::table('vehicles')
            ->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$vehicle)
            return response()->json(['message' => 'Not found'], 404);

        DB::table('vehicles')->where('id', $id)->delete();
        return response()->json(['message' => 'Deleted']);
    }

    // ---------- Slots (available, filtered by vehicle type) ----------
    public function availableSlots(Request $request)
    {
        $vehicleType = $request->query('vehicle_type');
        // map vehicle type to compatible slot types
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

    // ---------- Tickets ----------
    public function activeTickets()
    {
        $tickets = DB::table('tickets')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->join('parking_slots', 'tickets.slot_id', '=', 'parking_slots.id')
            ->where('vehicles.user_id', Auth::id())
            ->where('tickets.status', 'active')
            ->select('tickets.*', 'vehicles.plate_number', 'parking_slots.slot_number', 'parking_slots.type as slot_type')
            ->get();
        return response()->json($tickets);
    }

    public function createTicket(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'slot_id' => 'required|exists:parking_slots,id',
        ]);

        // ensure slot is still available
        $slot = DB::table('parking_slots')->where('id', $validated['slot_id'])->first();
        if ($slot->status !== 'available') {
            return response()->json(['message' => 'Slot no longer available'], 409);
        }

        // ensure vehicle belongs to user
        $vehicle = DB::table('vehicles')
            ->where('id', $validated['vehicle_id'])
            ->where('user_id', Auth::id())
            ->first();
        if (!$vehicle)
            return response()->json(['message' => 'Invalid vehicle'], 403);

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

    // ---------- Payment & Exit ----------
    public function completeTicket(Request $request, $ticketId)
    {
        $ticket = DB::table('tickets')
            ->where('id', $ticketId)
            ->where('status', 'active')
            ->first();
        if (!$ticket)
            return response()->json(['message' => 'Ticket not found or already closed'], 404);

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,gcash,other',
        ]);

        // Calculate amount based on rates
        $slot = DB::table('parking_slots')->where('id', $ticket->slot_id)->first();
        $rate = DB::table('rates')->where('type', $slot->type)->first();
        if (!$rate) {
            // fallback rate
            $hourlyRate = 50;
        } else {
            $hourlyRate = $rate->price;
        }

        $entry = new \DateTime($ticket->entry_time);
        $exit = new \DateTime();
        $hours = max(1, ceil($entry->diff($exit)->h + ($entry->diff($exit)->i / 60)));
        $amount = $hours * $hourlyRate;

        DB::beginTransaction();
        try {
            // update ticket
            DB::table('tickets')->where('id', $ticketId)->update([
                'exit_time' => now(),
                'status' => 'completed',
                'updated_at' => now(),
            ]);
            // free the slot
            DB::table('parking_slots')->where('id', $ticket->slot_id)->update([
                'status' => 'available',
                'updated_at' => now(),
            ]);
            // record payment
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

    // ---------- Payment History ----------
    public function paymentsHistory()
    {
        $payments = DB::table('payments')
            ->join('tickets', 'payments.ticket_id', '=', 'tickets.id')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->where('vehicles.user_id', Auth::id())
            ->select('payments.*', 'vehicles.plate_number')
            ->orderBy('payments.payment_time', 'desc')
            ->get();
        return response()->json($payments);
    }
}