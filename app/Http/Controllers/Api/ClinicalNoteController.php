<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClinicalNote;
use Illuminate\Http\Request;

class ClinicalNoteController extends Controller
{
    // GET /api/visits/{visitId}/clinical-notes
    public function indexByVisit($visitId)
    {
        $notes = ClinicalNote::where('visit_id', $visitId)
            ->orderBy('note_time', 'desc')
            ->get();

        return response()->json($notes);
    }

    // POST /api/visits/{visitId}/clinical-notes
    public function store(Request $request, $visitId)
    {
        $validated = $request->validate([
            'user_id'         => 'required|integer',  // doctor user id
            'note_time'       => 'nullable|date',
            'visit_reason'    => 'nullable|string',
            'medical_history' => 'nullable|string',
            'medications'     => 'nullable|string',
            'exam_notes'      => 'nullable|string',
            'diagnosis'       => 'nullable|string',
            'prescription'    => 'nullable|string',
            'referrals'       => 'nullable|string',
        ]);

        $note = ClinicalNote::create([
            'visit_id'        => (int)$visitId,
            'user_id'         => $validated['user_id'],
            'note_time'       => $validated['note_time'] ?? now(),
            'visit_reason'    => $validated['visit_reason'] ?? null,
            'medical_history' => $validated['medical_history'] ?? null,
            'medications'     => $validated['medications'] ?? null,
            'exam_notes'      => $validated['exam_notes'] ?? null,
            'diagnosis'       => $validated['diagnosis'] ?? null,
            'prescription'    => $validated['prescription'] ?? null,
            'referrals'       => $validated['referrals'] ?? null,
        ]);

        return response()->json($note, 201);
    }
}
