<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class PaymentsController extends Controller
{
    public function index()
    {
        return view('finance.payments');
    }

    public function list(Request $request)
    {
        $query = DB::table('payments')
            ->join('tickets', 'payments.ticket_id', '=', 'tickets.id')
            ->join('vehicles', 'tickets.vehicle_id', '=', 'vehicles.id')
            ->select('payments.*', 'tickets.entry_time', 'vehicles.plate_number');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }
        if ($request->filled('vehicle')) {
            $query->where('vehicles.plate_number', 'like', '%' . $request->vehicle . '%');
        }
        if ($request->filled('method')) {
            $query->where('payments.payment_method', $request->method);
        }
        if ($request->filled('date_from')) {
            $query->where('payments.payment_time', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('payments.payment_time', '<=', $request->date_to . ' 23:59:59');
        }

        return DataTables::of($query)->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,gcash,other',
            'payment_time' => 'required|date',
            'status' => 'required|in:completed,pending,cancelled',
        ]);

        $id = DB::table('payments')->insertGetId([
            'ticket_id' => $validated['ticket_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_time' => $validated['payment_time'],
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('payments')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }
        // load related ticket info
        $ticket = DB::table('tickets')->where('id', $payment->ticket_id)->first();
        if ($ticket) {
            $vehicle = DB::table('vehicles')->where('id', $ticket->vehicle_id)->first();
            $payment->plate_number = $vehicle->plate_number ?? null;
        }
        return response()->json($payment);
    }

    public function update(Request $request, $id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,gcash,other',
            'payment_time' => 'required|date',
            'status' => 'required|in:completed,pending,cancelled',
        ]);

        DB::table('payments')->where('id', $id)->update([
            'ticket_id' => $validated['ticket_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_time' => $validated['payment_time'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('payments')->where('id', $id)->first());
    }

    public function destroy($id)
    {
        // Soft delete: set status to 'cancelled'
        $updated = DB::table('payments')->where('id', $id)->update([
            'status' => 'cancelled',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        return response()->json(['message' => 'Payment cancelled successfully']);
    }
}