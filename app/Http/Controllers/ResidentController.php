<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        return Resident::orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'room' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
        ]);

        return Resident::create($data);
    }

    public function destroy(Resident $resident)
    {
        // keep the visit history safe
        if ($resident->visits()->exists()) {
            return response()->json(['message' => 'This resident has visit history and cannot be removed.'], 422);
        }

        $resident->delete();
        return response()->json(['ok' => true]);
    }
}
