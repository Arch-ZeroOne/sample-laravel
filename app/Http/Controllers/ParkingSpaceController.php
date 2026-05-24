<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class ParkingSpaceController extends Controller
{
    public function index()
    {
        return view('vehicles.parkingspaceview');
    }
    public function list(Request $request)
    {
        $query = DB::table('parking_slots');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('slot')) {
            $query->where('slot_number', 'like', '%' . $request->slot . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return DataTables::of($query)->make(true);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'slot_number' => 'required|string|unique:parking_slots,slot_number',
            'type' => 'required|in:compact,standard,handicapped,ev,motorcycle',
            'status' => 'sometimes|required|in:available,occupied,reserved,maintenance',
        ]);

        $id = DB::table('parking_slots')->insertGetId([
            'slot_number' => $validated['slot_number'],
            'type' => $validated['type'],
            'status' => $validated['status'] ?? 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('parking_slots')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        $slot = DB::table('parking_slots')->where('id', $id)->first();
        if (!$slot) {
            return response()->json(['message' => 'Parking slot not found'], 404);
        }
        return response()->json($slot);
    }

    public function update(Request $request, $id)
    {
        $slot = DB::table('parking_slots')->where('id', $id)->first();
        if (!$slot) {
            return response()->json(['message' => 'Parking slot not found'], 404);
        }

        $validated = $request->validate([
            'slot_number' => [
                'required',
                'string',
                Rule::unique('parking_slots', 'slot_number')->ignore($id),
            ],
            'type' => 'required|in:compact,standard,handicapped,ev,motorcycle',
            'status' => 'required|in:available,occupied,reserved,maintenance',
        ]);

        DB::table('parking_slots')->where('id', $id)->update([
            'slot_number' => $validated['slot_number'],
            'type' => $validated['type'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('parking_slots')->where('id', $id)->first());
    }

    public function destroy($id)
    {
        $updated = DB::table('parking_slots')->where('id', $id)->update([
            'status' => 'maintenance',   // or 'inactive' - set to a non-available state
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Parking slot not found'], 404);
        }

        return response()->json(['message' => 'Parking slot deactivated successfully']);
    }

    public function restore($id)
    {
        $updated = DB::table('parking_slots')->where('id', $id)->update([
            'status' => 'available',   // or 'inactive' - set to a non-available state
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Parking slot not found'], 404);
        }

        return response()->json(['message' => 'Parking slot activated successfully']);
    }
}