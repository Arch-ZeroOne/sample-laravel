<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class TicketsController extends Controller
{
    public function index()
    {
        return view('vehicles.ticketsview');
    }

    public function list(Request $request)
    {
        $query = DB::table('tickets')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->join('parking_slots', 'tickets.slot_id', '=', 'parking_slots.id')
            ->select('tickets.*', 'vehicles.plate_number', 'parking_slots.slot_number');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('tickets.status', $request->status);
        }
        if ($request->filled('vehicle')) {
            $query->where('vehicles.plate_number', 'like', '%' . $request->vehicle . '%');
        }
        if ($request->filled('slot')) {
            $query->where('parking_slots.slot_number', 'like', '%' . $request->slot . '%');
        }
        if ($request->filled('date_from')) {
            $query->where('tickets.entry_time', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('tickets.entry_time', '<=', $request->date_to . ' 23:59:59');
        }

        return DataTables::of($query)->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'slot_id' => 'required|exists:parking_slots,id',
            'entry_time' => 'required|date',
            'exit_time' => 'nullable|date|after:entry_time',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $id = DB::table('tickets')->insertGetId([
            'vehicle_id' => $validated['vehicle_id'],
            'slot_id' => $validated['slot_id'],
            'entry_time' => $validated['entry_time'],
            'exit_time' => $validated['exit_time'] ?? null,
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('tickets')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        $ticket = DB::table('tickets')->where('id', $id)->first();
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }
        // load related vehicle and slot info
        $vehicle = DB::table('vehicles')->where('id', $ticket->vehicle_id)->first();
        $slot = DB::table('parking_slots')->where('id', $ticket->slot_id)->first();
        $ticket->plate_number = $vehicle->plate_number ?? null;
        $ticket->slot_number = $slot->slot_number ?? null;
        return response()->json($ticket);
    }

    public function update(Request $request, $id)
    {
        $ticket = DB::table('tickets')->where('id', $id)->first();
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'slot_id' => 'required|exists:parking_slots,id',
            'entry_time' => 'required|date',
            'exit_time' => 'nullable|date|after:entry_time',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        DB::table('tickets')->where('id', $id)->update([
            'vehicle_id' => $validated['vehicle_id'],
            'slot_id' => $validated['slot_id'],
            'entry_time' => $validated['entry_time'],
            'exit_time' => $validated['exit_time'] ?? null,
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('tickets')->where('id', $id)->first());
    }

    public function destroy($id)
    {
        // Soft delete: set status to 'cancelled'
        $updated = DB::table('tickets')->where('id', $id)->update([
            'status' => 'cancelled',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json(['message' => 'Ticket cancelled successfully']);
    }
}