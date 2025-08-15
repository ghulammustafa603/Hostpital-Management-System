@extends('layouts.app')

@section('content')
    <h1>Add New Doctor</h1>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('doctors.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label for="specialization">Specialization:</label>
            <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" required>
        </div>
        <div>
            <label for="contact_number">Contact Number:</label>
            <input type="text" name="contact_number" id="contact_number" value="{{ old('contact_number') }}" required>
        </div>
        <div>
            <label for="availability">Availability:</label>
            <input type="text" name="availability" id="availability" value="{{ old('availability') }}" required>
        </div>
        <button type="submit">Add Doctor</button>
        <a href="{{ route('doctors.index') }}">Cancel</a>
    </form>
@endsection 