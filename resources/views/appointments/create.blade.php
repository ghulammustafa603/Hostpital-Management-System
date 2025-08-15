@extends('layouts.app')

@section('content')
    <h1>Book New Appointment</h1>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('appointments.store') }}" method="POST">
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
            <label for="date">Date:</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" required>
        </div>
        <div>
            <label for="time">Time:</label>
            <input type="time" name="time" id="time" value="{{ old('time') }}" required>
        </div>
        <button type="submit">Book Appointment</button>
        <a href="{{ route('appointments.index') }}">Cancel</a>
    </form>
@endsection 