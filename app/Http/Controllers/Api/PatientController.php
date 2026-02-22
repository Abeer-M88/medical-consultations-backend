<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // GET /api/patients
    public function index()
    {
        return response()->json(Patient::orderBy('patient_id', 'desc')->get());
    }

    // GET /api/patients/{id}
    public function show($id)
    {
        $patient = Patient::where('patient_id', $id)->firstOrFail();
        return response()->json($patient);
    }

    // POST /api/patients
    public function store(Request $request)
    {
        $validated = $request->validate([
            'national_number'   => 'required|string|max:50|unique:patients,national_number',
            'first_name'    => 'required|string|max:100',
            'surname'       => 'required|string|max:100',
            'father_name'   => 'nullable|string|max:100',
            'mother_name'   => 'nullable|string|max:100',
            'gender'        => 'required|string|max:20',
            'dob'           => 'nullable|date',
            'phone_number'  => 'nullable|string|max:30',
            'address'       => 'nullable|string|max:255',
            'user_id'       => 'nullable|integer',
        ]);

        $patient = Patient::create($validated);
        return response()->json($patient, 201);
    }

    // PUT /api/patients/{id}
    public function update(Request $request, $id)
    {
        $patient = Patient::where('patient_id', $id)->firstOrFail();

        $validated = $request->validate([
            // allow same national_id for same patient
            'national_number'   => 'sometimes|required|string|max:50|unique:patients,national_number,' . $patient->patient_id . ',patient_id',
            'first_name'    => 'sometimes|required|string|max:100',
            'surname'       => 'sometimes|required|string|max:100',
            'father_name'   => 'sometimes|nullable|string|max:100',
            'mother_name'   => 'sometimes|nullable|string|max:100',
            'gender'        => 'sometimes|required|string|max:20',
            'dob'           => 'sometimes|nullable|date',
            'phone_number'  => 'sometimes|nullable|string|max:30',
            'address'       => 'sometimes|nullable|string|max:255',
        ]);

        $patient->update($validated);
        return response()->json($patient);
    }

    // DELETE /api/patients/{id}
    public function destroy($id)
    {
        $patient = Patient::where('patient_id', $id)->firstOrFail();
        $patient->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
