<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {

        $patients = Patient::all();

        return response()->json([
            'success' => true,
            'data' => $patients
        ], 200);

    }

    public function store(Request $request)
    {

        $patientData = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'disease' => 'nullable|string|max:255'
        ]);

        $patient = Patient::create($patientData);

        return response()->json([
            'success' => true,
            'message' => 'Patient added successfully',
            'data' => $patient
        ], 201);

    }

    public function destroy(Patient $patient)
    {

        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully'
        ], 200);

    }

    public function update(Request $request, Patient $patient)
    {

        $patientData = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'disease' => 'nullable|string|max:255'
        ]);

        $patient->update($patientData);

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully',
            'data' => $patient
        ], 200);

    }
}
