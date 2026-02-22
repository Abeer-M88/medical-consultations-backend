<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index($patientId)
    {
        return Visit::where('patient_id', $patientId)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,patient_id',
            'visit_time' => 'nullable|date',
        ]);

        $visit = Visit::create([
            'patient_id' => $validated['patient_id'],
            'visit_time' => $validated['visit_time'] ?? now(),
        ]);

        return response()->json($visit, 201);
    }
}
