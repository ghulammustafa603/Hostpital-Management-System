@extends('layouts.app')

@section('content')
    <h1>Add New Medical Record</h1>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('medical_records.store') }}" method="POST">
        @csrf
        <div>
            <label for="patient_id">Patient:</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">Select Patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="doctor_id">Doctor:</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="">Select Doctor</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="diagnosis">Diagnosis:</label>
            <textarea name="diagnosis" id="diagnosis" required>{{ old('diagnosis') }}</textarea>
        </div>
        <div>
            <label for="medications">Medications:</label>
            <textarea name="medications" id="medications" required>{{ old('medications') }}</textarea>
        </div>
        <div>
            <label for="treatment_notes">Treatment Notes:</label>
            <textarea name="treatment_notes" id="treatment_notes" required>{{ old('treatment_notes') }}</textarea>
        </div>
        <div>
            <label for="date">Date:</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" required>
        </div>
        <button type="submit">Add Medical Record</button>
        <a href="{{ route('medical_records.index') }}">Cancel</a>
    </form>
@endsection 