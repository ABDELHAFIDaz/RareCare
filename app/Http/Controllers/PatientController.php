<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function showPatients()
    {
        $patients = Patient::all();

        return view('patients', compact('patients'));
    }

    public function storePatient(Request $request)
    {
        $patientData = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'disease' => 'nullable|string|max:255'
        ]);

        Patient::create($patientData);

        return redirect('/patients');
    }

    public function removePatient(Patient $patient)
    {
        $patient->delete();

        return redirect('/patients');
    }

    public function updatePatient(Request $request)
    {
        $patientData = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'disease' => 'nullable|string|max:255'
        ]);

        Patient::findOrFail($request->id)->update($patientData);

        return redirect('/patients');
    }
}
