@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-users text-blue-600 mr-3"></i>
                Patient Management
            </h1>
            <p class="text-gray-600 mt-1">Manage patient information and records</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i>
            Add New Patient
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $patients->count() }}</div>
            <div class="stat-label">Total Patients</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--success-color);">
            <div class="stat-number" style="color: var(--success-color);">{{ $patients->where('gender', 'Male')->count() }}</div>
            <div class="stat-label">Male Patients</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--warning-color);">
            <div class="stat-number" style="color: var(--warning-color);">{{ $patients->where('gender', 'Female')->count() }}</div>
            <div class="stat-label">Female Patients</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--secondary-color);">
            <div class="stat-number" style="color: var(--secondary-color);">{{ $patients->where('age', '>=', 65)->count() }}</div>
            <div class="stat-label">Senior Patients (65+)</div>
        </div>
    </div>

    <!-- Success/Error Messages -->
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

    <!-- Search and Filter -->
    <div class="card">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Search patients..." class="form-input">
            </div>
            <div class="flex gap-2">
                <select id="genderFilter" class="form-input" style="width: auto;">
                    <option value="">All Genders</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <select id="ageFilter" class="form-input" style="width: auto;">
                    <option value="">All Ages</option>
                    <option value="child">Child (0-12)</option>
                    <option value="teen">Teen (13-19)</option>
                    <option value="adult">Adult (20-64)</option>
                    <option value="senior">Senior (65+)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="card">
        <div class="table-container">
            <table class="table" id="patientsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr class="patient-row" data-gender="{{ $patient->gender }}" data-age="{{ $patient->age }}">
                            <td class="font-mono text-sm text-gray-500">#{{ $patient->id }}</td>
                            <td>
                                @if($patient->image)
                                    <img src="{{ asset('storage/' . $patient->image) }}" alt="Profile" class="profile-image">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $patient->name }}</div>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $patient->age }} years
                                </span>
                            </td>
                            <td>
                                @if($patient->gender === 'Male')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-mars mr-1"></i>
                                        Male
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pink-100 text-pink-800">
                                        <i class="fas fa-venus mr-1"></i>
                                        Female
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="tel:{{ $patient->phone }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-phone mr-1"></i>
                                    {{ $patient->phone }}
                                </a>
                            </td>
                            <td>
                                <div class="max-w-xs truncate text-gray-600" title="{{ $patient->address }}">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $patient->address }}
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deletePatient({{ $patient->id }}, '{{ $patient->name }}')" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8">
                                <div class="text-gray-500">
                                    <i class="fas fa-users text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No patients found</p>
                                    <p class="text-sm">Get started by adding your first patient.</p>
                                    <a href="{{ route('patients.create') }}" class="btn btn-primary mt-4">
                                        <i class="fas fa-plus mr-2"></i>
                                        Add Patient
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.patient-row');
            
            rows.forEach(function(row) {
                const name = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const phone = row.querySelector('td:nth-child(6)').textContent.toLowerCase();
                const address = row.querySelector('td:nth-child(7)').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || phone.includes(searchTerm) || address.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Gender filter
        document.getElementById('genderFilter').addEventListener('change', function() {
            const selectedGender = this.value;
            const rows = document.querySelectorAll('.patient-row');
            
            rows.forEach(function(row) {
                const gender = row.getAttribute('data-gender');
                if (!selectedGender || gender === selectedGender) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Age filter
        document.getElementById('ageFilter').addEventListener('change', function() {
            const selectedAge = this.value;
            const rows = document.querySelectorAll('.patient-row');
            
            rows.forEach(function(row) {
                const age = parseInt(row.getAttribute('data-age'));
                let show = true;
                
                if (selectedAge) {
                    switch(selectedAge) {
                        case 'child':
                            show = age >= 0 && age <= 12;
                            break;
                        case 'teen':
                            show = age >= 13 && age <= 19;
                            break;
                        case 'adult':
                            show = age >= 20 && age <= 64;
                            break;
                        case 'senior':
                            show = age >= 65;
                            break;
                    }
                }
                
                row.style.display = show ? '' : 'none';
            });
        });

        // Delete patient function
        function deletePatient(patientId, patientName) {
            if (confirmDelete(`Are you sure you want to delete patient "${patientName}"?`)) {
                const form = document.getElementById('deleteForm');
                form.action = `/patients/${patientId}`;
                form.submit();
            }
        }

        // Add row hover effects
        document.querySelectorAll('.patient-row').forEach(function(row) {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'var(--gray-50)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    </script>
@endsection 