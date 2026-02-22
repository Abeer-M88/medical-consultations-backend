<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TestResult;
use Illuminate\Http\Request;

class TestResultController extends Controller
{
    // GET /api/visits/{visitId}/tests
    public function indexByVisit($visitId)
    {
        $results = TestResult::where('visit_id', $visitId)
            ->orderBy('test_time', 'desc')
            ->get();

        return response()->json($results);
    }

    // POST /api/visits/{visitId}/tests
    public function store(Request $request, $visitId)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|integer',   // required only if your table has it
            'test_type'  => 'required|string',
            'test_time'  => 'nullable|date',
            'test_result'=> 'nullable|string',
            'test_link'  => 'nullable|string',
        ]);

        $result = TestResult::create([
            'visit_id'   => (int)$visitId,
            'test_type'  => $validated['test_type'],
            'test_time'  => $validated['test_time'] ?? now(),
            'test_result'=> $validated['test_result'] ?? null,
            'test_attachment'  => $validated['test_link'] ?? null,
        ]);

        return response()->json($result, 201);
    }
}
