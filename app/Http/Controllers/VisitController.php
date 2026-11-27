<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;

// Sends visits to the JavaScript pages and saves check-ins and check-outs
class VisitController extends Controller
{
    // GET /visits - newest visits first, together with the resident
    public function index()
    {
        return Visit::with('resident')->orderByDesc('time_in')->limit(300)->get();
    }

    // POST /visits - the guard checks a visitor in
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'resident_id' => 'required|exists:residents,id',
            'purpose' => 'required|in:Friend,Family,Study group,Delivery,Other',
        ]);

        $data['time_in'] = now();

        // Later you can notify the resident here (SMS or email).
        return Visit::create($data)->load('resident');
    }

    // POST /visits/{visit}/checkout - the guard checks a visitor out
    public function checkout(Visit $visit)
    {
        if ($visit->time_out !== null) {
            return response()->json(['message' => 'This visitor is already checked out.'], 422);
        }

        $visit->update(['time_out' => now()]);

        return $visit->load('resident');
    }
}
