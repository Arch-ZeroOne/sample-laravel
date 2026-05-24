<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class RatesController extends Controller
{
    public function index()
    {
        return view('vehicles.ratesview');
    }
    public function list(Request $request)
    {
        $query = DB::table('rates');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', 'like', '%' . $request->type . '%');
        }

        return DataTables::of($query)->make(true);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|unique:rates,type',
            'price' => 'required|numeric|min:0',
            'status' => 'sometimes|required|in:active,inactive',
        ]);

        $id = DB::table('rates')->insertGetId([
            'type' => $validated['type'],
            'price' => $validated['price'],
            'status' => $validated['status'] ?? 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('rates')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        $rate = DB::table('rates')->where('id', $id)->first();
        if (!$rate) {
            return response()->json(['message' => 'Rate not found'], 404);
        }
        return response()->json($rate);
    }

    public function update(Request $request, $id)
    {
        $rate = DB::table('rates')->where('id', $id)->first();
        if (!$rate) {
            return response()->json(['message' => 'Rate not found'], 404);
        }

        $validated = $request->validate([
            'type' => [
                'required',
                'string',
                Rule::unique('rates', 'type')->ignore($id),
            ],
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        DB::table('rates')->where('id', $id)->update([
            'type' => $validated['type'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('rates')->where('id', $id)->first());
    }

    public function destroy($id)
    {
        $updated = DB::table('rates')->where('id', $id)->update([
            'status' => 'inactive',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Rate not found'], 404);
        }

        return response()->json(['message' => 'Rate deactivated successfully']);
    }

    public function restore($id)
    {
        $updated = DB::table('rates')->where('id', $id)->update([
            'status' => 'active',
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'Rate not found'], 404);
        }

        return response()->json(['message' => 'Rate restored successfully']);
    }
}