<?php

namespace App\Http\Controllers;  // <-- Must match the folder structure

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;


//TODO working on babao crud
class VehicleController extends Controller  // <-- base Controller is in the same namespace
{
    public function index()
    {
        return view('vehicles.vehiclelist');
    }

    public function list(Request $request)
    {
        $query = DB::table('vehicles');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('plate')) {
            $query->where('plate_number', 'like', '%' . $request->plate . '%');
        }
        if ($request->filled('type')) {
            $query->where('vehicle_type', $request->type);
        }

        return DataTables::of($query)->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
        ]);

        $id = DB::table('vehicles')->insertGetId([
            'plate_number' => $validated['plate_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('vehicles')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }
        return response()->json($vehicle);
    }

    public function update(Request $request, $id)
    {
        $vehicle = DB::table('vehicles')->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }

        $validated = $request->validate([
            'plate_number' => [
                'required',
                'string',
                Rule::unique('vehicles', 'plate_number')->ignore($id),
            ],
            'vehicle_type' => 'required|in:car,motorcycle,truck,suv,van',
            'status' => 'required'
        ]);

        DB::table('vehicles')->where('id', $id)->update([
            'plate_number' => $validated['plate_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('vehicles')->where('id', $id)->first());
    }

    public function destroy($id)
    {
        $updated = DB::table('vehicles')->where('id', $id)->update([
            'status' => 'inactive',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }

        return response()->json(['message' => 'Vehicle deactivated successfully']);
    }

    public function restore($id)
    {
        $updated = DB::table('vehicles')->where('id', $id)->update([
            'status' => 'active',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }

        return response()->json(['message' => 'Vehicle restored successfully']);
    }
}

