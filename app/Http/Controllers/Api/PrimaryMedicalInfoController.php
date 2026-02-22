<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PrimaryMedicalInfo;
use Illuminate\Http\Request;

class PrimaryMedicalInfoController extends Controller
{
    public function store(Request $request, $visitId)
    {
        $validated = $request->validate([
            'user_id'      => 'required|integer',
            'bp'           => 'nullable|string',
            'spo2'         => 'nullable|numeric',
            'glucose'      => 'nullable|numeric',
            'temperature'  => 'nullable|numeric',
            'weight'       => 'nullable|numeric',
            'pulse'        => 'nullable|numeric',
        ]);

        $record = PrimaryMedicalInfo::create([
            'visit_id'     => (int)$visitId,
            'user_id'      => $validated['user_id'],
            'bp'           => $validated['bp'] ?? null,
            'spo2'         => $validated['spo2'] ?? null,
            'glucose'      => $validated['glucose'] ?? null,
            'temperature'  => $validated['temperature'] ?? null,
            'weight'       => $validated['weight'] ?? null,
            'pulse'        => $validated['pulse'] ?? null,
        ]);

        return response()->json($record, 201);
    }

    public function showByVisit($visitId)
    {
        $record = PrimaryMedicalInfo::where('visit_id', $visitId)->first();

        if (!$record) {
            return response()->json(['message' => 'No primary medical info for this visit'], 404);
        }

        return response()->json($record);
    }
}
