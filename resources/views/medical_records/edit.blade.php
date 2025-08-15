@extends('layouts.app')

@section('content')
    <h1>Edit Medical Record</h1>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('medical_records.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="patient_id">Patient:</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">Select Patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id', $record->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="doctor_id">Doctor:</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="">Select Doctor</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $record->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="diagnosis">Diagnosis:</label>
            <textarea name="diagnosis" id="diagnosis" required>{{ old('diagnosis', $record->diagnosis) }}</textarea>
        </div>
        <div>
            <label for="medications">Medications:</label>
            <textarea name="medications" id="medications" required>{{ old('medications', $record->medications) }}</textarea>
        </div>
        <div>
            <label for="treatment_notes">Treatment Notes:</label>
            <textarea name="treatment_notes" id="treatment_notes" required>{{ old('treatment_notes', $record->treatment_notes) }}</textarea>
        </div>
        <div>
            <label for="date">Date:</label>
            <input type="date" name="date" id="date" value="{{ old('date', $record->date) }}" required>
        </div>
        <button type="submit">Update Medical Record</button>
        <a href="{{ route('medical_records.index') }}">Cancel</a>
    </form>
@endsection 