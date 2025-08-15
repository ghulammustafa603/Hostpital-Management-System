<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;

class MedicalRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicalRecords = MedicalRecord::with(['patient', 'doctor'])->latest()->get();
        return view('medical_records.index', compact('medicalRecords'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if (!$request->user() || !in_array($request->user()->role, ['doctor', 'nurse'])) {
            abort(403, 'Unauthorized action. Only doctors and nurses can access this feature.');
        }
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('medical_records.create', compact('patients', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$request->user() || !in_array($request->user()->role, ['doctor', 'nurse'])) {
            abort(403, 'Unauthorized action. Only doctors and nurses can access this feature.');
        }
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'diagnosis' => 'required|string',
            'medications' => 'required|string',
            'treatment_notes' => 'required|string',
            'date' => 'required|date',
        ]);
        MedicalRecord::create($validated);
        return redirect()->route('medical_records.index')->with('success', 'Medical record added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        if (!$request->user() || !in_array($request->user()->role, ['doctor', 'nurse'])) {
            abort(403, 'Unauthorized action. Only doctors and nurses can access this feature.');
        }
        $record = MedicalRecord::findOrFail($id);
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('medical_records.edit', compact('record', 'patients', 'doctors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!$request->user() || !in_array($request->user()->role, ['doctor', 'nurse'])) {
            abort(403, 'Unauthorized action. Only doctors and nurses can access this feature.');
        }
        $record = MedicalRecord::findOrFail($id);
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'diagnosis' => 'required|string',
            'medications' => 'required|string',
            'treatment_notes' => 'required|string',
            'date' => 'required|date',
        ]);
        $record->update($validated);
        return redirect()->route('medical_records.index')->with('success', 'Medical record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        if (!$request->user() || !in_array($request->user()->role, ['doctor', 'nurse'])) {
            abort(403, 'Unauthorized action. Only doctors and nurses can access this feature.');
        }
        $record = MedicalRecord::findOrFail($id);
        $record->delete();
        return redirect()->route('medical_records.index')->with('success', 'Medical record deleted successfully.');
    }
}
