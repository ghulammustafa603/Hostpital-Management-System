@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-user-md text-blue-600 mr-3"></i>
                Doctor Management
            </h1>
            <p class="text-gray-600 mt-1">Manage doctor information and specializations</p>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i>
            Add New Doctor
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $doctors->count() }}</div>
            <div class="stat-label">Total Doctors</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--success-color);">
            <div class="stat-number" style="color: var(--success-color);">{{ $doctors->where('availability', 'Available')->count() }}</div>
            <div class="stat-label">Available Doctors</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--warning-color);">
            <div class="stat-number" style="color: var(--warning-color);">{{ $doctors->where('availability', 'Busy')->count() }}</div>
            <div class="stat-label">Busy Doctors</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--secondary-color);">
            <div class="stat-number" style="color: var(--secondary-color);">{{ $doctors->unique('specialization')->count() }}</div>
            <div class="stat-label">Specializations</div>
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
                <input type="text" id="searchInput" placeholder="Search doctors..." class="form-input">
            </div>
            <div class="flex gap-2">
                <select id="specializationFilter" class="form-input" style="width: auto;">
                    <option value="">All Specializations</option>
                    @foreach($doctors->unique('specialization') as $doctor)
                        <option value="{{ $doctor->specialization }}">{{ $doctor->specialization }}</option>
                    @endforeach
                </select>
                <select id="availabilityFilter" class="form-input" style="width: auto;">
                    <option value="">All Availability</option>
                    <option value="Available">Available</option>
                    <option value="Busy">Busy</option>
                    <option value="Off Duty">Off Duty</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Doctors Table -->
    <div class="card">
        <div class="table-container">
            <table class="table" id="doctorsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Contact Number</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                        <tr class="doctor-row" data-specialization="{{ $doctor->specialization }}" data-availability="{{ $doctor->availability }}">
                            <td class="font-mono text-sm text-gray-500">#{{ $doctor->id }}</td>
                            <td>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user-md text-white"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $doctor->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-stethoscope mr-1"></i>
                                    {{ $doctor->specialization }}
                                </span>
                            </td>
                            <td>
                                <a href="tel:{{ $doctor->contact_number }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-phone mr-1"></i>
                                    {{ $doctor->contact_number }}
                                </a>
                            </td>
                            <td>
                                @if($doctor->availability === 'Available')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Available
                                    </span>
                                @elseif($doctor->availability === 'Busy')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Busy
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Off Duty
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteDoctor({{ $doctor->id }}, '{{ $doctor->name }}')" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8">
                                <div class="text-gray-500">
                                    <i class="fas fa-user-md text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No doctors found</p>
                                    <p class="text-sm">Get started by adding your first doctor.</p>
                                    <a href="{{ route('doctors.create') }}" class="btn btn-primary mt-4">
                                        <i class="fas fa-plus mr-2"></i>
                                        Add Doctor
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
            const rows = document.querySelectorAll('.doctor-row');
            
            rows.forEach(function(row) {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const specialization = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const contact = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || specialization.includes(searchTerm) || contact.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Specialization filter
        document.getElementById('specializationFilter').addEventListener('change', function() {
            const selectedSpecialization = this.value;
            const rows = document.querySelectorAll('.doctor-row');
            
            rows.forEach(function(row) {
                const specialization = row.getAttribute('data-specialization');
                if (!selectedSpecialization || specialization === selectedSpecialization) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Availability filter
        document.getElementById('availabilityFilter').addEventListener('change', function() {
            const selectedAvailability = this.value;
            const rows = document.querySelectorAll('.doctor-row');
            
            rows.forEach(function(row) {
                const availability = row.getAttribute('data-availability');
                if (!selectedAvailability || availability === selectedAvailability) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Delete doctor function
        function deleteDoctor(doctorId, doctorName) {
            if (confirmDelete('Are you sure you want to delete doctor "' + doctorName + '"?')) {
                const form = document.getElementById('deleteForm');
                form.action = '/doctors/' + doctorId;
                form.submit();
            }
        }

        // Add row hover effects
        document.querySelectorAll('.doctor-row').forEach(function(row) {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'var(--gray-50)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    </script>
@endsection 