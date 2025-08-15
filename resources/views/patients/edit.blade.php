@extends('layouts.app')

@section('content')
    <h1>Edit Patient</h1>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('patients.update', $patient->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $patient->name) }}" required>
        </div>
        <div>
            <label for="age">Age:</label>
            <input type="number" name="age" id="age" value="{{ old('age', $patient->age) }}" required>
        </div>
        <div>
            <label for="gender">Gender:</label>
            <select name="gender" id="gender" required>
                <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ old('gender', $patient->gender) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div>
            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $patient->phone) }}" required>
        </div>
        <div>
            <label for="address">Address:</label>
            <input type="text" name="address" id="address" value="{{ old('address', $patient->address) }}" required>
        </div>
        <div>
            <label for="medical_history">Medical History:</label>
            <textarea name="medical_history" id="medical_history">{{ old('medical_history', $patient->medical_history) }}</textarea>
        </div>
        <div>
            <label for="image">Profile Image:</label>
            <input type="file" name="image" id="image">
            @if ($patient->image)
                <div style="margin-top:10px;">
                    <strong>Current Image:</strong><br>
                    <img src="{{ asset('storage/' . $patient->image) }}" alt="Patient Image" style="max-width:120px; max-height:120px; border-radius:8px;">
                </div>
            @endif
        </div>
        <button type="submit">Update Patient</button>
        <a href="{{ route('patients.index') }}">Cancel</a>
    </form>
@endsection 