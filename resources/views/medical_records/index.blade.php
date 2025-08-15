@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-file-medical text-blue-600 mr-3"></i>
                Medical Records
            </h1>
            <p class="text-gray-600 mt-1">View and manage patient medical records</p>
        </div>
        <a href="{{ route('medical_records.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i>
            Add Medical Record
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Search medical records..." class="form-input">
            </div>
            <div class="flex gap-2">
                <select id="typeFilter" class="form-input" style="width: auto;">
                    <option value="">All Types</option>
                    <option value="Diagnosis">Diagnosis</option>
                    <option value="Treatment">Treatment</option>
                    <option value="Prescription">Prescription</option>
                </select>
            </div>
        </div>
        <div class="table-container">
            <table class="table" id="medicalRecordsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicalRecords as $record)
                        <tr class="record-row" data-type="{{ $record->type }}">
                            <td class="font-mono text-sm text-gray-500">#{{ $record->id }}</td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $record->patient->name ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                <div class="font-medium text-gray-900">Dr. {{ $record->doctor->name ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-notes-medical mr-1"></i>
                                    {{ $record->type }}
                                </span>
                            </td>
                            <td>
                                <div class="max-w-xs truncate text-gray-600" title="{{ $record->description }}">
                                    {{ $record->description }}
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $record->date }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('medical_records.edit', $record->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('medical_records.destroy', $record->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this record?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8">
                                <div class="text-gray-500">
                                    <i class="fas fa-file-medical text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No medical records found</p>
                                    <p class="text-sm">Get started by adding your first medical record.</p>
                                    <a href="{{ route('medical_records.create') }}" class="btn btn-primary mt-4">
                                        <i class="fas fa-plus mr-2"></i>
                                        Add Medical Record
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.record-row');
            rows.forEach(function(row) {
                const patient = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const doctor = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const type = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                if (patient.includes(searchTerm) || doctor.includes(searchTerm) || type.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        // Type filter
        document.getElementById('typeFilter').addEventListener('change', function() {
            const selectedType = this.value;
            const rows = document.querySelectorAll('.record-row');
            rows.forEach(function(row) {
                const type = row.getAttribute('data-type');
                if (!selectedType || type === selectedType) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection 