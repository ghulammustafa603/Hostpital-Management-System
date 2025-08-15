@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-calendar-alt text-blue-600 mr-3"></i>
                Appointment Management
            </h1>
            <p class="text-gray-600 mt-1">View, schedule, and manage appointments</p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i>
            Book Appointment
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
                <input type="text" id="searchInput" placeholder="Search appointments..." class="form-input">
            </div>
            <div class="flex gap-2">
                <select id="statusFilter" class="form-input" style="width: auto;">
                    <option value="">All Statuses</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
        </div>
        <div class="table-container">
            <table class="table" id="appointmentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr class="appointment-row" data-status="{{ $appointment->status }}">
                            <td class="font-mono text-sm text-gray-500">#{{ $appointment->id }}</td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $appointment->patient->name ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                <div class="font-medium text-gray-900">Dr. {{ $appointment->doctor->name ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $appointment->appointment_date }}
                                </span>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $appointment->appointment_time }}
                                </span>
                            </td>
                            <td>
                                @if($appointment->status === 'Scheduled')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Scheduled
                                    </span>
                                @elseif($appointment->status === 'Completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-check mr-1"></i>
                                        Completed
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Cancelled
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this appointment?')">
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
                                    <i class="fas fa-calendar-alt text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No appointments found</p>
                                    <p class="text-sm">Get started by booking your first appointment.</p>
                                    <a href="{{ route('appointments.create') }}" class="btn btn-primary mt-4">
                                        <i class="fas fa-plus mr-2"></i>
                                        Book Appointment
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
            const rows = document.querySelectorAll('.appointment-row');
            rows.forEach(function(row) {
                const patient = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const doctor = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const date = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                if (patient.includes(searchTerm) || doctor.includes(searchTerm) || date.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        // Status filter
        document.getElementById('statusFilter').addEventListener('change', function() {
            const selectedStatus = this.value;
            const rows = document.querySelectorAll('.appointment-row');
            rows.forEach(function(row) {
                const status = row.getAttribute('data-status');
                if (!selectedStatus || status === selectedStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection 